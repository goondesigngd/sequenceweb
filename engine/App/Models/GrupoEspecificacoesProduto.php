<?php

class GrupoEspecificacoesProduto extends ADAO
{

    public function listarDadosAMF(GrupoEspecificacoesProdutoVO $dados = null)
    {
        $this->sql = " SELECT codgrupoespecificacaoproduto as id, * FROM {$this->getSchema('grupoespecificacoesproduto')}
				WHERE reciclar = false ";

        if (!empty($dados->codgrupoespecificacaoproduto)) {
            $this->sql .= " AND codgrupoespecificacaoproduto = {$dados->codgrupoespecificacaoproduto} ";
        }

        if (!empty($dados->relacao)) {
            $this->sql .= " AND relacao = '{$dados->relacao}' ";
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

    public function listToImports(GrupoEspecificacoesProdutoVO $dados = null)
    {
        $this->sql = " SELECT * FROM {$this->getSchema('grupoespecificacoesproduto')} WHERE 1=1 ";

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '{$dados->descricao}' ";
        }
        
        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(GrupoEspecificacoesProdutoVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codgrupoespecificacaoproduto) AS proximocodigo
												FROM {$obQuery->getSchema("grupoespecificacoesproduto")} a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("grupoespecificacoesproduto")} (
            									descricao)
    											VALUES (null) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codgrupoespecificacaoproduto),0)) AS proximocodigo
												FROM {$obQuery->getSchema("grupoespecificacoesproduto")}  ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(GrupoEspecificacoesProdutoVO $dados)
    {

        $this->setTable($this->getSchema("grupoespecificacoesproduto"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("iscolor", $dados->iscolor, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("isselect", $dados->isselect, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("relacao", $dados->relacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupoespecificacaoproduto", $dados->codgrupoespecificacaoproduto, QueryManager::$tipo_number);
        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function deletarDadosAMF(GrupoEspecificacoesProdutoVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("grupoespecificacoesproduto")}
            					  WHERE codgrupoespecificacaoproduto = {$dados->codgrupoespecificacaoproduto} ");

        return $obQuery->getObjetoDados();

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewGrupoEspecificacoesProduto(GrupoEspecificacoesProdutoVO $dados)
    {
        if (empty($dados->codgrupoespecificacaoproduto)) {
            $dados->codgrupoespecificacaoproduto = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        if (empty($dados->iscolor)) {
            $dados->iscolor = 'f';
        }

        if (empty($dados->isselect)) {
            $dados->isselect = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codgrupoespecificacaoproduto"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    public function excluir(GrupoEspecificacoesProdutoVO $dados)
    {
        $dados->mandatoryProp(array("codgrupoespecificacaoproduto"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("grupoespecificacoesproduto")}
									WHERE codgrupoespecificacaoproduto = {$dados->codgrupoespecificacaoproduto} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(GrupoEspecificacoesProdutoVO $dados)
    {
        $dados->mandatoryProp(["codgrupoespecificacaoproduto", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("grupoespecificacoesproduto"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupoespecificacaoproduto", $dados->codgrupoespecificacaoproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(GrupoEspecificacoesProdutoVO $dados = null)
    {

        $this->sql = "SELECT count(codgrupoespecificacaoproduto) FROM {$this->getSchema("grupoespecificacoesproduto")} WHERE reciclar = false ";

        if (!empty($dados->codgrupoespecificacaoproduto)) {
            $this->sql .= " AND codgrupoespecificacaoproduto = {$dados->codgrupoespecificacaoproduto} ";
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

    public function listarDadosToApi(GrupoEspecificacoesProdutoVO $dados = null)
    {
        $this->sql = " SELECT codgrupoespecificacaoproduto AS id, descricao FROM {$this->getSchema('grupoespecificacoesproduto')} WHERE reciclar = false AND inativar = false ";

        if (!empty($dados->codgrupoespecificacaoproduto)) {
            $this->sql .= " AND codgrupoespecificacaoproduto = {$dados->codgrupoespecificacaoproduto} ";
        }

        $this->sql .= " ORDER BY descricao ASC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(GrupoEspecificacoesProdutoVO $dados = null)
    {
        $this->sql = " SELECT count(codgrupoespecificacaoproduto) FROM {$this->getSchema('grupoespecificacoesproduto')} WHERE reciclar = false AND inativar = false ";

        if (!empty($dados->codgrupoespecificacaoproduto)) {
            $sql .= " AND codgrupoespecificacaoproduto = {$dados->codgrupoespecificacaoproduto} ";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function insertNewApi(GrupoEspecificacoesProdutoVO $dados)
    {
        if (empty($dados->codgrupoespecificacaoproduto)) {
            $dados->codgrupoespecificacaoproduto = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codgrupoespecificacaoproduto"));

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados;
    }

}
