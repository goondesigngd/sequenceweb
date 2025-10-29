<?php

class AmbientesProjetos extends ADAO {

	public function listarDadosAMF(AmbientesProjetosVO $dados = null) {

		$sql = " SELECT 
						a.descricao AS descambiente,
						ap.*
						FROM {$this->getSchema("ambientesprojetos")} ap
						LEFT JOIN {$this->getSchema("ambientes")} a ON a.codambiente = ap.codambiente
						WHERE ap.reciclar = false
						AND ap.codprojeto = {$dados->codprojeto}
						ORDER BY 1 ";

		parent::select($sql);

		return parent::getObjetoDados();	
	}

	public function inserirDadosAMF(AmbientesProjetosVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codambienteprojeto) AS proximocodigo 
												FROM {$this->getSchema("ambientesprojetos")} a
												WHERE a.descricaoauxiliar is null 
												AND codambienteprojeto is null 
												AND a.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$this->getSchema("ambientesprojetos")}(
            									codambienteprojeto, descricaoauxiliar)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codambienteprojeto),0)) AS proximocodigo 
												FROM {$this->getSchema("ambientesprojetos")} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(AmbientesProjetosVO $dados) {

		$obQuery = new QueryManager();

		$dados -> descricaoauxiliar = TrataCaracteres::caracteresParaBanco($dados -> descricaoauxiliar);
		$dados -> descricaocomplementar = TrataCaracteres::caracteresParaBanco($dados -> descricaocomplementar);

		$dados -> codambiente = TrataCaracteres::controleValorZerado($dados -> codambiente);
		$dados -> codprojeto = TrataCaracteres::controleValorZerado($dados -> codprojeto);
		$dados -> codfornecedor = TrataCaracteres::controleValorZerado($dados -> codfornecedor);

		$obQuery -> updateDados("
								UPDATE {$this->getSchema("ambientesprojetos")} SET 
								codambiente				= {$dados->codambiente}, 
								codprojeto				= {$dados->codprojeto}, 
								codfornecedor			= {$dados->codfornecedor}, 
								quantidade				= {$dados->quantidade}, 
								valorunitario			= {$dados->valorunitario}, 
								valortotal				= {$dados->valortotal}, 
								percdesconto			= {$dados->percentual}, 
								valordesconto			= {$dados->valordesconto},
								valortotalcomdesconto 	= {$dados->valortotalcomdesconto}, 
								posicao					= {$dados->posicao}, 
								incluso					= {$dados->incluso}, 
								descricaoauxiliar		= '{$dados->descricaoauxiliar}',
								descricaocomplementar 	= '{$dados->descricaocomplementar}',
								porta					= '{$dados->porta}',
								modeloporta 			= '{$dados->modeloporta}',
								caixa 					= '{$dados->caixa}',
								modelocaixa			 	= '{$dados->modelocaixa}',
								puxador				 	= '{$dados->puxador}',
								tampo					= '{$dados->tampo}',
								aramado					= '{$dados->aramado}',
								reciclar				= false
								WHERE codambienteprojeto={$dados->codambienteprojeto}
				");

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(AmbientesProjetosVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$this->getSchema("ambientesprojetos")} 
									WHERE codambienteprojeto ={$dados->codambienteprojeto}
									AND codprojeto = {$dados->codprojeto}
									");
		return $obQuery -> getObjetoDados();

	}

}