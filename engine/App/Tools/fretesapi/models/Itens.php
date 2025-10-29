<?php

namespace FretesApi\models;

class Itens
{

    private $peso;
    private $comprimento;
    private $altura;
    private $largura;
    private $diametro;
    private $sku;
    private $categoria;
    private $quantidade;
    private $fragil;
    private $preco;

    public function __construct($peso, $largura, $altura, $comprimento, $diametro, $sku, $categoria, $quantidade, $fragil = false, $preco = null)
    {
        $this->peso = $peso;
        $this->comprimento = $comprimento;
        $this->altura = $altura;
        $this->largura = $largura;
        $this->diametro = $diametro;
        $this->sku = $sku;
        $this->categoria = $categoria;
        $this->quantidade = $quantidade;
        $this->preco = $preco;
    }
    public function getPeso()
    {
        return $this->peso;
    }

    public function setPeso($peso)
    {
        $this->peso = $peso;
    }

    public function getComprimento()
    {
        return $this->comprimento;
    }

    public function setComprimento($comprimento)
    {
        $this->comprimento = $comprimento;
    }

    public function getAltura()
    {
        return $this->altura;
    }

    public function setAltura($altura)
    {
        $this->altura = $altura;
    }

    public function getLargura()
    {
        return $this->largura;
    }

    public function setLargura($largura)
    {
        $this->largura = $largura;
    }

    public function getDiametro()
    {
        return $this->diametro;
    }

    public function getPreco()
    {
        return $this->preco;
    }

    public function setPreco($preco)
    {
        $this->preco = $preco;
    }

    public function setDiametro($diametro)
    {
        $this->diametro = $diametro;
    }

    public function getSku()
    {
        return $this->sku;
    }

    public function setSku($sku)
    {
        $this->sku = $sku;
    }

    public function getCategoria()
    {
        return $this->categoria;
    }

    public function setCategoria($categoria)
    {
        $this->categoria = $categoria;
    }

    public function getQuantidade()
    {
        return $this->quantidade;
    }

    public function setQuantidade($quantidade)
    {
        $this->quantidade = $quantidade;
    }

    public function getFragil()
    {
        return $this->fragil;
    }

    public function setFragil($fragil)
    {
        $this->fragil = $fragil;
    }

}
