<?php

class Danfe {

	public function listarDadosAMF(FaturamentosVO $dados = null) {

		$obQuery = new QueryManager();

		$obQuery -> selectDados("  ");

		return $obQuery -> getObjetoDados();
	}

	// Cria o XML
	public function inserirDadosAMF(FaturamentosVO $dados = NULL) {

		$this -> carregaContasReceber($dados);

		$geraXmlDanfe = new GeraXmlDanfe($dados);
		$geraXmlDanfe -> criaXmlEnvio();
		return $geraXmlDanfe -> getLinkaXmlDanfe();
	}

	private function carregaContasReceber(FaturamentosVO $dados) {

		// verificar se este faturamento j� tem contrato, se tiver
		// nao gera as parcelas novamente;
		if ($dados -> codcontrato > 0) {
			return;
		}

		// lista as parcelas dos titulos do faturamento
		$obQuery = new QueryManager();

		$obQuery -> selectDados("
					SELECT 
					fat.codcontrato,
					fat.codcliente,
					fat.codloja,
					fat.dataemissao,
					fat.numeronf,
					porc.*,
					port.descricao as portador
					FROM faturamentos fat
					INNER JOIN parcelasorcamento porc 	ON fat.codfaturamento = porc.codfaturamento
					LEFT JOIN portadores port 			ON port.codportador = porc.codportador
					WHERE fat.codfaturamento = {$dados->codfaturamento}
					ORDER BY porc.numeroparcela ASC ,porc.vencimento ASC ");

		//		// Se ja houve contrato aprovado, ent�o n�a precisa gerar novamente;
		//		if($obQuery->getObjetoDados () == null)
		//		return;

		$arrParcelas = array();
		$arrParcelas = $obQuery -> getObjetoDados();

		// Excluir as contas que ja existem;
		$obContasVO = new ContasReceberVO();
		$obContasVO -> documento = $dados -> numeronf;
		$obContasVO -> origem = 3;

		$obContasReceber = new ContasReceber();
		$obContasReceber -> deletarContasGerarFaturamento($obContasVO);

		for ($i = 0; $i < getCounter($arrParcelas); $i++) {

			$obContasVO = new ContasReceberVO();

			$obContasVO -> codcontrato = 0;
			$obContasVO -> documento = $arrParcelas[$i] -> numeronf;
			$obContasVO -> parcela = $arrParcelas[$i] -> numeroparcela;
			$obContasVO -> codloja = $arrParcelas[$i] -> codloja;
			$obContasVO -> codcliente = $arrParcelas[$i] -> codcliente;
			$obContasVO -> codplanoconta = 0;
			$obContasVO -> emissao = '\'' . $arrParcelas[$i] -> dataemissao . '\'';
			$obContasVO -> vencimento = '\'' . $arrParcelas[$i] -> vencimento . '\'';
			$obContasVO -> pagamento = 'null';
			$obContasVO -> valorconta = $arrParcelas[$i] -> valorparcela;
			$obContasVO -> valorpago = 0;
			$obContasVO -> valorsaldo = $arrParcelas[$i] -> valorparcela;
			$obContasVO -> posicao = 1;
			$obContasVO -> origem = 3;
			// faturamento sem contrato;
			$obContasVO -> observacoes = "";

			$obContasReceber -> insertRegistroDinamico($obContasVO);
		}
	}

}
