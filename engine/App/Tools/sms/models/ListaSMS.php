<?php
namespace App\Tools\sms\models;

final class ListaSMS {

    private $lista;

    public function __construct() {
        $this->lista = array();
    }

    public function add($sms) {
        array_push($this->lista, $sms);
    }

    public function get() {
        return $this->lista;
    }

}