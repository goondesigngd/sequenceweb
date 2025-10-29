<?php

trait MovimentacoesCreditoClienteTools
{

    /**
     * Criar notificação somente para Web Push Notification
     */
    public function movimentarCreditoCliente($cliente, $valor, $tipo_movimento, $historico)
    {

        $movimentacoesCreditoClienteVO = new MovimentacoesCreditoClienteVO();
        $movimentacoesCreditoClienteVO->codcliente = $cliente;
        $movimentacoesCreditoClienteVO->tipomovimento = $tipo_movimento;
        $movimentacoesCreditoClienteVO->valormovimento = $valor;
        $movimentacoesCreditoClienteVO->datamovimento = $this->getCurrentDate();
        $movimentacoesCreditoClienteVO->horamovimento = $this->getCurrentTime();
        $movimentacoesCreditoClienteVO->historico = $historico;

        $movimentacoesCreditoCliente = new MovimentacoesCreditoCliente();
        $movimentacoesCreditoCliente->insertNew($movimentacoesCreditoClienteVO);

    }

}
