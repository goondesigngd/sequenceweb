<?php

class PushSubscription extends ADAO {

	public function listarDadosAMF(PushSubscriptionVO $dados = null) {

		$sql = " SELECT 
				 codpushsubscription as id, *,
				 coalesce((select max(usuario) from {$this -> getSchema('usuarios')} where reciclar = false AND codusuario =  ps.codusuario),'site') AS usuario
				 FROM  {$this -> getSchema('pushsubscriptions')}  ps
				 WHERE ps.reciclar = false ";

		if (!empty($dados -> codpushsubscription)) {
			$sql .= " AND ps.codpushsubscription = {$dados->codpushsubscription} ";
		}

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND ps.inativar = true ";
            } else {
                $sql .= " AND ps.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
			$sql .= " ORDER BY ps.dataatualizacao DESC, ps.horaatualizacao DESC, ps.datacadastro DESC, ps.horacadastro DESC , ps.codpushsubscription ASC ";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

		parent::select($sql);

		return parent::getObjetoDados();
	}

	public function listToServices(PushSubscriptionVO $dados) {

		$dados -> mandatoryProp(array("codloja"));

		$sql = " SELECT 
				 *
				 FROM  {$this -> getSchema('pushsubscriptions')}   
				 WHERE reciclar = false ";

		if (!empty($dados -> codpushsubscription)) {
			$sql .= " AND codpushsubscription = {$dados->codpushsubscription} ";
			$this -> lock = false;
		}

		if (!empty($dados -> endpoint)) {
			$sql .= " AND endpoint = '{$dados->endpoint}' ";
			$this -> lock = false;
		}

		if (!empty($dados -> codloja)) {
			$sql .= " AND codloja = {$dados->codloja} ";
			$this -> lock = false;
		}

		if (!empty($dados -> codusuario)) {
			$sql .= " AND codusuario = {$dados->codusuario} ";
			$this -> lock = false;
		}

		if (!empty($dados -> inativar)) {
			$sql .= " AND inativar = '{$dados->inativar}' ";
			$this -> lock = false;
		}

		// 1 = somente visitantes de websites
		// inscricoes de site tem usuario nulo
		if ($dados -> relacao == 1) {
			// se o campo nao for nulo, se houver valor
			$sql .= " AND codusuario is null  ";
			$this -> lock = false;
		}

		// 2 = somente visitantes do sistema
		// inscricoes pelo sistema tem usuario
		if ($dados -> relacao == 2) {
			$sql .= " AND codusuario is not null ";
			$this -> lock = false;
		}

		if ($this -> lock) {
			$this -> sql .= " AND codpushsubscription = 0 ";
		}

		// Para não ficar muito pesado o envio para todas as incrições de uma
		// unica vez, reduzi a quantidade de envios, mas termos que analisar uma forma mais correta de fazer os envios.
		//$sql .= " ORDER BY codpushsubscription ASC ";

		$sql .= " ORDER BY dataatualizacao DESC ";

		$sql .= " LIMIT 10 ";

		parent::select($sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(PushSubscriptionVO $dados = NULL) {

		$obQuery = new QueryManager();

		// $obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codespecificacaoproduto) AS codespecificacaoproduto
		// FROM {$obQuery->getSchema("especificacoesproduto")} p
		// WHERE p.codgrupoespecificacao is null
		// AND p.reciclar = true ");

		$obQuery -> setTable($obQuery -> getSchema("pushsubscriptions"));
		$obQuery -> setFieldAndValue("codpushsubscription", null);
		//$obQuery -> setFieldAndValue("codgrupoespecificacao", null);
		$obQuery -> setReturningFields(array("codpushsubscription"), array("proximocodigo"));

		return $obQuery -> getNewCodeByInsert($obQuery -> getPreparedInsertStatement());

		// $obQuery = new QueryManager();
		//
		// $obQuery -> setSqlVerificaRegistroPerdido(" SELECT MIN(codpushsubscription) AS proximocodigo
		// FROM " . $obQuery -> getSchema('pushsubscriptions') . " a
		// WHERE a.endpoint is null
		// AND a.reciclar = true ");
		//
		// $obQuery -> setSqlGeraProximoCodigo(" INSERT INTO  " . $obQuery -> getSchema('pushsubscriptions') . "(
		// codpushsubscription, endpoint)
		// VALUES (null,null) ");
		//
		// $obQuery -> setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codpushsubscription),0)) AS proximocodigo
		// FROM  " . $obQuery -> getSchema('pushsubscriptions'));
		//
		// return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(PushSubscriptionVO $dados) {

		$dados -> mandatoryProp(array('codloja', 'endpoint', 'auth', 'publickey'));

		$this -> setTable($this -> getSchema("pushsubscriptions"));

		$this -> setFieldAndValue("codloja", $dados -> codloja, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("codusuario", $dados -> codusuario, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("endpoint", $dados -> endpoint, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("auth", $dados -> auth, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("publickey", $dados -> publickey, QueryManager::$tipo_char, $this -> emptyRec);

		$this -> setFieldAndValue("datacadastro", $dados -> datacadastro, QueryManager::$tipo_data, $this -> emptyRec);
		$this -> setFieldAndValue("horacadastro", $dados -> horacadastro, QueryManager::$tipo_time, $this -> emptyRec);
		$this -> setFieldAndValue("dataatualizacao", $dados -> dataatualizacao, QueryManager::$tipo_data, $this -> emptyRec);
		$this -> setFieldAndValue("horaatualizacao", $dados -> horaatualizacao, QueryManager::$tipo_time, $this -> emptyRec);

		$this -> setFieldAndValue("inativar", $dados -> inativar, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("reciclar", 'false');

		$this -> setFieldAndValueWhereCondition("codpushsubscription", $dados -> codpushsubscription, QueryManager::$tipo_number);

		$this -> update($this -> getPreparedUpdateStatement());

		return $this -> getObjetoDados();
	}

	public function deletarDadosAMF(PushSubscriptionVO $dados) {

		$obQuery = new QueryManager();

		$obQuery -> deleteDados("DELETE FROM {$obQuery -> getSchema('pushsubscriptions')} WHERE codpushsubscription = {$dados->codpushsubscription} ");

		return $obQuery -> getObjetoDados();

	}

	public function insertNewPushSubscription(PushSubscriptionVO $dados) {

		$dados -> mandatoryProp(array("endpoint", "publickey", "auth"));

		if (empty($dados -> codloja)) {

			// se nao for informado loja, captura a loja principal

			$dados -> codloja = $this -> queryManager -> getRowByKey("lojas", "codlojafoca", $this -> getCodEmpresa()) -> get("codloja");

			// se nao houver loja, obriga usuario do sistema
			$dados -> mandatoryProp(array("codusuario"), "Nao havendo loja, codigo de usuario é obrigatorio");

		}

		$dados -> mandatoryProp(array("codloja"));

		//********************************************
		//**** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
		//********************************************
		$obQuery = new QueryManager();
		$obQuery -> strartTransaction(__METHOD__);

		$pushSubscriptionVO = new PushSubscriptionVO();
		$pushSubscriptionVO -> codloja = $dados -> codloja;
		$pushSubscriptionVO -> endpoint = $dados -> endpoint;
		$pushSubscriptionVO -> codusuario = $dados -> codusuario;

		$this -> listToServices($pushSubscriptionVO);

		$dados -> codpushsubscription = $this -> getSimpleProp('codpushsubscription');

		$insert = true;

		if ($dados -> codpushsubscription > 0) {
			$this -> lastOperation = QueryManager::$update_op;
			//********************************************
			//********************************************
			//****  APENAS ATUALIZA OS DADOS
			//********************************************
			$insert = false;
			$dados -> dataatualizacao = $this -> utils -> getCurrentDate();
			$dados -> horaatualizacao = $this -> utils -> getCurrentTime();

		} else {

			//********************************************
			//********************************************
			//****  resgatar novo numero de notificacao
			//********************************************
			$this -> lastOperation = QueryManager::$insert_op;
			$dados -> codpushsubscription = $this -> inserirDadosAMF() -> proximocodigo;

			$dados -> datacadastro = $this -> utils -> getCurrentDate();
			$dados -> horacadastro = $this -> utils -> getCurrentTime();

		}

		//********************************************
		//**** GRAVA NOTIFICACAO
		//********************************************
		$this -> forceFieldsEmpty(false);
		$this -> alterarDadosAMF($dados);

		//********************************************
		//**** CONFIRMA ALTERAÇÕES DOS DADOS NO BANCO
		//********************************************

		if ($this -> lastOperation == QueryManager::$insert_op) {
			/* envia notificaçoes de bem vindo para novos cadastrados pesquisando pelo endpoint do navegador*/
			$notificacoes = new Notificacoes();
			$notificacoes -> createWellcomeNotify($pushSubscriptionVO -> endpoint, $pushSubscriptionVO -> codloja, $pushSubscriptionVO -> codusuario);

		}

		$obQuery = new QueryManager();
		$obQuery -> commitTransaction(__METHOD__);

		return $dados;

	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewBlock(PushSubscriptionVO $dados)
    {
        if (empty($dados->codpushsubscription)) {
            $dados->codpushsubscription = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codloja", "codpushsubscription"));

        $this->alterarDadosAMF($dados);

        return $dados->codpushsubscription;

    }
    public function excluir(PushSubscriptionVO $dados)
    {
        $dados->mandatoryProp(array("codpushsubscription"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("pushsubscriptions")}
									WHERE codpushsubscription = {$dados->codpushsubscription} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(PushSubscriptionVO $dados) {
        $dados->mandatoryProp(["codpushsubscription", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("pushsubscriptions"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpushsubscription", $dados->codpushsubscription, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(PushSubscriptionVO $dados = null)
    {

        $sql = "SELECT count(codpushsubscription) FROM {$this->getSchema("pushsubscriptions")} ps WHERE reciclar = false ";

		if (!empty($dados -> codpushsubscription)) {
			$sql .= " AND ps.codpushsubscription = {$dados->codpushsubscription} ";
		}

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND ps.inativar = true ";
            } else {
                $sql .= " AND ps.inativar = false ";
            }
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

}
