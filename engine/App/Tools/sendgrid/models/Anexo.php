<?php

namespace App\Tools\sendgrid\models;

class Anexo {

    // URL do Arquivo
    private $urlArquivo;

    // MIME Type
    private $mimeType;

    // Nome do Arquivo
    private $nome;

    public function __construct($urlArquivo, $mimeType, $nome = null) {
        $this->urlArquivo = $urlArquivo;
        $this->mimeType = $mimeType;

        if(is_null($nome)) {
            $this->nome = basename($this->urlArquivo);
        } else {
            $this->nome = $nome;
        }
    }

    public function setUrlArquivo($urlArquivo) {
        $this->urlArquivo = $urlArquivo;
    }

    public function setMimeType($mimeType) {
        $this->mimeType = $mimeType;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getUrlArquivo() {
        return $this->urlArquivo;
    }

    public function getMimeType() {
        return $this->mimeType;
    }

    public function getNome() {
        return $this->nome;
    }

    // Obtem o arquivo codificado
    public function obterConteudoArquivo() {
        return base64_encode(file_get_contents($this->urlArquivo));
    }

}