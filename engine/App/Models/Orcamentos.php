<?php

class Orcamentos extends ADAO {

	public function listarDadosAMF(OrcamentosVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = " 
				SELECT  
				(CASE WHEN (CURRENT_DATE-o.data)<=0 THEN
				'Hoje'
				ELSE
				CAST(CURRENT_DATE-o.data as VARCHAR)
				END) AS contadias,
				p.descricao AS descportadores,
				o.*,
				f.razao,
				(totalbrutoambprod - totalcomdesconto) AS 	desconto
				FROM {$obQuery->getSchema('orcamentos')} o
				LEFT JOIN {$obQuery->getSchema('portadores')} p ON p.codportador = o.codportador
				LEFT JOIN {$obQuery->getSchema('fornecedores')} f ON f.codfornecedor = o.codcolaborador
				WHERE 1=1 ";

		if (!empty($dados -> codprojeto)) {
			$sqlFiltro .= "AND o.codprojeto = {$dados->codprojeto}";
		}

		$sqlFiltro .= " ORDER BY o.data ";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

	public function listarOrcamentoRelatorio(OrcamentosVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = " 
				SELECT  
				(CASE WHEN (CURRENT_DATE-o.data)<=0 THEN
				'Hoje'
				ELSE
				CAST(CURRENT_DATE-o.data as VARCHAR)
				END) AS contadias,
				p.descricao AS descportadores,
				o.*,
				f.razao,
				(totalbrutoambprod - totalcomdesconto) AS 	desconto
				FROM orcamentos o
				LEFT JOIN portadores p ON p.codportador = o.codportador
				LEFT JOIN fornecedores f ON f.codfornecedor = o.codcolaborador
				WHERE 1=1  ";

		if (!empty($dados -> codprojeto)) {
			$sqlFiltro .= "AND o.codprojeto = {$dados->codprojeto}";
		}

		if (!empty($dados -> codprojeto)) {
			$sqlFiltro .= "AND o.codorcamento = {$dados->codorcamento}";
		}

		$sqlFiltro .= " ORDER BY o.data ";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(OrcamentosVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codorcamento) AS proximocodigo 
												FROM {$obQuery->getSchema('orcamentos')} o
												WHERE o.parcela is null 
												AND o.codorcamento is null
												AND o.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('orcamentos')} (
            									codorcamento, parcela)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codorcamento),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('orcamentos')} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(OrcamentosVO $dados) {

		$obQuery = new QueryManager();

		$dados -> descricao = TrataCaracteres::caracteresParaBanco($dados -> descricao);

		$dados -> codportador = TrataCaracteres::controleValorZerado($dados -> codportador);
		$dados -> codfinanceira = TrataCaracteres::controleValorZerado($dados -> codfinanceira);
		$dados -> codcondicaofinanceira = TrataCaracteres::controleValorZerado($dados -> codcondicaofinanceira);
		$dados -> codcolaborador = TrataCaracteres::controleValorZerado($dados -> codcolaborador);

		$obQuery -> updateDados(" UPDATE {$obQuery->getSchema('orcamentos')} SET 
									codportador				= {$dados->codportador},
									codprojeto				= {$dados->codprojeto},
									desconto1				= {$dados->desconto1},
									desconto2				= {$dados->desconto2},
									desconto3				= {$dados->desconto3},
									percdesconto2			= {$dados->percdesconto2},
									percdesconto1			= {$dados->percdesconto1},
									percdesconto3			= {$dados->percdesconto3},
									tipodesc1				= {$dados->tipodesc1},
									tipodesc2				= {$dados->tipodesc2},
									tipodesc3				= {$dados->tipodesc3},									
									descontoprodutos1		= {$dados->descontoprodutos1},
									descontoprodutos2		= {$dados->descontoprodutos2},
									descontoprodutos3		= {$dados->descontoprodutos3},
									percdescontoprodutos1	= {$dados->percdescontoprodutos1},
									percdescontoprodutos2	= {$dados->percdescontoprodutos2},
									percdescontoprodutos3	= {$dados->percdescontoprodutos3},									
									tipodescprodutos1		= {$dados->tipodescprodutos1},
									tipodescprodutos2		= {$dados->tipodescprodutos2},
									tipodescprodutos3		= {$dados->tipodescprodutos3},									
									totalbrutoambientes		= {$dados->totalbrutoambientes},
									totalbrutoprodutos		= {$dados->totalbrutoprodutos},
									valornegociadoambientes	= {$dados->valornegociadoambientes},
									valornegociadoprodutos	= {$dados->valornegociadoprodutos},
									valordescontototalambientes	= {$dados->valordescontototalambientes},
									valordescontototalprodutos	= {$dados->valordescontototalprodutos},
									percdescontototalambientes	= {$dados->percdescontototalambientes},
									percdescontototalprodutos	= {$dados->percdescontototalprodutos},
									descricao				= '{$dados->descricao}',
									parcela					= {$dados->parcela},
									totalbrutoambprod		= {$dados->totalbrutoambprod},
									totalcomdesconto		= {$dados->totalcomdesconto},
									data					= {$dados->data},
									valordescontototal 		= {$dados->valordescontototal},
									descontototal			= {$dados->descontototal},
									codfinanceira			= {$dados->codfinanceira},
									codcondicaofinanceira	= {$dados->codcondicaofinanceira},
									coeficiente 			= {$dados->coeficiente},
									valornegcomcoeficiente 	= {$dados->valornegcomcoeficiente},
									valorentrada 			= {$dados->valorentrada},
									codcolaborador			= {$dados->codcolaborador},
									percentualcondicao		= {$dados->percentualcondicao},
									fixaparcela				= {$dados->fixaparcela},
									primeirovencimento		= {$dados->primeirovencimento},
									percentrepresentneg		= {$dados->percentrepresentneg},
									tipotabela				= {$dados->tipotabela},
									percentretencaocondicao	= {$dados->percentretencaocondicao},
									valorretencaonegociacao	= {$dados->valorretencaonegociacao},
									validadeorcamento		= {$dados->validadeorcamento},
									reciclar 				=  false
									WHERE codorcamento 	= {$dados->codorcamento}  
				");

		return $this -> listarDadosAMF($dados);
	}

	public function deletarDadosAMF(OrcamentosVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$obQuery->getSchema('orcamentos')}  
									WHERE codorcamento = {$dados->codorcamento}
									AND codportador = {$dados->codportador}
									");
		return $obQuery -> getObjetoDados();
	}

}
