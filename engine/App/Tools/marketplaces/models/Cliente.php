<?php

namespace Marketplaces\models;

use Marketplaces\models\Endereco;

class Cliente
{

    private $id;
    private $nome;
    private $tipoDocumento;
    private $numeroDocumento;
    private $telefone;
    private $email;
    private $ie;
    private $endereco;

    public function __construct($id, $nome, $tipoDocumento = null, $numeroDocumento = null, $telefone = null, $email = null, $endereco = null)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->tipoDocumento = $tipoDocumento;
        $this->numeroDocumento = $numeroDocumento;
        $this->telefone = $telefone;
        $this->email = $email;
        $this->endereco = $endereco;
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

    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    public function getEndereco()
    {
        return $this->endereco;
    }

    public function setEndereco(Endereco $endereco)
    {
        $this->endereco = $endereco;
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

}
