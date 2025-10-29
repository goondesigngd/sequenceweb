<?php

namespace FretesApi\models;

use FretesApi\collections\ItensCollection;
use FretesApi\models\Itens;

class Shipping
{

    private $ceporigem;
    private $cepdestino;
    private $valortotalpedido;
    private $paisdestino;
    private $codigoservico;
    private $cupom;
    private $itens;

    public function __construct($ceporigem, $cepdestino, $valortotalpedido, ItensCollection $itens, $paisdestino = null, $cupom = null, $codigoservico = null)
    {

        $this->ceporigem = $ceporigem;
        $this->cepdestino = $cepdestino;
        $this->valortotalpedido = $valortotalpedido;
        $this->itens = $itens;
        $this->paisdestino = $paisdestino;
        $this->codigoservico = $codigoservico;
        $this->cupom = $cupom;
    }

    public function getCeporigem()
    {
        return $this->ceporigem;
    }

    public function setCeporigem($ceporigem)
    {
        $this->ceporigem = $ceporigem;
    }

    public function getCepdestino()
    {
        return $this->cepdestino;
    }

    public function setCepdestino($cepdestino)
    {
        $this->cepdestino = $cepdestino;
    }

    public function getValortotalpedido()
    {
        return $this->valortotalpedido;
    }

    public function setValortotalpedido($valortotalpedido)
    {
        $this->valortotalpedido = $valortotalpedido;
    }

    public function getPaisdestino()
    {
        return $this->paisdestino;
    }

    public function setPaisdestino($paisdestino)
    {
        $this->paisdestino = $paisdestino;
    }

    public function getCodigoservico()
    {
        return $this->codigoservico;
    }

    public function setCodigoservico($codigoservico)
    {
        $this->codigoservico = $codigoservico;
    }

    public function getCupom()
    {
        return $this->cupom;
    }

    public function setCupom($cupom)
    {
        $this->cupom = $cupom;
    }

    public function getItens()
    {
        return $this->itens;
    }

    public function setItens($itens)
    {
        $this->itens = $itens;
    }

}
