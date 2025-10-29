<?php

class AdicionaisOrcamentoPainelEnergia extends ADAO {

    public function listarDadosAMF(AdicionaisOrcamentoPainelEnergiaVO $dados = null)  {
        $this->sql = " SELECT
			(SELECT descricao FROM {$this->getSchema('produtos')} WHERE codproduto = aope.codproduto) AS produto, 
			aope.codadicionalorcamentopainelenergia AS id,                               
            aope.*
			FROM {$this->getSchema('adicionaisorcamentopainelenergia')} aope 
			WHERE 1=1 ";

        if (!empty($dados->codorcamentopainelenergia)) {
            $this->sql .= " AND aope.codorcamentopainelenergia = {$dados->codorcamentopainelenergia} ";
        }

        if (!empty($dados->codadicionalorcamentopainelenergia)) {
            $this->sql .= " AND aope.codadicionalorcamentopainelenergia = {$dados->codadicionalorcamentopainelenergia} ";
        }

        $this->sql .= " ORDER BY aope.codadicionalorcamentopainelenergia ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(AdicionaisOrcamentoPainelEnergiaVO $dados = null) {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codadicionalorcamentopainelenergia) AS proximocodigo
												FROM {$obQuery->getSchema('adicionaisorcamentopainelenergia')} a
												WHERE a.valortotal is null
												AND a.codadicionalorcamentopainelenergia is null ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('adicionaisorcamentopainelenergia')} (
            									codadicionalorcamentopainelenergia, valortotal)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codadicionalorcamentopainelenergia),0)) AS proximocodigo
												FROM {$obQuery->getSchema('adicionaisorcamentopainelenergia')}  ");

        return $obQuery->getCodigoRegistro();

    }

    public function alterarDadosAMF(AdicionaisOrcamentoPainelEnergiaVO $dados) {
        $this->setTable($this->getSchema("adicionaisorcamentopainelenergia"));

        $this->setFieldAndValue("codorcamentopainelenergia", $dados->codorcamentopainelenergia, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codadicionalorcamentopainelenergia", $dados->codadicionalorcamentopainelenergia);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(AdicionaisOrcamentoPainelEnergiaVO $dados) {
        if (empty($dados->codadicionalorcamentopainelenergia)) {
            $dados->codadicionalorcamentopainelenergia = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        $dados->mandatoryProp(array("codadicionalorcamentopainelenergia", "codorcamentopainelenergia"));

        $this->alterarDadosAMF($dados);

        return $dados->codadicionalorcamentopainelenergia;
    }
    
    public function excluir(AdicionaisOrcamentoPainelEnergiaVO $dados) {
        $dados->mandatoryProp(array("codadicionalorcamentopainelenergia"));
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("adicionaisorcamentopainelenergia")} WHERE codadicionalorcamentopainelenergia = {$dados->codadicionalorcamentopainelenergia} ");
    }
    
    public function deleteByOrcamento(AdicionaisOrcamentoPainelEnergiaVO $dados) {
        $dados->mandatoryProp(array("codorcamentopainelenergia"));
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("adicionaisorcamentopainelenergia")} WHERE codorcamentopainelenergia = {$dados->codorcamentopainelenergia} ");
    }

}
