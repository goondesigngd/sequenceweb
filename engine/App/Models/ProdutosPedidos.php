<?php

class ProdutosPedidos {

	public function listarDadosAMF(ProdutosPedidosVO $dados = null) {

		$obQuery = new QueryManager();
		$obQuery -> selectDados(" 
				SELECT 
				p.descricao AS descproduto,
				(SELECT razao FROM {$obQuery->getSchema("fornecedores")} WHERE codfornecedor = pp.codfornecedor) AS fornecedor,
				(SELECT descricao FROM {$obQuery->getSchema("posicaopedidos")} WHERE codposicaopedido = pp.codposicaopedido) AS posicaopedido,
				(SELECT SUM(quantidade) FROM {$obQuery->getSchema("v_movimentos_estoque")} WHERE codproduto = pp.codproduto) AS estoque,
				pp.*
				FROM {$obQuery->getSchema("produtospedidos")} pp
				LEFT JOIN {$obQuery->getSchema("produtos")} p ON p.codproduto = pp.codproduto
				WHERE pp.reciclar = false
				AND pp.codpedido = {$dados->codpedido} 
				ORDER BY 1 ");

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(ProdutosProjetosVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codprodutopedido) AS proximocodigo 
												FROM {$obQuery->getSchema("produtospedidos")} a
												WHERE a.descricaoauxiliar is null
												AND a.codprodutopedido is null 
												AND a.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("produtospedidos")} (
            									codprodutopedido, descricaoauxiliar)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codprodutopedido),0)) AS proximocodigo 
												FROM {$obQuery->getSchema("produtospedidos")} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(ProdutosPedidosVO $dados) {

		$obQuery = new QueryManager();
		$dados -> descricaoauxiliar = TrataCaracteres::caracteresParaBanco($dados -> descricaoauxiliar);
		$dados -> descricaocomplementar = TrataCaracteres::caracteresParaBanco($dados -> descricaocomplementar);

		$dados -> codproduto = TrataCaracteres::controleValorZerado($dados -> codproduto);
		$dados -> codpedido = TrataCaracteres::controleValorZerado($dados -> codpedido);
		$dados -> codfornecedor = TrataCaracteres::controleValorZerado($dados -> codfornecedor);
		$dados -> codposicaopedido = TrataCaracteres::controleValorZerado($dados -> codposicaopedido);

		$obQuery -> updateDados("
								UPDATE {$obQuery->getSchema("produtospedidos")}  SET 
								codproduto				= {$dados->codproduto}, 
								codpedido				= {$dados->codpedido}, 
								codfornecedor			= {$dados->codfornecedor}, 
								quantidade				= {$dados->quantidade}, 
								valorprojeto 			= {$dados->valorprojeto},
								valornegociado 			= {$dados->valornegociado},
								valorconferido 			= {$dados->valorconferido},
								codposicaopedido		= {$dados->codposicaopedido},
								descricaoauxiliar		= '{$dados->descricaoauxiliar}',
								descricaocomplementar 	= '{$dados->descricaocomplementar}',
								reciclar				= false
								WHERE codprodutopedido  ={$dados->codprodutopedido}
				");

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(ProdutosPedidosVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$obQuery->getSchema("produtospedidos")}   
									WHERE codprodutopedido = {$dados->codprodutopedido}
									AND codpedido = {$dados-> codpedido}
									");

		return $obQuery -> getObjetoDados();
	}

}
