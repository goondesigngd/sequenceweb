<?php

class AcoesTabelasGenericas extends ADAO
{

    const LOCALACAO_LISTAGEM = 1;
    const LOCALACAO_FORMULARIO = 2;
    const LOCALACAO_API = 3;

    const FUNCAOACAO_IMPRESSAO = 1;
    const FUNCAOACAO_COMANDO = 2;

    public function listarDadosAMF(AcoesTabelasGenericasVO $dados = null)
    {

        $sql = " SELECT
				 p.codacaotabelagenerica as id,
				 p.*
				 FROM  {$this->getSchema('acoestabelasgenericas')} p
				 WHERE 1=1 ";

        if (!empty($dados->codtabelagenerica)) {
            $sql .= " AND p.codtabelagenerica = {$dados->codtabelagenerica} ";
        }

        if (!empty($dados->codacaotabelagenerica)) {
            $sql .= " AND p.codacaotabelagenerica = {$dados->codacaotabelagenerica} ";
        }

        $sql .= " ORDER BY ordem ASC, codacaotabelagenerica ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(AcoesTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array("codtabelagenerica"));

        $sql = " SELECT
				 p.*
				 FROM  {$this->getSchema('acoestabelasgenericas')} p
				 WHERE inativar = false
                 AND p.codtabelagenerica = {$dados->codtabelagenerica} ";

        if (!empty($dados->codacaotabelagenerica)) {
            $sql .= " AND p.codacaotabelagenerica = {$dados->codacaotabelagenerica} ";
        }

        if (!empty($dados->localacao)) {
            $sql .= " AND p.localacao = {$dados->localacao} ";
        }

        if (!empty($dados->funcaoacao)) {
            $sql .= " AND p.funcaoacao = {$dados->funcaoacao} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND p.descricao = '{$dados->descricao}'";
        }

        if (!empty($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY ordem ASC ";

        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    //utilizado na inclusao de registro dos forms de eventos
    public function getFieldIfExists(AcoesTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array("codtabelagenerica", "descricao"));

        $sql = " SELECT
                 p.*
                 FROM  {$this->getSchema('acoestabelasgenericas')} p
                 WHERE 1=1 ";

        //if (!empty($dados -> codacaotabelagenerica)) {
        $sql .= " AND p.codtabelagenerica = {$dados->codtabelagenerica} ";
        //}

        $sql .= " AND p.descricao = '{$dados->descricao}'";

        //$sql .= " ORDER BY codacaotabelagenerica ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(AcoesTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array('codtabelagenerica'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("acoestabelasgenericas"));
        $obQuery->setFieldAndValue("descricao", null);
        $obQuery->setFieldAndValue("codtabelagenerica", $dados->codtabelagenerica, QueryManager::$tipo_number);
        $obQuery->setReturningFields(array("codacaotabelagenerica"), array("codacaotabelagenerica"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());

    }

    /**
     * Retorna último campo da tabela generica.
     */
    public function getNextFieldOrder(AcoesTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array('codtabelagenerica'));

        $sql = " SELECT
                COALESCE(MAX(ordem),0)+1 AS ordem
                 FROM  {$this->getSchema('acoestabelasgenericas')} p
				 WHERE p.codtabelagenerica = {$dados->codtabelagenerica} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // Checa a existência de descricao duplicado
    public function checkExistentName(AcoesTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array('descricao', 'codtabelagenerica'));

        $arr = $this->select("SELECT descricao FROM {$this->getSchema('acoestabelasgenericas')}
                                WHERE descricao = '{$dados->descricao}'
								AND codtabelagenerica = {$dados->codtabelagenerica}
								AND codacaotabelagenerica != {$dados->codacaotabelagenerica} ");

        return (getCounter($arr) > 0);

    }

    public function alterarDadosAMF(AcoesTabelasGenericasVO $dados)
    {

        if (empty($dados->ordem)) {
            $dados->ordem = $this->getNextFieldOrder($dados)[0]->ordem;
        }

        if (!empty($dados->descricao) && $this->checkExistentName($dados)) {
            throw new SequenceException("Este descricao já está em uso em outra ação desta tabela.");
        }

        $this->setTable($this->getSchema("acoestabelasgenericas"));
        $this->setFieldAndValue("localacao", $dados->localacao, QueryManager::$tipo_number);
        $this->setFieldAndValue("funcaoacao", $dados->funcaoacao, QueryManager::$tipo_number);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char);
        $this->setFieldAndValue("comando", $dados->comando, QueryManager::$tipo_char);
        $this->setFieldAndValue("ordem", $dados->ordem, QueryManager::$tipo_number);
        $this->setFieldAndValue("dataalteracao", $this->getCurrentDate(), QueryManager::$tipo_char);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool);

        $this->setFieldAndValueWhereCondition("codacaotabelagenerica", $dados->codacaotabelagenerica, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        // Reordenacao de campos
        $this->executeSql("select {$this->getSchema()}.ordena_acoestabelasgenericas({$dados->codtabelagenerica},{$dados->codacaotabelagenerica},{$dados->ordem})");

        return $this->getObjetoDados();
    }

    public function deletarDadosAMF(AcoesTabelasGenericasVO $dados)
    {

        $this->delete("DELETE FROM  {$this->getSchema('acoestabelasgenericas')}
									WHERE codacaotabelagenerica = {$dados->codacaotabelagenerica}
									AND codtabelagenerica = {$dados->codtabelagenerica}");

        return $this->getObjetoDados();

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(AcoesTabelasGenericasVO $dados)
    {
        if (empty($dados->codacaotabelagenerica)) {
            $dados->codacaotabelagenerica = $this->inserirDadosAMF($dados)->codacaotabelagenerica;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "funcaoacao", "codtabelagenerica", "localacao"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    public function excluir(AcoesTabelasGenericasVO $dados)
    {
        $dados->mandatoryProp(array("codacaotabelagenerica"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("acoestabelasgenericas")}
									WHERE codacaotabelagenerica = {$dados->codacaotabelagenerica} ");

    }

}
