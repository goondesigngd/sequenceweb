<?php

namespace App\Tools\sendgrid\models;

abstract class Contato {

    // E-Mail
    private $email;

    // Nome
    private $nome;

    public function __construct($email, $nome = null) {
        $this->email = $email;
        $this->nome = $nome;

        if($nome) {
            $this->nome = $email;
        } else {
            $this->nome = $nome;
        }
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getNome() {
        return $this->nome;
    }

}