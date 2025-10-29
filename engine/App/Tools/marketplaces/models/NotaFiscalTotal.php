<?php

namespace Marketplaces\models;

class NotaFiscalTotal {

    private $valorProdutos;
    private $valorFrete;
    private $valorSeguro;
    private $valorOutros;
    private $baseIcms;
    private $valorIcms;
    private $baseIcmsSt;
    private $valorIcmsSt;
    private $valoripi;
    private $valorIssqn;
    private $valorTotal;
    private $valorDesconto;
    private $valorTotalComDesconto;

    public function __construct($valorProdutos, $valorFrete, $valorSeguro, $valorOutros, $baseIcms, $valorIcms, $baseIcmsSt, $valorIcmsSt, $valoripi, $valorIssqn, $valorTotal, $valorDesconto, $valorTotalComDesconto) {
        $this->valorProdutos = $valorProdutos;
        $this->valorFrete = $valorFrete;
        $this->valorSeguro = $valorSeguro;
        $this->valorOutros = $valorOutros;
        $this->baseIcms = $baseIcms;
        $this->valorIcms = $valorIcms;
        $this->baseIcmsSt = $baseIcmsSt;
        $this->valorIcmsSt = $valorIcmsSt;
        $this->valoripi = $valoripi;
        $this->valorIssqn = $valorIssqn;
        $this->valorTotal = $valorTotal;
        $this->valorDesconto = $valorDesconto;
        $this->valorTotalComDesconto = $valorTotalComDesconto;
    }

    public function getValorProdutos() {
		return $this->valorProdutos;
	}

	public function setValorProdutos($valorProdutos) {
		$this->valorProdutos = $valorProdutos;
	}

	public function getValorFrete() {
		return $this->valorFrete;
	}

	public function setValorFrete($valorFrete) {
		$this->valorFrete = $valorFrete;
	}

	public function getValorSeguro() {
		return $this->valorSeguro;
	}

	public function setValorSeguro($valorSeguro) {
		$this->valorSeguro = $valorSeguro;
	}

	public function getValorOutros() {
		return $this->valorOutros;
	}

	public function setValorOutros($valorOutros) {
		$this->valorOutros = $valorOutros;
	}

	public function getBaseIcms() {
		return $this->baseIcms;
	}

	public function setBaseIcms($baseIcms) {
		$this->baseIcms = $baseIcms;
	}

	public function getValorIcms() {
		return $this->valorIcms;
	}

	public function setValorIcms($valorIcms) {
		$this->valorIcms = $valorIcms;
	}

	public function getBaseIcmsSt() {
		return $this->baseIcmsSt;
	}

	public function setBaseIcmsSt($baseIcmsSt) {
		$this->baseIcmsSt = $baseIcmsSt;
	}

	public function getValorIcmsSt() {
		return $this->valorIcmsSt;
	}

	public function setValorIcmsSt($valorIcmsSt) {
		$this->valorIcmsSt = $valorIcmsSt;
	}

	public function getValoripi() {
		return $this->valoripi;
	}

	public function setValoripi($valoripi) {
		$this->valoripi = $valoripi;
	}

	public function getValorIssqn() {
		return $this->valorIssqn;
	}

	public function setValorIssqn($valorIssqn) {
		$this->valorIssqn = $valorIssqn;
	}

	public function getValorTotal() {
		return $this->valorTotal;
	}

	public function setValorTotal($valorTotal) {
		$this->valorTotal = $valorTotal;
	}

	public function getValorDesconto() {
		return $this->valorDesconto;
	}

	public function setValorDesconto($valorDesconto) {
		$this->valorDesconto = $valorDesconto;
	}

	public function getValorTotalComDesconto() {
		return $this->valorTotalComDesconto;
	}

	public function setValorTotalComDesconto($valorTotalComDesconto) {
		$this->valorTotalComDesconto = $valorTotalComDesconto;
	}

}
