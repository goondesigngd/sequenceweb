<?php

class ModulosPublicacoes extends ADAO {

	public function listarDadosAMF(ModulosPublicacoesVO $dados = null) {

		$sql = " SELECT 
				 mp.codmodulopublicacao,
				 mp.codmodulo,
				 p.*,
				 (select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where p.codpublicacao = codpublicacao ) AS qtdfoto, 
				 (select count(codfile) from {$this->getSchema("files")} where p.codpublicacao = codpublicacao ) AS qtdfile,
				 pg.descricao
				 FROM  {$this -> getSchema('modulospublicacoes')} mp  
				 INNER JOIN  {$this->getSchema("publicacoes")} p ON p.codpublicacao = mp.codmodulo
				 INNER JOIN {$this->getSchema("paginas")} pg ON pg.codpagina = p.codpagina   
				 WHERE mp.reciclar = false 
				 AND p.reciclar = false 
				 AND p.finalidade = 2 ";

		//if (!empty($dados -> codpublicacao)) {
		$sql .= " AND mp.codpublicacao = {$dados->codpublicacao} ";
		//}

		$sql .= " ORDER BY mp.codmodulopublicacao DESC ";

		parent::select($sql);

		return parent::getObjetoDados();
	}

	/**
	 * Lista modulos de publicacoes
	 */
	public function getModulesToApi(ModulosPublicacoesVO $dados) {

		$this -> sql = " select mp.* 
						 FROM  {$this -> getSchema('modulospublicacoes')} mp  
						 WHERE mp.reciclar = false ";

		$this -> sql .= " AND mp.codpublicacao = {$dados->codpublicacao} ";

		if (getCounter($dados -> ordem) > 0) {
			$this -> sql .= $this -> queryManager -> getPreparedOrder($dados -> ordem);
		}

		if (!empty($dados -> offset)) {
			$this -> sql .= " OFFSET {$dados -> offset} ";
		}

		if (!empty($dados -> limite)) {
			$this -> sql .= " LIMIT {$dados -> limite} ";
		}

		parent::select($this -> sql);

		return parent::getObjetoDados();

	}

	public function inserirDadosAMF(ModulosPublicacoesVO $dados) {

		$dados -> mandatoryProp(array("codpublicacao"));

		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codmodulopublicacao) AS codmodulopublicacao 
												FROM {$obQuery->getSchema("modulospublicacoes")} p
												WHERE p.reciclar = true ");

		$obQuery -> setTable($obQuery -> getSchema("modulospublicacoes"));
		$obQuery -> setFieldAndValue("codpublicacao", $dados -> codpublicacao, QueryManager::$tipo_number);
		//        $obQuery -> setFieldAndValue("observacao", null);
		$obQuery -> setReturningFields(array("codmodulopublicacao"));

		return $obQuery -> getNewCodeByInsert($obQuery -> getPreparedInsertStatement());
	}

	public function alterarDadosAMF(ModulosPublicacoesVO $dados) {

		$dados -> mandatoryProp(array("codpublicacao", "codmodulo"));

		$obQuery = new QueryManager();

		$this -> setTable($obQuery -> getSchema("modulospublicacoes"));
		$this -> setFieldAndValue("codpublicacao", $dados -> codpublicacao, QueryManager::$tipo_number);
		$this -> setFieldAndValue("codmodulo", $dados -> codmodulo, QueryManager::$tipo_number);
		//$this -> setFieldAndValue("inativar", $dados -> inativar);
		$this -> setFieldAndValue("reciclar", 'false');

		$this -> setFieldAndValueWhereCondition("codmodulopublicacao", $dados -> codmodulopublicacao, QueryManager::$tipo_number);

		$this -> update($this -> getPreparedUpdateStatement());

		return $this -> getObjetoDados();
	}

	public function deletarDadosAMF(ModulosPublicacoesVO $dados) {

		$this -> delete(" DELETE FROM  {$this -> getSchema('modulospublicacoes')} 
								WHERE codmodulopublicacao = {$dados->codmodulopublicacao} AND  
								codpublicacao = {$dados->codpublicacao} ");

		return $this -> getObjetoDados();

	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ModulosPublicacoesVO $dados)
    {
        if (empty($dados->codmodulopublicacao)) {
            $dados->codmodulopublicacao = $this->inserirDadosAMF($dados)->codmodulopublicacao;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codmodulopublicacao", "codpublicacao"));

        $this->alterarDadosAMF($dados);

        return $dados->codmodulopublicacao;

    }
    public function excluir(ModulosPublicacoesVO $dados)
    {
        $dados->mandatoryProp(array("codmodulopublicacao"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("modulospublicacoes")}
									WHERE codmodulopublicacao = {$dados->codmodulopublicacao} ");
        //return $obQuery->getObjetoDados();
    }

}
