<?php

class Pes extends ADAO
{

    public function listarDadosAMF(PesVO $dados = null)
    {

        $this->sql = " SELECT
					p.codpes as id, 
                    p.*
					FROM {$this->getSchema("pes")}  p
                    WHERE p.reciclar = false ";

        if (!empty($dados->codpes)) {
            $this->sql .= " AND codpes = {$dados->codpes} ";
        }

        if (!empty($dados->finalidade)) {
            $this->sql .= " AND finalidade ILIKE '%{$dados->finalidade}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND p.inativar = true ";
            } else {
                $this->sql .= " AND p.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY finalidade ASC";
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

    public function getPesByCod(PesVO $dados)
    {

        $this->sql = " SELECT  p.* FROM {$this->getSchema("pes")}  p
						WHERE p.reciclar = false ";

        if (!empty($dados->codpes)) {
            $this->sql .= " AND p.codpes = {$dados->codpes} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND p.codpes = 0 ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(PesVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codpes) AS codpes
												FROM {$obQuery->getSchema("pes")} p
												WHERE p.codloja is null
												AND p.reciclar = true ");

        $obQuery->setTable($obQuery->getSchema("pes"));
        $obQuery->setFieldAndValue("finalidade", null);
        $obQuery->setFieldAndValue("observacao", null);
        $obQuery->setReturningFields(array("codpes"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(PesVO $dados )
    {

        $obQuery = new QueryManager();

        $dados->finalidade = TrataCaracteres::caracteresParaBanco($dados->finalidade);
        $dados->observacao = TrataCaracteres::caracteresParaBanco($dados->observacao);
        $dados->textopadrao = TrataCaracteres::caracteresParaBanco($dados->textopadrao);

        $obQuery->setTable($obQuery->getSchema("pes"));
        $obQuery->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codcfop", $dados->codcfop, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("tipo", $dados->tipo, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("finalidade", $dados->finalidade, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("observacao", $dados->observacao, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("textopadrao", $dados->textopadrao, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("calcicms", $dados->calcicms, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("percreducicms", $dados->percreducicms, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("calcipi", $dados->calcipi, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("percreducipi", $dados->percreducipi, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("calcissqn", $dados->calcissqn, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("aliqissqn", $dados->aliqissqn, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("atualizaestq", $dados->atualizaestq, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("geratitulos", $dados->geratitulos, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("origembaseipi", $dados->origembaseipi, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("inativar", $dados->inativar);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codpes", $dados->codpes);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(PesVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("pes")}
            					  WHERE codpes = {$dados->codpes}  ");

        return $obQuery->getObjetoDados();

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewPes(PesVO $dados)
    {
        if (empty($dados->codpes)) {
            $dados->codpes = $this->inserirDadosAMF()->codpes;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("finalidade", "codpes"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    public function excluir(PesVO $dados)
    {
        $dados->mandatoryProp(array("codpes"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("pes")}
									WHERE codpes = {$dados->codpes} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(PesVO $dados) {
        $dados->mandatoryProp(["codpes", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("pes"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpes", $dados->codpes, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(PesVO $dados = null)
    {

        $this->sql = "SELECT count(codpes) FROM {$this->getSchema("pes")} WHERE reciclar = false ";

        if (!empty($dados->codpes)) {
            $this->sql .= " AND codpes = {$dados->codpes} ";
        }

        if (!empty($dados->finalidade)) {
            $this->sql .= " AND finalidade ILIKE '%{$dados->finalidade}%' ";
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
