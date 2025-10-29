<?php 
namespace App\Tools\sms\models;

final class Autenticacao {

    private $usuario;
    private $senha;
    private $token;

    public function __construct($usuario, $senha, $token = null) {
        $this->usuario = $usuario;
        $this->senha = $senha;
        $this->token = $token;
    }

    public function getUsuario() {
        return $this->usuario;
    }

    public function setUsuario($usuario) {
        $this->usuario = $usuario;
    }

    public function getSenha() {
        return $this->senha;
    }

    public function setSenha($senha) {
        $this->senha = $senha;
    }

    public function getToken() {
        return $this->token;
    }

    public function setToken($token) {
        $this->token = $token;
    }

}