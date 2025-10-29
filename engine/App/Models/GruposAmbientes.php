<?php

class GruposAmbientes extends ADAO {

	public function listarDadosAMF(GruposAmbientesVO $dados = null) {

		$sql = " SELECT *FROM {$this->getSchema("gruposambientes")} 
								WHERE reciclar = false
								ORDER BY descricao ASC ";

		parent::select($sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(GruposAmbientesVO $dados = NULL) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codgrupoambiente) AS proximocodigo 
												FROM {$obQuery->getSchema("gruposambientes")}  ga
												WHERE ga.descricao is null 
												AND ga.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("gruposambientes")}(
            									codgrupoambiente, descricao)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codgrupoambiente),0)) AS proximocodigo 
												FROM {$obQuery->getSchema("gruposambientes")} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(GruposAmbientesVO $dados) {

		$obQuery = new QueryManager();

		$dados -> descricao = TrataCaracteres::caracteresParaBanco($dados -> descricao);

		$obQuery -> updateDados("
									UPDATE {$this->getSchema("gruposambientes")} SET 
									descricao 		= '{$dados->descricao}',
									inativar 		= {$dados->inativar},
									reciclar 		=  false
									WHERE codgrupoambiente = {$dados->codgrupoambiente}  
				");

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(GruposAmbientesVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$this->getSchema("gruposambientes")} 
									WHERE codgrupoambiente = {$dados->codgrupoambiente} ");

		return $obQuery -> getObjetoDados();
	}

}
