<?php

class ItensAmbientesPedidos extends ADAO {

	public function listarDadosAMF(ItensAmbientesPedidosVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = "
			SELECT 
			p.codfornecedor,
			p.referencia,
			p.descricao,
			p.un AS unidade,
			i.*,
			(SELECT SUM(quantidade) FROM v_movimentos_estoque WHERE codproduto = i.codproduto) AS estoque
			FROM {$this->getSchema('itensambientespedidos')} i
			LEFT JOIN {$this->getSchema('produtos')} p ON i.codproduto = p.codproduto
			WHERE i.reciclar = false
			AND i.codambientepedido = {$dados->codambientepedido}
			ORDER BY i.item ASC";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(ItensAmbientesPedidosVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(coditemambiente) AS proximocodigo 
												FROM {$this->getSchema('itensambientespedidos')} i
												WHERE i.codproduto is null 
												AND i.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$this->getSchema('itensambientespedidos')}(
            									coditemambiente, codproduto)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(coditemambiente),0)) AS proximocodigo 
												FROM {$this->getSchema('itensambientespedidos')} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(ItensAmbientesPedidosVO $dados) {

		$obQuery = new QueryManager();

		$obQuery -> updateDados(" 
									UPDATE {$this->getSchema('itensambientespedidos')} SET 
									item				= {$dados->item},
									codambientepedido	= {$dados->codambientepedido},
									codproduto			= {$dados->codproduto},
									quantidade			= {$dados->quantidade},
									dimenssao			= '{$dados->dimenssao}',
									altura				= {$dados->altura},
									largura				= {$dados->largura},
									profundidade		= {$dados->profundidade},
									valorunitario		= {$dados->valorunitario},
									valortotal			= {$dados->valortotal},
									reciclar 			=  false
									WHERE coditemambiente = {$dados->coditemambiente}
				");

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(ItensAmbientesPedidosVO $dados) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$this->getSchema('itensambientespedidos')}
									WHERE coditemambiente = {$dados->coditemambiente}
									AND item = {$dados->item} 
									");
	}

	// Fun��es auxiliares;
	// estas fun��o � usada na importa�� do XML para que possa ser excluido antes de importar novamente.
	public function deleteAllItens(ItensAmbientesPedidosVO $dados) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
						DELETE FROM {$this->getSchema('itensambientespedidos')}
						WHERE codambientepedido = {$dados->codambientepedido} ");
		return $obQuery -> getObjetoDados();
	}

}
