<?php

/**
 * Trait que disponibilza todas as funções necessárias para movimento de estoque
 *
 */

//namespace App\ModalTools;

trait EstoqueMovimentTools
{

    /**
     * VIRTUAL PARA ENTRADA
     */
    public function movimentarEstoqueVirtualEntrada($codproduto, $quantidade, $origem, $obs, $codloja, $codfornecedor, $coddeposito = null)
    {
        $this->movimentarEstoqueVirtual($codproduto, $quantidade, Estoques::MOVIMENTO_ENTRADA, $origem, $obs, $codloja, $codfornecedor, $coddeposito);
    }

    /**
     * VIRTUAL PARA SAIDA
     */
    public function movimentarEstoqueVirtualSaida($codproduto, $quantidade, $origem, $obs, $codloja, $codfornecedor, $coddeposito = null)
    {
        $this->movimentarEstoqueVirtual($codproduto, $quantidade, Estoques::MOVIMENTO_SAIDA, $origem, $obs, $codloja, $codfornecedor, $coddeposito = null);
    }

    /**
     * VIRTUAL PARA BALANCO
     */
    public function movimentarEstoqueVirtualBalanco($codproduto, $quantidade, $origem, $obs, $codloja, $codfornecedor, $coddeposito = null)
    {
        $this->movimentarEstoqueVirtual($codproduto, $quantidade, Estoques::MOVIMENTO_BALANCO, $origem, $obs, $codloja, $codfornecedor, $coddeposito = null);
    }

    /**
     * VIRTUAL PARA BALANCO
     */
    public function movimentarEstoqueFisicoBalanco($codproduto, $quantidade, $origem, $obs, $codloja, $codfornecedor, $coddeposito = null)
    {
        $this->movimentarEstoqueFisico($codproduto, $quantidade, Estoques::MOVIMENTO_BALANCO, $origem, $obs, $codloja, $codfornecedor, $coddeposito = null);
    }

    /**
     * Inserir um novo registro no movimento de estoque virtual
     */
    public function movimentarEstoqueVirtual($codproduto, $quantidade, $fluxo, $origem, $obs, $codloja, $codfornecedor, $coddeposito = null)
    {

        /**
         * CRIA UM NOVO LANCAMENTO DE ESTOQUE PARA ESTOQUE VIRTUAL
         */

        $estoquesVO = new EstoquesVO();

        if (empty($coddeposito)) {

            $coddeposito = $this->getValParameter("depositovirtualpadrao");

            if ((int) $coddeposito <= 0) {
                throw new SequenceException("Não encontrado depósito padrão no parâmetros depositovirtualpadrao ");
            }
        }

        $estoquesVO->codloja = $codloja;
        $estoquesVO->codfornecedor = $codfornecedor;
        $estoquesVO->codproduto = $codproduto;
        $estoquesVO->tipomovimento = $fluxo;
        $estoquesVO->origem = $origem;
        $estoquesVO->tipoestoque = Estoques::TIPOESTOQUE_VIRTUAL;
        $estoquesVO->quantidade = $quantidade;
        $estoquesVO->coddeposito = $coddeposito;
        $estoquesVO->observacao = $obs;

        $estoques = new Estoques();
        $estoques->insertNewBlock($estoquesVO);

    }

    /**
     * Inserir um novo registro no movimento de estoque virtual
     */
    public function movimentarEstoqueFisico($codproduto, $quantidade, $fluxo, $origem, $obs, $codloja, $codfornecedor, $coddeposito = null)
    {

        /**
         * CRIA UM NOVO LANCAMENTO DE ESTOQUE PARA ESTOQUE VIRTUAL
         */

        $estoquesVO = new EstoquesVO();

        if (empty($coddeposito)) {

            $coddeposito = $this->getValParameter("depositofisicopadrao");

            if ((int) $coddeposito <= 0) {
                throw new SequenceException("Não encontrado depósito padrão no parâmetros depositofisicopadrao ");
            }
        }

        $estoquesVO->codloja = $codloja;
        $estoquesVO->codfornecedor = $codfornecedor;
        $estoquesVO->codproduto = $codproduto;
        $estoquesVO->tipomovimento = $fluxo;
        $estoquesVO->origem = $origem;
        $estoquesVO->tipoestoque = Estoques::TIPOESTOQUE_FISICO;
        $estoquesVO->quantidade = $quantidade;
        $estoquesVO->coddeposito = $coddeposito;
        $estoquesVO->observacao = $obs;

        $estoques = new Estoques();
        $estoques->insertNewBlock($estoquesVO);

    }

}
