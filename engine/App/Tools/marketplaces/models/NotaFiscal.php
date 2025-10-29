<?php

namespace Marketplaces\models;

use Marketplaces\collections\NotaFiscalItemCollection;

class NotaFiscal {

    private $id;
    private $numero;
    private $dataEmissao;
    private $dataSaida;
    private $horaSaida;
    private $itens;
    private $cliente;
    private $endereco;
    private $frete;
    private $totais;
    private $referencia;
    private $tipo;
    private $naturezaOperacao;
    private $serie;
    private $chaveAcesso;

    public $nomeTransportadora;
    public $cnpjTransportadora;
    public $enderecoTransportadora;
    public $cidadeTransportadora;
    public $ufTransportadora;

    public function __construct($id, $numero, $dataEmissao, $dataSaida, $horaSaida, NotaFiscalItemCollection $itens, Cliente $cliente, Endereco $endereco, Transportadora $frete, NotaFiscalTotal $totais, $referencia, $tipo, $naturezaOperacao, $serie, $chaveAcesso) {
        $this->id = $id;
        $this->numero = $numero;
        $this->dataEmissao = $dataEmissao;
        $this->dataSaida = $dataSaida;
        $this->horaSaida = $horaSaida;
        $this->itens = $itens;
        $this->cliente = $cliente;
        $this->endereco = $endereco;
        $this->frete = $frete;
        $this->totais = $totais;
        $this->referencia = $referencia;
        $this->tipo = $tipo;
        $this->naturezaOperacao = $naturezaOperacao;
        $this->serie = $serie;
        $this->chaveAcesso = $chaveAcesso;
    }

    public function getId() {
		return $this->id;
	}

	public function setId($id) {
		$this->id = $id;
	}

    public function getNumero() {
		return $this->numero;
	}

	public function setNumero($numero) {
		$this->numero = $numero;
	}

	public function getDataEmissao() {
		return $this->dataEmissao;
	}

	public function setDataEmissao($dataEmissao) {
		$this->dataEmissao = $dataEmissao;
	}

	public function getDataSaida() {
		return $this->dataSaida;
	}

	public function setDataSaida($dataSaida) {
		$this->dataSaida = $dataSaida;
	}

	public function getHoraSaida() {
		return $this->horaSaida;
	}

	public function setHoraSaida($horaSaida) {
		$this->horaSaida = $horaSaida;
	}

	public function getItens() {
		return $this->itens;
	}

	public function setItens($itens) {
		$this->itens = $itens;
	}

	public function getCliente() {
		return $this->cliente;
	}

	public function setCliente($cliente) {
		$this->cliente = $cliente;
	}

	public function getEndereco() {
		return $this->endereco;
	}

	public function setEndereco($endereco) {
		$this->endereco = $endereco;
	}

	public function getFrete() {
		return $this->frete;
	}

	public function setFrete($frete) {
		$this->frete = $frete;
	}

	public function getTotais() {
		return $this->totais;
	}

	public function setTotais($totais) {
		$this->totais = $totais;
	}

	public function getReferencia() {
		return $this->referencia;
	}

	public function setReferencia($referencia) {
		$this->referencia = $referencia;
	}

	public function getTipo() {
		return $this->tipo;
	}

	public function setTipo($tipo) {
		$this->tipo = $tipo;
	}

	public function getNaturezaOperacao() {
		return $this->naturezaOperacao;
	}

	public function setNaturezaOperacao($naturezaOperacao) {
		$this->naturezaOperacao = $naturezaOperacao;
	}

	public function getSerie() {
		return $this->serie;
	}

	public function setSerie($serie) {
		$this->serie = $serie;
	}

	public function getChaveAcesso() {
		return $this->chaveAcesso;
	}

	public function setChaveAcesso($chaveAcesso) {
		$this->chaveAcesso = $chaveAcesso;
	}

}
