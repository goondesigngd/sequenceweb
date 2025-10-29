<?php

namespace Marketplaces\models;

use Marketplaces\collections\PedidoItemCollection;

class Pedido
{

    private $id;
    private $status;
    private $dataCriacao;
    private $itens;
    private $total;
    private $cliente;
    private $enderecoEntrega;
    private $enderecoCobranca;
    private $frete;
    private $desconto;
    private $percDesconto;
    private $fornecedor;
    private $transportadora;
    private $observacao;
    public $numero;
    public $ordemCompra;

    public function __construct($id, $status, $dataCriacao, PedidoItemCollection $itens, $total, Cliente $cliente, Endereco $enderecoEntrega, Endereco $enderecoCobranca, $frete = null, $desconto = null, $percDesconto = null)
    {
        $this->id = $id;
        $this->status = $status;
        $this->dataCriacao = $dataCriacao;
        $this->itens = $itens;
        $this->total = $total;
        $this->cliente = $cliente;
        $this->enderecoEntrega = $enderecoEntrega;
        $this->enderecoCobranca = $enderecoCobranca;
        $this->frete = $frete;
        $this->desconto = $desconto;
        $this->percDesconto = $percDesconto;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getStatus()
    {
        return $this->status;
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

    public function getEnderecoEntrega()
    {
        return $this->enderecoEntrega;
    }

    public function getEnderecoCobranca()
    {
        return $this->enderecoCobranca;
    }

    public function getFrete()
    {
        return $this->frete;
    }

    public function getDesconto()
    {
        return $this->desconto;
    }

    public function getPercDesconto()
    {
        return $this->percDesconto;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function getFornecedor()
    {
        return $this->fornecedor;
    }

    public function getTransportadora()
    {
        return $this->transportadora;
    }

    public function getObservacao()
    {
        return $this->observacao;
    }

    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    public function setStatus($status)
    {
        $this->status = $status;
        return $this;
    }

    public function setDataCriacao($dataCriacao)
    {
        $this->dataCriacao = $dataCriacao;
        return $this;
    }

    public function setItens(PedidoItemCollection $itens)
    {
        $this->itens = $itens;
        return $this;
    }

    public function getItem($index)
    {
        return $this->getItens()->getItemByIndex($index);
    }

    public function setTotal($total)
    {
        $this->total = $total;
        return $this;
    }

    public function setCliente(\Marketplaces\models\Cliente $cliente)
    {
        $this->cliente = $cliente;
        return $this;
    }

    public function setEnderecoEntrega(\Marketplaces\models\Endereco $enderecoEntrega)
    {
        $this->enderecoEntrega = $enderecoEntrega;
        return $this;
    }

    public function setEnderecoCobranca(\Marketplaces\models\Endereco $enderecoCobranca)
    {
        $this->enderecoCobranca = $enderecoCobranca;
        return $this;
    }

    public function setFrete($frete)
    {
        $this->frete = $frete;
        return $this;
    }

    public function setDesconto($desconto)
    {
        $this->desconto = $desconto;
        return $this;
    }

    public function setPercDesconto($percDesconto)
    {
        $this->percDesconto = $percDesconto;
        return $this;
    }

    public function setNumero($numero)
    {
        $this->numero = $numero;
        return $this;
    }

    public function setFornecedor($fornecedor)
    {
        $this->fornecedor = $fornecedor;
        return $this;
    }

    public function setTransportadora($transportadora)
    {
        $this->transportadora = $transportadora;
        return $this;
    }

    public function setObservacao($observacao)
    {
        $this->observacao = $observacao;
        return $this;
    }

    public function getOrdemCompra()
    {
        return $this->ordemcompra;
    }

    public function setOrdemCompra($ordemcompra)
    {
        $this->ordemcompra = $ordemcompra;
        return $this;
    }

    public function setResponsavel($responsavel)
    {
        $this->responsavel = $responsavel;
        return $this;
    }

    public function getResponsavel()
    {
        return $this->responsavel;
    }

}
