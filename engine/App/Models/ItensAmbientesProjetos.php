<?php

class ItensAmbientesProjetos extends ADAO {

	public function listarDadosAMF(ItensAmbientesProjetosVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = "
			SELECT 
			p.codfornecedor,
			p.referencia,
			p.descricao,
			p.un AS unidade,
			i.*
			FROM {$this->getSchema('itensambientesprojetos')} i
			LEFT JOIN {$this->getSchema('produtos')} p ON i.codproduto = p.codproduto
			WHERE i.reciclar = false
			AND i.codambienteprojeto = {$dados->codambienteprojeto}
			ORDER BY i.item ASC";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(ItensAmbientesProjetosVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(coditemambiente) AS proximocodigo 
												FROM {$this->getSchema('itensambientesprojetos')} i
												WHERE i.codproduto is null 
												AND i.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$this->getSchema('itensambientesprojetos')}(
            									coditemambiente, codproduto)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(coditemambiente),0)) AS proximocodigo 
												FROM {$this->getSchema('itensambientesprojetos')} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(ItensAmbientesProjetosVO $dados) {

		$obQuery = new QueryManager();

		$dados -> codproduto = TrataCaracteres::controleValorZerado($dados -> codproduto);
		$obQuery -> updateDados(" 
									UPDATE {$this->getSchema('itensambientesprojetos')} SET 
									item				= {$dados->item},
									codambienteprojeto	= {$dados->codambienteprojeto},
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

	public function deletarDadosAMF(ItensAmbientesProjetosVO $dados) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$this->getSchema('itensambientesprojetos')}
									WHERE coditemambiente = {$dados->coditemambiente}
									AND item = {$dados->item} 
									");
	}

	// Fun��es auxiliares;
	// estas fun��o � usada na importa�� do XML para que possa ser excluido antes de importar novamente.
	public function deleteAllItens(ItensAmbientesProjetosVO $dados) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
						DELETE FROM {$this->getSchema('itensambientesprojetos')}
						WHERE codambienteprojeto = {$dados->codambienteprojeto} ");
		return $obQuery -> getObjetoDados();
	}

}
