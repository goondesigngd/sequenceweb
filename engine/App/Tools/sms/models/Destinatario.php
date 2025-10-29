<?php 
namespace App\Tools\sms\models;

final class Destinatario {

    private $nome;
    private $numero;

    public function __construct($numero, $nome = "") {
        $this->nome = $nome;
        $this->numero = $numero;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getNumero() {
        return $this->numero;
    }

    public function setNumero($numero) {
        $this->numero = $numero;
    }

}