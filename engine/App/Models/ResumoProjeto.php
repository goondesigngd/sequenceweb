<?php

class ResumoProjeto {

	public function listarDadosAMF(OrcamentosVO $dados = null) {

		$obQuery = new QueryManager();

		// Este SQL � muito importante, para carrega os dados do cliente, e tamb�m para possibilitar a
		// edi��o do cliente na tela do resumo.
		// cuidado ao altera-lo.
		$obQuery -> selectDados("
			SELECT '1' AS \"tipo\", 
			descricao, 
			descricaoauxiliar,
			quantidade, 
			valortotalcomdesconto,
			(valortotalcomdesconto-((valortotalcomdesconto*(
								SELECT (100-((totalcomdesconto/totalbrutoambprod)*100)) 
								FROM {$obQuery->getSchema('orcamentos')} 
								WHERE codorcamento = {$dados->codorcamento}))/100)) AS valornegociado, 
										
			(valortotalcomdesconto-((valortotalcomdesconto*(
										SELECT (100-((valornegcomcoeficiente/totalbrutoambprod)*100)) 
										FROM {$obQuery->getSchema('orcamentos')} 
										WHERE codorcamento = {$dados->codorcamento}))/100)) AS valornegociadofinanceira
										 
			FROM {$obQuery->getSchema('ambientesprojetos')} ap
			LEFT JOIN {$obQuery->getSchema('ambientes')} a ON a.codambiente = ap.codambiente
			WHERE ap.posicao = 1
			AND ap.codprojeto = {$dados->codprojeto}
			
			UNION (
			SELECT '2' , 
			descricao, 
			descricaoauxiliar,
			quantidade, 
			valortotalcomdesconto ,
			(valortotalcomdesconto-((valortotalcomdesconto*(
										SELECT (100-((totalcomdesconto/totalbrutoambprod)*100)) FROM {$obQuery->getSchema('orcamentos')} 
										WHERE codorcamento = {$dados->codorcamento}))/100)),
			(valortotalcomdesconto-((valortotalcomdesconto*(
										SELECT (100-((valornegcomcoeficiente/totalbrutoambprod)*100)) FROM {$obQuery->getSchema('orcamentos')}  
										WHERE codorcamento = {$dados->codorcamento}))/100)) 
			FROM {$obQuery->getSchema('produtosprojetos')} pp
			LEFT JOIN {$obQuery->getSchema('produtos')} p ON p.codproduto = pp.codproduto
			WHERE pp.posicao = 1
			AND pp.codprojeto = {$dados->codprojeto}
			)
			ORDER BY tipo ASC 
		");

		return $obQuery -> getObjetoDados();
	}

	/*
	 * ESTE METODO SE ENCARREGAR� DE CRIA UM NOVO CONTRATO A PARTIR DO PROJETO,
	 * SE O PROJETO J� TEM UM CONTRATO ENT�O O CONTRATO SER� EXCLUIDO E SER� GERADO UM NOVO CONTRATO
	 * PARA O PROJETO.
	 *
	 */
	public function inserirDadosAMF(OrcamentosVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obContrato = new Contratos();
		$obContratoVO = new ContratosVO();

		// recupera valor negociado e valor do desconto;
		// se n�o hover juros o valor valornegcomcoeficiente tem que ser igual ou maior que o totalcomdesconto;
		$obQuery -> selectDados(" SELECT 
								codprojeto, 
								descontototal, 
								totalcomdesconto, 
								valornegcomcoeficiente,
								percentrepresentneg 
								FROM {$obQuery->getSchema('orcamentos')} 
								WHERE codorcamento = {$dados->codorcamento}
								AND codprojeto = {$dados->codprojeto} 
								LIMIT 1");

		$arrDadosOrcamento = array();
		$arrDadosOrcamento = $obQuery -> getObjetoDados();
		$obContratoVO -> codprojeto = $arrDadosOrcamento[0] -> codprojeto;

		// verifica se tem algum contrato para este projeto, para n�o gerar duplicado.
		$obQuery -> selectDados(" SELECT * FROM {$obQuery->getSchema('contratos')}  
								WHERE codprojeto = {$obContratoVO->codprojeto} 
								LIMIT 1 ");

		$arrayContrato = array();
		$arrayContrato = $obQuery -> getObjetoDados();
		// se n�o houver contrato, ent�o crie um novo registro de contrato.
		if (empty($arrayContrato[0] -> codcontrato)) {
			$arrNovoValor = array();
			$arrNovoValor[] = $obContrato -> inserirDadosAMF();
			$obContratoVO -> codcontrato = ( integer )$arrNovoValor[0] -> proximocodigo;
		} else {
			// Se existe o contrato para este projeto, ent�o excluir.
			// As trigger se encarregar�o de eliminar as tabelas vinculadas.
			$obContratoVO -> codcontrato = $arrayContrato[0] -> codcontrato;
			$obContrato -> deletarDadosAMF($obContratoVO);

			// Ent�o despois de excluir, crie tudo novamente um novo contrato;
			$arrNovoValor = array();
			$arrNovoValor[] = $obContrato -> inserirDadosAMF();
			$obContratoVO -> codcontrato = ( integer )$arrNovoValor[0] -> proximocodigo;
		}

		if (!$obContratoVO -> codcontrato) {
			die("Nao existe numero de contrato");
		}

		$obQuery -> selectDados("	
					SELECT
					'A' as tabela,
					p.*,
					ap.codambienteprojeto,
					ap.codambiente as codambprod,
					ap.codprojeto,
					ap.codfornecedor,
					ap.quantidade,
					ap.valorunitario,
					ap.valortotal,
					ap.percdesconto,
					ap.valordesconto,
					ap.valortotalcomdesconto,
					ap.descricaoauxiliar,
					ap.descricaocomplementar,
					ap.incluso,
					ap.posicao,
					ap.porta,
					ap.modeloporta,
					ap.caixa,
					ap.modelocaixa,
					ap.puxador,
					ap.tampo,
					ap.aramado
					FROM {$obQuery->getSchema('projetos')} p
					INNER JOIN {$obQuery->getSchema('ambientesprojetos')} ap ON ap.codprojeto = p.codprojeto
					WHERE p.codprojeto = {$obContratoVO->codprojeto} 
					UNION
					SELECT
					'P' as tabela,
					p.*,
					pp.codprodutoprojeto,
					pp.codproduto,
					pp.codprojeto,
					pp.codfornecedor,
					pp.quantidade,
					pp.valorunitario,
					pp.valortotal,
					pp.percdesconto,
					pp.valordesconto,
					pp.valortotalcomdesconto,
					pp.descricaoauxiliar,
					pp.descricaocomplementar,
					pp.incluso,
					pp.posicao,
					'',
					'',
					'',
					'',
					'',
					'',
					''
					FROM {$obQuery->getSchema('projetos')}  p
					INNER JOIN {$obQuery->getSchema('produtosprojetos')}  pp ON pp.codprojeto = p.codprojeto
					WHERE p.codprojeto = {$obContratoVO->codprojeto} 
					ORDER BY tabela ASC	
		");

		$arrDadosProjeto = array();
		$arrDadosProjeto = $obQuery -> getObjetoDados();

		// CADASTRA O CONTRATO A PARTIR DOS DADOS DO PROJETO;
		$obContratoVO -> codcontrato = $obContratoVO -> codcontrato;
		$obContratoVO -> codprojeto = $arrDadosProjeto[0] -> codprojeto;
		$obContratoVO -> codcliente = $arrDadosProjeto[0] -> codcliente;
		$obContratoVO -> codpessoacontrato = $arrDadosProjeto[0] -> codcliente;
		$obContratoVO -> codenderecocontrato = $arrDadosProjeto[0] -> codendereco;
		$obContratoVO -> codenderecoprojeto = $arrDadosProjeto[0] -> codendereco;
		$obContratoVO -> codloja = $arrDadosProjeto[0] -> codloja;

		$obContratoVO -> datacontrato = '\'' . @date('Y-m-d') . '\'';
		$obContratoVO -> datapreventrega = '\'' . Datas::nextData(30) . '\'';
		$obContratoVO -> dataprevmontagem = '\'' . Datas::nextData(30) . '\'';
		$obContratoVO -> datacancelamento = 'null';
		$obContratoVO -> cancelado = 'false';
		$obContratoVO -> aprovado = 'false';

		$obContrato -> alterarDadosAMF($obContratoVO);

		// CADASTRO DE AMBINTES E PRODUTOS DOS CONTRATOS
		$totalReg = getCounter($arrDadosProjeto);

		$obAmbietesContratos = new AmbientesContratos();
		$obProdutosContratos = new ProdutosContratos();

		for ($i = 0; $i < $totalReg; $i++) {

			if ($arrDadosProjeto[$i] -> tabela == 'A') {// se for ambiente

				$obAmbienteContratoVO = new AmbientesContratosVO();
				$obAmbienteContratoVO -> codcontrato = $obContratoVO -> codcontrato;
				$obAmbienteContratoVO -> codambiente = $arrDadosProjeto[$i] -> codambprod;
				$obAmbienteContratoVO -> codfornecedor = $arrDadosProjeto[$i] -> codfornecedor;
				$obAmbienteContratoVO -> quantidade = $arrDadosProjeto[$i] -> quantidade;
				$obAmbienteContratoVO -> valorunitario = $arrDadosProjeto[$i] -> valorunitario;
				$obAmbienteContratoVO -> valortotal = $arrDadosProjeto[$i] -> valortotal;
				$obAmbienteContratoVO -> percentual = $arrDadosOrcamento[0] -> percentrepresentneg;

				// pega o valor total do projeto, e calcula sobre o total dos descontos do projeto;
				$obAmbienteContratoVO -> valordesconto = (($arrDadosOrcamento[0] -> percentrepresentneg * $arrDadosProjeto[$i] -> valortotal) / 100);
				$obAmbienteContratoVO -> valortotalcomdesconto = ($arrDadosProjeto[$i] -> valortotal - $obAmbienteContratoVO -> valordesconto);

				$obAmbienteContratoVO -> incluso = '\'' . $arrDadosProjeto[$i] -> incluso . '\'';
				$obAmbienteContratoVO -> posicao = 2;
				$obAmbienteContratoVO -> descricaoauxiliar = $arrDadosProjeto[$i] -> descricaoauxiliar;
				$obAmbienteContratoVO -> descricaocomplementar = $arrDadosProjeto[$i] -> descricaocomplementar;

				$obAmbienteContratoVO -> porta = $arrDadosProjeto[$i] -> porta;
				$obAmbienteContratoVO -> modeloporta = $arrDadosProjeto[$i] -> modeloporta;
				$obAmbienteContratoVO -> caixa = $arrDadosProjeto[$i] -> caixa;
				$obAmbienteContratoVO -> modelocaixa = $arrDadosProjeto[$i] -> modelocaixa;
				$obAmbienteContratoVO -> puxador = $arrDadosProjeto[$i] -> puxador;
				$obAmbienteContratoVO -> tampo = $arrDadosProjeto[$i] -> tampo;
				$obAmbienteContratoVO -> aramado = $arrDadosProjeto[$i] -> aramado;

				$arrProximoCodigo = $obAmbietesContratos -> inserirDadosAMF();
				$obAmbienteContratoVO -> codambientecontrato = $arrProximoCodigo -> proximocodigo;
				$obAmbietesContratos -> alterarDadosAMF($obAmbienteContratoVO);
			} else {// se for produto
				$obProdutoContratoVO = new ProdutosContratosVO();
				$obProdutoContratoVO -> codcontrato = $obContratoVO -> codcontrato;
				$obProdutoContratoVO -> codproduto = $arrDadosProjeto[$i] -> codambprod;
				$obProdutoContratoVO -> codfornecedor = $arrDadosProjeto[$i] -> codfornecedor;
				$obProdutoContratoVO -> quantidade = $arrDadosProjeto[$i] -> quantidade;
				$obProdutoContratoVO -> valorunitario = $arrDadosProjeto[$i] -> valorunitario;
				$obProdutoContratoVO -> valortotal = $arrDadosProjeto[$i] -> valortotal;
				$obProdutoContratoVO -> percentual = $arrDadosOrcamento[0] -> percentrepresentneg;
				// pega o valor total do projeto, e calcula sobre o total dos descontos do projeto;
				$obProdutoContratoVO -> valordesconto = (($arrDadosOrcamento[0] -> percentrepresentneg * $arrDadosProjeto[$i] -> valortotal) / 100);
				$obProdutoContratoVO -> valortotalcomdesconto = ($arrDadosProjeto[$i] -> valortotal - $obProdutoContratoVO -> valordesconto);
				$obProdutoContratoVO -> incluso = '\'' . $arrDadosProjeto[$i] -> incluso . '\'';
				$obProdutoContratoVO -> posicao = 2;
				$obProdutoContratoVO -> descricaoauxiliar = $arrDadosProjeto[$i] -> descricaoauxiliar;
				$obProdutoContratoVO -> descricaocomplementar = $arrDadosProjeto[$i] -> descricaocomplementar;

				$arrProximoCodigo = $obProdutosContratos -> inserirDadosAMF();
				$obProdutoContratoVO -> codprodutocontrato = $arrProximoCodigo -> proximocodigo;
				$obProdutosContratos -> alterarDadosAMF($obProdutoContratoVO);
			}
		}

		// CADASTRO DE ENVOLVIDOS NOS PROJETOS PARA CONTRATOS.
		$obQuery -> selectDados(" 
				SELECT
				ep.*
				FROM {$obQuery->getSchema('projetos')}  p
				INNER JOIN {$obQuery->getSchema('envolvidosprojetos')}  ep ON ep.codprojeto = p.codprojeto
				WHERE ep.codprojeto = {$obContratoVO->codprojeto} 
		");

		$arrDadosEnvolvidosProjeto = array();
		$arrDadosEnvolvidosProjeto = $obQuery -> getObjetoDados();

		$totalRegEnvolv = getCounter($arrDadosEnvolvidosProjeto);
		$obEnvolvidosContratos = new EnvolvidosContratos();

		for ($i = 0; $i < $totalRegEnvolv; $i++) {

			$obEnvolvidosContratosVO = new EnvolvidosContratosVO();
			$obEnvolvidosContratosVO -> codcontrato = $obContratoVO -> codcontrato;
			$obEnvolvidosContratosVO -> codcolaborador = $arrDadosEnvolvidosProjeto[$i] -> codcolaborador;
			$obEnvolvidosContratosVO -> valorbasecomissao = $arrDadosOrcamento[0] -> totalcomdesconto;

			if ($arrDadosEnvolvidosProjeto[$i] -> tipocomissao == 1) {// se for igual a percentual
				$obEnvolvidosContratosVO -> perccomissao = $arrDadosEnvolvidosProjeto[$i] -> perccomissao;

				$obEnvolvidosContratosVO -> valorcomissao = (($obEnvolvidosContratosVO -> valorbasecomissao * $obEnvolvidosContratosVO -> perccomissao) / 100);
			} else {
				$obEnvolvidosContratosVO -> perccomissao = $arrDadosEnvolvidosProjeto[$i] -> perccomissao;
				$obEnvolvidosContratosVO -> valorcomissao = $arrDadosEnvolvidosProjeto[$i] -> valorcomissao;
			}

			$obEnvolvidosContratosVO -> responsavel = $arrDadosEnvolvidosProjeto[$i] -> responsavel;
			$obEnvolvidosContratosVO -> descricao = $arrDadosEnvolvidosProjeto[$i] -> descricao;

			$arrProximoCodigo = $obEnvolvidosContratos -> inserirDadosAMF();
			$obEnvolvidosContratosVO -> codenvolvidocontrato = $arrProximoCodigo -> proximocodigo;
			$obEnvolvidosContratos -> alterarDadosAMF($obEnvolvidosContratosVO);
		}

		// Seleciona o orcamento escolhido pelo usu�rio;
		// existe uma fun��o que seta o registro e marca os outro para false.
		// um projeto pode ter varios or�amento, mas s� pode fechar um.
		$obQuery -> selectDados(" SELECT {$obQuery->getSchema('orcamento_selecionado('.$dados->codorcamento.')')} ");

		return $obContrato;
	}

}
