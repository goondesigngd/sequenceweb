<?php

namespace Pagamentos\models;

class CartaoCredito
{

    private $id;
    private $numero;
    private $nome;
    private $documento;
    private $mesExpiracao;
    private $anoExpiracao;
    private $cvv;
    private $brand;

    public function __construct($id, $numero, $nome, $documento, $mesExpiracao, $anoExpiracao, $cvv, $brand = null)
    {
        $this->id = $id;
        $this->numero = $numero;
        $this->nome = $nome;
        $this->documento = $documento;
        $this->mesExpiracao = $mesExpiracao;
        $this->anoExpiracao = $anoExpiracao;
        $this->cvv = $cvv;
        $this->brand = $brand;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function setNumero($numero)
    {
        $this->numero = $numero;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getBrand()
    {
        return $this->brand;
    }

    public function setBrand($brand)
    {
        $this->brand = $brand;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getDocumento()
    {
        return $this->documento;
    }

    public function setDocumento($documento)
    {
        $this->documento = $documento;
    }

    public function getMesExpiracao()
    {
        return $this->mesExpiracao;
    }

    public function setMesExpiracao($mesExpiracao)
    {
        $this->mesExpiracao = $mesExpiracao;
    }

    public function getAnoExpiracao()
    {
        return $this->anoExpiracao;
    }

    public function setAnoExpiracao($anoExpiracao)
    {
        $this->anoExpiracao = $anoExpiracao;
    }

    public function getCvv()
    {
        return $this->cvv;
    }

    public function setCvv($cvv)
    {
        $this->cvv = $cvv;
    }

}
