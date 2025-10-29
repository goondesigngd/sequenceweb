<?php
class GrupoProdutos3 extends ADAO {

	public function listarDadosAMF(GrupoProdutos3VO $dados = null) {
		$this->sql = " SELECT 
						(
							SELECT max(gp1.descricao) as descricao  FROM {$this->getSchema("grupoprodutos1")} gp1 
							WHERE gp1.codgrupo1 = (SELECT max(gp2.codgruposuperior) FROM {$this->getSchema("grupoprodutos2")} gp2 
													WHERE gp3.codgruposuperior = gp2.codgrupo2 )

						) AS desc1,

						(SELECT descricao FROM {$this->getSchema("grupoprodutos2")} gp2 WHERE gp3.codgruposuperior = gp2.codgrupo2 ) AS desc2,
						gp3.codgrupo3 as id, 
						* FROM {$this->getSchema("grupoprodutos3")} gp3 
						WHERE reciclar = false ";

        if (!empty($dados->codgrupo3)) {
            $this->sql .= " AND gp3.codgrupo3 = {$dados->codgrupo3} ";
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND gp3.codgruposuperior = {$dados->codgruposuperior} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql.= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||gp3.descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND gp3.inativar = true ";
            } else {
                $this->sql .= " AND gp3.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY gp3.descricao ASC";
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

    public function listToImport(GrupoProdutos3VO $dados ) {
		$this->sql = " SELECT 
						(
							SELECT max(gp1.descricao) as descricao  FROM {$this->getSchema("grupoprodutos1")} gp1 
							WHERE gp1.codgrupo1 = (SELECT max(gp2.codgruposuperior) FROM {$this->getSchema("grupoprodutos2")} gp2 
													WHERE gp3.codgruposuperior = gp2.codgrupo2 )

						) AS desc1,

						(SELECT descricao FROM {$this->getSchema("grupoprodutos2")} gp2 WHERE gp3.codgruposuperior = gp2.codgrupo2 ) AS desc2,
						gp3.codgrupo3 as id, 
						* FROM {$this->getSchema("grupoprodutos3")} gp3 
						WHERE reciclar = false ";

        if (!empty($dados->codgrupo3)) {
            $this->sql .= " AND gp3.codgrupo3 = {$dados->codgrupo3} ";
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND gp3.codgruposuperior = {$dados->codgruposuperior} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql.= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(gp3.descricao))
            ILIKE {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}')) ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND gp3.inativar = true ";
            } else {
                $this->sql .= " AND gp3.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY gp3.descricao ASC";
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

	public function listarDadosApi(GrupoProdutos3VO $dados = null) {
		$this->sql = " SELECT 
						gp3.codgrupo3 as id, 
                        gp3.descricao 
						FROM {$this->getSchema("grupoprodutos3")} gp3 
						WHERE reciclar = false ";

        if (!empty($dados->codgrupo3)) {
            $this->sql .= " AND gp3.codgrupo3 = {$dados->codgrupo3} ";
        }

        if (!empty($dados->codgruposuperior)) {
            $this->sql .= " AND gp3.codgruposuperior = {$dados->codgruposuperior} ";
        }

		$this->sql .= " AND gp3.inativar = false ORDER BY gp3.descricao ASC";

        parent::select($this->sql);

        return parent::getObjetoDados();
	}

	public function getGroupToApi(GrupoProdutos3VO $dados = null) {

		$obQuery = new QueryManager();

		$this -> sql = " SELECT 					
					*
					FROM {$obQuery->getSchema("grupoprodutos3")} gp3
					 WHERE gp3.reciclar = false 
					 AND gp3.inativar = false";

		// somente carrega grupo1 se houve produtos relacionados a este grupo
		$this -> sql .= " AND (SELECT count(p.codproduto) FROM {$obQuery->getSchema("produtos")}  p 
							WHERE p.codgrupo3 = gp3.codgrupo3  
							AND p.inativar = false 
							AND p.reciclar = false LIMIT 1) > 0  ";

		if (!empty($dados -> descricao)) {
			$this -> sql .= " AND gp3.descricao ILIKE '%{$dados->descricao}%' ";
			$this -> lock = false;
		}

		if (!empty($dados -> codgruposuperior)) {
			$this -> sql .= " AND gp3.codgruposuperior = {$dados->codgruposuperior} ";
			$this -> lock = false;
		}

		if (getCounter($dados -> ordem) > 0) {
			$this -> sql .= $this -> queryManager -> getPreparedOrder($dados -> ordem);
		}

		if (!empty($dados -> limite)) {
			$this -> sql .= " LIMIT {$dados -> limite} ";
		}

		if ($this -> lock) {
			$this -> sql .= "";
		}

		parent::select($this -> sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(GrupoProdutos3VO $dados = null) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codgrupo3) AS proximocodigo 
												FROM {$obQuery->getSchema("grupoprodutos3")} p
												WHERE p.descricao is null 
												AND p.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("grupoprodutos3")}(
            									codgrupo3, descricao)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codgrupo3),0)) AS proximocodigo 
												FROM {$obQuery->getSchema("grupoprodutos3")} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(GrupoProdutos3VO $dados) {

		$obQuery = new QueryManager();

		$dados -> descricao = TrataCaracteres::caracteresParaBanco($dados -> descricao);

		$obQuery -> updateDados(" 
									UPDATE {$obQuery->getSchema("grupoprodutos3")} SET 
									descricao 	=  '{$dados->descricao}',
									codgruposuperior =  {$dados->codgruposuperior}, 
									inativar 	=  '{$dados->inativar}',
									stylemenu 	=  '{$dados->stylemenu}',
									color 		=  '{$dados->color}',									
									reciclar 	=  false
									WHERE codgrupo3 = {$dados->codgrupo3}  
				");

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(GrupoProdutos3VO $dados) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$obQuery->getSchema("grupoprodutos3")}  
									WHERE codgrupo3 = {$dados->codgrupo3}
									");

		return $obQuery -> getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewGrupos(GrupoProdutos3VO $dados)
    {
        if (empty($dados->codgrupo3)) {
            $dados->codgrupo3 = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codgrupo3"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    public function excluir(GrupoProdutos3VO $dados)
    {
        $dados->mandatoryProp(array("codgrupo3"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("grupoprodutos3")}
									WHERE codgrupo3 = {$dados->codgrupo3} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(GrupoProdutos3VO $dados) {
        $dados->mandatoryProp(["codgrupo3", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("grupoprodutos3"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupo3", $dados->codgrupo3, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(GrupoProdutos3VO $dados = null)
    {

        $this->sql = "SELECT count(codgrupo3) FROM {$this->getSchema("grupoprodutos3")} WHERE reciclar = false ";

        if (!empty($dados->codgrupo3)) {
            $this->sql .= " AND codgrupo3 = {$dados->codgrupo3} ";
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
