<?php

class EtapasPedidosGatewayMarketplace extends ADAO
{

    public function listarDadosAMF(EtapasPedidosGatewayMarketplaceVO $dados = null) {

        $this->sql = " SELECT epgm.codetapapedidogatewaymarketplace AS id, 
                        (SELECT ep.descricao FROM {$this->getSchema("etapaspedidos")} ep WHERE ep.codetapapedido = epgm.codetapapedido ) AS etapapedidovenda, 
                        (SELECT epc.descricao FROM {$this->getSchema("etapaspedidoscompra")} epc WHERE epc.codetapapedidocompra = epgm.codetapapedidocompra ) AS etapapedidocompra, 
                        (SELECT gm.descricao FROM {$this->getSchema("gatewaymarketplace")} gm WHERE gm.codgatewaymarketplace = epgm.codgatewaymarketplace ) AS gateway, 
                        epgm.* 
                        FROM {$this->getSchema('etapaspedidosgatewaymarketplace')} epgm 
                        WHERE 1=1 ";

        if (!empty($dados->codetapapedidogatewaymarketplace)) {
            $this->sql .= " AND epgm.codetapapedidogatewaymarketplace = {$dados->codetapapedidogatewaymarketplace} ";
        }

        if (!empty($dados->codetapapedido)) {
            $this->sql .= " AND epgm.codetapapedido = {$dados->codetapapedido} ";
        }

        if (!empty($dados->codetapapedidocompra)) {
            $this->sql .= " AND epgm.codetapapedidocompra = {$dados->codetapapedidocompra} ";
        }

        if (!empty($dados->codgatewaymarketplace)) {
            $this->sql .= " AND epgm.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->valor)) {
            $this->sql .= " AND epgm.valor = '{$dados->valor}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY epgm.codetapapedidogatewaymarketplace ASC";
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

    public function inserirDadosAMF(EtapasPedidosGatewayMarketplaceVO $dados = null) {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codetapapedidogatewaymarketplace) AS proximocodigo FROM " . $obQuery->getSchema('etapaspedidosgatewaymarketplace') . " a WHERE a.valor is null ");

        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO " . $obQuery->getSchema('etapaspedidosgatewaymarketplace') . "(codetapapedidogatewaymarketplace, valor) VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codetapapedidogatewaymarketplace),0)) AS proximocodigo FROM  " . $obQuery->getSchema('etapaspedidosgatewaymarketplace'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(EtapasPedidosGatewayMarketplaceVO $dados) {
        $this->setTable($this->getSchema("etapaspedidosgatewaymarketplace"));
        $this->setFieldAndValue("codetapapedido", $dados->codetapapedido, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codetapapedidocompra", $dados->codetapapedidocompra, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codetapapedidogatewaymarketplace", $dados->codetapapedidogatewaymarketplace, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function toggleInativar(EtapasPedidosGatewayMarketplaceVO $dados) {
        $dados->mandatoryProp(["codetapapedidogatewaymarketplace", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("etapaspedidosgatewaymarketplace"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codetapapedidogatewaymarketplace", $dados->codetapapedidogatewaymarketplace, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(EtapasPedidosGatewayMarketplaceVO $dados = null) {
        $this->sql = " SELECT count(codetapapedidogatewaymarketplace) FROM  {$this->getSchema('etapaspedidosgatewaymarketplace')} WHERE 1=1 ";

        if (!empty($dados->codetapapedidogatewaymarketplace)) {
            $this->sql .= " AND codetapapedidogatewaymarketplace = {$dados->codetapapedidogatewaymarketplace} ";
        }

        if (!empty($dados->codetapapedido)) {
            $this->sql .= " AND codetapapedido = {$dados->codetapapedido} ";
        }

        if (!empty($dados->codetapapedidocompra)) {
            $this->sql .= " AND codetapapedidocompra = {$dados->codetapapedidocompra} ";
        }

        if (!empty($dados->codgatewaymarketplace)) {
            $this->sql .= " AND codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->valor)) {
            $this->sql .= " AND valor = '{$dados->valor}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function excluir(EtapasPedidosGatewayMarketplaceVO $dados) {
        $dados->mandatoryProp(array("codetapapedidogatewaymarketplace"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('etapaspedidosgatewaymarketplace')} WHERE codetapapedidogatewaymarketplace = {$dados->codetapapedidogatewaymarketplace} ");

    }

    public function insertNew(EtapasPedidosGatewayMarketplaceVO $dados) {
        $model = new EtapasPedidosGatewayMarketplace();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codetapapedidogatewaymarketplace)) {
            $model->lastOperation = QueryManager::$insert_op;
            $dados->codetapapedidogatewaymarketplace = $model->inserirDadosAMF($dados)->proximocodigo;
        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);
    }

}
