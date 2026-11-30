<?php
// Conta tentativas erradas e bloqueia por um tempo (contra quem fica "chutando" dados).
class TentativasAcesso
{
    public const MAXIMO = 5;      // tentativas erradas permitidas...
    public const MINUTOS = 15;    // ...dentro deste tempo

    private PDO $pdo;
    private string $tipo;

    public function __construct(PDO $pdo, string $tipo = 'consulta')
    {
        $this->pdo = $pdo;
        $this->tipo = $tipo;
    }

    // Já errou demais? Vale tanto para o mesmo aparelho (ip) quanto para o mesmo telefone.
    public function bloqueado(string $ip, ?string $identificador): bool
    {
        $desde = (new DateTimeImmutable('-' . self::MINUTOS . ' minutes'))->format('Y-m-d H:i:s');

        $porIp = $this->pdo->prepare(
            'SELECT COUNT(*) FROM tentativas_acesso WHERE tipo = ? AND ip = ? AND criado_em >= ?'
        );
        $porIp->execute([$this->tipo, $ip, $desde]);
        if ((int) $porIp->fetchColumn() >= self::MAXIMO) {
            return true;
        }

        if ($identificador !== null) {
            $porIdent = $this->pdo->prepare(
                'SELECT COUNT(*) FROM tentativas_acesso WHERE tipo = ? AND identificador = ? AND criado_em >= ?'
            );
            $porIdent->execute([$this->tipo, $identificador, $desde]);
            if ((int) $porIdent->fetchColumn() >= self::MAXIMO) {
                return true;
            }
        }

        return false;
    }

    public function registrarFalha(string $ip, ?string $identificador): void
    {
        $agora = new DateTimeImmutable();

        $insere = $this->pdo->prepare(
            'INSERT INTO tentativas_acesso (tipo, ip, identificador, criado_em) VALUES (?, ?, ?, ?)'
        );
        $insere->execute([$this->tipo, $ip, $identificador, $agora->format('Y-m-d H:i:s')]);

        // Faxina: registros de mais de 1 dia não servem para nada
        $apaga = $this->pdo->prepare('DELETE FROM tentativas_acesso WHERE criado_em < ?');
        $apaga->execute([$agora->modify('-1 day')->format('Y-m-d H:i:s')]);
    }
}