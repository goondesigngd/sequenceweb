<?php

class ColunasItens {

	public function listarDadosAMF(ColunasItensVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = "
				SELECT codcolunaiten, 
				coddocumentoimpressao, 
				ordem, 
				tipo,
				descricao, 
				campo, 
		       	inativar, reciclar
		  		FROM {$obQuery->getSchema('colunasitens')}
		  		WHERE 1=1 ";

		if (!empty($dados -> coddocumentoimpressao)) {
			$sqlFiltro .= " AND coddocumentoimpressao = {$dados->coddocumentoimpressao} ";
		}

		if (!empty($dados -> tipo)) {
			$sqlFiltro .= " AND tipo = {$dados->tipo} ";
		}

		$sqlFiltro .= " ORDER BY ordem ASC ";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

	// recebe uma array do flex;
	public function inserirDadosAMF($dados = NULL) {
		$obQuery = new QueryManager();

		//print_r($dadosColuna);
		//exit();

		$objVO = new ColunasItensVO();
		$objVO -> coddocumentoimpressao = $dados[0] -> coddocumentoimpressao;
		$objVO -> tipo = $dados[0] -> tipo;

		$this -> deletarDadosAMF($objVO);

		$objVO = null;

		for ($i = 0; $i < getCounter($dados); $i++) {
			$objVO = new ColunasItensVO();
			$objVO -> coddocumentoimpressao = $dados[$i] -> coddocumentoimpressao;
			$objVO -> campo = $dados[$i] -> campo;
			$objVO -> tipo = $dados[$i] -> tipo;
			$objVO -> ordem = $dados[$i] -> ordem;
			$objVO -> descricao = $dados[$i] -> descricao;

			$obQuery -> insertDados("		
					INSERT INTO {$obQuery->getSchema('colunasitens')}(
		            coddocumentoimpressao, 
		            campo, 
		            ordem,
		            tipo,
		            descricao,
		            reciclar
		            )VALUES (
		    		{$objVO->coddocumentoimpressao},
		    		'{$objVO->campo}', 
		            {$objVO->ordem},
		            {$objVO->tipo},
		            '{$objVO->descricao}',
		            false
		            ) ");
		}
		return $this -> listarDadosAMF($objVO);
	}

	public function alterarDadosAMF(ParcelasOrcamentoVO $dados) {

		$obQuery = new QueryManager();
	}

	public function deletarDadosAMF(ColunasItensVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
								DELETE FROM {$obQuery->getSchema('colunasitens')} 
								WHERE coddocumentoimpressao = '{$dados->coddocumentoimpressao}'
								AND tipo = {$dados->tipo} 
								");
	}

	/**
	 * fun��o que retorna as colunas que ser�o apresentadas no documento;
	 * @param ColunasItensVO $dados
	 */
	public function listaColunasDoDocumento(ColunasItensVO $dados) {

		$obQuery = new QueryManager();

		$sqlFiltro = "
				SELECT campo, descricao
		  		FROM {$obQuery->getSchema('colunasitens')}
		  		WHERE 1=1 ";

		if (!empty($dados -> coddocumentoimpressao)) {
			$sqlFiltro .= " AND coddocumentoimpressao = {$dados->coddocumentoimpressao} ";
		}

		if (!empty($dados -> tipo)) {
			$sqlFiltro .= " AND tipo = {$dados->tipo} ";
		} else {
			die("variavel de documento sem tipo");
		}

		$sqlFiltro .= " ORDER BY ordem ASC ";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

}