<?php

class AditivoSimuladorRentabilidade extends ADAO
{

    public function listarDadosAMF(AditivoSimuladorRentabilidadeVO $dados = null)
    {

        $this->sql = " SELECT codaditivosimuladorrentabilidade as id,
                        *
                        FROM {$this->getSchema('aditivossimuladorrentabilidade')} oai WHERE 1=1 ";

        if (!empty($dados->codaditivosimuladorrentabilidade)) {
            $this->sql .= " AND codaditivosimuladorrentabilidade = {$dados->codaditivosimuladorrentabilidade} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND oai.inativar = true ";
            } else {
                $this->sql .= " AND oai.inativar = false ";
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

    public function inserirDadosAMF(AditivoSimuladorRentabilidadeVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("aditivossimuladorrentabilidade"));
        $obQuery->setReturningFields(array("codaditivosimuladorrentabilidade"), array("proximocodigo"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(AditivoSimuladorRentabilidadeVO $dados)
    {

        $this->setTable($this->getSchema("aditivossimuladorrentabilidade"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tipocalculo", $dados->tipocalculo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("percentual", $dados->percentual, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorfixo", $dados->valorfixo, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codaditivosimuladorrentabilidade", $dados->codaditivosimuladorrentabilidade, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(AditivoSimuladorRentabilidadeVO $dados)
    {
        if (empty($dados->codaditivosimuladorrentabilidade)) {
            $dados->codaditivosimuladorrentabilidade = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codaditivosimuladorrentabilidade"));

        $this->alterarDadosAMF($dados);

        return $dados->codaditivosimuladorrentabilidade;

    }

    public function excluir(AditivoSimuladorRentabilidadeVO $dados)
    {
        $dados->mandatoryProp(array("codaditivosimuladorrentabilidade"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("aditivossimuladorrentabilidade")} WHERE codaditivosimuladorrentabilidade = {$dados->codaditivosimuladorrentabilidade} ");
    }

    public function toggleInativar(AditivoSimuladorRentabilidadeVO $dados)
    {
        $dados->mandatoryProp(["codaditivosimuladorrentabilidade", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("aditivossimuladorrentabilidade"));
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValueWhereCondition("codaditivosimuladorrentabilidade", $dados->codaditivosimuladorrentabilidade, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(AditivoSimuladorRentabilidadeVO $dados = null)
    {
        $this->sql = "SELECT getCounter(codaditivosimuladorrentabilidade) FROM {$this->getSchema("aditivossimuladorrentabilidade")} WHERE 1=1 ";

        if (!empty($dados->codaditivosimuladorrentabilidade)) {
            $this->sql .= " AND codaditivosimuladorrentabilidade = {$dados->codaditivosimuladorrentabilidade} ";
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
