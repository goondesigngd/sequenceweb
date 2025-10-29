<?php

class GrupoProdutos1 extends ADAO
{

    public function listarDadosAMF(GrupoProdutos1VO $dados = null)
    {
        $sql = " SELECT
                       codgrupo1 as id,
                       (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = gp1.codloja ) as loja,
                       * FROM {$this->getSchema('grupoprodutos1')} gp1
				       WHERE reciclar = false ";

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND gp1.codgrupo1 = {$dados->codgrupo1} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND gp1.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||gp1.descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND gp1.inativar = true ";
            } else {
                $sql .= " AND gp1.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY descricao ASC";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function listToImport(GrupoProdutos1VO $dados)
    {
        $sql = " SELECT
                       codgrupo1 as id,
                       (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = gp1.codloja ) as loja,
                       * FROM {$this->getSchema('grupoprodutos1')} gp1
				       WHERE reciclar = false ";

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND gp1.codgrupo1 = {$dados->codgrupo1} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND gp1.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(gp1.descricao))
            ILIKE {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}')) ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND gp1.inativar = true ";
            } else {
                $sql .= " AND gp1.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY descricao ASC";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getGroupToApi(GrupoProdutos1VO $dados = null)
    {

        $obQuery = new QueryManager();

        $sql = " SELECT
						*,
						(select count(p.codproduto) FROM {$obQuery->getSchema("produtos")}  p
							WHERE p.codgrupo1 = gp1.codgrupo1
							AND p.visivelsite = true
							AND p.inativar = false
							AND p.reciclar = false ) as contprod

						FROM {$obQuery->getSchema("grupoprodutos1")} gp1
									 WHERE gp1.reciclar = false AND gp1.inativar = false ";

        $sql .= " AND (select count(gp2.codgruposuperior) FROM {$obQuery->getSchema("grupoprodutos2")} gp2
						  WHERE gp2.codgruposuperior = gp1.codgrupo1
						  AND gp2.inativar = false
						  AND gp2.reciclar = false limit 1) > 0 ";

        // somente carrega grupo1 se houve produtos relacionados a este grupo
        $sql .= " AND (select count(p.codproduto) FROM {$obQuery->getSchema("produtos")}  p
							WHERE p.codgrupo1 = gp1.codgrupo1
							AND p.inativar = false
							AND p.reciclar = false
							LIMIT 1) > 0  ";

        if (!empty($dados->codloja)) {
            // grupo não podem trazer grupo nulos ao determinar uma loja
            $sql .= " AND (gp1.codloja = {$dados->codloja} OR gp1.codloja IS NULL)";
            //$sql .= " AND gp1.codloja = {$dados->codloja} ";
            $this->lock = false;
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND gp1.descricao ILIKE '%{$dados->descricao}%' ";
            $this->lock = false;
        }

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND gp1.codgrupo1 = {$dados->codgrupo1} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND gp1.codgrupo1 = 0 ";
        }

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY gp1.ordenacao ASC, gp1.descricao ASC ";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(GrupoProdutos1VO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codgrupo1) AS proximocodigo
												FROM {$obQuery->getSchema("grupoprodutos1")}  p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("grupoprodutos1")}(
            									codgrupo1, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codgrupo1),0)) AS proximocodigo
												FROM {$obQuery->getSchema("grupoprodutos1")}  ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(GrupoProdutos1VO $dados)
    {
        
        if (empty($dados->ordenacao) && !empty($dados->descricao)) {
            $dados->ordenacao = strtoupper(substr($dados->descricao, 0, 1));
        }

        $this->setTable($this->getSchema("grupoprodutos1"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("stylemenu", $dados->stylemenu, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("color", $dados->color, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ordenacao", $dados->ordenacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ocultarapi", $dados->ocultarapi, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupo1", $dados->codgrupo1, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();

    }

    public function deletarDadosAMF(GrupoProdutos1VO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados("DELETE FROM {$obQuery->getSchema("grupoprodutos1")}
								 WHERE codgrupo1 = {$dados->codgrupo1} ");

        return $obQuery->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewGrupos(GrupoProdutos1VO $dados)
    {
        if (empty($dados->codgrupo1)) {
            $dados->codgrupo1 = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codgrupo1"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    public function excluir(GrupoProdutos1VO $dados)
    {
        $dados->mandatoryProp(array("codgrupo1"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("grupoprodutos1")}
									WHERE codgrupo1 = {$dados->codgrupo1} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(GrupoProdutos1VO $dados)
    {
        $dados->mandatoryProp(["codgrupo1", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("grupoprodutos1"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupo1", $dados->codgrupo1, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(GrupoProdutos1VO $dados = null)
    {

        $sql = "SELECT count(codgrupo1) FROM {$this->getSchema("grupoprodutos1")} WHERE reciclar = false ";

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND codgrupo1 = {$dados->codgrupo1} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listarDadosToApi(GrupoProdutos1VO $dados = null)
    {
        $sql = " SELECT codgrupo1 as id, descricao FROM {$this->getSchema('grupoprodutos1')} gp1 WHERE reciclar = false AND inativar = false ";

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND codgrupo1 = {$dados->codgrupo1} ";
        }

        $sql .= " ORDER BY descricao ASC";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function countDataToApi(GrupoProdutos1VO $dados = null)
    {
        $sql = " SELECT count(codgrupo1) FROM {$this->getSchema('grupoprodutos1')} WHERE reciclar = false AND inativar = false ";

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND codgrupo1 = {$dados->codgrupo1} ";
        }

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function insertNewApi(GrupoProdutos1VO $dados)
    {
        if (empty($dados->codgrupo1)) {
            $dados->codgrupo1 = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codgrupo1"));

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados;
    }

}
