<?php

class EnvolvidosProjetos {

	public function listarDadosAMF(EnvolvidosProjetosVO $dados = null) {

		$obQuery = new QueryManager();

		$obQuery -> selectDados("
								SELECT 
								f.razao,
								(SELECT descricao FROM {$obQuery->getSchema('grupocolaboradores')}  WHERE codgrupocolaborador = f.codgrupocolaborador) AS grupocolaborador,
								ep.*			
								FROM {$obQuery->getSchema('envolvidosprojetos')} ep, {$obQuery->getSchema('fornecedores')} f
								WHERE ep.codcolaborador = f.codfornecedor
								AND ep.codprojeto = {$dados->codprojeto} 
								");

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(EnvolvidosProjetosVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codenvolvidoprojeto) AS proximocodigo 
												FROM {$obQuery->getSchema('envolvidosprojetos')} a
												WHERE a.descricao is null 
												AND codenvolvidoprojeto is null
												AND a.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('envolvidosprojetos')}(
            									codenvolvidoprojeto, descricao)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codenvolvidoprojeto),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('envolvidosprojetos')} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(EnvolvidosProjetosVO $dados) {

		$obQuery = new QueryManager();

		$dados -> descricao = TrataCaracteres::caracteresParaBanco($dados -> descricao);

		$obQuery -> updateDados(" 	
									UPDATE {$obQuery->getSchema('envolvidosprojetos')} SET 
									codprojeto		={$dados->codprojeto}, 
									codcolaborador	={$dados->codcolaborador}, 
									tipocomissao	={$dados->tipovalor}, 
									valorcomissao	={$dados->valorcomissao}, 
									perccomissao	={$dados->perccomissao}, 
									responsavel		={$dados->responsavel}, 
									descricao		='{$dados->descricao}', 
									reciclar		= false
									WHERE codenvolvidoprojeto = {$dados->codenvolvidoprojeto}

				");

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(EnvolvidosProjetosVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$obQuery->getSchema('envolvidosprojetos')}  
									WHERE codenvolvidoprojeto = {$dados->codenvolvidoprojeto}
									AND codprojeto = {$dados->codprojeto}
									");

	}

}