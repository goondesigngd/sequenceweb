<?php

namespace App\Tools\sendgrid\services;

use App\Tools\sendgrid\models\Resposta;
use App\Tools\sendgrid\models\ListaDestinatarios;
use App\Tools\sendgrid\models\ListaAnexos;

final class Disparador {

    // Objeto do Client do SendGrid
    private $client;

    // Cria a Instância da Classe do Client, dado a Autenticação
    public function __construct($autenticacao) {
        $this->client = new \SendGrid($autenticacao->getApiKey());
    }

    // Envia o E-Mail
    public function enviar($email) {
        $objEmail = $this->criarObjetoEmailClient($email);
        
        try {
            $response = $this->client->send($objEmail);

            // Vefifica se o Status Code é de Sucesso
            if($response->statusCode() >= 200 && $response->statusCode() <= 299) {
                return new Resposta();
            } else {
                $bodyResponse = json_decode($response->body());
                return new Resposta(false, $bodyResponse->errors[0]->message);
            }
        } catch (Exception $e) {
            return new Resposta(false, $e->getMessage());
        }
    }

    // Cria o Objeto do Client
    private function criarObjetoEmailClient($email) {
        $objEmail = new \SendGrid\Mail\Mail();

        $objEmail->setFrom($email->getRemetente()->getEmail(), $email->getRemetente()->getNome());
        $objEmail->setSubject($email->getAssunto());

        if($email->getDestinatario() instanceof ListaDestinatarios) {
            $objEmail->addTos($email->getDestinatario()->obterLista());
        } else {
            $objEmail->addTo($email->getDestinatario()->getEmail(), $email->getDestinatario()->getNome());
        }

        $objEmail->addContent("text/plain", $email->getMensagemAlternativa());
        $objEmail->addContent("text/html", $email->getMensagem());

        if(!is_null($email->getAnexo())) {
            if($email->getAnexo() instanceof ListaAnexos) {
                $objEmail->addAttachments($email->getAnexo()->obterLista());
            } else {
                $objEmail->addAttachment($email->getAnexo()->obterConteudoArquivo(), $email->getAnexo()->getMimeType(), $email->getAnexo()->getNome());
            }
        }

        return $objEmail;
    }

}