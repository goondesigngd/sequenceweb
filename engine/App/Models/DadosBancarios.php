<?php

class DadosBancarios extends ADAO {
	
	public function listarDadosAMF(DadosBancariosVO $dados = null) {
		$this->sql = " SELECT
						(SELECT descricao FROM {$this->getSchema('bancos')} WHERE codbanco = db.codbanco) AS nomebanco,
						((SELECT descricao FROM {$this->getSchema('bancos')} WHERE codbanco = db.codbanco)||' '||db.agencia||' / '||db.numeroconta) as descricao,
						db.coddadobancario as id, 
						db.*
						FROM {$this->getSchema('dadosbancarios')} db
						WHERE reciclar = false ";

		if (!empty($dados->coddadobancario)) {
			$this->sql .= " AND db.coddadobancario = {$dados->coddadobancario} ";
		}

		if (!empty($dados->codbanco)) {
			$this->sql .= " AND db.codbanco = {$dados->codbanco} ";
		}

		if (!empty($dados->tipoconta)) {
			$this->sql .= " AND db.tipoconta = {$dados->tipoconta} ";
		}

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND db.inativar = true ";
            } else {
                $this->sql .= " AND db.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY nomebanco ASC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

		parent::select($this->sql);

		return parent::getObjetoDados();
	}
	
	public function inserirDadosAMF(DadosBancariosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(coddadobancario) AS proximocodigo
												FROM {$obQuery->getSchema('dadosbancarios')} db
												WHERE db.agencia is null 
												AND db.coddadobancario is null
												AND db.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('dadosbancarios')}(
            									coddadobancario, agencia)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(coddadobancario),0)) AS proximocodigo
												FROM {$obQuery->getSchema('dadosbancarios')} " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(DadosBancariosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->codbanco = TrataCaracteres::controleValorZerado ( $dados->codbanco );
		
		$obQuery->updateDados ( "
									UPDATE {$obQuery->getSchema('dadosbancarios')} SET 
									codbanco		= {$dados->codbanco},
									tipoconta		= {$dados->tipoconta},
									agencia			= '{$dados->agencia}',
									dvagencia       = '{$dados->dvagencia}',
									numeroconta		= '{$dados->numeroconta}',
									dv				= '{$dados->dv}',
									dataabertura	= '{$dados->dataabertura}',
									carteira		= '{$dados->carteira}',
									tabela			= '{$dados->tabela}',
									instrucoes		= '{$dados->instrucoes}',
									extencao		= '{$dados->extencao}',
									reciclar 		=  false
									WHERE coddadobancario = {$dados->coddadobancario}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(DadosBancariosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('dadosbancarios')} 
									WHERE coddadobancario = {$dados->coddadobancario}
									" );
	
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewDadosBancarios(DadosBancariosVO $dados) {
        if (empty($dados->coddadobancario)) {
            $dados->coddadobancario = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("coddadobancario", "codbanco", "dataabertura"));

        $this->alterarDadosAMF($dados);

        return $dados->coddadobancario;

    }
    public function excluir(DadosBancariosVO $dados) {
        $dados->mandatoryProp(array("coddadobancario"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("dadosbancarios")}
									WHERE coddadobancario = {$dados->coddadobancario} ");
        //return $obQuery->getObjetoDados();
    }

    public function countData(DadosBancariosVO $dados = null)
    {

        $this->sql = "SELECT count(coddadobancario) FROM {$this->getSchema("dadosbancarios")} WHERE reciclar = false ";

        if (!empty($dados->codindicacao)) {
            $this->sql .= " AND coddadobancario = {$dados->coddadobancario} ";
        }

		if (!empty($dados->codbanco)) {
			$this->sql .= " AND codbanco = {$dados->codbanco} ";
		}

		if (!empty($dados->tipoconta)) {
			$this->sql .= " AND tipoconta = {$dados->tipoconta} ";
		}

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
}