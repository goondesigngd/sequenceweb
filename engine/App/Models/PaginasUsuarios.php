<?php

class PaginasUsuarios extends ADAO {

	private $table_name = 'paginasusuarios';

	public function listarDadosAMF(PaginasUsuariosVO $dados) {

		$dados -> mandatoryProp(array("codusuario"));

		$this -> sql = " SELECT 		
                rt.*,
                (SELECT descricao FROM {$this->getSchema('paginas')} where codpagina = rt.codpagina) as pagina
		FROM {$this->getSchema($this->table_name)} rt
                WHERE rt.reciclar = false ";

		$this -> sql .= " AND rt.codusuario = {$dados->codusuario} ";

		if (!empty($dados -> codpagina)) {
			$this -> sql .= " AND rt.codpagina = {$dados->codpagina} ";
		}

		$this -> sql .= " ORDER BY codpagina ASC ";

		parent::select($this -> sql);

		return parent::getObjetoDados();
	}

	// checa a existência de um nome de cliente para a mesma loja
	public function checkExistentPagina(PaginasUsuariosVO $dados) {

		$dados -> mandatoryProp(array('codpagina', 'codusuario'));

		$this -> select("SELECT codpaginausuario
                    FROM {$this->getSchema($this->table_name)} ct 
                    WHERE ct.codpagina = {$dados->codpagina} 
                    AND  ct.codusuario = {$dados->codusuario} ");

		return ($this -> countResults > 0);
	}

	public function inserirDadosAMF(PaginasUsuariosVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery->strartTransaction(__METHOD__);

		if ($dados -> countSelects() > 0) {
			for ($i = 0; $i < $dados -> countSelects(); $i++) {

				$dados -> codpagina = $dados -> selects[$i];

				if ($this -> checkExistentPagina($dados)) {
					continue;
				}

				$dados -> mandatoryProp(array("codpagina", "codusuario"));

				$obQuery = new QueryManager();

				$obQuery -> setTable($this -> getSchema($this -> table_name));
				//$obQuery->setFieldAndValue("codpaginausuario", $dados->codpaginausuario, QueryManager::$tipo_number);
				$obQuery -> setFieldAndValue("codpagina", $dados -> codpagina, QueryManager::$tipo_number);
				$obQuery -> setFieldAndValue("codusuario", $dados -> codusuario, QueryManager::$tipo_number);
				//$obQuery -> setFieldAndValue("codproduto", $dados -> codproduto, QueryManager::$tipo_number);

				$obQuery -> setFieldAndValue("reciclar", 'false');

				$obQuery -> setReturningFields(array("codpaginausuario"), array("proximocodigo"));

				//throw new SequenceException($obQuery -> getPreparedInsertStatement());

				$obQuery -> getNewCodeByInsert($obQuery -> getPreparedInsertStatement());
			}
		}

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);
	}

	public function deletarDadosAMF(PaginasUsuariosVO $dados) {

		$obQuery = new QueryManager();
		$obQuery -> strartTransaction(__METHOD__);

		if ($dados -> countSelects() > 0) {
			for ($i = 0; $i < $dados -> countSelects(); $i++) {
				$paginasUsuariosVO = new PaginasUsuariosVO();
				$paginasUsuariosVO -> codpaginausuario = $dados -> selects[$i];
				$this -> deleteRow($paginasUsuariosVO);
			}
		} else {
			$this -> deleteRow($dados);
		}

		$obQuery = new QueryManager();
		$obQuery->commitTransaction(__METHOD__);
	}

	public function deleteRow(PaginasUsuariosVO $dados) {

		//throw new SequenceException($dados -> codpaginausuario);

		$dados -> mandatoryProp(array("codpaginausuario"));

		$obQuery = new QueryManager();
		$obQuery -> deleteDados(" DELETE FROM {$obQuery->getSchema('paginasusuarios')} 
								 WHERE codpaginausuario = {$dados->codpaginausuario} ");

	}

}
