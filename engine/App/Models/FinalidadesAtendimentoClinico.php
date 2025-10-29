<?php

class FinalidadesAtendimentoClinico extends ADAO
{

    public function listarDadosAMF(FinalidadesAtendimentoClinicoVO $dados = null)
    {

        $this->sql = " SELECT codfinalidadeatendimentoclinico as id,
                        ( select titulo FROM {$this->getSchema('pesquisas')} WHERE codpesquisa = oai.codpesquisa) AS pesquisa,
                        *
                        FROM {$this->getSchema('finalidadesatendimentoclinico')} oai WHERE 1=1 ";

        if (!empty($dados->codfinalidadeatendimentoclinico)) {
            $this->sql .= " AND codfinalidadeatendimentoclinico = {$dados->codfinalidadeatendimentoclinico} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND oai.inativar = true ";
            } else {
                $this->sql .= " AND oai.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY descricao ASC";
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

    public function inserirDadosAMF(FinalidadesAtendimentoClinicoVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codfinalidadeatendimentoclinico) AS proximocodigo FROM {$obQuery->getSchema('finalidadesatendimentoclinico')} i WHERE i.descricao is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('finalidadesatendimentoclinico')}(codfinalidadeatendimentoclinico, descricao) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codfinalidadeatendimentoclinico),0)) AS proximocodigo FROM {$obQuery->getSchema('finalidadesatendimentoclinico')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(FinalidadesAtendimentoClinicoVO $dados)
    {
        $this->setTable($this->getSchema("finalidadesatendimentoclinico"));

        $this->setFieldAndValue("codpesquisa", $dados->codpesquisa, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codfinalidadeatendimentoclinico", $dados->codfinalidadeatendimentoclinico, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(FinalidadesAtendimentoClinicoVO $dados)
    {
        if (empty($dados->codfinalidadeatendimentoclinico)) {
            $dados->codfinalidadeatendimentoclinico = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codfinalidadeatendimentoclinico"));

        $this->alterarDadosAMF($dados);

        return $dados->codfinalidadeatendimentoclinico;

    }

    public function excluir(FinalidadesAtendimentoClinicoVO $dados)
    {
        $dados->mandatoryProp(array("codfinalidadeatendimentoclinico"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("finalidadesatendimentoclinico")} WHERE codfinalidadeatendimentoclinico = {$dados->codfinalidadeatendimentoclinico} ");
    }

    public function toggleInativar(FinalidadesAtendimentoClinicoVO $dados)
    {
        $dados->mandatoryProp(["codfinalidadeatendimentoclinico", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("finalidadesatendimentoclinico"));
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValueWhereCondition("codfinalidadeatendimentoclinico", $dados->codfinalidadeatendimentoclinico, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(FinalidadesAtendimentoClinicoVO $dados = null)
    {
        $this->sql = "SELECT count(codfinalidadeatendimentoclinico) FROM {$this->getSchema("finalidadesatendimentoclinico")} WHERE 1=1 ";

        if (!empty($dados->codfinalidadeatendimentoclinico)) {
            $this->sql .= " AND codfinalidadeatendimentoclinico = {$dados->codfinalidadeatendimentoclinico} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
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
}
