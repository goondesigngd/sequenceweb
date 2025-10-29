<?php

namespace Pagamentos\models;

class PagamentoItem {

    private $id;
    private $descricao;
    private $valor;
    private $quantidade;

    public function __construct($id, $descricao, $valor, $quantidade) {
        $this->id = $id;
        $this->descricao = $descricao;
        $this->valor = $valor;
        $this->quantidade = $quantidade;
    }

    public function getId() {
        return $this->id;
    }

    public function getDescricao() {
        return $this->descricao;
    }

    public function getQuantidade() {
        return $this->quantidade;
    }

    public function getValor() {
        return $this->valor;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setDescricao($descricao) {
        $this->descricao = $descricao;
    }

    public function setQuantidade($quantidade) {
        $this->quantidade = $quantidade;
    }

    public function setValor($valor) {
        $this->valor = $valor;
    }

}
