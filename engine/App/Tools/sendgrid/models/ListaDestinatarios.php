<?php 

namespace App\Tools\sendgrid\models;

final class ListaDestinatarios {

    // Array de Destinatários
    private $lista;

    public function __construct($lista = []) {
        $this->lista = $lista;
    }

    public function adicionar($destinatario) {
        array_push($this->lista, $destinatario);
    }

    public function getLista() {
        return $this->lista;
    }

    // Obtem a Lista de E-Mails no Formato do Client
    public function obterLista() {
        $arrayRetorno = [];

        foreach($this->lista as $destinatario) {
            $arrayRetorno[$destinatario->getEmail()] = $destinatario->getNome();
        } 
        
        return $arrayRetorno;
    }

}