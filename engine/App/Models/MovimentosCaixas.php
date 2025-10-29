<?php

class MovimentosCaixas {

	public function listarDadosAMF(MovimentosCaixasVO $dados = null) {

		$obQuery = new QueryManager();
		$lock = true;
		$sqlFiltro = " SELECT 
			*,
			(
			CASE 
			  WHEN tipomovimento = 2 THEN
			    (valormovimento*(-1))
			  ELSE
			     valormovimento
			END
			)  valorcalculado,
			(
			CASE 
			  WHEN tipomovimento = 2 THEN
			    (valormovimento*(-1))
			  ELSE
			     valormovimento
			END
			)  valorcalculadoliq
			 
		 FROM {$obQuery->getSchema("movimentoscaixas")}
		 WHERE reciclar = false ";

		if (!empty($dados -> codusuario)) {
			$sqlFiltro .= " AND codusuario = {$dados->codusuario} ";
			$lock = false;
		}

		if (!empty($dados -> tipomovimento)) {
			$sqlFiltro .= " AND tipomovimento = {$dados->tipomovimento} ";
			$lock = false;
		}

		if (!empty($dados -> codcaixa)) {
			$sqlFiltro .= " AND codcaixa = {$dados->codcaixa} ";
			$lock = false;
		}

		if ($lock) {
			$sqlFiltro .= " AND codmovimentocaixa = 0";
		}

		$sqlFiltro .= " ORDER BY datamovimento,codmovimentocaixa ASC ";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(MovimentosCaixasVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido(" SELECT MIN(codmovimentocaixa) AS proximocodigo 
												FROM {$obQuery->getSchema("movimentoscaixas")} p
												WHERE p.codusuario = {$dados->codusuario} 
												AND p.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("movimentoscaixas")}(
            									codmovimentocaixa, codusuario)
    											VALUES (null,{$dados->codusuario}) ");

		$obQuery -> setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codmovimentocaixa),0)) AS proximocodigo 
												FROM {$obQuery->getSchema("movimentoscaixas")} 
												WHERE codusuario = {$dados->codusuario} 
												AND reciclar = true");
		return $obQuery -> getCodigoRegistro();
	}

	public function insertByPdv(MovimentosCaixasVO $dados = NULL) {

		$obQuery = new QueryManager();

		$dados -> historico = TrataCaracteres::caracteresParaBanco($dados -> historico);

		$dados -> codcaixa = TrataCaracteres::controleValorZerado($dados -> codcaixa);
		$dados -> codpedidovenda = TrataCaracteres::controleValorZerado($dados -> codpedidovenda);
		$dados -> codfinanceira = TrataCaracteres::controleValorZerado($dados -> codfinanceira);
		$dados -> codcondicaofinanceira = TrataCaracteres::controleValorZerado($dados -> codcondicaofinanceira);
		$dados -> codusuario = TrataCaracteres::controleValorZerado($dados -> codusuario);
		$dados -> codloja = TrataCaracteres::controleValorZerado($dados -> codloja);
		//	$dados -> codfornecedor = TrataCaracteres::controleValorZerado($dados -> codfornecedor);

		$obQuery -> setTable($obQuery -> getSchema("movimentoscaixas"));
		$obQuery -> setFieldAndValue("codpedidovenda", $dados -> codpedidovenda, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codloja", $dados -> codloja, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codcaixa", $dados -> codcaixa, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codusuario", $dados -> codusuario, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codfinanceira", $dados -> codfinanceira, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codcondicaofinanceira", $dados -> codcondicaofinanceira, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("datamovimento", $dados -> datamovimento, QueryManager::$tipo_data);
		$obQuery -> setFieldAndValue("horamovimento", $dados -> horamovimento, QueryManager::$tipo_data);
		$obQuery -> setFieldAndValue("tipomovimento", $dados -> tipomovimento, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("valormovimento", $dados -> valormovimento, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("valorliquido", $dados -> valorliquido, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("percretencao", $dados -> percretencao, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("historico", $dados -> historico, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("reciclar", 'false');

		$obQuery -> insertDados($obQuery -> getPreparedInsertStatement());

		return $obQuery -> getObjetoDados();
	}

	public function alterarDadosAMF(MovimentosCaixasVO $dados) {

		$obQuery = new QueryManager();

		$dados -> historico = TrataCaracteres::caracteresParaBanco($dados -> historico);

		$dados -> codcaixa = TrataCaracteres::controleValorZerado($dados -> codcaixa);
		$dados -> codpedidovenda = TrataCaracteres::controleValorZerado($dados -> codpedidovenda);
		$dados -> codfinanceira = TrataCaracteres::controleValorZerado($dados -> codfinanceira);
		$dados -> codcondicaofinanceira = TrataCaracteres::controleValorZerado($dados -> codcondicaofinanceira);
		$dados -> codusuario = TrataCaracteres::controleValorZerado($dados -> codusuario);
		$dados -> codloja = TrataCaracteres::controleValorZerado($dados -> codloja);
		//	$dados -> codfornecedor = TrataCaracteres::controleValorZerado($dados -> codfornecedor);

		$obQuery -> setTable($obQuery -> getSchema("movimentoscaixas"));
		$obQuery -> setFieldAndValue("codpedidovenda", $dados -> codpedidovenda, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codloja", $dados -> codloja, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codcaixa", $dados -> codcaixa, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codusuario", $dados -> codusuario, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codfinanceira", $dados -> codfinanceira, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codcondicaofinanceira", $dados -> codcondicaofinanceira, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("datamovimento", $dados -> datamovimento, QueryManager::$tipo_data);
		$obQuery -> setFieldAndValue("horamovimento", $dados -> horamovimento, QueryManager::$tipo_data);
		$obQuery -> setFieldAndValue("tipomovimento", $dados -> tipomovimento, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("valormovimento", $dados -> valormovimento, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("valorliquido", $dados -> valorliquido, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("percretencao", $dados -> percretencao, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("historico", $dados -> historico, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("reciclar", 'false');

		$obQuery -> setFieldAndValueWhereCondition("codmovimentocaixa", $dados -> codmovimentocaixa);

		$obQuery -> updateDados($obQuery -> getPreparedUpdateStatement());

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(MovimentosCaixasVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados(" DELETE FROM {$obQuery->getSchema("movimentoscaixas")}
									WHERE codmovimentocaixa = {$dados->codmovimentocaixa} ");

		return $obQuery -> getObjetoDados();

	}

}
