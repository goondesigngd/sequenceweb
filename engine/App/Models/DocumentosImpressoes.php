<?php

class DocumentosImpressoes {

	private $tituloDocumento = "";
	private $textoDocumento = "";

	public function listarDadosAMF(DocumentosImpressoesVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = " 	SELECT 
						l.razao,
						d.*
						FROM {$obQuery->getSchema("documentosimpressoes")} d
						LEFT JOIN {$obQuery->getSchema("lojas")} l ON l.codloja = d.codloja
						WHERE d.inativar  = false ";

		if (!empty($dados -> coddocumentoimpressao)) {
			$sqlFiltro .= " AND coddocumentoimpressao = {$dados->coddocumentoimpressao}";
		}

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

	public function getDocumentosImpressao(DocumentosImpressoesVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = " 	SELECT * FROM {$obQuery->getSchema("documentosimpressoes")}
						WHERE inativar  = false ";

		if (!empty($dados -> coddocumentoimpressao)) {
			$sqlFiltro .= " AND coddocumentoimpressao = {$dados->coddocumentoimpressao}";
		}

		$obQuery -> selectDados($sqlFiltro);

		$arr = $obQuery -> getObjetoDados();
		$this -> tituloDocumento = $arr[0] -> titulo;
		$this -> textoDocumento = $arr[0] -> corpodocumento;

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(DocumentosImpressoesVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(coddocumentoimpressao) AS proximocodigo 
												   FROM {$obQuery->getSchema("documentosimpressoes")} a
												   WHERE a.titulo is null 
												   AND a.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("documentosimpressoes")}(
            									coddocumentoimpressao, titulo)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(coddocumentoimpressao),0)) AS proximocodigo 
												FROM {$obQuery->getSchema("documentosimpressoes")} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(DocumentosImpressoesVO $dados) {

		$obQuery = new QueryManager();

		//$dados -> corpodocumento = strip_tags($dados -> corpodocumento);

		$obQuery -> updateDados(" 
									UPDATE {$obQuery->getSchema("documentosimpressoes")} SET 
									codloja 		= {$dados->codloja},
									modulo 			= {$dados->modulo},
									titulo 			= '{$dados->titulo}', 
									corpodocumento 	= '{$dados->corpodocumento}',
									inativar 		= {$dados->inativar}, 
									reciclar 		=  false
									WHERE coddocumentoimpressao = {$dados->coddocumentoimpressao}  
								");

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(DocumentosImpressoesVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$obQuery->getSchema("documentosimpressoes")} 
									WHERE  coddocumentoimpressao = {$dados->coddocumentoimpressao} 
									");
	}

	public function geTituloDocumento() {
		return utf8_decode($this -> tituloDocumento);
	}

	/**
	 * Enter description here ...
	 * @param unknown_type $arraySqlCamposBanco O argumento "$arraySqlBanco" espera um array com todos os dados necess�rio para serem substitudos pelas variaveis;
	 * @param unknown_type $arrayVariaveisBanco O argumento "$arrayTabelaVariaveis" espera um array com todos as variaveis para compara��o;
	 * @param unknown_type $obVariaveisDocumento
	 */
	public function tratarTextoComVariaveis(array $arraySelectComValoresBanco, array $arrayVariaveisDocumento, VariaveisDocumentos $objVariaveisDocumento, DocumentosImpressoesVO $obDocumentoVO, ContratosVO $obContratoVO) {

		if (empty($this -> textoDocumento)) {
			die("Sorry, there is not text in this variable, load the listarDadosAMF function to get full this variable");
		}

		// ser� feito um loop no total de veriaveis do banco de dados;
		for ($i = 0; $i < getCounter($arrayVariaveisDocumento); $i++) {

			$this -> textoDocumento = str_replace($arrayVariaveisDocumento[$i] -> variavel, $objVariaveisDocumento -> getValorRealCampoVariavel($arrayVariaveisDocumento[$i] -> campo, $arraySelectComValoresBanco, $obDocumentoVO, $obContratoVO), $this -> textoDocumento);
		}

		return nl2br(utf8_decode($this -> textoDocumento));
	}

}