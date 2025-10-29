<?php

class GrupoProdutos4 extends ADAO
{

    public function listarDadosAMF(GrupoProdutos4VO $dados = null)
    {
        $this->sql = " SELECT
						(SELECT descricao FROM {$this->getSchema("grupoprodutos3")} WHERE gp4.codgruposuperior = codgrupo3 ) AS desc3,
						gp4.codgrupo4 as id,
						* FROM {$this->getSchema("grupoprodutos4")} gp4
						WHERE gp4.reciclar = false  ";

        if (!empty($dados->codgrupo4)) {
            $this->sql .= " AND gp4.codgrupo4 = {$dados->codgrupo4} ";
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND gp4.codgruposuperior = {$dados->codgruposuperior} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||gp4.descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND gp4.inativar = true ";
            } else {
                $this->sql .= " AND gp4.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY gp4.descricao ASC";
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

    public function listToImport(GrupoProdutos4VO $dados = null)
    {
        $this->sql = " SELECT
						(SELECT descricao FROM {$this->getSchema("grupoprodutos3")} WHERE gp4.codgruposuperior = codgrupo3 ) AS desc3,
						gp4.codgrupo4 as id,
						* FROM {$this->getSchema("grupoprodutos4")} gp4
						WHERE gp4.reciclar = false  ";

        if (!empty($dados->codgrupo4)) {
            $this->sql .= " AND gp4.codgrupo4 = {$dados->codgrupo4} ";
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND gp4.codgruposuperior = {$dados->codgruposuperior} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(gp4.descricao))
            ILIKE {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}')) ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND gp4.inativar = true ";
            } else {
                $this->sql .= " AND gp4.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY gp4.descricao ASC";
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


    public function listarDadosApi(GrupoProdutos4VO $dados = null)
    {
        $this->sql = " SELECT
						gp4.codgrupo4 as id,
                        gp4.descricao
                        FROM {$this->getSchema("grupoprodutos4")} gp4
						WHERE gp4.reciclar = false ";

        if (!empty($dados->codgrupo4)) {
            $this->sql .= " AND gp4.codgrupo4 = {$dados->codgrupo4} ";
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND gp4.codgruposuperior = {$dados->codgruposuperior} ";
        }

        $this->sql .= " AND gp4.inativar = false ORDER BY gp4.descricao ASC";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function getGroupToApi(GrupoProdutos4VO $dados = null)
    {

        $obQuery = new QueryManager();

        $this->sql = "SELECT
		(SELECT descricao FROM {$obQuery->getSchema("grupoprodutos3")} WHERE gp4.codgruposuperior = codgrupo3 ) AS desc3,
		* FROM {$obQuery->getSchema("grupoprodutos4")} gp4
		WHERE reciclar = false AND inativar = false";

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
            $this->lock = false;
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND codgruposuperior = {$dados->codgruposuperior} ";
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

    public function inserirDadosAMF(GrupoProdutos4VO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codgrupo4) AS proximocodigo
												FROM {$obQuery->getSchema("grupoprodutos4")} p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("grupoprodutos4")}(
            									codgrupo4, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codgrupo4),0)) AS proximocodigo
												FROM {$obQuery->getSchema("grupoprodutos4")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(GrupoProdutos4VO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $obQuery->updateDados("
									UPDATE {$obQuery->getSchema("grupoprodutos4")} SET
									codgruposuperior =  {$dados->codgruposuperior},
									descricao 	=  '{$dados->descricao}',
									inativar 	=  '{$dados->inativar}',
									stylemenu 	=  '{$dados->stylemenu}',
									color 		=  '{$dados->color}',
									reciclar 	=  false
									WHERE codgrupo4 = {$dados->codgrupo4}
				");

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(GrupoProdutos4VO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados("
									DELETE FROM {$obQuery->getSchema("grupoprodutos4")}
									WHERE codgrupo4 = {$dados->codgrupo4}
									");

        return $obQuery->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewGrupos(GrupoProdutos4VO $dados)
    {
        if (empty($dados->codgrupo4)) {
            $dados->codgrupo4 = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codgrupo4"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    public function excluir(GrupoProdutos4VO $dados)
    {
        $dados->mandatoryProp(array("codgrupo4"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("grupoprodutos4")}
									WHERE codgrupo4 = {$dados->codgrupo4} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(GrupoProdutos4VO $dados)
    {
        $dados->mandatoryProp(["codgrupo4", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("grupoprodutos4"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupo4", $dados->codgrupo4, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(GrupoProdutos4VO $dados = null)
    {

        $this->sql = "SELECT count(codgrupo4) FROM {$this->getSchema("grupoprodutos4")} WHERE reciclar = false ";

        if (!empty($dados->codgrupo4)) {
            $this->sql .= " AND codgrupo4 = {$dados->codgrupo4} ";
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
