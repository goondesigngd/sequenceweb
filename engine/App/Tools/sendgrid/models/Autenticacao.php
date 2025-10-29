<?php

namespace App\Tools\sendgrid\models;

final class Autenticacao {

    // API Key para autenticar no SendGrid
    private $apiKey;

    public function __construct($apiKey) {
        $this->apiKey = $apiKey;
    }

    public function setApiKey($apiKey) {
        $this->apiKey = $fapiKey;
    }

    public function getApiKey() {
        return $this->apiKey;
    }

}