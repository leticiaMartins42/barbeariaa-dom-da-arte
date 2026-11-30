<?php
// Calcula quais dias e horários estão livres para o cliente agendar.
// Todos os horários dentro das contas são "minutos desde meia-noite" (09:00 = 540).
class Disponibilidade
{
    private const PASSO = 20; // minutos entre um horário oferecido e o seguinte

    private PDO $pdo;
    private DateTimeImmutable $agora;

    public function __construct(PDO $pdo, ?DateTimeImmutable $agora = null)
    {
        $this->pdo = $pdo;
        $this->agora = $agora ?? new DateTimeImmutable('now');
    }

    // Quantos dias à frente o cliente pode marcar (tabela configuracoes)
    public function diasAFrente(): int
    {
        $consulta = $this->pdo->prepare('SELECT valor FROM configuracoes WHERE chave = :chave');
        $consulta->execute(['chave' => 'dias_a_frente']);
        $valor = $consulta->fetchColumn();

        return $valor === false ? 30 : (int) $valor;
    }

    // Último dia em que ainda dá para agendar
    public function ultimoDia(): DateTimeImmutable
    {
        return $this->agora->setTime(0, 0)->modify('+' . $this->diasAFrente() . ' days');
    }

    // Situação de cada dia de um mês.
    // Devolve [dia => ['status' => passado|fora|fechado|lotado|livre, 'ocupacao' => 0 a 100]]
    // $barbeiroId = 0 quer dizer "sem preferência" (olha todos os barbeiros ativos).
    public function diasDoMes(int $ano, int $mes, int $duracao, int $barbeiroId): array
    {
        $barbeiros = $this->barbeirosConsiderados($barbeiroId);

        $primeiro = new DateTimeImmutable(sprintf('%04d-%02d-01', $ano, $mes));
        $diasNoMes = (int) $primeiro->format('t');
        $ultimo = $primeiro->modify('+' . ($diasNoMes - 1) . ' days');

        $dados = $this->carregar($barbeiros, $primeiro->format('Y-m-d'), $ultimo->format('Y-m-d'));

        $hoje = $this->agora->setTime(0, 0);
        $limite = $this->ultimoDia();
        $resultado = [];

        for ($dia = 1; $dia <= $diasNoMes; $dia++) {
            $data = $primeiro->modify('+' . ($dia - 1) . ' days');

            if ($data < $hoje) {
                $resultado[$dia] = ['status' => 'passado', 'ocupacao' => 0];
                continue;
            }
            if ($data > $limite) {
                $resultado[$dia] = ['status' => 'fora', 'ocupacao' => 0];
                continue;
            }

            $total = 0;
            $ocupado = 0;
            $temHorario = false;

            foreach ($barbeiros as $barbeiro) {
                $situacao = $this->calcularDia($dados, $barbeiro, $data);
                $total += $situacao['total'];
                $ocupado += $situacao['ocupado'];

                if (!$temHorario && $this->horariosLivres($situacao['livres'], $data, $duracao)) {
                    $temHorario = true;
                }
            }

            $ocupacao = $total > 0 ? (int) round($ocupado / $total * 100) : 0;

            if ($total === 0) {
                $status = 'fechado';
            } elseif (!$temHorario) {
                $status = 'lotado';
            } else {
                $status = 'livre';
            }

            $resultado[$dia] = ['status' => $status, 'ocupacao' => $ocupacao];
        }

        return $resultado;
    }

    // Horários livres de um dia (texto "H:i"), já considerando a duração total dos serviços.
    public function horariosDoDia(string $data, int $duracao, int $barbeiroId): array
    {
        $dia = new DateTimeImmutable($data);

        if ($dia < $this->agora->setTime(0, 0) || $dia > $this->ultimoDia()) {
            return [];
        }

        $barbeiros = $this->barbeirosConsiderados($barbeiroId);
        $dados = $this->carregar($barbeiros, $data, $data);

        $horarios = [];
        foreach ($barbeiros as $barbeiro) {
            $situacao = $this->calcularDia($dados, $barbeiro, $dia);
            foreach ($this->horariosLivres($situacao['livres'], $dia, $duracao) as $h) {
                $horarios[$h] = true;
            }
        }

        $lista = array_keys($horarios);
        sort($lista);

        return $lista;
    }

    // Qual barbeiro atende nesse horário? Devolve o id, ou null se ninguém estiver livre.
    // Se $barbeiroId for 0 ("sem preferência"), escolhe o menos ocupado do dia.
    public function barbeiroParaHorario(string $data, string $hora, int $duracao, int $barbeiroId): ?int
    {
        $dia = new DateTimeImmutable($data);

        if ($dia < $this->agora->setTime(0, 0) || $dia > $this->ultimoDia()) {
            return null;
        }

        $barbeiros = $this->barbeirosConsiderados($barbeiroId);
        $dados = $this->carregar($barbeiros, $data, $data);

        $escolhido = null;
        $menorOcupacao = null;

        foreach ($barbeiros as $barbeiro) {
            $situacao = $this->calcularDia($dados, $barbeiro, $dia);

            if (!in_array($hora, $this->horariosLivres($situacao['livres'], $dia, $duracao), true)) {
                continue; // este barbeiro não está livre nesse horário
            }

            $ocupacao = $situacao['total'] > 0 ? $situacao['ocupado'] / $situacao['total'] : 1;

            if ($menorOcupacao === null || $ocupacao < $menorOcupacao) {
                $escolhido = $barbeiro;
                $menorOcupacao = $ocupacao;
            }
        }

        return $escolhido;
    }

    // ---------- partes internas ----------

    // Um barbeiro específico, ou todos os ativos no "sem preferência"
    private function barbeirosConsiderados(int $barbeiroId): array
    {
        if ($barbeiroId > 0) {
            return [$barbeiroId];
        }

        $ids = $this->pdo->query('SELECT id FROM barbeiros WHERE ativo = 1 ORDER BY id')
                         ->fetchAll(PDO::FETCH_COLUMN);

        return array_map('intval', $ids);
    }

    // Busca no banco tudo que muda a agenda no período, de uma vez só
    private function carregar(array $barbeiros, string $de, string $ate): array
    {
        $dados = ['expediente' => [], 'extra' => [], 'bloqueios' => [], 'agendamentos' => []];

        if (empty($barbeiros)) {
            return $dados;
        }

        $marcas = implode(',', array_fill(0, count($barbeiros), '?'));

        // Expediente normal da semana
        $consulta = $this->pdo->prepare(
            "SELECT barbeiro_id, dia_semana, hora_inicio, hora_fim
             FROM expediente WHERE barbeiro_id IN ($marcas)"
        );
        $consulta->execute($barbeiros);
        foreach ($consulta->fetchAll() as $l) {
            $dados['expediente'][(int) $l['barbeiro_id']][(int) $l['dia_semana']][] =
                [$this->minutos($l['hora_inicio']), $this->minutos($l['hora_fim'])];
        }

        // Expediente extra (dia fora do normal)
        $consulta = $this->pdo->prepare(
            "SELECT barbeiro_id, data, hora_inicio, hora_fim
             FROM expediente_extra WHERE barbeiro_id IN ($marcas) AND data BETWEEN ? AND ?"
        );
        $consulta->execute(array_merge($barbeiros, [$de, $ate]));
        foreach ($consulta->fetchAll() as $l) {
            $dados['extra'][(int) $l['barbeiro_id']][$l['data']][] =
                [$this->minutos($l['hora_inicio']), $this->minutos($l['hora_fim'])];
        }

        // Bloqueios (folga, feriado...)
        $consulta = $this->pdo->prepare(
            "SELECT barbeiro_id, inicio, fim
             FROM bloqueios WHERE barbeiro_id IN ($marcas) AND inicio <= ? AND fim >= ?"
        );
        $consulta->execute(array_merge($barbeiros, [$ate . ' 23:59:59', $de . ' 00:00:00']));
        foreach ($consulta->fetchAll() as $l) {
            $dados['bloqueios'][(int) $l['barbeiro_id']][] = $l;
        }

        // Agendamentos que ocupam horário (cancelado e faltou liberam o horário)
        $consulta = $this->pdo->prepare(
            "SELECT barbeiro_id, inicio, fim
             FROM agendamentos
             WHERE barbeiro_id IN ($marcas) AND status IN ('agendado', 'concluido')
               AND inicio <= ? AND fim >= ?"
        );
        $consulta->execute(array_merge($barbeiros, [$ate . ' 23:59:59', $de . ' 00:00:00']));
        foreach ($consulta->fetchAll() as $l) {
            $dados['agendamentos'][(int) $l['barbeiro_id']][] = $l;
        }

        return $dados;
    }

    // Um barbeiro em um dia: trabalho menos bloqueios menos agendamentos
    private function calcularDia(array $dados, int $barbeiro, DateTimeImmutable $data): array
    {
        $dataTexto = $data->format('Y-m-d');
        $diaSemana = (int) $data->format('w'); // 0 = domingo ... 6 = sábado

        // Se existe expediente extra na data, ele vale no lugar do normal
        $trabalho = $dados['extra'][$barbeiro][$dataTexto]
            ?? $dados['expediente'][$barbeiro][$diaSemana]
            ?? [];

        $bloqueios = $this->recortar($dados['bloqueios'][$barbeiro] ?? [], $dataTexto);
        $agendados = $this->recortar($dados['agendamentos'][$barbeiro] ?? [], $dataTexto);

        $aposBloqueios = $this->subtrair($trabalho, $bloqueios);
        $livres = $this->subtrair($aposBloqueios, $agendados);

        $total = $this->somar($aposBloqueios);

        return [
            'livres'  => $livres,
            'total'   => $total,
            'ocupado' => $total - $this->somar($livres),
        ];
    }

    // Transforma períodos com data e hora em minutos daquele dia (recortando o que passa da meia-noite)
    private function recortar(array $periodos, string $data): array
    {
        $base = strtotime($data . ' 00:00:00');
        $saida = [];

        foreach ($periodos as $p) {
            $inicio = max(0, (int) round((strtotime($p['inicio']) - $base) / 60));
            $fim = min(1440, (int) round((strtotime($p['fim']) - $base) / 60));

            if ($fim > $inicio) {
                $saida[] = [$inicio, $fim];
            }
        }

        return $saida;
    }

    // Tira de uma lista de intervalos os pedaços que estão em $retirar
    private function subtrair(array $intervalos, array $retirar): array
    {
        foreach ($retirar as [$a, $b]) {
            $novos = [];

            foreach ($intervalos as [$i, $f]) {
                if ($b <= $i || $a >= $f) {   // não encosta: mantém inteiro
                    $novos[] = [$i, $f];
                    continue;
                }
                if ($a > $i) {                // sobra um pedaço antes
                    $novos[] = [$i, $a];
                }
                if ($b < $f) {                // sobra um pedaço depois
                    $novos[] = [$b, $f];
                }
            }

            $intervalos = $novos;
        }

        return $intervalos;
    }

    private function somar(array $intervalos): int
    {
        $soma = 0;
        foreach ($intervalos as [$i, $f]) {
            $soma += $f - $i;
        }
        return $soma;
    }

    // Horários de início que cabem nos intervalos livres, de PASSO em PASSO minutos
    private function horariosLivres(array $livres, DateTimeImmutable $data, int $duracao): array
    {
        if ($duracao <= 0) {
            return [];
        }

        // No dia de hoje, não oferece horário que já passou
        $minutosAgora = null;
        if ($data->format('Y-m-d') === $this->agora->format('Y-m-d')) {
            $minutosAgora = (int) $this->agora->format('G') * 60 + (int) $this->agora->format('i');
        }

        $horarios = [];
        foreach ($livres as [$inicio, $fim]) {
            $t = (int) (ceil($inicio / self::PASSO) * self::PASSO);

            for (; $t + $duracao <= $fim; $t += self::PASSO) {
                if ($minutosAgora !== null && $t <= $minutosAgora) {
                    continue;
                }
                $horarios[] = sprintf('%02d:%02d', intdiv($t, 60), $t % 60);
            }
        }

        return $horarios;
    }

    // "09:30:00" vira 570
    private function minutos(string $hora): int
    {
        return (int) substr($hora, 0, 2) * 60 + (int) substr($hora, 3, 2);
    }


}