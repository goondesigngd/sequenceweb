<?php

namespace Marketplaces\models;

class Endereco
{

    private $endereco;
    private $numero;
    private $complemento;
    private $bairro;
    private $cidade;
    private $estado;
    private $pais;
    private $cep;
    private $pontoReferencia;
    private $ibge;

    public function __construct($endereco, $numero, $complemento, $bairro, $cidade, $estado, $pais, $cep, $pontoReferencia)
    {
        $this->endereco = $endereco;
        $this->numero = $numero;
        $this->complemento = $complemento;
        $this->bairro = $bairro;
        $this->cidade = $cidade;
        $this->estado = $estado;
        $this->pais = $pais;
        $this->cep = $cep;
        $this->pontoReferencia = $pontoReferencia;
    }

    public function getEndereco()
    {
        return $this->endereco;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function getComplemento()
    {
        return $this->complemento;
    }

    public function getBairro()
    {
        return $this->bairro;
    }

    public function getCidade()
    {
        return $this->cidade;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function getPais()
    {
        return $this->pais;
    }

    public function getCep()
    {
        return $this->cep;
    }

    public function getPontoReferencia()
    {
        return $this->pontoReferencia;
    }

    public function setEndereco($endereco)
    {
        $this->endereco = $endereco;
    }

    public function setNumero($numero)
    {
        $this->numero = $numero;
    }

    public function setComplemento($complemento)
    {
        $this->complemento = $complemento;
    }

    public function setBairro($bairro)
    {
        $this->bairro = $bairro;
    }

    public function setCidade($cidade)
    {
        $this->cidade = $cidade;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public function setPais($pais)
    {
        $this->pais = $pais;
    }

    public function setCep($cep)
    {
        $this->cep = $cep;
    }

    public function setPontoReferencia($pontoReferencia)
    {
        $this->pontoReferencia = $pontoReferencia;
    }

    public function getIbge()
    {
        return $this->ibge;
    }

    public function setIbge($ibge)
    {
        $this->ibge = $ibge;
    }

}
