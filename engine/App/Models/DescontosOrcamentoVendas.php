<?php

class DescontosOrcamentoVendas extends ADAO
{

    public function getAll(DescontosOrcamentoVendasVO $dados)
    {

        $dados->mandatoryProp(["codorcamentovenda"]);

        $this->sql = " SELECT
        dov.coddescontoorcamentovenda as id,
        (SELECT razao FROM {$this->getSchema("fornecedores")} WHERE codfornecedor = dov.codvendedor ) AS vendedor,
        (SELECT descricao FROM {$this->getSchema("grupocolaboradores")} WHERE codgrupocolaborador = dov.codgrupocolaborador ) AS grupocolaborador,
        *
        FROM {$this->getSchema('descontosorcamentovendas')} dov
        WHERE dov.codorcamentovenda = {$dados->codorcamentovenda}
        ORDER BY dov.coddescontoorcamentovenda ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function getTotalPercDescontoGrupoColab(DescontosOrcamentoVendasVO $dados)
    {

        $dados->mandatoryProp(["codorcamentovenda", "codgrupocolaborador"]);

        $this->sql = " SELECT
        coalesce(sum(percdesconto),0) as somapercdesconto
        FROM {$this->getSchema('descontosorcamentovendas')} dov
        WHERE dov.codorcamentovenda = {$dados->codorcamentovenda}
        AND codgrupocolaborador = {$dados->codgrupocolaborador} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function getTotalDescontoOrcamento(DescontosOrcamentoVendasVO $dados)
    {

        $dados->mandatoryProp(["codorcamentovenda"]);

        $this->sql = " SELECT
        coalesce(sum(valordesconto),0) as somavalordesconto
        FROM {$this->getSchema('descontosorcamentovendas')} dov
        WHERE dov.codorcamentovenda = {$dados->codorcamentovenda} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(DescontosOrcamentoVendasVO $dados)
    {

        $dados->mandatoryProp(["codorcamentovenda"]);

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("descontosorcamentovendas"));
        $obQuery->setFieldAndValue("codorcamentovenda", $dados->codorcamentovenda, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("formatodesconto", $dados->formatodesconto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codvendedor", $dados->codvendedor, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codgrupocolaborador", $dados->codgrupocolaborador, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("percdesconto", $dados->percdesconto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valorcalculado", $dados->valorcalculado, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("usuario", $dados->usuario, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("datacriacao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $obQuery->setFieldAndValue("horacriacao", $this->getCurrentTime(), QueryManager::$tipo_time);

        $obQuery->setReturningFields(array("coddescontoorcamentovenda"), array("proximocodigo"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(DescontosOrcamentoVendasVO $dados)
    {
        $dados->mandatoryProp(["formatodesconto", "codgrupocolaborador", "percdesconto", "valordesconto", "valorcalculado", "usuario"]);

        $this->inserirDadosAMF($dados);

        return $dados;

    }

    public function excluir(DescontosOrcamentoVendasVO $dados)
    {
        $dados->mandatoryProp(["coddescontoorcamentovenda", "codorcamentovenda"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("descontosorcamentovendas")}
                                WHERE coddescontoorcamentovenda = {$dados->coddescontoorcamentovenda}
                                AND codorcamentovenda = {$dados->codorcamentovenda} ");
    }

    public function excluirTodos(DescontosOrcamentoVendasVO $dados)
    {
        $dados->mandatoryProp(["codorcamentovenda"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("descontosorcamentovendas")}
                                WHERE codorcamentovenda = {$dados->codorcamentovenda} ");
    }

}
