<?php

class DadosBancariosCadastros extends ADAO {
	
	public function listarDadosAMF(DadosBancariosCadastrosVO $dados = null) {
		$this->sql = " SELECT
						(SELECT descricao FROM {$this->getSchema('bancos')} WHERE codbanco = db.codbanco) AS nomebanco,
						((SELECT descricao FROM {$this->getSchema('bancos')} WHERE codbanco = db.codbanco)||' '||db.agencia||' / '||db.numeroconta) as descricao,
						db.*
						FROM {$this->getSchema('dadosbancarioscadastros')} db
						WHERE reciclar = false ";

		if (!empty($dados->codcadastro)) {
			$this->sql .= " AND db.codcadastro = {$dados->codcadastro} ";
		}

		if (!empty($dados->coddadobancariocadastro)) {
			$this->sql .= " AND db.coddadobancariocadastro = {$dados->coddadobancariocadastro} ";
		}

		$this->sql .= " ORDER BY db.tipoconta ASC  ";

		parent::select($this->sql);

		return parent::getObjetoDados();
	}
	
	public function inserirDadosAMF(DadosBancariosCadastrosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(coddadobancariocadastro) AS proximocodigo
												FROM {$obQuery->getSchema('dadosbancarioscadastros')} db
												WHERE db.agencia is null 
												AND db.coddadobancariocadastro is null
												AND db.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('dadosbancarioscadastros')}(
            									coddadobancariocadastro, agencia)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(coddadobancariocadastro),0)) AS proximocodigo
												FROM {$obQuery->getSchema('dadosbancarioscadastros')} " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(DadosBancariosCadastrosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->codcadastro = TrataCaracteres::controleValorZerado ( $dados->codcadastro );
		$dados->codbanco = TrataCaracteres::controleValorZerado ( $dados->codbanco );
		
		$obQuery->updateDados ( "
									UPDATE {$obQuery->getSchema('dadosbancarioscadastros')} SET 
									codcadastro		= {$dados->codcadastro},
									codbanco		= {$dados->codbanco},
									tipoconta		= {$dados->tipoconta},
									agencia			= '{$dados->agencia}',
									numeroconta		= '{$dados->numeroconta}',
									dataabertura	= '{$dados->dataabertura}',
									reciclar 		=  false
									WHERE coddadobancariocadastro = {$dados->coddadobancariocadastro}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(DadosBancariosCadastrosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('dadosbancarioscadastros')} 
									WHERE coddadobancariocadastro = {$dados->coddadobancariocadastro}
									" );
	
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(DadosBancariosCadastrosVO $dados) {
        if (empty($dados->coddadobancariocadastro)) {
            $dados->coddadobancariocadastro = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("coddadobancariocadastro", "codcadastro", "dataabertura"));

        $this->alterarDadosAMF($dados);

        return $dados->coddadobancariocadastro;

    }
    public function excluir(DadosBancariosCadastrosVO $dados) {
        $dados->mandatoryProp(array("coddadobancariocadastro"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("dadosbancarioscadastros")}
									WHERE coddadobancariocadastro = {$dados->coddadobancariocadastro} ");
        //return $obQuery->getObjetoDados();
    }
}
