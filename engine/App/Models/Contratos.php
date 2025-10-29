<?php

class Contratos {
	
	public function listarDadosAMF(ContratosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sqlFiltro = "
		SELECT
		con.*,
		c.nome,
		e.endereco,
		e.numero,
		COALESCE((SELECT SUM(quantidade) 	FROM ambientescontratos WHERE codcontrato = con.codcontrato ),0) AS contaambientes,
		COALESCE((SELECT SUM(quantidade) 	FROM produtoscontratos  WHERE codcontrato = con.codcontrato ),0) AS contaprodutos,
		(SELECT SUM(valortotalcomdesconto) 	FROM ambientescontratos WHERE codcontrato = con.codcontrato ) AS totalbrutoamb,
		(SELECT SUM(valortotalcomdesconto) 	FROM produtoscontratos 	WHERE codcontrato = con.codcontrato ) AS totalbrutoprod
		FROM contratos con
		LEFT JOIN cadastros c ON c.codcadastro = con.codcliente
		LEFT JOIN enderecos e ON e.codendereco = con.codenderecoprojeto
		WHERE con.reciclar = false ";
		
		$sqlFiltro .= $this->stringFiltros ( $dados );
		$obQuery->selectDados ( $sqlFiltro );
		
		return $obQuery->getObjetoDados ();
	}
	
	private function stringFiltros(ContratosVO $dados = null) {
		
		$sqlFiltro = '';
		// FILTROS
		if (! empty ( $dados->codprojeto ) && $dados->codprojeto != 0) {
			$sqlFiltro .= " AND con.codprojeto = {$dados->codprojeto} ";
		}
		
		if (! empty ( $dados->codcontrato )) {
			$sqlFiltro .= " AND con.codcontrato = {$dados->codcontrato} ";
		}
		
		if (! empty ( $dados->aprovado )) {
			$sqlFiltro .= " AND con.aprovado = {$dados->aprovado} ";
		}
		/*	
		if(!empty($dados->codloja) && $dados->codloja != 0){
			$sqlFiltro .= "AND p.codloja  = {$dados->codloja} ";
		}	
		if(!empty($dados->codclassificacaoprojeto) && $dados->codclassificacaoprojeto != 0){
			$sqlFiltro .= "AND p.codclassificacaoprojeto = {$dados->codclassificacaoprojeto} ";
		}
		if(!empty($dados->codcliente) && $dados->codcliente != 0){
			$sqlFiltro .= "AND p.codcliente = {$dados->codcliente} ";
		}	
		if(!empty($dados->codindicacao) && $dados->codindicacao != 0){
			$sqlFiltro .= "AND p.codindicacao = {$dados->codindicacao} ";
		}
		if(!empty($dados->datainclusao) && $dados->datainclusao != 0){
			$sqlFiltro .= "AND p.datainclusao = {$dados->datainclusao} ";
		}
		*/
		$sqlFiltro .= " ORDER BY con.codcontrato DESC";
		
		return $sqlFiltro;
	}
	
	public function inserirDadosAMF(ContratosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codcontrato) AS proximocodigo 
												FROM contratos c
												WHERE c.codcliente is null 
												AND codcontrato is null 
												AND c.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO contratos(
            									codcontrato, codprojeto)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codcontrato),0)) AS proximocodigo 
												FROM contratos " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(ContratosVO $dados) {
		
		$this->carregaContasReceber ( $dados );
		
		$obQuery = new QueryManager ();
		
		$obQuery->updateDados ( " 
							UPDATE contratos SET 
							codprojeto			= {$dados->codprojeto},
							codcliente			= {$dados->codcliente},
							codpessoacontrato	= {$dados->codpessoacontrato},
							codenderecoprojeto  = {$dados->codenderecoprojeto},
							codenderecocontrato	= {$dados->codenderecocontrato},
							codloja				= {$dados->codloja},
							datacontrato		= {$dados->datacontrato},
							datapreventrega		= {$dados->datapreventrega},
							dataprevmontagem	= {$dados->dataprevmontagem},
							datacancelamento	= {$dados->datacancelamento},
							cancelado			= {$dados->cancelado},
							obsentrega			= '{$dados->obsentrega}',
							obsmontagem			= '{$dados->obsmontagem}',
							aprovado			= {$dados->aprovado},
							reciclar 			=  false
							WHERE codcontrato	= {$dados->codcontrato} 
			" );
		
		return $this->listarDadosAMF ();
	}
	
	public function deletarDadosAMF(ContratosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM contratos 
									WHERE codcontrato 	= {$dados->codcontrato}
									AND codprojeto 		= {$dados->codprojeto}
									" );
		return $obQuery->getObjetoDados ();
	
	}
	
	// fun��es auxiliares
	

	public function carregaCamposContrato(ContratosVO $dados) {
		$obQuery = new QueryManager ();
		$obQuery->selectDados ( "
				SELECT 
				-- DADOS DA LOJA
				lojas.razao  	AS nomeloja, 
				lojas.endereco	AS enderecoloja,
				lojas.numero 	AS numeroloja,  
				lojas.complemento AS complementoloja, 
				lojas.cep 		AS ceploja, 
				lojas.email 	AS emailloja, 
				lojas.fone		AS foneloja, 
				lojas.celular	AS celularloja, 
				lojas.fax 		AS faxloja, 
				(SELECT descricao FROM cidades 	WHERE codcidade  = lojas.codcidade 	LIMIT 1) as cidadeloja,
				(SELECT descricao FROM bairros 	WHERE codbairro  = lojas.codbairro	LIMIT 1) as bairroloja,
				(SELECT descricao FROM estados 	WHERE codestado  = lojas.codestado	LIMIT 1) as estadoloja,
				(SELECT descricao FROM paises	WHERE codpais    = lojas.codpais		LIMIT 1) as paisloja,
				lojas.fundacao, 
				lojas.cnpj	AS cnpjloja, 
				lojas.ie	AS ieloja,			
				-- INFORMACOES DO CONTRATO
				cont.codcontrato,
				cont.datacontrato,
				cont.datacontrato AS datacontratoextenso,				
				cont.dataprevmontagem,
				cont.datapreventrega,
				cont.valortotalambientes AS valortotalambientescontrato,
				cont.valortotalprodutos  AS valortotalprodutoscontrato,
				(COALESCE(cont.valortotalprodutos,0) + COALESCE(cont.valortotalambientes,0)) AS valortotalcontrato,
				(COALESCE(cont.valortotalprodutos,0) + COALESCE(cont.valortotalambientes,0)) AS valortotalcontratoporextenso,
				cli.*,
				(SELECT numerodocumento FROM documentos WHERE codcadastro = cont.codpessoacontrato AND tipodocumento =1 LIMIT 1) as cpf,
				(SELECT numerodocumento FROM documentos WHERE codcadastro = cont.codpessoacontrato AND tipodocumento =3 LIMIT 1) as rg,				
				-- ENDERECOS DO CONTRATO
				endcont.descricaoimovel AS descimovelcontrato,
				endcont.tipoimovel 		AS tipoimovelcontrato,
				endcont.descricaoimovel AS descricaoimovelcontrato,
				endcont.endereco 		AS enderecocontrato,
				endcont.numero 			AS numeroendcontrato,
				endcont.complemento 	AS complementoenderecocontrato,
				endcont.cep 			AS cependerecocontrato,				
				(SELECT descricao FROM cidades 	WHERE codcidade = endcont.codcidade 	LIMIT 1) as cidadeenderecocontrato,
				(SELECT descricao FROM bairros WHERE codbairro  = endcont.codbairro	LIMIT 1) as bairroenderecocontrato,
				(SELECT descricao FROM estados WHERE codestado  = endcont.codestado	LIMIT 1) as estadoenderecocontrato,
				(SELECT descricao FROM paises WHERE codpais   	= endcont.codpais	LIMIT 1) as paisenderecocontrato,
				(SELECT nomeedificio FROM edificios ed WHERE codedificio  = endcont.codedificio LIMIT 1) as nomeedificiocontrato,

				-- ENDERECOS DO PROJETO
				endproj.descricaoimovel AS descimovelprojeto,
				endproj.tipoimovel 		AS tipoimovelprojeto,
				endproj.descricaoimovel AS descricaoimovelprojeto,
				endproj.endereco 		AS enderecoprojeto,
				endproj.numero 			AS numeroendprojeto,
				endproj.complemento 	AS complementoenderecoprojeto,
				endproj.cep 			AS cependereprojeto,				
				(SELECT descricao FROM cidades 	WHERE codcidade = endproj.codcidade 	LIMIT 1) as cidadeenderecoprojeto,
				(SELECT descricao FROM bairros WHERE codbairro  = endproj.codbairro	LIMIT 1) as bairroenderecoprojeto,
				(SELECT descricao FROM estados WHERE codestado  = endproj.codestado	LIMIT 1) as estadoenderecoprojeto,
				(SELECT descricao FROM paises WHERE codpais   	= endproj.codpais	LIMIT 1) as paisenderecoprojeto,
				(SELECT nomeedificio FROM edificios ed WHERE codedificio  = endproj.codedificio LIMIT 1) as nomeedificioprojeto
				
				FROM contratos cont
				LEFT JOIN cadastros cli ON cli.codcadastro = cont.codpessoacontrato
				LEFT JOIN enderecos endcont ON endcont.codendereco = cont.codenderecocontrato				
				LEFT JOIN enderecos endproj ON endproj.codendereco = cont.codenderecoprojeto
				LEFT JOIN lojas	ON cont.codloja = lojas.codloja
				WHERE cont.codcontrato = {$dados->codcontrato} 	 
				LIMIT 1
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function carregaAmbProdDadosContrato(ContratosVO $dados) {
		$obQuery = new QueryManager ();
		
		$sql = "	SELECT
					'A' as tabela,
					c.*,
					ac.codambientecontrato,
					ac.codambiente as codambprod,
					ac.codcontrato,
					ac.codfornecedor,
					ac.quantidade,
					ac.valorunitario,
					ac.valortotal,
					ac.percdesconto,
					ac.valordesconto,
					ac.valortotalcomdesconto,
					ac.descricaoauxiliar,
					ac.descricaocomplementar,
					ac.incluso,
					ac.posicao,
					ac.porta,
					ac.modeloporta,
					ac.caixa,
					ac.modelocaixa,
					ac.puxador,
					ac.tampo,
					ac.aramado,
					(SELECT descricao FROM ambientes WHERE codambiente = ac.codambiente) AS desciten
					FROM contratos c
					INNER JOIN ambientescontratos ac ON ac.codcontrato = c.codcontrato
					WHERE c.codcontrato = {$dados->codcontrato}
					UNION
					SELECT
					'P' as tabela,
					c.*,
					pc.codprodutocontrato,
					pc.codproduto,
					pc.codcontrato,
					pc.codfornecedor,
					pc.quantidade,
					pc.valorunitario,
					pc.valortotal,
					pc.percdesconto,
					pc.valordesconto,
					pc.valortotalcomdesconto,
					pc.descricaoauxiliar,
					pc.descricaocomplementar,
					pc.incluso,
					pc.posicao,
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					(SELECT descricao FROM produtos WHERE codproduto = pc.codproduto)
					FROM contratos c
					INNER JOIN produtoscontratos  pc ON pc.codcontrato = c.codcontrato
					WHERE c.codcontrato = {$dados->codcontrato}
					ORDER BY tabela ASC	
					";
		//echo $sql;
		$obQuery->selectDados ( $sql );
		
		return $obQuery->getObjetoDados ();
	}
	
	/** 
	 * FUN��O QUE CARREGA AS PARCELA PARA O CONTAS A RECEBER;
	 * AS PARCELAS QUE N�O ESTAO BAIXADAS.
	 * 
	 * @param unknown_type $dados
	 */
	public function carregaParcelasContrato(ContratosVO $dados) {
		$obQuery = new QueryManager ();
		$obQuery->selectDados ( "
					SELECT 
					cont.codprojeto,
					porc.*,
					port.descricao as portador
					FROM contratos cont
					INNER JOIN projetos proj 			ON proj.codprojeto  = cont.codprojeto 
					INNER JOIN orcamentos orc 			ON proj.codprojeto  = orc.codprojeto 
					INNER JOIN parcelasorcamento porc 	ON orc.codorcamento = porc.codorcamento
					LEFT JOIN portadores port 			ON port.codportador = porc.codportador
					WHERE cont.codcontrato = {$dados->codcontrato}
					ORDER BY porc.vencimento
					" );
		
		return $obQuery->getObjetoDados ();
	}
	
	/**
	 * 
	 * METODO USADO PARA CARREGAR AS VARIAVEIS DA TABELA DE CONDI��ES DE PAGAMENTO DO CONTRATO;
	 * PARA O DOCUMENTO. 
	 * @param ContratosVO $dados
	 */
	public function carregaParcelasParaDocumento(ContratosVO $dados) {
		$obQuery = new QueryManager ();
		$obQuery->selectDados ( "
					SELECT 
					cont.codprojeto,
					porc.*,
					port.descricao as portador
					FROM contratos cont
					INNER JOIN projetos proj 			ON proj.codprojeto  = cont.codprojeto 
					INNER JOIN orcamentos orc 			ON proj.codprojeto  = orc.codprojeto AND orc.selecionado = true
					INNER JOIN parcelasorcamento porc 		ON orc.codorcamento = porc.codorcamento 
					LEFT JOIN portadores port 			ON port.codportador = porc.codportador 
					WHERE cont.codcontrato = {$dados->codcontrato}
					ORDER BY porc.vencimento " );
		
		return $obQuery->getObjetoDados ();
	}
	
	/**
	 * 
	 * METODO USADO PARA CARREGAR AS VARIAVEIS DA TABELA DE CHEQUES DO CONTRATO;
	 * PARA O DOCUMENTO. 
	 * @param ContratosVO $dados
	 */
	public function carregaChequesParaDocumento(ContratosVO $dados) {
		$obQuery = new QueryManager ();
		$obQuery->selectDados ( "
							SELECT 
							(SELECT descricao FROM bancos WHERE cporc.codbanco = codbanco) AS banco,
							cporc.*
							FROM contratos cont
							INNER JOIN projetos proj 			ON proj.codprojeto  = cont.codprojeto 
							INNER JOIN orcamentos orc 			ON proj.codprojeto  = orc.codprojeto AND orc.selecionado = true
							INNER JOIN parcelasorcamento porc 	ON orc.codorcamento = porc.codorcamento 
							INNER JOIN chequesparcelasorcamentos cporc 	ON cporc.codparcelaorcamento = porc.codparcelaorcamento
							WHERE cont.codcontrato = {$dados->codcontrato}
							ORDER BY porc.vencimento" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function carregaProgramacaoContratos(ContratosVO $dados) {
		$obQuery = new QueryManager ();
		$obQuery->selectDados ( "
					SELECT 
					cont.codprojeto,
					porc.*,
					port.descricao as portador
					FROM contratos cont
					INNER JOIN projetos proj 		ON proj.codprojeto  = cont.codprojeto 
					INNER JOIN orcamentos orc 			ON proj.codprojeto  = orc.codprojeto AND orc.selecionado = true
					INNER JOIN parcelasorcamento porc 	ON orc.codorcamento = porc.codorcamento
					LEFT JOIN portadores port 		ON port.codportador = porc.codportador
					WHERE cont.codcontrato = {$dados->codcontrato}
					ORDER BY porc.vencimento
					" );
		
		return $obQuery->getObjetoDados ();
	}
	
	private function carregaContasReceber(ContratosVO $dados) {
		
		// Se n�o estiver aprovado, interrompa.
		if ($dados->aprovado == 'false')
			return;
		
		$obQuery = new QueryManager ();
		$obQuery->selectDados ( "
						SELECT 
						cont.codprojeto,
						cont.codcontrato,
						cont.codcliente,
						cont.codloja,
						cont.datacontrato,
						porc.*,
						port.descricao as portador
						FROM contratos cont
						INNER JOIN projetos proj 		ON proj.codprojeto  = cont.codprojeto 
						INNER JOIN orcamentos orc 		ON proj.codprojeto  = orc.codprojeto AND orc.selecionado = true
						INNER JOIN parcelasorcamento porc ON orc.codorcamento = porc.codorcamento
						LEFT JOIN portadores port 		ON port.codportador = porc.codportador
						WHERE cont.codprojeto = {$dados->codprojeto}
						AND cont.aprovado = false
						ORDER BY porc.vencimento
						" );
		
		// Se j� houve contrato aprovado, ent�o n�a precisa gerar novamente;
		if ($obQuery->getObjetoDados () == null)
			return;
		
		$arrParcelas = array ();
		$arrParcelas = $obQuery->getObjetoDados ();
		
		$obContasReceber = new ContasReceber ();
		
		$obContasVO = new ContasReceberVO ();
		$obContasVO->codcontrato = $arrParcelas [0]->codcontrato;
		$obContasVO->origem = 2;
		$obContasReceber->deletarContasGerarContrato ( $obContasVO );
		
		for($i = 0; $i < count ( $arrParcelas ); $i ++) {
			
			$obContasVO = new ContasReceberVO ();
			
			$obContasVO->codcontrato = $arrParcelas [$i]->codcontrato;
			$obContasVO->documento = $arrParcelas [$i]->codcontrato;
			$obContasVO->parcela = $arrParcelas [$i]->numeroparcela;
			$obContasVO->codloja = $arrParcelas [$i]->codloja;
			$obContasVO->codcliente = $arrParcelas [$i]->codcliente;
			$obContasVO->codplanoconta = 0;
			$obContasVO->emissao = '\'' . $arrParcelas [$i]->datacontrato . '\'';
			$obContasVO->vencimento = '\'' . $arrParcelas [$i]->vencimento . '\'';
			$obContasVO->pagamento = 'null';
			$obContasVO->valorconta = $arrParcelas [$i]->valorparcela;
			$obContasVO->valorpago = 0;
			$obContasVO->valorsaldo = $arrParcelas [$i]->valorparcela;
			$obContasVO->posicao = 1;
			$obContasVO->origem = 2;
			$obContasVO->observacoes = $arrParcelas [$i]->descricao;
			
			$obContasReceber->insertRegistroDinamico ( $obContasVO );
		}
	
	}

}
