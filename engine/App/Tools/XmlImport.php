<?php

class XmlImport {
	
	private $temp;
	private $xml;
	private $codLojaMain;
	private $codigoRelacao;
	private $codigoFornecedor;
	private $tipoxml;
	
	public function __construct($fileTemp, $fileType, $postCodigoAmbiente, $postCodigoFornecedor, $codLojaMain, $tipoxml) {
		
		if (! isset ( $fileType )) {
			die ( "Não foi especificado nehum arquivo" );
		}
		
		if (! isset ( $fileTemp )) {
			die ( "Não foi especificado nehum arquivo temp." );
		}
		
		if (! isset ( $tipoxml )) {
			die ( "Não foi especificado o tipo do arquivo" );
		}
		
		$this->temp = $fileTemp;
		if (! $this->xml = @simplexml_load_file ( $this->temp )) {
			$this->processErrorMonitor ( "XML Inválido" );
			die ( "XML Incorreto" );
		}
		
		$this->codigoRelacao = $postCodigoAmbiente;
		$this->codigoFornecedor = $postCodigoFornecedor;
		$this->codLojaMain = $codLojaMain;
		$this->tipoxml = $tipoxml;
		
		if ($this->codLojaMain == null) {
			die ( 'Sem codigo de loja.' );
		}
		
		if ($this->codigoRelacao == null) {
			die ( 'Sem codigo de ambiente' );
		}
		
		if ($this->codigoFornecedor == null) {
			die ( 'Sem codigo de fornecedor' );
		}
		
		if ($this->codigoFornecedor == null) {
			die ( 'Sem codigo de fornecedor' );
		}
	
	}
	
	private function processErrorMonitor($text) {
		$obErro = new GeraLogErro ();
		$obErro->setErrorBanco ( $text );
		$obErro->setErrorDescricao ( "XML Error: " . $text, __FILE__, __LINE__, $text );
		$obErro->executaLogErros ();
	}
	
	private function getUnidadeMedida($value) {
		if ($value == "UN") {
			return 1;
		}
		return 2;
	}
	
	public function getXmlObject() {
		// se tiver um formato diferente para cada loja, então pode ser incrmentado aqui!
		switch ($this->codLojaMain) {
			default :
				if ($this->tipoxml == 1) {
					$this->extraiItensXmlProjetosLayoutPadrao ();
				} else {
					$this->extraiItensXmlPedidosLayoutPadrao ();
				}
				break;
		}
	}
	
	/** ESTA FUNÇÃO É RESPONSAVEL POR LER O XML IMPÓRTADO NOS PROJETOS.
	 * 
	 */
	private function extraiItensXmlProjetosLayoutPadrao() {
		
		$objProdutos = new Produtos ();
		
		$objItens = new ItensAmbientesProjetos ();
		
		// colocado fora do loop para excluir todos os itens antes de incluir um novo;
		$obItensVO = new ItensAmbientesProjetosVO ();
		$obItensVO->codambienteprojeto = $this->codigoRelacao;
		
		$objItens->deleteAllItens ( $obItensVO );
		
		$contaCategorias = count ( $this->xml->AMBIENTS->AMBIENT->CATEGORIES->CATEGORY );
		
		$at = 1;
		for($i = 0; $i < $contaCategorias; $i ++) {
			foreach ( $this->xml->AMBIENTS->AMBIENT->CATEGORIES->CATEGORY [$i]->ITEMS->ITEM as $key => $node ) {
				
				$objItensVO = new ItensAmbientesProjetosVO ();
				
				$objItensVO->item = $at ++;
				$objItensVO->codambienteprojeto = $this->codigoRelacao;
				$objItensVO->quantidade = floatval ( $node [0] ['QUANTITY'] );
				$objItensVO->dimenssao = $node [0] ['TEXTDIMENSION'];
				$objItensVO->largura = $node [0] ['WIDTH'];
				$objItensVO->altura = $node [0] ['HEIGHT'];
				$objItensVO->profundidade = $node [0] ['DEPTH'];
				$objItensVO->valorunitario = number_format ( (floatval ( $node [0]->PRICE->MARGINS->BUDGET [0] ['UNIT'] ) / floatval ( $node [0] ['QUANTITY'] )), 2, ".", "" );
				$objItensVO->valortotal = $node [0]->PRICE->MARGINS->BUDGET [0] ['UNIT'];
				$objItensVO->codfornecedor = $this->codigoFornecedor;
				
				// informações de produtos;
				$objProdutosVO = new ProdutosVO ();
				$objProdutosVO->codfornecedor = $objItensVO->codfornecedor;
				$objProdutosVO->descricao = $node [0] ['DESCRIPTION'];
				$objProdutosVO->referencia = $node [0] ['REFERENCE'];
				$objProdutosVO->un = $this->getUnidadeMedida ( $node [0] ['UNIT'] );
				$objProdutosVO->custo = $objItensVO->valorunitario;
				$objProdutosVO->venda = $objItensVO->valorunitario;
				$objProdutosVO->ipi = 0;
				$objProdutosVO->icms = 0;
				$objProdutosVO->estqminimo = 0;
				
				$objItensVO->codproduto = $this->controlaAtualizacaoProdutos ( $objProdutos, $objProdutosVO );
				$this->insereItensAmbienteProjeto ( $objItens, $objItensVO );
			}
		}
	}
	
	/** ESTA FUNÇÃO É RESPONSAVEL POR LER O XML IMPÓRTADO NOS PEDIDOS.
	 * 
	 */
	private function extraiItensXmlPedidosLayoutPadrao() {
		
		$objProdutos = new Produtos ();
		
		$objItens = new ItensAmbientesPedidos ();
		
		// colocado fora do loop para excluir todos os itens antes de incluir um novo;
		$obItensVO = new ItensAmbientesPedidosVO ();
		$obItensVO->codambientepedido = $this->codigoRelacao;
		
		$objItens->deleteAllItens ( $obItensVO );
		
		$contaCategorias = count ( $this->xml->AMBIENTS->AMBIENT->CATEGORIES->CATEGORY );
		
		$at = 1;
		for($i = 0; $i < $contaCategorias; $i ++) {
			foreach ( $this->xml->AMBIENTS->AMBIENT->CATEGORIES->CATEGORY [$i]->ITEMS->ITEM as $key => $node ) {
				
				$objItensVO = new ItensAmbientesPedidosVO ();
				
				$objItensVO->item = $at ++;
				$objItensVO->codambientepedido = $this->codigoRelacao;
				$objItensVO->quantidade = floatval ( $node [0] ['QUANTITY'] );
				$objItensVO->dimenssao = $node [0] ['TEXTDIMENSION'];
				$objItensVO->largura = $node [0] ['WIDTH'];
				$objItensVO->altura = $node [0] ['HEIGHT'];
				$objItensVO->profundidade = $node [0] ['DEPTH'];
				$objItensVO->valorunitario = number_format ( (floatval ( $node [0]->PRICE->MARGINS->BUDGET [0] ['UNIT'] ) / floatval ( $node [0] ['QUANTITY'] )), 2, ".", "" );
				$objItensVO->valortotal = $node [0]->PRICE->MARGINS->BUDGET [0] ['UNIT'];
				$objItensVO->codfornecedor = $this->codigoFornecedor;
				
				// informações de produtos;
				$objProdutosVO = new ProdutosVO ();
				$objProdutosVO->codfornecedor = $objItensVO->codfornecedor;
				$objProdutosVO->descricao = $node [0] ['DESCRIPTION'];
				$objProdutosVO->referencia = $node [0] ['REFERENCE'];
				$objProdutosVO->un = $this->getUnidadeMedida ( $node [0] ['UNIT'] );
				$objProdutosVO->custo = $objItensVO->valorunitario;
				$objProdutosVO->venda = $objItensVO->valorunitario;
				$objProdutosVO->ipi = 0;
				$objProdutosVO->icms = 0;
				$objProdutosVO->estqminimo = 0;
				
				$objItensVO->codproduto = $this->controlaAtualizacaoProdutos ( $objProdutos, $objProdutosVO );
				$this->insereItensAmbientePedidos ( $objItens, $objItensVO );
			}
		}
	}
	
	private function controlaAtualizacaoProdutos(Produtos $objProdutos, ProdutosVO $objProdutosVO) {
		
		$objProdutosVO->referencia = $objProdutosVO->referencia;
		$objProdutosVO->reffabricante = $objProdutosVO->referencia;
		$objProdutosVO->codfornecedor = $objProdutosVO->codfornecedor;
		$objProdutosVO->descricao = $objProdutosVO->descricao;
		$objProdutosVO->un = $objProdutosVO->un;
		$objProdutosVO->custo = $objProdutosVO->custo;
		$objProdutosVO->venda = $objProdutosVO->venda;
		$objProdutosVO->ipi = $objProdutosVO->ipi;
		$objProdutosVO->icms = $objProdutosVO->icms;
		$objProdutosVO->tipo = 2;
		$objProdutosVO->controlaestq = 'true';
		$objProdutosVO->permitestqneg = 'false';
		$objProdutosVO->margem = 0;
		$objProdutosVO->ipi = 0;
		$objProdutosVO->inativar = 'false';
		
		$arrProdCadastrados = array ();
		$arrProdCadastrados = $objProdutos->pesquisaParaImportacaoXml ( $objProdutosVO );
		
		if (empty ( $arrProdCadastrados [0]->codproduto )) {
			$objProdutosVO->codproduto = $objProdutos->inserirDadosAMF ( $objProdutosVO )->proximocodigo;
		} else {
			$objProdutosVO->codproduto = $arrProdCadastrados [0]->codproduto;
		}
		$objProdutos->alteraProdutosPorImportacao ( $objProdutosVO );
		
		return $objProdutosVO->codproduto;
	}
	
	private function insereItensAmbienteProjeto(ItensAmbientesProjetos $objItens, ItensAmbientesProjetosVO $objItensVO) {
		$objItensVO->coditemambiente = $objItens->inserirDadosAMF ( $objItensVO )->proximocodigo;
		$objItens->alterarDadosAMF ( $objItensVO );
	}
	
	private function insereItensAmbientePedidos(ItensAmbientesPedidos $objItens, ItensAmbientesPedidosVO $objItensVO) {
		$objItensVO->coditemambiente = $objItens->inserirDadosAMF ( $objItensVO )->proximocodigo;
		$objItens->alterarDadosAMF ( $objItensVO );
	}
}
