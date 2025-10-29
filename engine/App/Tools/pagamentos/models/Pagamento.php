<?php

namespace Pagamentos\models;

abstract class Pagamento
{

    private $id;
    private $referencia;
    private $valor;
    private $callbackSucesso;
    private $callbackErro;
    private $cliente;
    private $endereco;
    private $observacoes;
    private $formaPagamento;
    private $vendedor;

    public function __construct($id, $referencia, $valor, $callbackSucesso, $callbackErro, $cliente, $endereco, $formaPagamento, $observacoes = "")
    {
        $this->id = $id;
        $this->referencia = $referencia;
        $this->valor = $valor;
        $this->callbackSucesso = $callbackSucesso;
        $this->callbackErro = $callbackErro;
        $this->cliente = $cliente;
        $this->endereco = $endereco;
        $this->formaPagamento = $formaPagamento;
        $this->observacoes = $observacoes;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    public function getReferencia()
    {
        return $this->referencia;
    }

    public function setReferencia($referencia)
    {
        $this->referencia = $referencia;
        return $this;
    }

    public function getValor()
    {
        return $this->valor;
    }

    public function setValor($valor)
    {
        $this->valor = $valor;
        return $this;
    }

    public function getCallbackSucesso()
    {
        return $this->callbackSucesso;
    }

    public function setCallbackSucesso($callbackSucesso)
    {
        $this->callbackSucesso = $callbackSucesso;
        return $this;
    }

    public function getCallbackErro()
    {
        return $this->callbackErro;
    }

    public function setCallbackErro($callbackErro)
    {
        $this->callbackErro = $callbackErro;
        return $this;
    }

    public function getCliente()
    {
        return $this->cliente;
    }

    public function setCliente($cliente)
    {
        $this->cliente = $cliente;
        return $this;
    }

    public function getEndereco()
    {
        return $this->endereco;
    }

    public function setEndereco($endereco)
    {
        $this->endereco = $endereco;
        return $this;
    }

    public function getObservacoes()
    {
        return $this->observacoes;
    }

    public function setObservacoes($observacoes)
    {
        $this->observacoes = $observacoes;
        return $this;
    }

    public function getFormaPagamento()
    {
        return $this->formaPagamento;
    }

    public function setFormaPagamento($formaPagamento)
    {
        $this->formaPagamento = $formaPagamento;
        return $this;
    }

    public function getVendedor()
    {
        return $this->vendedor;
    }

    public function setVendedor($vendedor)
    {
        $this->vendedor = $vendedor;
        return $this;
    }

}
