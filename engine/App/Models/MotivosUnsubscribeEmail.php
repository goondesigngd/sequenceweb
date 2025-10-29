<?php

class MotivosUnsubscribeEmail extends ADAO
{

    public function listarDadosAMF(MotivosUnsubscribeEmailVO $dados = null)
    {

        $this->sql = " SELECT codmotivounsubscribemail as id, * FROM {$this->getSchema("motivosunsubscribeemail")}
								WHERE reciclar = false ";

        if (!empty($dados->codmotivounsubscribemail)) {
            $this->sql .= " AND codmotivounsubscribemail = {$dados->codmotivounsubscribemail} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY descricao ASC";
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

    public function inserirDadosAMF(MotivosUnsubscribeEmailVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codmotivounsubscribemail) AS proximocodigo
												FROM {$obQuery->getSchema("motivosunsubscribeemail")} p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("motivosunsubscribeemail")}(
            									codmotivounsubscribemail, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codmotivounsubscribemail),0)) AS proximocodigo
												FROM {$obQuery->getSchema("motivosunsubscribeemail")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(MotivosUnsubscribeEmailVO $dados)
    {

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("motivosunsubscribeemail"));
        $obQuery->setFieldAndValue("descricao", $dados->descricao);
        $obQuery->setFieldAndValue("inativar", $dados->inativar);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codmotivounsubscribemail", $dados->codmotivounsubscribemail);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(MotivosUnsubscribeEmailVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $MotivosUnsubscribeEmailVO = new MotivosUnsubscribeEmailVO();
                $MotivosUnsubscribeEmailVO->codmotivounsubscribemail = $dados->selects[$i];
                $this->excluir($MotivosUnsubscribeEmailVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    /**
     * Funcao usada pelo HMTL
     */
    public function excluir(MotivosUnsubscribeEmailVO $dados)
    {

        $dados->mandatoryProp(array("codmotivounsubscribemail"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("motivosunsubscribeemail")}
								WHERE codmotivounsubscribemail = {$dados->codmotivounsubscribemail} ");

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(MotivosUnsubscribeEmailVO $dados)
    {
        if (empty($dados->codmotivounsubscribemail)) {
            $dados->codmotivounsubscribemail = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codmotivounsubscribemail"));

        $this->alterarDadosAMF($dados);

        return $dados->codmotivounsubscribemail;

    }

    public function toggleInativar(MotivosUnsubscribeEmailVO $dados) {
        $dados->mandatoryProp(["codmotivounsubscribemail", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("motivosunsubscribeemail"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codmotivounsubscribemail", $dados->codmotivounsubscribemail, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(MotivosUnsubscribeEmailVO $dados = null)
    {

        $this->sql = "SELECT count(codmotivounsubscribemail) FROM {$this->getSchema("motivosunsubscribeemail")} WHERE reciclar = false ";

        if (!empty($dados->codmotivounsubscribemail)) {
            $this->sql .= " AND codmotivounsubscribemail = {$dados->codmotivounsubscribemail} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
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
