<?php
require_once __DIR__ . '/HorarioIndisponivelException.php';

// Grava o agendamento no banco, com a trava que impede dois clientes no mesmo horário.
class AgendamentoRepositorio
{
    private PDO $pdo;
    private Disponibilidade $disponibilidade;

    public function __construct(PDO $pdo, Disponibilidade $disponibilidade)
    {
        $this->pdo = $pdo;
        $this->disponibilidade = $disponibilidade;
    }

    // Devolve o id do agendamento novo.
    // Lança HorarioIndisponivelException se o horário foi ocupado antes.
    // $barbeiroId = 0 quer dizer "sem preferência". $servicos são as linhas do banco (id, preco, duracao_min).
    public function criar(
        string $nome,
        string $telefone,
        int $barbeiroId,
        string $data,
        string $hora,
        array $servicos
    ): int {
        $total = 0.0;
        $duracao = 0;
        foreach ($servicos as $s) {
            $total += (float) $s['preco'];
            $duracao += (int) $s['duracao_min'];
        }
        if ($duracao <= 0) {
            throw new InvalidArgumentException('Nenhum serviço escolhido.');
        }

        $this->pdo->beginTransaction();

        try {
            // 1) TRAVA: o primeiro comando da transação precisa ser este.
            if ($barbeiroId > 0) {
                $consulta = $this->pdo->prepare(
                    'SELECT id, unidade_id FROM barbeiros WHERE id = ? AND ativo = 1 FOR UPDATE'
                );
                $consulta->execute([$barbeiroId]);
            } else {
                $consulta = $this->pdo->query(
                    'SELECT id, unidade_id FROM barbeiros WHERE ativo = 1 ORDER BY id FOR UPDATE'
                );
            }

            $unidades = [];
            foreach ($consulta->fetchAll() as $b) {
                $unidades[(int) $b['id']] = (int) $b['unidade_id'];
            }

            // 2) Com o barbeiro travado, confere de novo se o horário está livre
            $escolhido = $this->disponibilidade->barbeiroParaHorario($data, $hora, $duracao, $barbeiroId);

            if ($escolhido === null || !isset($unidades[$escolhido])) {
                throw new HorarioIndisponivelException();
            }

            $inicio = new DateTimeImmutable($data . ' ' . $hora . ':00');
            $fim = $inicio->modify('+' . $duracao . ' minutes');

            // 3) Cliente: reaproveita se o telefone já existe
            $clienteId = $this->obterCliente($nome, $telefone);

            // 4) Forma de pagamento (por enquanto só "No local")
            $forma = $this->pdo->query(
                'SELECT id FROM formas_pagamento WHERE ativo = 1 ORDER BY id LIMIT 1'
            )->fetchColumn();
            if ($forma === false) {
                throw new RuntimeException('Nenhuma forma de pagamento ativa.');
            }

            // 5) O agendamento
            $consulta = $this->pdo->prepare(
                'INSERT INTO agendamentos
                    (cliente_id, barbeiro_id, unidade_id, inicio, fim, valor_previsto, forma_pagamento_id)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $consulta->execute([
                $clienteId,
                $escolhido,
                $unidades[$escolhido],
                $inicio->format('Y-m-d H:i:s'),
                $fim->format('Y-m-d H:i:s'),
                number_format($total, 2, '.', ''),
                (int) $forma,
            ]);
            $agendamentoId = (int) $this->pdo->lastInsertId();

            // 6) Os serviços, com o preço e a duração de hoje
            $consulta = $this->pdo->prepare(
                'INSERT INTO agendamento_servicos (agendamento_id, servico_id, preco_na_epoca, duracao_na_epoca)
                 VALUES (?, ?, ?, ?)'
            );
            foreach ($servicos as $s) {
                $consulta->execute([$agendamentoId, (int) $s['id'], $s['preco'], (int) $s['duracao_min']]);
            }

            // 7) Histórico: nada é apagado, tudo que acontece fica registrado
            $consulta = $this->pdo->prepare(
                'INSERT INTO historico_agendamento (agendamento_id, acao, feito_por, detalhe)
                 VALUES (?, ?, ?, ?)'
            );
            $consulta->execute([$agendamentoId, 'criado', 'cliente', 'Agendado pelo site']);

            $this->pdo->commit();

            return $agendamentoId;
        } catch (Throwable $erro) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack(); // desfaz tudo: ou grava tudo, ou não grava nada
            }
            throw $erro;
        }
    }

    // Procura o cliente pelo telefone; se não existir, cria
    private function obterCliente(string $nome, string $telefone): int
    {
        $busca = $this->pdo->prepare('SELECT id, nome FROM clientes WHERE telefone = ?');
        $busca->execute([$telefone]);
        $cliente = $busca->fetch();

                if ($cliente) {
            // Não troca o nome: senão qualquer pessoa que use o telefone de outra
            // mudaria o nome dela e ela não conseguiria mais consultar o horário.
            return (int) $cliente['id'];
        }

        $novo = $this->pdo->prepare('INSERT INTO clientes (nome, telefone) VALUES (?, ?)');
        $novo->execute([$nome, $telefone]);

        return (int) $this->pdo->lastInsertId();
    }

    // Tudo que o comprovante precisa, de um agendamento só. Devolve false se não existir.
    public function buscarParaComprovante(int $id): array|false
    {
        $sql = 'SELECT a.id, a.inicio, a.fim, a.valor_previsto, a.status,
                       u.nome AS unidade_nome, u.endereco AS unidade_endereco,
                       b.nome AS barbeiro_nome,
                       c.nome AS cliente_nome, c.telefone AS cliente_telefone,
                       f.nome AS forma_pagamento
                FROM agendamentos a
                JOIN unidades u ON u.id = a.unidade_id
                JOIN barbeiros b ON b.id = a.barbeiro_id
                JOIN clientes c ON c.id = a.cliente_id
                JOIN formas_pagamento f ON f.id = a.forma_pagamento_id
                WHERE a.id = :id';

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute(['id' => $id]);
        $agendamento = $consulta->fetch();

        if (!$agendamento) {
            return false;
        }

        $sql = 'SELECT s.nome, ags.preco_na_epoca AS preco, ags.duracao_na_epoca AS duracao_min
                FROM agendamento_servicos ags
                JOIN servicos s ON s.id = ags.servico_id
                WHERE ags.agendamento_id = :id
                ORDER BY ags.servico_id';

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute(['id' => $id]);
        $agendamento['servicos'] = $consulta->fetchAll();

        return $agendamento;
    }

    // Quantas horas antes o cliente ainda pode cancelar (vem da tabela configuracoes).
    public function horasParaCancelar(): int
    {
        $consulta = $this->pdo->query("SELECT valor FROM configuracoes WHERE chave = 'horas_para_cancelar'");
        $valor = $consulta->fetchColumn();

        return $valor === false ? 2 : max(0, (int) $valor);
    }

    // Agendamentos que ainda vão acontecer, do mais próximo para o mais distante.
    public function listarFuturosDoCliente(int $clienteId, ?DateTimeImmutable $agora = null): array
    {
        $agora = $agora ?? new DateTimeImmutable();

        $sql = "SELECT a.id, a.inicio, a.fim, a.valor_previsto, b.nome AS barbeiro_nome,
                       GROUP_CONCAT(s.nome ORDER BY s.id SEPARATOR ', ') AS servicos
                FROM agendamentos a
                JOIN barbeiros b ON b.id = a.barbeiro_id
                JOIN agendamento_servicos ags ON ags.agendamento_id = a.id
                JOIN servicos s ON s.id = ags.servico_id
                WHERE a.cliente_id = :cliente AND a.status = 'agendado' AND a.inicio >= :agora
                GROUP BY a.id, a.inicio, a.fim, a.valor_previsto, b.nome
                ORDER BY a.inicio";

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute(['cliente' => $clienteId, 'agora' => $agora->format('Y-m-d H:i:s')]);

        return $consulta->fetchAll();
    }

    // Cancela um agendamento do cliente. Devolve: 'ok', 'prazo' (tarde demais) ou 'nao_encontrado'.
    public function cancelarPeloCliente(int $agendamentoId, int $clienteId, ?DateTimeImmutable $agora = null): string
    {
        $agora = $agora ?? new DateTimeImmutable();
        $horas = $this->horasParaCancelar();

        $this->pdo->beginTransaction();

        try {
            // Trava este agendamento e confere que é mesmo do cliente e ainda está ativo
            $consulta = $this->pdo->prepare(
                "SELECT inicio FROM agendamentos
                 WHERE id = ? AND cliente_id = ? AND status = 'agendado' FOR UPDATE"
            );
            $consulta->execute([$agendamentoId, $clienteId]);
            $inicio = $consulta->fetchColumn();

            if ($inicio === false) {
                $this->pdo->rollBack();
                return 'nao_encontrado';
            }

            $limite = (new DateTimeImmutable($inicio))->modify('-' . $horas . ' hours');
            if ($agora > $limite) {
                $this->pdo->rollBack();
                return 'prazo';
            }

            $atualiza = $this->pdo->prepare("UPDATE agendamentos SET status = 'cancelado' WHERE id = ?");
            $atualiza->execute([$agendamentoId]);

            $historico = $this->pdo->prepare(
                'INSERT INTO historico_agendamento (agendamento_id, acao, feito_por, detalhe) VALUES (?, ?, ?, ?)'
            );
            $historico->execute([$agendamentoId, 'cancelado', 'cliente', 'Cancelado pelo cliente pelo site']);

            $this->pdo->commit();

            return 'ok';
        } catch (Throwable $erro) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $erro;
        }
    }
}