<?php

namespace Pagamentos\models;

class Boleto {

    private $id;
    private $seuNumero;
    private $valor;
    private $vencimento;
    private $diasCancelamento;
    private $cliente;
    private $endereco;
    private $mensagem;
	private $tipoMulta;
    private $percentualMulta;
    private $valorMulta;
    private $tipoMora;
    private $percentualMora;
    private $valorMora;

    public function __construct($id, $seuNumero, $valor, $vencimento, $diasCancelamento, $cliente, $endereco, $mensagem = "", $tipoMulta = 1, $percentualMulta = 0, $valorMulta = 0, $tipoMora = 1, $percentualMora = 0, $valorMora = 0) {
        $this->id = $id;
        $this->seuNumero = $seuNumero;
        $this->valor = $valor;
        $this->vencimento = $vencimento;
        $this->diasCancelamento = $diasCancelamento;
        $this->cliente = $cliente;
        $this->endereco = $endereco;
        $this->mensagem = $mensagem;
        $this->tipoMulta = $tipoMulta;
        $this->percentualMulta = $percentualMulta;
        $this->valorMulta = $valorMulta;
        $this->tipoMora = $tipoMora;
        $this->percentualMora = $percentualMora;
        $this->valorMora = $valorMora;
    }	
	
	public function getId() {
		return $this->id;
	}

	public function setId($id) {
		$this->id = $id;
	}

	public function getSeuNumero() {
		return $this->seuNumero;
	}

	public function setSeuNumero($seuNumero) {
		$this->seuNumero = $seuNumero;
	}

	public function getValor() {
		return $this->valor;
	}

	public function setValor($valor) {
		$this->valor = $valor;
	}

	public function getVencimento() {
		return $this->vencimento;
	}

	public function setVencimento($vencimento) {
		$this->vencimento = $vencimento;
	}

	public function getDiasCancelamento() {
		return $this->diasCancelamento;
	}

	public function setDiasCancelamento($diasCancelamento) {
		$this->diasCancelamento = $diasCancelamento;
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

	public function getMensagem() {
		return $this->mensagem;
	}

	public function setMensagem($mensagem) {
		$this->mensagem = $mensagem;
	}

	public function getTipoMulta() {
		return $this->tipoMulta;
	}

	public function setTipoMulta($tipoMulta) {
		$this->tipoMulta = $tipoMulta;
	}

	public function getPercentualMulta() {
		return $this->percentualMulta;
	}

	public function setPercentualMulta($percentualMulta) {
		$this->percentualMulta = $percentualMulta;
	}

	public function getValorMulta() {
		return $this->valorMulta;
	}

	public function setValorMulta($valorMulta) {
		$this->valorMulta = $valorMulta;
	}

	public function getTipoMora() {
		return $this->tipoMora;
	}

	public function setTipoMora($tipoMora) {
		$this->tipoMora = $tipoMora;
	}

	public function getPercentualMora() {
		return $this->percentualMora;
	}

	public function setPercentualMora($percentualMora) {
		$this->percentualMora = $percentualMora;
	}

	public function getValorMora() {
		return $this->valorMora;
	}

	public function setValorMora($valorMora) {
		$this->valorMora = $valorMora;
	}

}
