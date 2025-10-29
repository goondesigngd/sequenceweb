<?php

namespace Marketplaces\models;

use Marketplaces\collections\PedidoCompraItemCollection;

class PedidoCompra
{

    private $id;
    private $dataCriacao;
    private $itens;
    private $total;
    private $cliente;
    private $clienteFinal;
    private $enderecoEntrega;
    private $enderecoCobranca;
    private $transportadora;
    private $enderecoTransportadora;
    private $fornecedor;

    public function __construct($id, $dataCriacao, PedidoCompraItemCollection $itens, $total, Cliente $cliente, Cliente $clienteFinal, Endereco $enderecoEntrega, Endereco $enderecoCobranca, Transportadora $transportadora, Endereco $enderecoTransportadora)
    {
        $this->id = $id;
        $this->dataCriacao = $dataCriacao;
        $this->itens = $itens;
        $this->total = $total;
        $this->cliente = $cliente;
        $this->clienteFinal = $clienteFinal;
        $this->enderecoEntrega = $enderecoEntrega;
        $this->enderecoCobranca = $enderecoCobranca;
        $this->transportadora = $transportadora;
        $this->enderecoTransportadora = $enderecoTransportadora;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getDataCriacao()
    {
        return $this->dataCriacao;
    }

    public function getItens()
    {
        return $this->itens;
    }

    public function getTotal()
    {
        return $this->total;
    }

    public function getCliente()
    {
        return $this->cliente;
    }

    public function getClienteFinal()
    {
        return $this->clienteFinal;
    }

    public function getEnderecoEntrega()
    {
        return $this->enderecoEntrega;
    }

    public function getEnderecoCobranca()
    {
        return $this->enderecoCobranca;
    }

    public function getTransportadora()
    {
        return $this->transportadora;
    }

    public function getEnderecoTransportadora()
    {
        return $this->enderecoTransportadora;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function getFornecedor()
    {
        return $this->fornecedor;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setDataCriacao($dataCriacao)
    {
        $this->dataCriacao = $dataCriacao;
    }

    public function setItens($itens)
    {
        $this->itens = $itens;
    }

    public function setTotal($total)
    {
        $this->total = $total;
    }

    public function setCliente($cliente)
    {
        $this->cliente = $cliente;
    }

    public function setClienteFinal($clienteFinal)
    {
        $this->clienteFinal = $clienteFinal;
    }

    public function setEnderecoEntrega($enderecoEntrega)
    {
        $this->enderecoEntrega = $enderecoEntrega;
    }

    public function setEnderecoCobranca($enderecoCobranca)
    {
        $this->enderecoCobranca = $enderecoCobranca;
    }

    public function setTransportadora($transportadora)
    {
        $this->transportadora = $transportadora;
    }

    public function setEnderecoTransportadora($enderecoTransportadora)
    {
        $this->enderecoTransportadora = $enderecoTransportadora;
    }

    public function setFornecedor($fornecedor)
    {
        $this->fornecedor = $fornecedor;
    }

}
