<?php

class Cabecalho {

    private $codloja;

    public function __construct($codloja = null) {
        $this->codloja = $codloja;
    }

    public function get() {
       
       // dd(get_logo($this->codloja));

       return "<img src='" . get_logo($this->codloja) . "' style='max-width: 200px;'>";
    
    }

}