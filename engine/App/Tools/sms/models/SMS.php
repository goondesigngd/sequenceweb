<?php
namespace App\Tools\sms\models;

final class SMS {

    private $destinatario;
    private $mensagem;
    private $respostaUsuario;
    private $multiSms;
    private $agendamento;

    public function __construct($destinatario, $mensagem, $respostaUsuario = false, $multiSms = true, $agendamento = null) {
        $this->destinatario = $destinatario;
        $this->mensagem = $mensagem;
        $this->respostaUsuario = $respostaUsuario;
        $this->multiSms = $multiSms;
        $this->agendamento = $agendamento;
    }

    public function getDestinatario() {
        return $this->destinatario;
    }

    public function setDestinatario($destinatario) {
        $this->destinatario = $destinatario;
    }

    public function getMensagem() {
        return $this->mensagem;
    }

    public function setMensagem($mensagem) {
        $this->mensagem = $mensagem;
    }

    public function getRespostaUsuario() {
        return $this->respostaUsuario;
    }

    public function setRespostaUsuario($respostaUsuario) {
        $this->respostaUsuario = $respostaUsuario;
    }

    public function getMultiSms() {
        return $this->multiSms;
    }

    public function setMultiSms($multiSms) {
        $this->multiSms = $multiSms;
    }

    public function getAgendamento() {
        return $this->agendamento;
    }

    public function setAgendamento($agendamento) {
        $this->agendamento = $agendamento;
    }

}