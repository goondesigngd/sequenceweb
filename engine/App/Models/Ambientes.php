<?php

class Ambientes extends ADAO {

	public function listarDadosAMF(AmbientesVO $dados = null) {


		$sql = " SELECT 
				a.codambiente,
				a.codgrupoambiente,
				a.inativar,
				ga.descricao  	AS descgrupoambiente,
				a.descricao 	AS descambiente
				FROM {$this->getSchema("ambientes")} a
				LEFT JOIN {$this->getSchema("gruposambientes")} ga ON ga.codgrupoambiente = a.codgrupoambiente
				WHERE a.reciclar = false
				ORDER BY descgrupoambiente, descambiente ASC ";
								
        parent::select($sql);

        return parent::getObjetoDados();

	}

	public function inserirDadosAMF(AmbientesVO $dados = NULL) {
		
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codambiente) AS proximocodigo 
												FROM {$this->getSchema("ambientes")} a
												WHERE a.descricao is null 
												AND a.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$this->getSchema("ambientes")}(
            									codambiente, descricao)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codambiente),0)) AS proximocodigo 
												FROM {$this->getSchema("ambientes")} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(AmbientesVO $dados) {

		$obQuery = new QueryManager();

		$obQuery -> updateDados(" 
									UPDATE {$this->getSchema("ambientes")} SET 
									codgrupoambiente 	= {$dados->codgrupoambiente},
									descricao 			= '{$dados->descricao}',
									inativar 			= {$dados->inativar},
									reciclar 			=  false
									WHERE codambiente 	= {$dados->codambiente} 
									");

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(AmbientesVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$this->getSchema("ambientes")} 
									WHERE codambiente = {$dados->codambiente}
									");
		return $obQuery -> getObjetoDados();

	}

}
