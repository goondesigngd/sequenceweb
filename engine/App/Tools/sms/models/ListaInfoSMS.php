<?php

namespace App\Tools\sms\models;

final class ListaInfoSMS {

    private $lista;

    public function __construct() {
        $this->lista = array();
    }

    public function add($infoSms) {
        array_push($this->lista, $infoSms);
    }

    public function get() {
        return $this->lista;
    }

}