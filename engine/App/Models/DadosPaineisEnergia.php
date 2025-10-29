<?php

class DadosPaineisEnergia extends ADAO {

    public function listarDadosAMF(DadosPaineisEnergiaVO $dados = null) {
		$dados->mandatoryProp(array("codproduto"));

		$this->sql = "SELECT * FROM {$this->getSchema("dadospaineisenergia")} WHERE 1=1 AND codproduto = {$dados->codproduto} ";

		parent::select($this->sql);

		return parent::getObjetoDados();
    }

    public function inserirDadosAMF(DadosPaineisEnergiaVO $dados) {
        $dados->mandatoryProp(array("codproduto"));

        $this->setTable($this->getSchema("dadospaineisenergia"));
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
        $this->setReturningFields(array("coddadopainelenergia"));

        return $this->getNewCodeByInsert();
    }

    public function alterarDadosAMF(DadosPaineisEnergiaVO $dados) {
        $this->setTable($this->getSchema("dadospaineisenergia"));

        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("potencia", $dados->potencia, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("quantidadepaineis", $dados->quantidadepaineis, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("percdescontopermitido", $dados->percdescontopermitido, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inversor", $dados->inversor, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("valorimposto", $dados->valorimposto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipopadrao", $dados->tipopadrao, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddadopainelenergia", $dados->coddadopainelenergia, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
    }

    public function deletarDadosAMF(DadosPaineisEnergiaVO $dados) {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('dadospaineisenergia')} WHERE coddadopainelenergia = {$dados->coddadopainelenergia} ");
    }

    public function insertNew(DadosPaineisEnergiaVO $dados) {
        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->coddadopainelenergia)) {
            $dados->coddadopainelenergia = $this->inserirDadosAMF($dados)->coddadopainelenergia;
            $this->lastOperation = QueryManager::$insert_op;
        }

        $dados->mandatoryProp(array('coddadopainelenergia', 'codproduto'));
        $this->alterarDadosAMF($dados);

        return $dados->coddadopainelenergia;
    }

    public function excluir(DadosPaineisEnergiaVO $dados) {
        $dados->mandatoryProp(array("coddadopainelenergia"));
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("dadospaineisenergia")} WHERE coddadopainelenergia = {$dados->coddadopainelenergia} ");
    }

    public function obterKit(DadosPaineisEnergiaVO $dados = null) {
		$dados->mandatoryProp(["potencia", "tipopadrao"]);

		$this->sql = "SELECT p.margem, p.inativar, dpe.* 
                        FROM {$this->getSchema("dadospaineisenergia")} dpe 
                        LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = dpe.codproduto 
                        WHERE dpe.potencia >= {$dados->potencia} 
                        AND dpe.tipopadrao = {$dados->tipopadrao} 
                        AND p.inativar = false ";

        $this->sql .= " ORDER BY dpe.potencia ASC LIMIT 1";

		parent::select($this->sql);

		return parent::getObjetoDados();
    }

}
