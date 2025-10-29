<?php

class GatewayPagamento extends ADAO
{

    const API_PAGSEGURO = 1;
    const API_MERCADOPAGO = 2;
    const API_PAYPAL = 3;
    const API_MOIP = 4;
    const API_BCASH = 5;
    const API_PAGARME = 6;
    const API_PARCELADOSUSA = 7;
    const API_GLIN = 8;
    const API_PIX = 9;
    const API_DEPOSITO_BANCARIO = 10;
    const API_CREDITO_CLIENTE = 11;
    const API_CAMBIO_REAL = 12;
    const API_BANCO_INTER = 13;
    const API_IPAG_GATEWAY = 14;

    public function listarDadosAMF(GatewayPagamentoVO $dados)
    {
        $this->sql = "SELECT codgatewaypagamento AS id, * FROM {$this->getSchema("gatewaypagamento")} WHERE reciclar = false ";

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codgatewaypagamento)) {
            $this->sql .= " AND codgatewaypagamento = {$dados->codgatewaypagamento} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->codgateway)) {
            $this->sql .= " AND codgateway = {$dados->codgateway} ";
        }

        if (!empty($dados->ambiente)) {
            $this->sql .= " AND ambiente = {$dados->ambiente} ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY api ASC, ambiente ASC ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function countData(GatewayPagamentoVO $dados = null)
    {
        $this->sql = "SELECT count(codgatewaypagamento) FROM {$this->getSchema("gatewaypagamento")} WHERE reciclar = false ";

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codgatewaypagamento)) {
            $this->sql .= " AND codgatewaypagamento = {$dados->codgatewaypagamento} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->codgateway)) {
            $this->sql .= " AND codgateway = {$dados->codgateway} ";
        }

        if (!empty($dados->ambiente)) {
            $this->sql .= " AND ambiente = {$dados->ambiente} ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function toggleInativar(GatewayPagamentoVO $dados)
    {
        $dados->mandatoryProp(["codgatewaypagamento", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("gatewaypagamento"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codgatewaypagamento", $dados->codgatewaypagamento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function listToServices(GatewayPagamentoVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->sql = "SELECT * FROM {$this->getSchema("gatewaypagamento")}
								WHERE reciclar = false
								AND inativar = false
								AND codloja = {$dados->codloja} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(GatewayPagamentoVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->setTable($this->getSchema("gatewaypagamento"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number);
        $this->setReturningFields(array("codgatewaypagamento"), array("proximocodigo"));

        return $this->getNewCodeByInsert();
    }

    public function alterarDadosAMF(GatewayPagamentoVO $dados)
    {

        $this->setTable($this->getSchema("gatewaypagamento"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgateway", $dados->codgateway, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("usuario", $dados->usuario, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("senha", $dados->senha, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ambiente", $dados->ambiente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("api", $dados->api, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("maxparcelas", $dados->maxparcelas, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpublicacao", $dados->codpublicacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("formapix", $dados->formapix, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("formacartaocredito", $dados->formacartaocredito, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("formacartaodebito", $dados->formacartaodebito, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("formaboleto", $dados->formaboleto, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("analisarcreditocadastro", $dados->analisarcreditocadastro, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codetapapedido", $dados->codetapapedido, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codgatewaypagamento", $dados->codgatewaypagamento);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function deletarDadosAMF(GatewayPagamentoVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("gatewaypagamento")}
								  WHERE codgatewaypagamento = {$dados->codgatewaypagamento} ");

        return $obQuery->getObjetoDados();

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(GatewayPagamentoVO $dados)
    {
        if (empty($dados->codgatewaypagamento)) {
            $dados->codgatewaypagamento = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        if (empty($dados->analisarcreditocadastro)) {
            $dados->analisarcreditocadastro = 'f';
        }

        $dados->mandatoryProp(array("codgatewaypagamento", "codloja", "api"));

        $this->alterarDadosAMF($dados);

        return $dados->codgatewaypagamento;

    }
    public function excluir(GatewayPagamentoVO $dados)
    {
        $dados->mandatoryProp(array("codgatewaypagamento"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("gatewaypagamento")}
									WHERE codgatewaypagamento = {$dados->codgatewaypagamento} ");
        //return $obQuery->getObjetoDados();
    }

    public function listarDadosToApi(GatewayPagamentoVO $dados)
    {
        $dados->mandatoryProp(["codloja"]);

        $sql = "SELECT gp.codgatewaypagamento AS id,
                gp.api,
                gp.ambiente,
                gp.codgateway,
                gp.codpublicacao,
                gp.descricao,
                gp.maxparcelas,
                gp.formapix,
                gp.formacartaocredito,
                gp.formacartaodebito,
                gp.formaboleto,
                pub.titulo AS titulopublicacao,
                pub.texto AS textopublicacao
                FROM {$this->getSchema("gatewaypagamento")} gp
                LEFT JOIN {$this->getSchema('publicacoes')} pub ON pub.codpublicacao = gp.codpublicacao
                WHERE gp.reciclar = false
                AND gp.inativar = false
                AND gp.codloja = {$dados->codloja} ";

        if (!empty($dados->codgatewaypagamento)) {
            $sql .= " AND gp.codgatewaypagamento = {$dados->codgatewaypagamento} ";
        }

        $sql .= " ORDER BY gp.codgatewaypagamento ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(GatewayPagamentoVO $dados)
    {
        $dados->mandatoryProp(["codloja"]);

        $sql = "SELECT count(codgatewaypagamento) FROM {$this->getSchema("gatewaypagamento")} WHERE reciclar = false AND inativar = false AND codloja = {$dados->codloja} ";

        if (!empty($dados->codgatewaypagamento)) {
            $sql .= " AND codgatewaypagamento = {$dados->codgatewaypagamento} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

}
