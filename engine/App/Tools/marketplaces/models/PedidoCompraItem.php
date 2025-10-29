<?php

namespace Marketplaces\models;

class PedidoCompraItem {

    private $id;
    private $nome;
    private $quantidade;
    private $preco;
    private $sku;

    public function __construct($id, $nome, $quantidade, $preco, $sku) {
        $this->id = $id;
        $this->nome = $nome;
        $this->quantidade = $quantidade;
        $this->preco = $preco;
        $this->sku = $sku;
    }

    public function getId() {
        return $this->id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getQuantidade() {
        return $this->quantidade;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function getSku() {
        return $this->sku;
    }

    public function getReferenciaFabricante() {
        return $this->referenciafabricante;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function setQuantidade($quantidade) {
        $this->quantidade = $quantidade;
    }

    public function setPreco($preco) {
        $this->preco = $preco;
    }

    public function setSku($sku) {
        $this->sku = $sku;
    }

}
