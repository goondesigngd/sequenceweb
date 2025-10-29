<?php

namespace Marketplaces\models;

class NotaFiscalItem {

    private $id;
    private $nome;
    private $quantidade;
    private $unidade;
    private $valorUnitario;
    private $valorTotal;
    private $ncm;
    private $cfop;
    private $naturezaOperacao;

    public function __construct($id, $nome, $quantidade, $unidade, $valorUnitario, $valorTotal, $ncm, $cfop, $naturezaOperacao) {
        $this->id = $id;
        $this->nome = $nome;
        $this->quantidade = $quantidade;
        $this->unidade = $unidade;
        $this->valorUnitario = $valorUnitario;
        $this->valorTotal = $valorTotal;
        $this->ncm = $ncm;
        $this->cfop = $cfop;
        $this->naturezaOperacao = $naturezaOperacao;
    }

    public function getId() {
		return $this->id;
	}

	public function setId($id) {
		$this->id = $id;
	}

	public function getNome() {
		return $this->nome;
	}

	public function setNome($nome) {
		$this->nome = $nome;
	}

	public function getQuantidade() {
		return $this->quantidade;
	}

	public function setQuantidade($quantidade) {
		$this->quantidade = $quantidade;
	}

	public function getUnidade() {
		return $this->unidade;
	}

	public function setUnidade($unidade) {
		$this->unidade = $unidade;
	}

	public function getValorUnitario() {
		return $this->valorUnitario;
	}

	public function setValorUnitario($valorUnitario) {
		$this->valorUnitario = $valorUnitario;
	}

	public function getValorTotal() {
		return $this->valorTotal;
	}

	public function setValorTotal($valorTotal) {
		$this->valorTotal = $valorTotal;
	}

	public function getNcm() {
		return $this->ncm;
	}

	public function setNcm($ncm) {
		$this->ncm = $ncm;
	}

	public function getCfop() {
		return $this->cfop;
	}

	public function setCfop($cfop) {
		$this->cfop = $cfop;
	}

	public function getNaturezaOperacao() {
		return $this->naturezaOperacao;
	}

	public function setNaturezaOperacao($naturezaOperacao) {
		$this->naturezaOperacao = $naturezaOperacao;
	}

}
