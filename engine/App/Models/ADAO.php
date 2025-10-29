<?php

//use App\Tools\Tools;

abstract class ADAO
{

    use Tools,
    NotificationsTools,
    ModelTools,
    EstoqueMovimentTools,
    NewslettersTools,
    QueryTools,
    MovimentacoesCreditoClienteTools,
    AtividadesTools,
    FileTools,
        SignTools;

    // name of main ID;
    public $id_name = "";
    public $table_name = "";

    const MODULO_LEADS = "leads";
    const MODULO_ORCAMENTO_VENDAS = "orcamentovendas";
    const MODULO_PEDIDO_VENDAS = "pedidovendas";
    const MODULO_PEDIDO_COMPRAS = "pedidocompras";
    const MODULO_ORDEM_PRODUCAO = "ordemproducao";
    const MODULO_ORDEM_SERVICOS = "ordemservicos";
    const MODULO_TICKETS_ATENDIMENTO = "ticketsatendimento";

    public function __construct()
    {
        $this->init();
    }

    protected function alterTable($table_name, $dados)
    {
        $this->setTable($this->getSchema($table_name));

        if (isset($dados->codusuario) && !empty($dados->codusuario)) {
            $this->setFieldAndValue("codusuario", $dados->codusuario, QueryManager::$tipo_number, $this->emptyRec);
        }

        if (isset($dados->codloja) && !empty($dados->codloja)) {
            //$this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        }

        if (isset($dados->datacriacao) && !empty($dados->datacriacao)) {
            $this->setFieldAndValue("datacriacao", $dados->datacriacao, QueryManager::$tipo_data, $this->emptyRec);
        }

        if (isset($dados->horacriacao) && !empty($dados->horacriacao)) {
            $this->setFieldAndValue("horacriacao", $dados->horacriacao, QueryManager::$tipo_time, $this->emptyRec);
        }
    }

}
