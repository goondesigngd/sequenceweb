<?php

namespace App\Tools\sendgrid\models;

final class Resposta {

    // Boolean indicando se a mensagem foi enviada ou não
    private $sucesso;

    // Mensagem
    private $mensagem;

    public function __construct($sucesso = true, $mensagem = "E-Mail enviado com Sucesso") {
        $this->sucesso = $sucesso;
        $this->mensagem = $mensagem;
    }

    public function setSucesso($sucesso) {
        $this->sucesso = $sucesso;
    }

    public function setMensagem($mensagem) {
        $this->mensagem = $mensagem;
    }

    public function getSucesso() {
        return $this->sucesso;
    }

    public function getMensagem() {
        return $this->mensagem;
    }

    public function isOk() {
        return $this->sucesso;
    }

}