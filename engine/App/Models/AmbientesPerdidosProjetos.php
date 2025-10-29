<?php

class AmbientesPerdidosProjetos extends ADAO {

	public function listarDadosAMF(AmbientesPerdidosProjetosVO $dados = null) {

		$obQuery = new QueryManager();

		$obQuery -> selectDados(" 
							SELECT 
							(SELECT descricao FROM {$this->getSchema("ambientes")} WHERE codambiente = ap.codambiente) AS descambiente,
							(SELECT descricaoauxiliar FROM {$this->getSchema("ambientes")} WHERE codambiente = ap.codambiente) AS descricaoauxiliar,
							COALESCE((SELECT descricao FROM {$this->getSchema("motivos")} WHERE codmotivo = app.codmotivo),'Pendente') AS descmotivo,
							ap.valortotalcomdesconto,
							app.*						
							FROM {$this->getSchema("ambientesprojetos")} ap
							LEFT JOIN {$this->getSchema("ambientesperdidosprojetos")} app ON app.codambienteprojeto = ap.codambienteprojeto
							WHERE app.codprojeto = {$dados->codprojeto} ");

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(AmbientesProjetosVO $dados = NULL) {
		$obQuery = new QueryManager();

		// este insert � feito via triggers do banco;

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(AmbientesPerdidosProjetosVO $dados) {

		$obQuery = new QueryManager();
		$obQuery -> updateDados(" 
								UPDATE {$this->getSchema("ambientesperdidosprojetos")} SET 
								codmotivo			= {$dados->codmotivo},
								datamotivo			= {$dados->datamotivo},
								descricao			= '{$dados->descricao}'
								WHERE codambperdidoprojeto  = {$dados->codambperdidoprojeto}
				");

		return $this -> listarDadosAMF($dados);
	}

	public function deletarDadosAMF(AmbientesProjetosVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$this->getSchema("ambientesperdidosprojetos")} 
									WHERE codambperdidoprojeto = {$dados->codambperdidoprojeto}
									AND codprojeto = {$dados->codprojeto}
									");
		return $obQuery -> getObjetoDados();

	}

}
