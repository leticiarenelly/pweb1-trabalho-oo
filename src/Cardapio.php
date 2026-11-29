<?php
declare(strict_types=1);

require_once __DIR__ . '/ItemCardapio.php';

/** Cardápio do restaurante: guarda uma lista de ItemCardapio (Prato, Bebida, Sobremesa). */
class Cardapio
{
    private string $nome;

    /** @var ItemCardapio[] */
    private array $itens = [];

    public function __construct(string $nome)
    {
        $nome = trim($nome);
        if ($nome === '') {
            throw new Exception('O nome do restaurante não pode ser vazio.');
        }
        $this->nome = $nome;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    /** @return ItemCardapio[] */
    public function getItens(): array
    {
        return $this->itens;
    }

    public function adicionarItem(ItemCardapio $novo): void
    {
        $chaveNova = $this->normalizarNome($novo->getNome());
        foreach ($this->itens as $existente) {
            if ($this->normalizarNome($existente->getNome()) === $chaveNova) {
                throw new Exception("Já existe um item chamado \"{$novo->getNome()}\" no cardápio.");
            }
        }
        $this->itens[] = $novo;
    }

    /** Compara nomes sem diferenciar maiúsculas, minúsculas nem acentos ("Baião" = "BAIAO"). */
    private function normalizarNome(string $nome): string
    {
        $semAcento = strtr($nome, [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ñ' => 'n',
            'Á' => 'A', 'À' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A',
            'É' => 'E', 'È' => 'E', 'Ê' => 'E', 'Ë' => 'E',
            'Í' => 'I', 'Ì' => 'I', 'Î' => 'I', 'Ï' => 'I',
            'Ó' => 'O', 'Ò' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O',
            'Ú' => 'U', 'Ù' => 'U', 'Û' => 'U', 'Ü' => 'U',
            'Ç' => 'C', 'Ñ' => 'N',
        ]);
        return strtolower($semAcento);
    }

    /** Busca pelo número do item (começa em 1). Devolve null se não existir. */
    public function buscarPorNumero(int $numero): ?ItemCardapio
    {
        return $this->itens[$numero - 1] ?? null;
    }

    public function paraArray(): array
    {
        return [
            'restaurante' => $this->nome,
            'itens' => array_map(fn(ItemCardapio $i) => $i->paraArray(), $this->itens),
        ];
    }
}
