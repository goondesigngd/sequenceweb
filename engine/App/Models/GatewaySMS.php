<?php

class GatewaySMS extends ADAO {

	public function listarDadosAMF(GatewaySMSVO $dados) {

		$dados -> mandatoryProp(array("codloja"));

		$this -> sql = "SELECT * FROM {$this->getSchema("gatewaysms")}
								WHERE reciclar = false 
								AND codloja = {$dados->codloja}";

		if (!empty($dados->codgatewaysms)) {
			$this->sql .= " AND codgatewaysms = {$dados->codgatewaysms} ";
		}

		$this -> sql .= " ORDER BY api ASC, ambiente ASC  ";

		parent::select($this -> sql);

		return parent::getObjetoDados();

	}

	public function listToServices(GatewaySMSVO $dados) {

		$dados -> mandatoryProp(array("codloja"));

		$this -> sql = "SELECT * FROM {$this->getSchema("gatewaysms")}
								WHERE reciclar = false 
								AND inativar = false 
								AND codloja = {$dados->codloja} ";

		parent::select($this -> sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(GatewaySMSVO $dados) {

		$dados -> mandatoryProp(array("codloja"));

		$this -> setTable($this -> getSchema("gatewaysms"));
		$this -> setFieldAndValue("codloja", $dados -> codloja, QueryManager::$tipo_number);
		$this -> setReturningFields(array("codgatewaysms"), array("proximocodigo"));

		return $this -> getNewCodeByInsert();
	}

	public function alterarDadosAMF(GatewaySMSVO $dados) {

		//$dados -> descricao = TrataCaracteres::caracteresParaBanco($dados -> descricao);

		$this -> setTable($this -> getSchema("gatewaysms"));
		$this -> setFieldAndValue("codloja", $dados -> codloja, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("codgateway", $dados -> codgateway, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("usuario", $dados -> usuario, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("senha", $dados -> senha, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("token", $dados -> token, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("ambiente", $dados -> ambiente, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("api", $dados -> api, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("inativar", $dados -> inativar, QueryManager::$tipo_bool, $this -> emptyRec);
		$this -> setFieldAndValue("reciclar", 'false');
		$this -> setFieldAndValueWhereCondition("codgatewaysms", $dados -> codgatewaysms);

		$this -> update($this -> getPreparedUpdateStatement());

		return $this -> getObjetoDados();
	}

	public function deletarDadosAMF(GatewaySMSVO $dados) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados(" DELETE FROM {$obQuery->getSchema("gatewaysms")} 
								  WHERE codgatewaysms = {$dados->codgatewaysms} ");

		return $obQuery -> getObjetoDados();

	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(GatewaySMSVO $dados) {
        if (empty($dados->codgatewaysms)) {
            $dados->codgatewaysms = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codgatewaysms", "codloja"));

        $this->alterarDadosAMF($dados);

        return $dados->codgatewaysms;

    }
    public function excluir(GatewaySMSVO $dados) {
        $dados->mandatoryProp(array("codgatewaysms"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("gatewaysms")}
									WHERE codgatewaysms = {$dados->codgatewaysms} ");
        //return $obQuery->getObjetoDados();
    }

}
