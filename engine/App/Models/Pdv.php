<?php

class Pdv {

	public function listarDadosAMF(PdvVO $dados = null) {

		$obQuery = new QueryManager();

		$obQuery -> selectDados(" ");

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(PdvVO $dados = NULL) {
		
		$obQuery = new QueryManager();
		$obQuery->strartTransaction(__METHOD__);
		//print_r($dados);

		$utils = new Utils();

		// cabeçalho do pedido de vendas
		$pedidoVendasVO = new PedidoVendasVO();
		$pedidoVendasVO -> codusuario = $dados -> codusuario;
		$pedidoVendasVO -> codcliente = $dados -> codcliente;
		$pedidoVendasVO -> codpedidovenda = $dados -> codvenda;
		$pedidoVendasVO -> codtabelapreco = $dados -> codtabelapreco;
		$pedidoVendasVO -> codloja = $dados -> codloja;
		$pedidoVendasVO -> origem = $dados -> origem;
		$pedidoVendasVO -> emissao = $utils -> setQuotationMarkToDb($utils -> getCurrentDate());

		$enderecosVO = new EnderecosVO();
		$enderecosVO -> codcadastro = $pedidoVendasVO -> codcliente;

		$enderecos = new Enderecos();
		$arrEnd = array();
		$arrEnd = $enderecos -> getOnlyCodByCostumer($enderecosVO);

		$pedidoVendasVO -> codendereco = (getCounter($arrEnd) > 0 && $arrEnd[0] -> codendereco > 0 ? $arrEnd[0] -> codendereco : 0);

		$pedidoVendas = new PedidoVendas();
		$pedidoVendas -> alterarDadosAMF($pedidoVendasVO);

		// produtos dos pedidos de vendas
		for ($i = 0; $i < getCounter($dados -> produtos); $i++) {

			$produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
			$produtosPedidoVendasVO -> codpedidovenda = $pedidoVendasVO -> codpedidovenda;
			$produtosPedidoVendasVO -> codproduto = $dados -> produtos[$i] -> codproduto;
			$produtosPedidoVendasVO -> quantidade = $dados -> produtos[$i] -> quantidade;
			$produtosPedidoVendasVO -> valorunitario = $dados -> produtos[$i] -> valorunitario;
			$produtosPedidoVendasVO -> valortotal = $dados -> produtos[$i] -> valorunitario;
			$produtosPedidoVendasVO -> valordesconto = $dados -> produtos[$i] -> valorunitario;
			$produtosPedidoVendasVO -> valortotalcomdesconto = $dados -> produtos[$i] -> valorunitario;

			$produtosPedidoVendas = new ProdutosPedidoVendas();
			$produtosPedidoVendas -> insertProductByPdv($produtosPedidoVendasVO);

			// atualiza preço da tabela
			$produtosVO = new ProdutosVO();
			$produtosVO -> codproduto = $produtosPedidoVendasVO -> codproduto;

			$tabelasPrecosVO = new TabelasPrecosVO();
			$tabelasPrecosVO -> codtabelapreco = $pedidoVendasVO -> codtabelapreco;

			$produtosTabelasPrecosVO = new ProdutosTabelasPrecosVO();
			$produtosTabelasPrecosVO -> produtosVO = $produtosVO;
			$produtosTabelasPrecosVO -> tabelasprecosVO = $tabelasPrecosVO;

			$produtosTabelasPrecos = new ProdutosTabelasPrecos();
			$arrProdTab = array();
			$arrProdTab = $produtosTabelasPrecos -> getProductToFix($produtosTabelasPrecosVO);
			
			if (getCounter($arrProdTab) > 0) {
				$produtosTabelasPrecosVO -> precovenda = $produtosPedidoVendasVO -> valorunitario;
				$produtosTabelasPrecosVO->codprodutotabelapreco = $arrProdTab[0]->codprodutotabelapreco;
				$produtosTabelasPrecos -> alterarDadosByPdv($produtosTabelasPrecosVO);
			}
		}

		// movimentos de caixa dos pedidos de vendas
		for ($i = 0; $i < getCounter($dados -> movimentos); $i++) {

			$movimentosCaixasVO = new MovimentosCaixasVO();

			// dados do cabecalho
			$movimentosCaixasVO -> codloja = $pedidoVendasVO -> codloja;
			$movimentosCaixasVO -> codusuario = $pedidoVendasVO -> codusuario;
			$movimentosCaixasVO -> codpedidovenda = $pedidoVendasVO -> codpedidovenda;
			//$movimentosCaixasVO -> codcliente = $pedidoVendasVO -> codcliente;
			$movimentosCaixasVO -> codcaixa = $dados -> codcaixa;

			// dados dos moviementos
			$movimentosCaixasVO -> codfinanceira = $dados -> movimentos[$i] -> codfinanceira;
			$movimentosCaixasVO -> codcondicaofinanceira = $dados -> movimentos[$i] -> codcondicaofinanceira;
			$movimentosCaixasVO -> tipomovimento = $dados -> movimentos[$i] -> tipomovimento;
			$movimentosCaixasVO -> historico = $dados -> movimentos[$i] -> historico;
			$movimentosCaixasVO -> valormovimento = $dados -> movimentos[$i] -> valormovimento;
			$movimentosCaixasVO -> valorliquido = 0;
			$movimentosCaixasVO -> percretencao = 0;
			$movimentosCaixasVO -> datamovimento = $utils -> setQuotationMarkToDb($utils -> getCurrentDate());
			$movimentosCaixasVO -> horamovimento = $utils -> setQuotationMarkToDb($utils -> getCurrentTime());

			$movimentosCaixas = new MovimentosCaixas();
			$movimentosCaixas -> insertByPdv($movimentosCaixasVO);
		}

		// se houver troco incluir mais um lacamento para constar o troco.
		if ($dados -> troco > 0) {

			$movimentosCaixasVO = new MovimentosCaixasVO();

			// dados do cabecalho
			$movimentosCaixasVO -> codloja = $pedidoVendasVO -> codloja;
			$movimentosCaixasVO -> codusuario = $pedidoVendasVO -> codusuario;
			$movimentosCaixasVO -> codpedidovenda = $pedidoVendasVO -> codpedidovenda;
			$movimentosCaixasVO -> codcaixa = $dados -> codcaixa;

			$movimentosCaixasVO -> codfinanceira = 0;
			$movimentosCaixasVO -> codcondicaofinanceira = 0;
			$movimentosCaixasVO -> tipomovimento = 2;
			$movimentosCaixasVO -> historico = "TROCO";
			$movimentosCaixasVO -> valormovimento = $dados -> troco;
			$movimentosCaixasVO -> valorliquido = 0;
			$movimentosCaixasVO -> percretencao = 0;
			$movimentosCaixasVO -> datamovimento = $utils -> setQuotationMarkToDb($utils -> getCurrentDate());
			$movimentosCaixasVO -> horamovimento = $utils -> setQuotationMarkToDb($utils -> getCurrentTime());

			$movimentosCaixas = new MovimentosCaixas();
			$movimentosCaixas -> insertByPdv($movimentosCaixasVO);
		}

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);
	}

}
