<?php

class LotesProducao extends ADAO
{

    public function listarDadosAMF(LotesProducaoVO $dados = null)
    {

        $obQuery = new QueryManager();
        $filtro = "SELECT * FROM {$this->getSchema("lotesproducao")} WHERE 1=1 ";

        if (!empty($dados->codloteproducao)) {
            $filtro .= " AND codloteproducao = {$dados->codloteproducao} ";
        }

        if (!empty($dados->codordemproducao)) {
            $filtro .= " AND codordemproducao = {$dados->codordemproducao} ";
        }

        if (isset($dados->ordem) && count($dados->ordem) > 0) {
            $filtro .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $filtro .= " ORDER BY numerolote ASC";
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

    public function inserirDadosAMF(LotesProducaoVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codloteproducao) AS proximocodigo
												FROM {$obQuery->getSchema('lotesproducao')} p
												WHERE p.numerolote IS NULL ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('lotesproducao')}(
            									codloteproducao, numerolote)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codloteproducao),0)) AS proximocodigo
												FROM {$obQuery->getSchema('lotesproducao')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(LotesProducaoVO $dados)
    {

        $dados->mandatoryProp(array('numerolote'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("lotesproducao"));

        $obQuery->setFieldAndValue("codordemproducao", $dados->codordemproducao, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("numerolote", $dados->numerolote, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("datacriacao", $dados->datacriacao, QueryManager::$tipo_data, $this->emptyRec);
        $obQuery->setFieldAndValue("horacriacao", $dados->horacriacao, QueryManager::$tipo_time, $this->emptyRec);
        $obQuery->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);

        $obQuery->setFieldAndValueWhereCondition("codloteproducao", $dados->codloteproducao, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function insertNew(LotesProducaoVO $dados)
    {
        if (empty($dados->codloteproducao)) {
            $dados->codloteproducao = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(array("numerolote"));

        $this->alterarDadosAMF($dados);

        return $dados->codestoque;

    }

    public function excluir(LotesProducaoVO $dados) {
        $dados->mandatoryProp(array("codloteproducao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("lotesproducao")} WHERE codloteproducao = {$dados->codloteproducao} ");
    }

    public function countData(LotesProducaoVO $dados = null)
    {

        $filtro = "SELECT count(codloteproducao) FROM {$this->getSchema("lotesproducao")} WHERE 1=1 ";

        if (!empty($dados->codloteproducao)) {
            $filtro .= " AND codloteproducao = {$dados->codloteproducao} ";
        }

        if (!empty($dados->codordemproducao)) {
            $filtro .= " AND codordemproducao = {$dados->codordemproducao} ";
        }

        parent::select($filtro);

        return parent::getObjetoDados();
    }
}
