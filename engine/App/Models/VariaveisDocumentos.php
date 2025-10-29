<?php

class VariaveisDocumentos {
	
	private $arrayVariaveis = array ();
	
	public function listarDadosAMF(VariaveisDocumentosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sqlFiltro = "
				SELECT codvariavel, descricao, campo, variavel, 
				inativar, reciclar
  				FROM {$obQuery->getSchema('variaveisdocumentos')}  
  				WHERE 1=1   ";
		
		$sqlFiltro .= " ORDER BY descricao ASC ";
		
		$obQuery->selectDados ( $sqlFiltro );
		
		return $this->arrayVariaveis = $obQuery->getObjetoDados ();
	}
	
	// recebe uma array do flex;
	public function inserirDadosAMF($dados = NULL) {
		
		$obQuery = new QueryManager ();
		
		$objVO = new VariaveisDocumentosVO ();
		//$objVO->coddocumentoimpressao = $dados[0]->coddocumentoimpressao;
		// n�o precia de numero, tem que excluir todos sempre;
		

		$this->deletarDadosAMF ( $objVO );
		
		$objVO = null;
		
		for($i = 0; $i < count ( $dados ); $i ++) {
			
			$objVO = new VariaveisDocumentosVO ();
			$objVO->campo = $dados [$i]->campo;
			$objVO->descricao = $dados [$i]->descricao;
			$objVO->variavel = $dados [$i]->variavel;
			
			$obQuery->insertDados ( "
			INSERT INTO {$obQuery->getSchema('variaveisdocumentos')}(
		            campo, 
		            descricao,
		            variavel,
		            reciclar
		            )VALUES (
		    		'{$objVO->campo}', 
		            '{$objVO->descricao}',
		            '{$objVO->variavel}',
		            false) 
		       " );
		}
		return $this->listarDadosAMF ( $objVO );
	}
	
	public function alterarDadosAMF(VariaveisDocumentosVO $dados) {
		
		$obQuery = new QueryManager ();
	}
	
	public function deletarDadosAMF(VariaveisDocumentosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( " DELETE FROM {$obQuery->getSchema('variaveisdocumentos')} " );
	}
	
	public function getVariaveisDocumentos() {
		return $this->arrayVariaveis;
	}
	
	/**
	 * 
	 * FUN��O VERIFICA QUAL � O CAMPO NUM�RICO, PARA PODER FORMATA-LOS
	 * @param unknown_type $arrayItensTabelaTemp
	 * @param unknown_type $campo
	 */
	private function formatarCamposEspeciais($arraySelectBanco, $campo) {
		switch ($campo) {
			case "valorunitario" :
			case "percdesconto" :
			case "valordesconto" :
			case "valortotal" :
			case "valor" :
			case "valortotalcomdesconto" :
			case "valorparcela" :
			case "valortotalcontrato" :
				return Valores::valorMonterio ( $arraySelectBanco [$campo] );
				break;
			case "unidade" :
				return $arraySelectBanco [$campo] == 1 ? "MTS" : "UN";
				break;
			case "vencimento" :
			case "datacontrato" :
			case "previsaocomp" :
				return Datas::dataParaRelatorios ( $arraySelectBanco [$campo] );
				break;
			case "datacontratoextenso" :
				return Datas::getDataExtensoDocumentos ( $arraySelectBanco [$campo] );
				break;
			case "valortotalcontratoporextenso" :
				return Valores::extenso ( $arraySelectBanco [$campo] );
				break;
			default :
				return ! isset ( $arraySelectBanco [$campo] ) ? "   ***(SEM INFORMA��O)***   " : $arraySelectBanco [$campo];
		}
	}
	
	/**
	 * 
	 * Enter description here ...
	 * @param  $dados recebe a instancia do objeto que vem do script DocumentoContrato.php
	 * @param unknown_type $obContratoVO
	 */
	private function criaTabelaAmbientesProdutos(DocumentosImpressoesVO $dados, ContratosVO $obContratoVO) {
		
		$objColunaVO = new ColunasItensVO ();
		$objColunaVO->coddocumentoimpressao = $dados->coddocumentoimpressao;
		$objColunaVO->tipo = 1;
		
		$objColuna = new ColunasItens ();
		$objContrato = new Contratos ();
		
		$arrayTitulosTabela = array ();
		$arrayTitulosTabela = $objColuna->listaColunasDoDocumento ( $objColunaVO );
		
		$tabela = "<table class=\"tabelaItensContrato\" cellspacing=\"0\">";
		$tabela .= "<tr>";
		
		// cria os titulos da tabela;
		foreach ( $arrayTitulosTabela as $campos ) {
			$tabela .= " <th>" . $campos->descricao . " </th> ";
		}
		
		$tabela .= "</tr>";
		
		$arrayItensTabela = array ();
		$arrayItensTabela = $objContrato->carregaAmbProdDadosContrato ( $obContratoVO );
		
		// cria os itens da tabela;
		for($i = 0; $i < count ( $arrayItensTabela ); $i ++) {
			$tabela .= "<tr>";
			$arrayItensTabelaTemp = get_object_vars ( $arrayItensTabela [$i] );
			
			foreach ( $arrayTitulosTabela as $itens ) {
				$arrayTitulosTemp = get_object_vars ( $arrayTitulosTabela [0] );
				if ($itens->campo == "item") {
					$tabela .= "<td class=\"celCenter\"  >" . ($i + 1) . "</td>";
				
				} else {
					$tabela .= "<td>" . $this->formatarCamposEspeciais ( $arrayItensTabelaTemp, $itens->campo ) . "</td>";
				}
			}
			$tabela .= "</tr>";
		}
		
		$tabela .= "</table>";
		
		return $tabela;
	}
	
	/**
	 * Metodo que monta a tabela de condi��es de pagamento do documento;
	 * @param unknown_type $dados
	 * @param unknown_type $obContratoVO
	 */
	private function criaTabelaCondicoes(DocumentosImpressoesVO $dados, ContratosVO $obContratoVO) {
		
		$objColunaVO = new ColunasItensVO ();
		$objColunaVO->coddocumentoimpressao = $dados->coddocumentoimpressao;
		$objColunaVO->tipo = 4;
		
		$objColuna = new ColunasItens ();
		$objContrato = new Contratos ();
		
		$arrayTitulosTabela = array ();
		$arrayTitulosTabela = $objColuna->listaColunasDoDocumento ( $objColunaVO );
		
		$tabela = "<table class=\"tabelaItensContrato\" cellspacing=\"0\">";
		$tabela .= "<tr>";
		
		// cria os titulos da tabela;
		foreach ( $arrayTitulosTabela as $campos ) {
			$tabela .= " <th>" . $campos->descricao . " </th> ";
		}
		
		$tabela .= "</tr>";
		
		$arrayItensTabela = array ();
		$arrayItensTabela = $objContrato->carregaParcelasParaDocumento ( $obContratoVO );
		
		// cria os itens da tabela;
		for($i = 0; $i < count ( $arrayItensTabela ); $i ++) {
			$tabela .= "<tr>";
			$arrayItensTabelaTemp = get_object_vars ( $arrayItensTabela [$i] );
			
			foreach ( $arrayTitulosTabela as $itens ) {
				$arrayTitulosTemp = get_object_vars ( $arrayTitulosTabela [0] );
				$tabela .= "<td>" . $this->formatarCamposEspeciais ( $arrayItensTabelaTemp, $itens->campo ) . "</td>";
			}
			$tabela .= "</tr>";
		}
		
		$tabela .= "</table>";
		
		return $tabela;
	}
	
	/**
	 * Metodo que monta a tabela de cheques do documento;
	 * @param unknown_type $dados
	 * @param unknown_type $obContratoVO
	 */
	private function criaTabelaCheques(DocumentosImpressoesVO $dados, ContratosVO $obContratoVO) {
		
		$objColunaVO = new ColunasItensVO ();
		$objColunaVO->coddocumentoimpressao = $dados->coddocumentoimpressao;
		$objColunaVO->tipo = 5;
		
		$objColuna = new ColunasItens ();
		$objContrato = new Contratos ();
		
		$arrayTitulosTabela = array ();
		$arrayTitulosTabela = $objColuna->listaColunasDoDocumento ( $objColunaVO );
		
		$tabela = "<table class=\"tabelaItensContrato\" cellspacing=\"0\">";
		$tabela .= "<tr>";
		
		// cria os titulos da tabela;
		foreach ( $arrayTitulosTabela as $campos ) {
			$tabela .= " <th>" . $campos->descricao . " </th> ";
		}
		
		$tabela .= "</tr>";
		
		$arrayItensTabela = array ();
		$arrayItensTabela = $objContrato->carregaChequesParaDocumento ( $obContratoVO );
		
		// cria os itens da tabela;
		for($i = 0; $i < count ( $arrayItensTabela ); $i ++) {
			$tabela .= "<tr>";
			$arrayItensTabelaTemp = get_object_vars ( $arrayItensTabela [$i] );
			
			foreach ( $arrayTitulosTabela as $itens ) {
				$arrayTitulosTemp = get_object_vars ( $arrayTitulosTabela [0] );
				$tabela .= "<td>" . $this->formatarCamposEspeciais ( $arrayItensTabelaTemp, $itens->campo ) . "</td>";
			}
			$tabela .= "</tr>";
		}
		
		$tabela .= "</table>";
		
		return $tabela;
	}
	
	/**	 
	 * Este metodo � chamado a cada variavel do contrato;
	 * @param unknown_type $variavelDocumento
	 * @param array $arraySelectComValoresBanco
	 * @param DocumentosImpressoesVO $obDocumentoVO
	 * @param ContratosVO $obContratoVO
	 */
	public function getValorRealCampoVariavel($variavelDocumento, array $arraySelectComValoresBanco, DocumentosImpressoesVO $obDocumentoVO, ContratosVO $obContratoVO) {
		
		$objCamposBanco = get_object_vars ( $arraySelectComValoresBanco [0] );
		
		// se for a variavel "AMBIENTESTAB" ent�o carrega a tabela de ambientes
		if ($variavelDocumento == "AMBIENTESTAB") {
			return $this->criaTabelaAmbientesProdutos ( $obDocumentoVO, $obContratoVO );
		}
		
		// se for a variavel "CONDICOESTAB" ent�o carrega a tabela de ambientes
		if ($variavelDocumento == "CONDICOESTAB") {
			return $this->criaTabelaCondicoes ( $obDocumentoVO, $obContratoVO );
		}
		
		// se for a variavel "CHEQUES" ent�o carrega a tabela de ambientes
		if ($variavelDocumento == "RECIBOCHEQUES") {
			return $this->criaTabelaCheques ( $obDocumentoVO, $obContratoVO );
		}
		
		return $this->formatarCamposEspeciais ( $objCamposBanco, $variavelDocumento );
	}

}