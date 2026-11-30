<?php
// Lê o que o cliente já escolheu (guardado na sessão) e calcula total e duração.
class AgendamentoEmAndamento
{
    private ServicoRepositorio $servicos;
    private ?array $cache = null;

    public function __construct(ServicoRepositorio $servicos)
    {
        $this->servicos = $servicos;
    }

    // Serviço principal + adicionais escolhidos
    public function servicosEscolhidos(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        $dados = $_SESSION['agendamento'] ?? [];

        $ids = [];
        if (!empty($dados['servico_id'])) {
            $ids[] = (int) $dados['servico_id'];
        }
        foreach ($dados['adicionais'] ?? [] as $id) {
            $ids[] = (int) $id;
        }

        $this->cache = $this->servicos->buscarPorIds($ids);
        return $this->cache;
    }

    public function total(): float
    {
        $total = 0.0;
        foreach ($this->servicosEscolhidos() as $s) {
            $total += (float) $s['preco'];
        }
        return $total;
    }

    public function duracao(): int
    {
        $minutos = 0;
        foreach ($this->servicosEscolhidos() as $s) {
            $minutos += (int) $s['duracao_min'];
        }
        return $minutos;
    }
}