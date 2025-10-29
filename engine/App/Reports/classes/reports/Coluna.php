<?php

class Coluna {

    private $id;
    private $titulo;
    private $formatacao;

    public static $MONETARIO = "M";
    public static $NUMERICO = "N";
    public static $DATA = "D";
    public static $DATAHORA = "DH";
    public static $IMAGEM = "I";
    public static $TEXTO = "T";

    public function __construct($id, $titulo, $formatacao = "T") {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->formatacao = strtoupper($formatacao);
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setTitulo($valor) {
        $this->titulo = $titulo;
    }

    public function setFormatacao($formatacao) {
        $this->formatacao = strtoupper($formatacao);
    }

    public function getId() {
        return $this->id;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function getFormatacao() {
        return $this->formatacao;
    }

}