<?php

namespace Pagamentos\models;

class RetornoBoleto {

    public $sucesso;
    public $mensagem;
    public $id;
    public $nossoNumero;
    public $codigoBarras;
    public $linhaDigitavel;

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

	public function getNossoNumero(){
		return $this->nossoNumero;
	}

	public function setNossoNumero($nossoNumero){
		$this->nossoNumero = $nossoNumero;
	}

	public function getCodigoBarras(){
		return $this->codigoBarras;
	}

	public function setCodigoBarras($codigoBarras){
		$this->codigoBarras = $codigoBarras;
	}

	public function getLinhaDigitavel(){
		return $this->linhaDigitavel;
	}

	public function setLinhaDigitavel($linhaDigitavel){
		$this->linhaDigitavel = $linhaDigitavel;
	}

}
