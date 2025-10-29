<?php 
namespace App\Tools\sms\services;

final class EnviadorZenvia extends Enviador {

    // Objeto do Client
    private $client;

    // Construtor
    public function __construct($autenticacao) {
        parent::__construct($autenticacao);
        $this->client = new SmsFacade($autenticacao->getUsuario(), $autenticacao->getSenha(), "https://api-rest.zenvia.com");
    }

    // Envia um SMS
    public function enviar($sms) {
        $obj = new Sms();
        $obj->setTo($sms->getDestinatario()->getNumero());
        $obj->setMsg($sms->getMensagem());
        $obj->setId(uniqid());
        $obj->setCallbackOption(Sms::CALLBACK_NONE);

        try {
            $retorno = $this->client->send($obj);

            if($retorno->getStatusCode() != "00"){
                return false;
            }

            return $retorno;
        } catch(Exception $ex) {
            return false;
        }
    }

    // Envia Múltiplos SMS
    public function enviarMultiplos($listaSms) {
        $smsList = array();

        foreach($listaSms->get() as $sms) {
            $obj = new Sms();
            $obj->setTo($sms->getDestinatario()->getNumero());
            $obj->setMsg($sms->getMensagem());
            $obj->setId(uniqid());
            $obj->setCallbackOption(Sms::CALLBACK_NONE);
            array_push($smsList, $obj);
        }

        try {
            $retorno = $this->client->sendMultiple($smsList);
            return $retorno;
        } catch(Exception $ex) {
            return false;
        }
    }

    // Agenda um SMS
    public function agendar($sms) {
        $obj = new Sms();
        $obj->setTo($sms->getDestinatario()->getNumero());
        $obj->setMsg($sms->getMensagem());
        $obj->setId(uniqid());
        $obj->setCallbackOption(Sms::CALLBACK_NONE);
        $sms->setSchedule($sms->getAgendamento());

        try {
            $retorno = $this->client->send($obj);

            if($retorno->getStatusCode() != "00"){
                return false;
            }

            return $retorno;
        } catch(Exception $ex) {
            return false;
        }
    }

    // Agenda Múltiplos SMS
    public function agendarMultiplos($sms) {
        $smsList = array();

        foreach($listaSms->get() as $sms) {
            $obj = new Sms();
            $obj->setTo($sms->getDestinatario()->getNumero());
            $obj->setMsg($sms->getMensagem());
            $obj->setId(uniqid());
            $obj->setCallbackOption(Sms::CALLBACK_NONE);
            $obj->setSchedule($sms->getAgendamento());
            array_push($smsList, $obj);
        }

        try {
            $retorno = $this->client->sendMultiple($smsList);
            return $retorno;
        } catch(Exception $ex) {
            return false;
        }
    }

    // Consulta um SMS
    public function consultar($id) {
        try {
            $retorno = $this->client->getStatus($id);

            if ($response->getStatusCode() == "00") {
                return $retorno;
            } else {
                return false;
            }
        } catch (Exception $ex) {
            return false;
        }
    }

    // Cancela o Envio de um SMS
    public function cancelar($id) {
        try {
            $retorno = $this->client->cancel($id);
            return $retorno->getStatusCode() == "00";
        } catch (Exception $ex) {
            return false;
        }
    
    }

    // Busca os Dados da Conta - TODO
    public function buscarDadosConta($id) {
        return null;
    }

}
