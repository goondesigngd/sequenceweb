<?php

class LinksAnalizing extends ADAO {

	public function listarDadosAMF(LinksAnalizingVO $dados = null) {

		$obQuery = new QueryManager();

		$filtro = " SELECT 
					*
					FROM {$obQuery->getSchema("linksanalizing")}  p
					WHERE p.reciclar = false 
					ORDER BY codlinkanalizing DESC ";

		$obQuery -> selectDados($filtro);

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(LinksAnalizingVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codlinkanalizing) AS codlinkanalizing 
												FROM {$obQuery->getSchema("linksanalizing")} p
												WHERE p.codloja is null 
												AND p.reciclar = true ");

		$obQuery -> setTable($obQuery -> getSchema("linksanalizing"));
		$obQuery -> setFieldAndValue("titulo", null);
		$obQuery -> setFieldAndValue("linkto", null);
		$obQuery -> setReturningFields(array("codlinkanalizing"));

		return $obQuery -> getNewCodeByInsert($obQuery -> getPreparedInsertStatement());
	}

	public function alterarDadosAMF(LinksAnalizingVO $dados) {

		$obQuery = new QueryManager();

		$dados -> titulo = TrataCaracteres::caracteresParaBanco($dados -> titulo);
		$dados -> linkto = TrataCaracteres::caracteresParaBanco($dados -> linkto);
		$dados -> emailnotificacao = TrataCaracteres::caracteresParaBanco($dados -> emailnotificacao);

		$obQuery -> setTable($obQuery -> getSchema("linksanalizing"));
		$obQuery -> setFieldAndValue("codloja", $dados -> codloja, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codcliente", $dados -> codcliente, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("titulo", $dados -> titulo, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("linkto", $dados -> linkto, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("datacriacao", $dados -> datacriacao, QueryManager::$tipo_data);
		$obQuery -> setFieldAndValue("emailnotificacao", $dados -> emailnotificacao, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("enviaemail", $dados -> enviaemail, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("inativar", $dados -> inativar);
		$obQuery -> setFieldAndValue("reciclar", 'false');

		$obQuery -> setFieldAndValueWhereCondition("codlinkanalizing", $dados -> codlinkanalizing);

		$obQuery -> updateDados($obQuery -> getPreparedUpdateStatement());

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(linksanalizingVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados(" DELETE FROM {$obQuery->getSchema("linksanalizing")}
            					  WHERE codlinkanalizing = {$dados->codlinkanalizing}  ");

		return $obQuery -> getObjetoDados();

	}

}
