<?php

namespace Pagamentos\models;

class Retorno {

    public $sucesso;
    public $mensagem;
    public $id;
    public $urlCheckout;
    public $urlBoleto;
    public $urlPix;
    public $dataExpiracaoPix;
    public $numeroMaximoParcelas;

    public function __construct($sucesso = true, $mensagem = "", $id = "") {
        $this->sucesso = $sucesso;
        $this->mensagem = $mensagem;
        $this->id = $id;
    }	
    
    public function getSucesso(){
		return $this->sucesso;
	}

	public function setSucesso($sucesso){
		$this->sucesso = $sucesso;
	}

	public function getMensagem(){
		return $this->mensagem;
	}

	public function setMensagem($mensagem){
		$this->mensagem = $mensagem;
	}

	public function getId(){
		return $this->id;
	}

	public function setId($id){
		$this->id = $id;
	}

	public function getUrlCheckout(){
		return $this->urlCheckout;
	}

	public function setUrlCheckout($urlCheckout){
		$this->urlCheckout = $urlCheckout;
	}

	public function getUrlBoleto(){
		return $this->urlBoleto;
	}

	public function setUrlBoleto($urlBoleto){
		$this->urlBoleto = $urlBoleto;
	}

	public function getUrlPix(){
		return $this->urlPix;
	}

	public function setUrlPix($urlPix){
		$this->urlPix = $urlPix;
	}

	public function getDataExpiracaoPix(){
		return $this->dataExpiracaoPix;
	}

	public function setDataExpiracaoPix($dataExpiracaoPix){
		$this->dataExpiracaoPix = $dataExpiracaoPix;
	}

	public function getNumeroMaximoParcelas(){
		return $this->numeroMaximoParcelas;
	}

	public function setNumeroMaximoParcelas($numeroMaximoParcelas){
		$this->numeroMaximoParcelas = $numeroMaximoParcelas;
	}

}
