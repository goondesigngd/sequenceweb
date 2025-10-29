<?php

class GrupoProdutos2 extends ADAO
{

    public function listarDadosAMF(GrupoProdutos2VO $dados = null)
    {
        $this->sql = " SELECT
                        (SELECT codloja FROM {$this->getSchema("grupoprodutos1")} WHERE gp2.codgruposuperior = codgrupo1 ) AS codlojagrupo1,
                        (SELECT descricao FROM {$this->getSchema("grupoprodutos1")} WHERE gp2.codgruposuperior = codgrupo1 ) AS desc1,
                        gp2.codgrupo2 as id,
						*
                        FROM {$this->getSchema("grupoprodutos2")} gp2
                            WHERE reciclar = false ";

        if (!empty($dados->codgrupo2)) {
            $this->sql .= " AND gp2.codgrupo2 = {$dados->codgrupo2} ";
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND gp2.codgruposuperior = {$dados->codgruposuperior} ";
        }
        if (!empty($dados->descricao)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||gp2.descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND gp2.inativar = true ";
            } else {
                $this->sql .= " AND gp2.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY gp2.descricao ASC";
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

    public function listToImport(GrupoProdutos2VO $dados)
    {
        $this->sql = " SELECT
                        (SELECT codloja FROM {$this->getSchema("grupoprodutos1")} WHERE gp2.codgruposuperior = codgrupo1 ) AS codlojagrupo1,
                        (SELECT descricao FROM {$this->getSchema("grupoprodutos1")} WHERE gp2.codgruposuperior = codgrupo1 ) AS desc1,
                        gp2.codgrupo2 as id,
						*
                        FROM {$this->getSchema("grupoprodutos2")} gp2
                            WHERE reciclar = false ";

        if (!empty($dados->codgrupo2)) {
            $this->sql .= " AND gp2.codgrupo2 = {$dados->codgrupo2} ";
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND gp2.codgruposuperior = {$dados->codgruposuperior} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(gp2.descricao))
            ILIKE {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}')) ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND gp2.inativar = true ";
            } else {
                $this->sql .= " AND gp2.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY gp2.descricao ASC";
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

    public function listarDadosApi(GrupoProdutos2VO $dados = null)
    {
        $this->sql = " SELECT
                        gp2.codgrupo2 as id,
                        gp2.descricao
                        FROM {$this->getSchema("grupoprodutos2")} gp2
                            WHERE reciclar = false ";

        if (!empty($dados->codgrupo2)) {
            $this->sql .= " AND gp2.codgrupo2 = {$dados->codgrupo2} ";
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND gp2.codgruposuperior = {$dados->codgruposuperior} ";
        }

        $this->sql .= " AND gp2.inativar = false ORDER BY gp2.descricao ASC";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function getGroupToApi(GrupoProdutos2VO $dados = null)
    {

        $obQuery = new QueryManager();

        $this->sql = " SELECT
				*
				FROM {$obQuery->getSchema("grupoprodutos2")} gp2
				WHERE gp2.reciclar = false
				AND gp2.inativar = false ";

        // somente carrega grupo2 se houve produtos relacionados a este grupo
        $this->sql .= " AND (SELECT count(p.codproduto) FROM {$obQuery->getSchema("produtos")}  p
							WHERE p.codgrupo2 = gp2.codgrupo2
							AND p.inativar = false
							AND p.reciclar = false LIMIT 1) > 0  ";

        if (!empty($dados->descricao)) {
            $this->sql .= " AND gp2.descricao ILIKE '%{$dados->descricao}%' ";
            $this->lock = false;
        }

        if (!empty($dados->codgrupo2)) {
            $this->sql .= " AND gp2.codgrupo2 = {$dados->codgrupo2} ";
            $this->lock = false;
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND (SELECT codloja FROM {$obQuery->getSchema("grupoprodutos1")} gp1 WHERE codgrupo1 = gp2.codgruposuperior) = {$dados->codloja} ";
            $this->lock = false;
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND gp2.codgruposuperior = {$dados->codgruposuperior} ";
            $this->lock = false;
        }

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        if ($this->lock) {
            $this->sql .= "";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(GrupoProdutos2VO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codgrupo2) AS proximocodigo
												FROM {$obQuery->getSchema("grupoprodutos2")} p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("grupoprodutos2")}(
            									codgrupo2, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codgrupo2),0)) AS proximocodigo
												FROM {$obQuery->getSchema("grupoprodutos2")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(GrupoProdutos2VO $dados)
    {


        $this->setTable($this->getSchema("grupoprodutos2"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codgruposuperior", $dados->codgruposuperior, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("stylemenu", $dados->stylemenu, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("color", $dados->color, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ordenacao", $dados->ordenacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ocultarapi", $dados->ocultarapi, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupo2", $dados->codgrupo2, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();

    }

    public function deletarDadosAMF(GrupoProdutos2VO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados("
									DELETE FROM {$obQuery->getSchema("grupoprodutos2")}
									WHERE codgrupo2 = {$dados->codgrupo2}
									");

        return $obQuery->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewGrupos(GrupoProdutos2VO $dados)
    {
        if (empty($dados->codgrupo2)) {
            $dados->codgrupo2 = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codgrupo2"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    public function excluir(GrupoProdutos2VO $dados)
    {
        $dados->mandatoryProp(array("codgrupo2"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("grupoprodutos2")}
									WHERE codgrupo2 = {$dados->codgrupo2} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(GrupoProdutos2VO $dados)
    {
        $dados->mandatoryProp(["codgrupo2", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("grupoprodutos2"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupo2", $dados->codgrupo2, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(GrupoProdutos2VO $dados = null)
    {

        $this->sql = "SELECT count(codgrupo2) FROM {$this->getSchema("grupoprodutos2")} WHERE reciclar = false ";

        if (!empty($dados->codgrupo2)) {
            $this->sql .= " AND codgrupo2 = {$dados->codgrupo2} ";
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND codgruposuperior = {$dados->codgruposuperior} ";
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
