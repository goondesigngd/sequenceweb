<?php

class DuplicaConta extends ADAO {

	public function inserirDadosAMF(DuplicaContaVO $dados) {

		$dados -> mandatoryProp(array("periodo", "quantidadeparcela"));

		$queryTrans = new QueryManager();
		$queryTrans -> strartTransaction(__METHOD__);

		$periodoInicial = $dados -> periodo;

		//throw new SequenceException($dados -> contaVO -> codcontareceber);

		/**
		 * Se for instacia de ContasReceberVO;
		 *
		 */

		if ($dados -> contaVO instanceof ContasReceberVO) {

			$obData = $this -> queryManager -> getRowByKey("contasreceber", "codcontareceber", $dados -> contaVO -> codcontareceber);

			$dados -> contaVO -> documento = $obData -> get("documento");
			$dados -> contaVO -> codcliente = $obData -> get("codcliente");

			/**
			 * Busca ultima parcela do título
			 */
			$obQuery = new QueryManager();
			$obQuery -> selectDados(" 
			SELECT MAX(parcela) AS proximaparcela, 
			MAX(vencimento) AS vencimento 
			FROM {$obQuery->getSchema('contasreceber')} 
			WHERE documento = '{$dados->contaVO->documento}'
			AND codcliente = {$dados->contaVO->codcliente} ");

			$arrayProxNumero = array();
			$arrayProxNumero = $obQuery -> getObjetoDados();

			if ((( int )$arrayProxNumero[0] -> proximaparcela) < 1) {
				throw new SequenceException("prximo numero de parcela igual a 0");
			}

			//throw new SequenceException($arrayProxNumero[0] -> proximaparcela);

			$dados -> contaVO -> vencimento = $arrayProxNumero[0] -> vencimento;

			for ($i = 0; $i < $dados -> quantidadeparcela; $i++) {

				$arrayProxNumero[0] -> proximaparcela++;

				// Cria uma conta em aberto
				$obContasVO = new ContasReceberVO();
				$obContasVO -> parcela = $arrayProxNumero[0] -> proximaparcela;
				$obContasVO -> codcontrato = $obData -> get("codcontrato");
				$obContasVO -> documento = $obData -> get("documento");
				$obContasVO -> codloja = $obData -> get("codloja");
				$obContasVO -> codcliente = $obData -> get("codcliente");
				$obContasVO -> codplanoconta = $obData -> get("codplanoconta");
				$obContasVO -> emissao = '\'' . $obData -> get("emissao") . '\'';
				
				if($dados->tipoperiodo == 1) {
					$obContasVO -> vencimento = '\'' . date(("Y-m-" . $dados->diavencimento), strtotime($dados -> contaVO -> vencimento . " +" . $periodoInicial . " month")) . '\'';
				} else {
					$obContasVO -> vencimento = '\'' . Datas::getTimestampByData($dados -> contaVO -> vencimento, $periodoInicial) . '\'';
				}

				$obContasVO -> pagamento = 'null';
				$obContasVO -> valorconta = $obData -> get("valorconta");
				$obContasVO -> valorpago = 0;
				$obContasVO -> valorsaldo = $obData -> get("valorconta");
				$obContasVO -> posicao = 1;
				$obContasVO -> origem = 2;
				$obContasVO -> observacoes = $obData -> get("observacoes");

				$contasReceber = new ContasReceber();
				$contasReceber -> insertRegistroDinamico($obContasVO);
				$periodoInicial = ($periodoInicial + $dados -> periodo);
			}
		}

		/**
		 * Se for instacia de ContasPagarVO;
		 *
		 */

		if ($dados -> contaVO instanceof ContasPagarVO) {

			$obData = $this -> queryManager -> getRowByKey("contaspagar", "codcontapagar", $dados -> contaVO -> codcontapagar);

			$dados -> contaVO -> documento = $obData -> get("documento");
			$dados -> contaVO -> codfornecedor = $obData -> get("codfornecedor");

			/**
			 * Busca ultima parcela do título
			 */
			$obQuery = new QueryManager();
			$obQuery -> selectDados(" 
			SELECT MAX(parcela) AS proximaparcela, 
			MAX(vencimento) AS vencimento 
			FROM {$obQuery->getSchema('contaspagar')}
			WHERE documento = '{$dados->contaVO->documento}'
			AND codfornecedor = {$dados->contaVO->codfornecedor} ");

			$arrayProxNumero = array();
			$arrayProxNumero = $obQuery -> getObjetoDados();

			if ((( int )$arrayProxNumero[0] -> proximaparcela) < 1) {
				return false;
			}

			$dados -> contaVO -> vencimento = $arrayProxNumero[0] -> vencimento;

			for ($i = 0; $i < $dados -> quantidadeparcela; $i++) {

				$arrayProxNumero[0] -> proximaparcela++;

				// Cria uma conta em aberto
				$obContasVO = new ContasPagarVO();
				$obContasVO -> parcela = $arrayProxNumero[0] -> proximaparcela;
				$obContasVO -> documento = $obData -> get("documento");
				$obContasVO -> codloja = $obData -> get("codloja");
				$obContasVO -> codfornecedor = $obData -> get("codfornecedor");
				$obContasVO -> codplanoconta = $obData -> get("codplanoconta");
				$obContasVO -> emissao = '\'' . $obData -> get("emissao") . '\'';
				
				if($dados->tipoperiodo == 1) {
					$obContasVO -> vencimento = '\'' . date(("Y-m-" . $dados->diavencimento), strtotime($dados -> contaVO -> vencimento . " +" . $periodoInicial . " month")) . '\'';
				} else {
					$obContasVO -> vencimento = '\'' . Datas::getTimestampByData($dados -> contaVO -> vencimento, $periodoInicial) . '\'';
				}
				
				$obContasVO -> pagamento = 'null';
				$obContasVO -> valorconta = $obData -> get("valorconta");
				$obContasVO -> valorpago = 0;
				$obContasVO -> valorsaldo = $obData -> get("valorconta");
				$obContasVO -> posicao = 1;
				$obContasVO -> origem = 2;
				$obContasVO -> observacoes = $obData -> get("observacoes");

				$contasPagar = new ContasPagar();
				$contasPagar -> insertRegistroDinamico($obContasVO);
				$periodoInicial = ($periodoInicial + $dados -> periodo);
			}
		}

		$queryTrans = new QueryManager();
		$obQuery->commitTransaction(__METHOD__);

		return true;
	}

}
