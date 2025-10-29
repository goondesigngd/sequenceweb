<?php

class CadastrosRelacionados extends ADAO
{

    public function listarDadosAMF(CadastrosRelacionadosVO $dados)
    {

        if (empty($dados->codcadastrorelacionado)) {
            $dados->mandatoryProp(array("codrelacionado"));
        }

        $sql = " SELECT
                 *,
                 cr.codcadastrorelacionado as id,
                 (select nome from {$this->getSchema('cadastros')} where codcadastro = cr.codcadastro ) as nome
                 FROM {$this->getSchema('cadadastrosrelacionados')} cr
                 WHERE 1=1 ";

        if (!empty($dados->codrelacionado)) {
            $sql .= " AND cr.codrelacionado = {$dados->codrelacionado}  ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND cr.codcadastrorelacionado = {$dados->id}  ";
        }

        if (!empty($dados->codcadastrorelacionado)) {
            $sql .= " AND cr.codcadastrorelacionado = {$dados->codcadastrorelacionado}  ";
        }

        $sql .= " ORDER BY cr.codcadastrorelacionado ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(CadastrosRelacionadosVO $dados)
    {

        $dados->mandatoryProp(array('codrelacionado'));

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("cadadastrosrelacionados"));
        $obQuery->setFieldAndValue("codrelacionado", $dados->codrelacionado, QueryManager::$tipo_number);
        $obQuery->setReturningFields(array("codcadastrorelacionado"), array('proximocodigo'));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());

    }

    public function alterarDadosAMF(CadastrosRelacionadosVO $dados)
    {

        $obQuery = new QueryManager();

        $this->setTable($this->getSchema("cadadastrosrelacionados"));

        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codcadastrorelacionado", $dados->codcadastrorelacionado, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(CadastrosRelacionadosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('cadadastrosrelacionados')}
									WHERE codcadastrorelacionado = {$dados->codcadastrorelacionado} ");

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(CadastrosRelacionadosVO $dados)
    {
        if (empty($dados->codcadastrorelacionado)) {
            $dados->codcadastrorelacionado = $this->inserirDadosAMF($dados)->proximocodigo;
            $dados->id = $dados->codcadastrorelacionado;
        }

        $dados->mandatoryProp(array("codrelacionado", "codcadastro"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(CadastrosRelacionadosVO $dados)
    {
        $dados->mandatoryProp(array("codcadastrorelacionado"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("cadadastrosrelacionados")}
									WHERE codcadastrorelacionado = {$dados->codcadastrorelacionado} ");

    }

}
