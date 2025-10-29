<?php

namespace App\Tools\sendgrid\models;

final class Email {

    // Remetente
    private $remetente;

    // Destinatário(s)
    private $destinatario;

    // Mensagem
    private $mensagem;

    // Assunto
    private $assunto;

    // Mensagem Alternativa (sem HTML)
    private $mensagemAlternativa;

    // Anexo(s)
    private $anexo;

    public function __construct($remetente, $destinatario, $mensagem, $assunto = "Contato", $mensagemAlternativa = null, $anexo = null) {
        $this->remetente = $remetente;
        $this->destinatario = $destinatario;
        $this->mensagem = $mensagem;
        $this->assunto = $assunto;

        if($mensagemAlternativa) {
            $this->mensagemAlternativa = $mensagem;
        } else {
            $this->mensagemAlternativa = $mensagemAlternativa;
        }

        $this->anexo = $anexo;
    }

    public function setRemetente($remetente) {
        $this->remetente = $remetente;
    }

    public function setDestinatario($destinatario) {
        $this->destinatario = $destinatario;
    }

    public function setMensagem($mensagem) {
        $this->mensagem = $mensagem;
    }

    public function setAssunto($assunto) {
        $this->assunto = $assunto;
    }

    public function setMensagemAlternativa($mensagemAlternativa) {
        $this->mensagemAlternativa = $mensagemAlternativa;
    }

    public function setAnexo($anexo) {
        $this->anexo = $anexo;
    }

    public function getRemetente() {
        return $this->remetente;
    }

    public function getDestinatario() {
        return $this->destinatario;
    }

    public function getMensagem() {
        return $this->mensagem;
    }

    public function getAssunto() {
        return $this->assunto;
    }

    public function getMensagemAlternativa() {
        return $this->mensagemAlternativa;
    }

    public function getAnexo() {
        return $this->anexo;
    }

}