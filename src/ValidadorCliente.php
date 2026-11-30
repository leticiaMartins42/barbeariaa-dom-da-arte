<?php
// Confere e arruma o nome e o telefone que o cliente digitou.
class ValidadorCliente
{
    // Tira espaços sobrando: "  Maria   da Silva " vira "Maria da Silva"
    public static function limparNome(string $nome): string
    {
        return trim(preg_replace('/\s+/', ' ', $nome));
    }

    // Nome completo: pelo menos duas palavras, só letras (com acento), espaço, apóstrofo, ponto e hífen
    public static function nomeValido(string $nome): bool
    {
        $tamanho = mb_strlen($nome);

        return $tamanho >= 5
            && $tamanho <= 100
            && str_contains($nome, ' ')
            && preg_match('/^[\p{L} \'.-]+$/u', $nome) === 1;
    }

    // Devolve só os números (DDD + telefone) ou null se não for um telefone brasileiro válido
    public static function limparTelefone(string $texto): ?string
    {
        $numeros = preg_replace('/\D+/', '', $texto);

        // Tira o 55 do país, se vier
        if (strlen($numeros) >= 12 && str_starts_with($numeros, '55')) {
            $numeros = substr($numeros, 2);
        }

        // DDD de 2 dígitos + celular (9 e mais 8 dígitos) ou fixo (2 a 5 e mais 7 dígitos)
        if (!preg_match('/^[1-9][1-9](9\d{8}|[2-5]\d{7})$/', $numeros)) {
            return null;
        }

        return $numeros;
    }

    // 11912345678 vira (11) 91234-5678
    public static function formatarTelefone(string $numeros): string
    {
        if (strlen($numeros) === 11) {
            return sprintf('(%s) %s-%s', substr($numeros, 0, 2), substr($numeros, 2, 5), substr($numeros, 7));
        }
        if (strlen($numeros) === 10) {
            return sprintf('(%s) %s-%s', substr($numeros, 0, 2), substr($numeros, 2, 4), substr($numeros, 6));
        }
        return $numeros;
    }
}