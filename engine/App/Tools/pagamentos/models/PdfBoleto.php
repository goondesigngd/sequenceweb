<?php

namespace Pagamentos\models;

class PdfBoleto {

    public $dados;

    public function __construct($dados) {
        $this->dados = $dados;
    }	
    
    public function getDados(){
		return $this->dados;
	}

	public function setDados($dados){
		$this->dados = $dados;
	}

}
