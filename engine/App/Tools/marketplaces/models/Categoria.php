<?php

namespace Marketplaces\models;

class Categoria
{

    private $id;
    private $nome;
    private $idsuperior;

    public function __construct($id, $nome = null, $idsuperior = null)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->idsuperior = $idsuperior;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getIdSuperior()
    {
        return $this->idsuperior;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function setIdSuperior($idsuperior)
    {
        $this->idsuperior = $idsuperior;
    }

}
