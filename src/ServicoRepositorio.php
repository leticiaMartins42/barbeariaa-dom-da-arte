<?php
class ServicoRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listarPrincipais(): array
    {
        $sql = 'SELECT id, nome, duracao_min, preco
                FROM servicos
                WHERE pode_ser_principal = 1 AND ativo = 1';

        return $this->pdo->query($sql)->fetchAll();
    }

    public function listarAtivos(): array
    {
        $sql = 'SELECT id, nome, duracao_min, preco, foto
                FROM servicos
                WHERE ativo = 1
                ORDER BY id';

        return $this->pdo->query($sql)->fetchAll();
    }

    public function buscarPrincipalPorId(int $id): array|false
    {
        $sql = 'SELECT id, nome, duracao_min, preco
                FROM servicos
                WHERE id = :id AND pode_ser_principal = 1 AND ativo = 1';

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute(['id' => $id]);

        return $consulta->fetch();
    }

    public function listarAdicionais(int $principalId): array
    {
        $sql = 'SELECT id, nome, duracao_min, preco
                FROM servicos
                WHERE pode_ser_adicional = 1 AND ativo = 1 AND id <> :principal
                ORDER BY id';

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute(['principal' => $principalId]);

        return $consulta->fetchAll();
    }

    public function buscarPorIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        // Uma interrogação para cada id: ?,?,?
        $marcas = implode(',', array_fill(0, count($ids), '?'));

        $sql = "SELECT id, nome, duracao_min, preco
                FROM servicos
                WHERE id IN ($marcas)
                ORDER BY id";

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute(array_values($ids));

        return $consulta->fetchAll();
    }
}