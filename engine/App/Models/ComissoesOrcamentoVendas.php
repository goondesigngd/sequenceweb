<?php

class ComissoesOrcamentoVendas extends ADAO
{

    public function getAll(ComissoesOrcamentoVendasVO $dados)
    {

        $dados->mandatoryProp(["codorcamentovenda"]);

        $this->sql = " SELECT
        dov.codcomissaoorcamentovenda as id,
        (SELECT razao FROM {$this->getSchema("fornecedores")} WHERE codfornecedor = dov.codcomissionado ) AS comissionado,
        (SELECT descricao FROM {$this->getSchema("grupocolaboradores")} WHERE codgrupocolaborador = dov.codgrupocolaborador ) AS grupocolaborador,
        *
        FROM {$this->getSchema('comissoesorcamentovendas')} dov
        WHERE dov.codorcamentovenda = {$dados->codorcamentovenda}";

        if (!empty($dados->codcomissionado)) {

            $this->sql .= " AND codcomissionado = {$dados->codcomissionado} ";

        }

        $this->sql .= "ORDER BY dov.codcomissaoorcamentovenda ASC";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // public function getTotalPercDescontoGrupoColab(DescontosOrcamentoVendasVO $dados)
    // {

    //     $dados->mandatoryProp(["codorcamentovenda", "codgrupocolaborador"]);

    //     $this->sql = " SELECT
    //     coalesce(sum(percdesconto),0) as somapercdesconto
    //     FROM {$this->getSchema('descontosorcamentovendas')} dov
    //     WHERE dov.codorcamentovenda = {$dados->codorcamentovenda}
    //     AND codgrupocolaborador = {$dados->codgrupocolaborador} ";

    //     parent::select($this->sql);

    //     return parent::getObjetoDados();
    // }

    // public function getTotalDescontoOrcamento(DescontosOrcamentoVendasVO $dados)
    // {

    //     $dados->mandatoryProp(["codorcamentovenda"]);

    //     $this->sql = " SELECT
    //     coalesce(sum(valordesconto),0) as somavalordesconto
    //     FROM {$this->getSchema('descontosorcamentovendas')} dov
    //     WHERE dov.codorcamentovenda = {$dados->codorcamentovenda} ";

    //     parent::select($this->sql);

    //     return parent::getObjetoDados();
    // }

    public function inserirDadosAMF(ComissoesOrcamentoVendasVO $dados)
    {

        $dados->mandatoryProp(["codorcamentovenda"]);

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("comissoesorcamentovendas"));
        $obQuery->setFieldAndValue("codorcamentovenda", $dados->codorcamentovenda, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("formacalculo", $dados->formacalculo, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codcomissionado", $dados->codcomissionado, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codgrupocolaborador", $dados->codgrupocolaborador, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("percentual", $dados->percentual, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("datacriacao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $obQuery->setFieldAndValue("horacriacao", $this->getCurrentTime(), QueryManager::$tipo_time);

        $obQuery->setReturningFields(array("codcomissaoorcamentovenda"), array("proximocodigo"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ComissoesOrcamentoVendasVO $dados)
    {
        $dados->mandatoryProp(["formacalculo", "codgrupocolaborador", "codcomissionado"]);

        $this->inserirDadosAMF($dados);

        return $dados;

    }

    public function excluir(ComissoesOrcamentoVendasVO $dados)
    {
        $dados->mandatoryProp(["codcomissaoorcamentovenda", "codorcamentovenda"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("comissoesorcamentovendas")}
                                WHERE codcomissaoorcamentovenda = {$dados->codcomissaoorcamentovenda}
                                AND codorcamentovenda = {$dados->codorcamentovenda} ");
    }

    public function excluirTodos(ComissoesOrcamentoVendasVO $dados)
    {
        $dados->mandatoryProp(["codorcamentovenda"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("comissoesorcamentovendas")}
                                WHERE codorcamentovenda = {$dados->codorcamentovenda} ");
    }

}
