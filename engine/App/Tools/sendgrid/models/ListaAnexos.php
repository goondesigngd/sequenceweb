<?php 

namespace App\Tools\sendgrid\models;

final class ListaAnexos {

    // Array de Anexos
    private $lista;

    public function __construct($lista = []) {
        $this->lista = $lista;
    }

    public function adicionar($anexo) {
        array_push($this->lista, $anexo);
    }

    public function getLista() {
        return $this->lista;
    }

    // Obtem a Lista de Anexos no Formato do Client
    public function obterLista() {
        $arrayRetorno = [];

        foreach($this->lista as $anexo) {
            array_push($arrayRetorno, [$anexo->obterConteudoArquivo(), $anexo->getMimeType(), $anexo->getNome()]);
        } 
        
        return $arrayRetorno;
    }

}