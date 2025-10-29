<?php

class Cfops extends ADAO {

	public function listarDadosAMF(CfopsVO $dados = null) {
		$sql = " SELECT codcfop as id, * FROM {$this->getSchema('cfops')}
				WHERE reciclar = false ";

        if (!empty($dados->codcfop)) {
            $sql .= " AND codcfop = {$dados->codcfop} ";
        }

        if (!empty($dados->cfop)) {
            $sql .= " AND cfop = {$dados->cfop} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }


        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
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

	public function inserirDadosAMF(CfopsVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codcfop) AS proximocodigo 
												FROM {$obQuery->getSchema("cfops")} p
												WHERE p.descricao is null 
												AND p.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("cfops")}(
            									codcfop, descricao)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codcfop),0)) AS proximocodigo 
												FROM {$obQuery->getSchema("cfops")} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(CfopsVO $dados) {

		$obQuery = new QueryManager();

		//$dados -> descricao = TrataCaracteres::caracteresParaBanco($dados -> descricao);

		$obQuery -> updateDados(" 
									UPDATE {$obQuery->getSchema("cfops")} SET 
									cfop 		=  {$dados->cfop},
									tipo 		=  {$dados->tipo},
									descricao 	=  '{$dados->descricao}', 
									inativar 	=  '{$dados->inativar}',
									reciclar 	=  false
									WHERE codcfop = {$dados->codcfop}  
				");

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(CfopsVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$obQuery->getSchema("cfops")} 
									WHERE codcfop = {$dados->codcfop}
									AND cfop = {$dados->cfop}
									");

		return $obQuery -> getObjetoDados();

	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewCfop(CfopsVO $dados)
    {
        if (empty($dados->codcfop)) {
            $dados->codcfop = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "cfop", "codcfop"));

        $this->alterarDadosAMF($dados);

        return $dados->codcfop;

    }
    public function excluir(CfopsVO $dados)
    {
        $dados->mandatoryProp(array("codcfop"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("cfops")}
									WHERE codcfop = {$dados->codcfop} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(CfopsVO $dados) {
        $dados->mandatoryProp(["codcfop", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("cfops"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcfop", $dados->codcfop, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(CfopsVO $dados = null)
    {

        $sql = "SELECT count(codcfop) FROM {$this->getSchema("cfops")} WHERE reciclar = false ";

        if (!empty($dados->codcfop)) {
            $sql .= " AND codcfop = {$dados->codcfop} ";
        }

        if (!empty($dados->cfop)) {
            $sql .= " AND cfop ILIKE '%{$dados->cfop}%' ";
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

}
