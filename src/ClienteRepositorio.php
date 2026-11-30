<?php
class ClienteRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Procura pelo telefone + nome. O banco ignora maiúsculas e acentos ("jose" = "José").
    public function buscarPorTelefoneENome(string $telefone, string $nome): array|false
    {
        $sql = 'SELECT id, nome, telefone
                FROM clientes
                WHERE telefone = :telefone AND nome = :nome';

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute(['telefone' => $telefone, 'nome' => $nome]);

        return $consulta->fetch();
    }
}