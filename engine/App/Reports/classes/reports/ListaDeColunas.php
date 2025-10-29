<?php

class ListaDeColunas{

    private $lista;

    public function __construct($lista = array()) {
        $this->lista = $lista;
    }

    public function getLista() {
        return $this->lista;
    }

    public function addColuna(Coluna $coluna) {
        array_push($this->lista, $coluna);
    }

    public function getArrayColunasComFormatacao() {
        $lista = array();

        foreach($this->lista as $coluna) {
            $lista[$coluna->getId()] = $coluna->getFormatacao();
        }

        return $lista;
    }

}