<?php

namespace Pagamentos\models;

class Cliente
{

    private $id;
    private $nome;
    private $tipoDocumento;
    private $numeroDocumento;
    private $telefone;
    private $email;
    private $ie;
    private $ip;

    public function __construct($id, $nome, $tipoDocumento, $numeroDocumento, $telefone, $email)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->tipoDocumento = $tipoDocumento;
        $this->numeroDocumento = $numeroDocumento;
        $this->telefone = $telefone;
        $this->email = $email;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getTipoDocumento()
    {
        return $this->tipoDocumento;
    }

    public function getNumeroDocumento()
    {
        return $this->numeroDocumento;
    }

    public function getTelefone()
    {
        return $this->telefone;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getIe()
    {
        return $this->ie;
    }

    public function getIp()
    {
        return $this->ip;
    }

    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
        return $this;
    }

    public function setTipoDocumento($tipoDocumento)
    {
        $this->tipoDocumento = $tipoDocumento;
        return $this;
    }

    public function setNumeroDocumento($numeroDocumento)
    {
        $this->numeroDocumento = $numeroDocumento;
        return $this;
    }

    public function setTelefone($telefone)
    {
        $this->telefone = $telefone;
        return $this;
    }

    public function setEmail($email)
    {
        $this->email = $email;
        return $this;
    }

    public function setIe($ie)
    {
        $this->ie = $ie;
        return $this;
    }

    public function setIp($ip)
    {
        $this->ip = $ip;
        return $this;
    }

}
