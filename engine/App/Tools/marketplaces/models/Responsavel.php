<?php

namespace Marketplaces\models;

class Responsavel
{

    private $id;
    private $nome;
    private $tipoDocumento;
    private $tipopessoa;
    private $numeroDocumento;
    private $ie;
    private $endereco;
    private $email;
    private $telefone;

    public function __construct($id, $nome, $tipoDocumento, $numeroDocumento, $telefone=null, $email=null)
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

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function setTipoDocumento($tipoDocumento)
    {
        $this->tipoDocumento = $tipoDocumento;
    }

    public function setNumeroDocumento($numeroDocumento)
    {
        $this->numeroDocumento = $numeroDocumento;
    }

    public function setTelefone($telefone)
    {
        $this->telefone = $telefone;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setTipoPessoa($tipopessoa)
    {
        $this->tipopessoa = $tipopessoa;
    }

    public function getTipoPessoa()
    {
        return $this->tipopessoa;
    }

    public function setIe($ie)
    {
        $this->ie = $ie;
    }

    public function getEndereco()
    {
        return $this->endereco;
    }

    public function setEndereco(\Marketplaces\models\Endereco $endereco)
    {
        return $this->endereco = $endereco;
    }

}
