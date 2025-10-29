<?php

class EtapasOrdemProducao extends ADAO
{

    public function listarDadosAMF(EtapasOrdemProducaoVO $dados = null)
    {

        $obQuery = new QueryManager();
        $filtro = "SELECT
        codetapaordemproducao as id,
        *
         FROM {$this->getSchema("etapasordemproducao")} WHERE 1=1 ";

        if (!empty($dados->codetapaordemproducao)) {
            $filtro .= " AND codetapaordemproducao = {$dados->codetapaordemproducao} ";
        }

        if (!empty($dados->descricao)) {
            $filtro .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (isset($dados->ordem) && count($dados->ordem) > 0) {
            $filtro .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $filtro .= " ORDER BY descricao ASC";
        }

        if (!empty($dados->limite)) {
            $filtro .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $filtro .= " OFFSET {$dados->offset}";
        }

        parent::select($filtro);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EtapasOrdemProducaoVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codetapaordemproducao) AS proximocodigo
												FROM {$obQuery->getSchema('etapasordemproducao')} p
												WHERE p.descricao IS NULL ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('etapasordemproducao')}(
            									codetapaordemproducao, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codetapaordemproducao),0)) AS proximocodigo
												FROM {$obQuery->getSchema('etapasordemproducao')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(EtapasOrdemProducaoVO $dados)
    {

        $dados->mandatoryProp(array('descricao'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("etapasordemproducao"));

        $obQuery->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("titulo", $dados->titulo, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("sequencia", $dados->sequencia, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("modeloemail", $dados->modeloemail, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("instrucao", $dados->instrucao, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("enviaemailcliordem", $dados->enviaemailcliordem, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("enviaemaillojordem", $dados->enviaemaillojordem, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("enviaanexoordem", $dados->enviaanexoordem, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("color", $dados->color, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("fluxoestoque", $dados->fluxoestoque, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("diasprazo", $dados->diasprazo, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $obQuery->setFieldAndValueWhereCondition("codetapaordemproducao", $dados->codetapaordemproducao, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function insertNew(EtapasOrdemProducaoVO $dados)
    {
        if (empty($dados->codetapaordemproducao)) {
            $dados->codetapaordemproducao = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(array("descricao"));

        $this->alterarDadosAMF($dados);

        return $dados->codestoque;

    }

    public function excluir(EtapasOrdemProducaoVO $dados)
    {
        $dados->mandatoryProp(array("codetapaordemproducao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("etapasordemproducao")} WHERE codetapaordemproducao = {$dados->codetapaordemproducao} ");
    }

    public function toggleInativar(EtapasOrdemProducaoVO $dados)
    {
        $dados->mandatoryProp(["codetapaordemproducao", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("etapasordemproducao"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codetapaordemproducao", $dados->codetapaordemproducao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(EtapasOrdemProducaoVO $dados = null)
    {

        $filtro = "SELECT count(codetapaordemproducao) FROM {$this->getSchema("etapasordemproducao")} WHERE 1=1 ";

        if (!empty($dados->codetapaordemproducao)) {
            $filtro .= " AND codetapaordemproducao = {$dados->codetapaordemproducao} ";
        }

        if (!empty($dados->descricao)) {
            $filtro .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        parent::select($filtro);

        return parent::getObjetoDados();
    }
}
