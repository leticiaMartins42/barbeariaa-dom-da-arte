<?php
class BarbeiroRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listarAtivos(): array
    {
        $sql = 'SELECT id, nome, foto
                FROM barbeiros
                WHERE ativo = 1
                ORDER BY id';

        return $this->pdo->query($sql)->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sql = 'SELECT id, nome, foto
                FROM barbeiros
                WHERE id = :id AND ativo = 1';

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute(['id' => $id]);

        return $consulta->fetch();
    }
}