<?php

class ProdutosTabelasPrecos {

	public function listarDadosAMF(ProdutosTabelasPrecosVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = " SELECT  
		p.codproduto, 
		max(p.descricao) as descricao, 
		max(ptp.precovenda) as precovenda 
		from {$obQuery->getSchema("produtos")} p 
		left join {$obQuery->getSchema("produtostabelasprecos")} ptp ON p.codproduto = ptp.codproduto  
		WHERE p.reciclar = false 
		AND ptp.reciclar = false ";

		if ($dados -> produtosVO && $dados -> produtosVO -> descricao) {
			$sqlFiltro .= " AND p.descricao ILIKE '%{$dados -> produtosVO -> descricao}%' ";
		}

		if ($dados -> produtosVO && $dados -> produtosVO -> codigobarra) {
			$sqlFiltro .= " AND p.codigobarra = '{$dados -> produtosVO -> codigobarra}' ";
		}

		$sqlFiltro .= " group by p.codproduto";
		/*
		 $obErro = new GeraLogErro();
		 $obErro -> setErrorBanco(true);
		 $obErro -> setErrorDescricao("Erro de SQL:", __FILE__, __LINE__, $sqlFiltro);
		 $obErro -> executaLogErros();*/

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

	public function getProductToFix(ProdutosTabelasPrecosVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = " SELECT  
		ptp.codprodutotabelapreco
		from {$obQuery->getSchema("produtostabelasprecos")} ptp  
		WHERE ptp.reciclar = false ";

		//if ($dados -> tabelasPrecosVO && $dados -> tabelasPrecosVO -> codtabelapreco) {
		$sqlFiltro .= " AND ptp.codtabelapreco = {$dados -> tabelasprecosVO -> codtabelapreco} ";
		//}

		//if ($dados -> produtosVO && $dados -> produtosVO -> codigobarra) {
		$sqlFiltro .= " AND ptp.codproduto = {$dados -> produtosVO -> codproduto} ";
		//}
		//echo $sqlFiltro;
		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(ProdutosTabelasPrecosVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido(" SELECT MIN(codtabelapreco) AS proximocodigo 
												FROM {$obQuery->getSchema("produtostabelasprecos")} p
												WHERE p.codusuario = {$dados->codusuario} 
												AND p.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("produtostabelasprecos")}(
            									codtabelapreco, codusuario)
    											VALUES (null,{$dados->codusuario}) ");

		$obQuery -> setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codtabelapreco),0)) AS proximocodigo 
												FROM {$obQuery->getSchema("produtostabelasprecos")} 
												WHERE codusuario = {$dados->codusuario} 
												AND reciclar = true");
		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(ProdutosTabelasPrecosVO $dados) {

		$obQuery = new QueryManager();

		$dados -> historico = TrataCaracteres::caracteresParaBanco($dados -> historico);

		$dados -> codcaixa = TrataCaracteres::controleValorZerado($dados -> codcaixa);
		$dados -> codpedidovenda = TrataCaracteres::controleValorZerado($dados -> codpedidovenda);
		$dados -> codfinanceira = TrataCaracteres::controleValorZerado($dados -> codfinanceira);
		$dados -> codcondicaofinanceira = TrataCaracteres::controleValorZerado($dados -> codcondicaofinanceira);
		$dados -> codusuario = TrataCaracteres::controleValorZerado($dados -> codusuario);
		$dados -> codloja = TrataCaracteres::controleValorZerado($dados -> codloja);
		//	$dados -> codfornecedor = TrataCaracteres::controleValorZerado($dados -> codfornecedor);

		$obQuery -> setTable($obQuery -> getSchema("produtostabelasprecos"));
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

	// altera os valores que vem do PDV
	public function alterarDadosByPdv(ProdutosTabelasPrecosVO $dados = NULL) {

		$obQuery = new QueryManager();

		$obQuery -> setTable($obQuery -> getSchema("produtostabelasprecos"));
		$obQuery -> setFieldAndValue("precovenda", $dados -> precovenda, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValueWhereCondition("codprodutotabelapreco", $dados -> codprodutotabelapreco);

		$obQuery -> updateDados($obQuery -> getPreparedUpdateStatement());

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(MovimentosCaixasVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados(" DELETE FROM {$obQuery->getSchema("tabelasprecos")}
									WHERE codmovimentocaixa = {$dados->codmovimentocaixa} ");

		return $obQuery -> getObjetoDados();

	}

}
