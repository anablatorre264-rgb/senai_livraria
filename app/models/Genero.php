<?php 

class Genero 
{
    // atributos
    private $id;
    private $nome;

    // método get e set
    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id = $id !== null ? (int)$id : null;
    }

    public function getNome()
    {
        return $this->nome;
    }
    public function setNome($nome)
    {
        $this->nome = trim((string) $nome);
    }

    // métodos gerais
    public function fromArray($dados)
    {
        $genero = new self();
        $genero->setId($dados['id'] ?? null);
        $genero->setNome($dados['nome'] ?? null);

        return $genero;
    }
}