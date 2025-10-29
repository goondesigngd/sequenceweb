<?php

class StatusEnviosApi extends ADAO {

    const status_ok = "ok";
    const status_erro = "erro";

    // MÉTODOS SEQUENCE ANGULAR
    public function listarDadosAMF(StatusEnviosApiVO $dados) {
        $this->sql = " SELECT codstatusenvioapi AS id,  * FROM {$this->getSchema("statusenviosapi")}  WHERE 1=1 ";

        if (!empty($dados->codgatewaymarketplace)) {
            $this->sql .= " AND codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->codstatusenvioapi)) {
            $this->sql .= " AND codstatusenvioapi = {$dados->codstatusenvioapi} ";
        }

        if (!empty($dados->codpedidocompra)) {
            $this->sql .= " AND codpedidocompra = {$dados->codpedidocompra} ";
        }

        if (!empty($dados->codfaturamento)) {
            $this->sql .= " AND codfaturamento = {$dados->codfaturamento} ";
        }

        $this->sql .= " ORDER BY codgatewaymarketplace, destino ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(StatusEnviosApiVO $dados) {
        $dados->mandatoryProp(array('codgatewaymarketplace'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("statusenviosapi"));
        $obQuery->setFieldAndValue("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number);
        $obQuery->setReturningFields(array("codstatusenvioapi"), array('proximocodigo'));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(StatusEnviosApiVO $dados) {
        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $obQuery = new QueryManager();
        
        $obQuery->setTable($obQuery->getSchema("statusenviosapi"));
        $obQuery->setFieldAndValue("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codpedidocompra", $dados->codpedidocompra, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codfaturamento", $dados->codfaturamento, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("dataenvio", $dados->dataenvio, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("horaenvio", $dados->horaenvio, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("protocolo", $dados->protocolo, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("destino", $dados->destino, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("status", $dados->status, QueryManager::$tipo_char, $this->emptyRec);

        $obQuery->setFieldAndValueWhereCondition("codstatusenvioapi", $dados->codstatusenvioapi, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function insertNew(StatusEnviosApiVO $dados) {
        if (empty($dados->codstatusenvioapi)) {
            $dados->codstatusenvioapi = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        $dados->mandatoryProp(array("codstatusenvioapi", "codgatewaymarketplace"));

        $this->alterarDadosAMF($dados);

        return $dados->codstatusenvioapi;

    }
    
    public function excluir(StatusEnviosApiVO $dados) {
        $dados->mandatoryProp(array("codstatusenvioapi"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("statusenviosapi")} WHERE codstatusenvioapi = {$dados->codstatusenvioapi} ");
    }
    
    public function deleteByCodPedidoCompra(StatusEnviosApiVO $dados) {
        $dados->mandatoryProp(array("codpedidocompra"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("statusenviosapi")} WHERE codpedidocompra = {$dados->codpedidocompra} ");
    }
    
    public function deleteByCodFaturamento(StatusEnviosApiVO $dados) {
        $dados->mandatoryProp(array("codfaturamento"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("statusenviosapi")} WHERE codfaturamento = {$dados->codfaturamento} ");
    }

}
