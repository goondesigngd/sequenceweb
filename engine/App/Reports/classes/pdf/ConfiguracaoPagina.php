<?php

class ConfiguracaoPagina {

    private $orientacao;
    private $margemEsquerda;
    private $margemDireita;
    private $margemSuperior;
    private $margemInferior;
    private $margemCabecalho;
    private $margemRodape;
    private $estiloPaginacao;
    private $suprimirNumeroPagina;

    public function __construct() {
        $this->orientacao = "P";
        $this->margemEsquerda = 20;
        $this->margemDireita = 20;
        $this->margemSuperior = 20;
        $this->margemInferior = 20;
        $this->margemCabecalho = 10;
        $this->margemRodape = 10;
        $this->estiloPaginacao = "1";
        $this->suprimirNumeroPagina = "off";
    }

    public function setOrientacao($orientacao) {
        $this->orientacao = $orientacao;
    }

    public function setMargemEsquerda($margemEsquerda) {
        $this->margemEsquerda = $margemEsquerda;
    }

    public function setMargemDireita($margemDireita) {
        $this->margemDireita = $margemDireita;
    }

    public function setMargemSuperior($margemSuperior) {
        $this->margemSuperior = $margemSuperior;
    }

    public function setMargemInferior($margemInferior) {
        $this->margemInferior = $margemInferior;
    }

    public function setMargemCabecalho($margemCabecalho) {
        $this->margemCabecalho = $margemCabecalho;
    }

    public function setMargemRodape($margemRodape) {
        $this->margemRodape = $margemRodape;
    }

    public function setEstiloPaginacao($estiloPaginacao) {
        $this->estiloPaginacao = $estiloPaginacao;
    }

    public function setSuprimirNumeroPagina($suprimirNumeroPagina) {
        $this->suprimirNumeroPagina = $suprimirNumeroPagina;
    }

    public function getArrayConfiguracoes() {
        return array(
            'orientation' => $this->orientacao,
            'mgl' => $this->margemEsquerda,
            'mgr' => $this->margemDireita,
            'mgt' => $this->margemSuperior,
            'mgb' => $this->margemInferior,
            'mgh' => $this->margemCabecalho,
            'mgf' => $this->margemRodape,
            'pagenumstyle' => $this->estiloPaginacao,
            'suppress' => $this->suprimirNumeroPagina
        );
    }

}