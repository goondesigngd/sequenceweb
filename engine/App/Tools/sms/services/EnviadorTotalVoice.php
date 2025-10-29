<?php 


namespace App\Tools\sms\services;

use App\Tools\sms\models\InfoSMS;
use App\Tools\sms\models\ListaInfoSMS;
use App\Tools\sms\models\Destinatario;
use App\Tools\sms\models\SMS;
use TotalVoice\Client as TotalVoiceClient;

final class EnviadorTotalVoice extends Enviador {

    // Objeto do Client
    private $client;

    // Construtor
    public function __construct($autenticacao) {
        parent::__construct($autenticacao);
        $this->client = new TotalVoiceClient($autenticacao->getToken());
    }

    // Envia um SMS
    public function enviar($sms) {
        $retorno = $this->client->sms->enviar($sms->getDestinatario()->getNumero(), $sms->getMensagem(), $sms->getRespostaUsuario(), $sms->getMultiSms(), null);
        $response = $this->getResponse($retorno);

        if($response->sucesso) {
            return $this->getInfoSms($response, $sms);
        } else {
            return false;
        }
    }

    // Envia Múltiplos SMS
    public function enviarMultiplos($listaSms) {
        $listaInfoSMS = new ListaInfoSMS();

        foreach($listaSms->get() as $sms) {
            $retorno = $this->client->sms->enviar($sms->getDestinatario()->getNumero(), $sms->getMensagem(), $sms->getRespostaUsuario(), $sms->getMultiSms(), null);
            $response = $this->getResponse($retorno);

            //dd($response);

            if($response->sucesso) {
                $infoSMS = $this->getInfoSms($response, $sms);

                // Verifica se o item é um SMS longo, e por isso, o retorno foi uma lista de SMS
                if($infoSMS instanceof ListaInfoSMS) {
                    foreach($infoSMS->get() as $item) {
                        // Adiciona no array cada 'pedaço' de SMS
                        $listaInfoSMS->add($item);
                    }
                } else {
                    // Adiciona o SMS no array
                    $listaInfoSMS->add($infoSMS);
                }
            } else {
                $this->setMensagensErro($response->mensagem);
                return false;
            }
        }

        return $listaInfoSMS;
    }

    // Agenda um SMS
    public function agendar($sms) {
        $retorno = $this->client->sms->enviar($sms->getDestinatario()->getNumero(), $sms->getMensagem(), $sms->getRespostaUsuario(), $sms->getMultiSms(), $sms->getAgendamento());
        $response = $this->getResponse($retorno);

        if($response->sucesso) {
            return $this->getInfoSms($response, $sms);
        } else {
            return false;
        }
    }

    // Agenda Múltiplos SMS
    public function agendarMultiplos($listaSms) {
        $listaInfoSMS = new ListaInfoSMS();

        foreach($listaSms->get() as $sms) {
            $retorno = $this->client->sms->enviar($sms->getDestinatario()->getNumero(), $sms->getMensagem(), $sms->getRespostaUsuario(), $sms->getMultiSms(), $sms->getAgendamento());
            $response = $this->getResponse($retorno);

            if($response->sucesso) {
                $infoSms = $this->getInfoSms($response, $sms);

                // Verifica se o item é um SMS longo, e por isso, o retorno foi uma lista de SMS
                if($infoSMS instanceof ListaInfoSMS) {
                    foreach($infoSMS->get() as $item) {
                        // Adiciona no array cada 'pedaço' de SMS
                        $listaInfoSMS->add($item);
                    }
                } else {
                    // Adiciona o SMS no array
                    $listaInfoSMS->add($infoSms);
                }
            } else {
                return false;
            }
        }

        return $listaInfoSMS;
    }

    // Consulta um SMS
    public function consultar($id) {

        // return $this->client->sms->buscaSms($id);
        $retorno = $this->client->sms->buscaSms($id);
        $response = $this->getResponse($retorno);

        // Monta os objetos com os dados de retorno
        $destinatario = new Destinatario($response->dados->numero_destino);
        $sms = new SMS($destinatario, $response->dados->mensagem, $response->dados->resposta_usuario, $this->isMultiSms($response->dados->mensagem));
        $infoSMS = new InfoSMS($response->dados->id, $sms, $response->dados->preco, $response->dados->status_envio, $response->dados->data_status);
       
        return $infoSMS;
    }

    // Cancela o Envio de um SMS - TODO
    public function cancelar($id) {
        return null;
    }

    // Busca os Dados da Conta
    public function buscarDadosConta($id) {
        $retorno = $this->client->conta->buscaConta($id);
        $response = $this->getResponse($retorno);
        //cpf_cnpj access_token email_financeiro nome_fantasia 

        return new InfoConta($response->dados->id, $response->dados->nome, $response->dados->cpf_cnpj, $response->dados->login, $response->dados->saldo, $response->dados->telefone, $response->dados->access_token, $response->dados->email_financeiro, $response->dados->nome_fantasia);
    }

    // Obtém o objeto com as informações do SMS através do retorno
    private function getInfoSms($response, $sms) {
        // Verifica se é um SMS Longo
        if($this->isMultiSms($sms->getMensagem())) {
            $lista = new ListaInfoSMS();

            foreach($response->dados->id as $id) {
                $lista->add(new InfoSMS($id, $sms));
            }

            // Retorna a Lista com o ID dos 'pedaços' de SMS
            return $lista;
        } else {
            // Não é um SMS longo, apenas retorna o ID
            return new InfoSMS($response->dados->id, $sms);
        }
    }

    // Obtém o objeto com as informações do SMS através do retorno
    private function getInfoMultiplosSms($response, $sms) {
        // Verifica se é um SMS Longo
        if($this->isMultiSms($sms->getMensagem())) {
            $lista = new ListaInfoSMS();

            foreach($response->dados->id as $id) {
                $lista->add(new InfoSMS($id, $sms));
            }

            // Retorna a Lista com o ID dos 'pedaços' de SMS
            return $lista;
        } else {
            // Não é um SMS longo, apenas retorna o ID
            return new InfoSMS($response->dados->id, $sms);
        }
    }

    // Obtém o objeto retornado em JSON pela API
    private function getResponse($data) {
        return json_decode($data->getContent());
    }

    // Verifica se a mensagem é um SMS longo, ou seja, possui mais que 160 caracteres
    // Importante pois em um SMS normal o retorno é o ID e em um SMS longo é um array de IDs
    private function isMultiSms($msg) {
        return strlen($msg) > 160;
    }

}
