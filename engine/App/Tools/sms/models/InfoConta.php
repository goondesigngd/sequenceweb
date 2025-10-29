<?php
namespace App\Tools\sms\models;

final class InfoConta {
    
    private $id;
    private $nome;
    private $cpfCnpj;
    private $login;
    private $saldo;
    private $telefone;
    private $token;
    private $emailFinanceiro;
    private $nomeFantasia;

    public function __construct($id, $nome, $cpfCnpj, $login, $saldo, $telefone, $token, $emailFinanceiro, $nomeFantasia) {
        $this->id = $id;
        $this->nome = $nome;
        $this->cpfCnpj = $cpfCnpj;
        $this->login = $login;
        $this->saldo = $saldo;
        $this->telefone = $telefone;
        $this->token = $token;
        $this->emailFinanceiro = $emailFinanceiro;
        $this->nomeFantasia = $nomeFantasia;
    }

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getCpfCnpj() {
        return $this->cpfCnpj;
    }

    public function setCpfCnpj($cpfCnpj) {
        $this->cpfCnpj = $cpfCnpj;
    }

    public function getLogin() {
        return $this->login;
    }

    public function setLogin($login) {
        $this->login = $login;
    }

    public function getSaldo() {
        return $this->saldo;
    }

    public function setSaldo($saldo) {
        $this->saldo = $saldo;
    }

    public function getTelefone() {
        return $this->telefone;
    }

    public function setTelefone($telefone) {
        $this->telefone = $telefone;
    }

    public function getToken() {
        return $this->token;
    }

    public function setToken($token) {
        $this->token = $token;
    }

    public function getEmailFinanceiro() {
        return $this->emailFinanceiro;
    }

    public function setEmailFinanceiro($emailFinanceiro) {
        $this->emailFinanceiro = $emailFinanceiro;
    }

    public function getNomeFantasia() {
        return $this->nomeFantasia;
    }

    public function setNomeFantasia($nomeFantasia) {
        $this->nomeFantasia = $nomeFantasia;
    }

}