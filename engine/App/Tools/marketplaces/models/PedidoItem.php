<?php

namespace Marketplaces\models;

class PedidoItem
{

    private $id;
    private $nome;
    private $quantidade;
    private $preco;
    public $sku;
    public $referenciafabricante;
    public $unidade;
    public $informacao;
    public $ean;
    private $valortotal;
    private $valordesconto;
    private $percdesconto;

    public function __construct($id, $nome, $quantidade, $preco, $ean = null)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->quantidade = $quantidade;
        $this->preco = $preco;
        $this->ean = $ean;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getQuantidade()
    {
        return $this->quantidade;
    }

    public function getPreco()
    {
        return $this->preco;
    }

    public function getSku()
    {
        return $this->sku;
    }

    public function getReferenciaFabricante()
    {
        return $this->referenciafabricante;
    }
    public function getUnidade()
    {
        return $this->unidade;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function setQuantidade($quantidade)
    {
        $this->quantidade = $quantidade;
    }

    public function setPreco($preco)
    {
        $this->preco = $preco;
    }

    public function setSku($sku)
    {
        $this->sku = $sku;
    }

    public function setReferenciaFabricante($referenciafabricante)
    {
        $this->referenciafabricante = $referenciafabricante;
    }

    public function setUnidade($unidade)
    {
        $this->unidade = $unidade;
    }

    public function getInformacao()
    {
        return $this->informacao;
    }

    public function setInformacao($informacao)
    {
        $this->informacao = $informacao;
    }

    public function getEan()
    {
        return $this->ean;
    }

    public function setEan($ean)
    {
        $this->ean = $ean;
    }

    public function setValorTotal($valortotal)
    {
        $this->valortotal = $valortotal;
    }

    public function getValorTotal()
    {
        return $this->valortotal;
    }

    public function setValorDesconto($valordesconto)
    {
        $this->valordesconto = $valordesconto;
    }

    public function getValorDesconto()
    {
        return $this->valordesconto;
    }

    public function setPercDesconto($percdesconto)
    {
        $this->percdesconto = $percdesconto;
    }

    public function getPercDesconto()
    {
        return $this->percdesconto;
    }

}
