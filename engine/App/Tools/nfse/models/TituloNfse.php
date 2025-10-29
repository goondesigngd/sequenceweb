<?php

namespace Nfse\models;

class TituloNfse
{

    /**
     * http://demonstracao.nfs-e.net/datacenter/integrador/Manual%20Eletron%20V2.pdf
     */

    private $titulo;
    private $descricao;

    public function __construct($titulo = null, $descricao = null)
    {

        $this->titulo = $titulo;
        $this->descricao = $descricao;

    }

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    }

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }

}
