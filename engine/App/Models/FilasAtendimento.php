<?php

class FilasAtendimento extends ADAO
{

    public function listarDadosAMF(FilasAtendimentoVO $dados = null)
    {

        $obQuery = new QueryManager();
        $filtro = "SELECT
        codfilaatendimento as id,
        *
        FROM {$this->getSchema("filasatendimento")} WHERE 1=1 ";

        if (!empty($dados->codfilaatendimento)) {
            $filtro .= " AND codfilaatendimento = {$dados->codfilaatendimento} ";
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

    public function inserirDadosAMF(FilasAtendimentoVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codfilaatendimento) AS proximocodigo
												FROM {$obQuery->getSchema('filasatendimento')} p
												WHERE p.descricao IS NULL ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('filasatendimento')}(
            									codfilaatendimento, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codfilaatendimento),0)) AS proximocodigo
												FROM {$obQuery->getSchema('filasatendimento')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(FilasAtendimentoVO $dados)
    {

        $dados->mandatoryProp(array('descricao'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("filasatendimento"));

        $obQuery->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);

        $obQuery->setFieldAndValueWhereCondition("codfilaatendimento", $dados->codfilaatendimento, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function insertNew(FilasAtendimentoVO $dados)
    {
        if (empty($dados->codfilaatendimento)) {
            $dados->codfilaatendimento = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(array("descricao"));

        $this->alterarDadosAMF($dados);

        return $dados->codestoque;

    }

    public function excluir(FilasAtendimentoVO $dados)
    {
        $dados->mandatoryProp(array("codfilaatendimento"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("filasatendimento")} WHERE codfilaatendimento = {$dados->codfilaatendimento} ");
    }

    public function countData(FilasAtendimentoVO $dados = null)
    {

        $filtro = "SELECT count(codfilaatendimento) FROM {$this->getSchema("filasatendimento")} WHERE 1=1 ";

        if (!empty($dados->codfilaatendimento)) {
            $filtro .= " AND codfilaatendimento = {$dados->codfilaatendimento} ";
        }

        if (!empty($dados->descricao)) {
            $filtro .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        parent::select($filtro);

        return parent::getObjetoDados();
    }
}
