<?php

class HorariosFornecedor extends ADAO
{

    // MÉTODOS SEQUENCE ANGULAR
    public function listarDadosAMF(HorariosFornecedorVO $dados)
    {
        if (empty($dados->codhorariofornecedor)) {
            $dados->mandatoryProp(["codfornecedor"]);
        }

        $this->sql = " SELECT codhorariofornecedor AS id, * FROM {$this->getSchema("horariosfornecedor")} WHERE 1=1 ";

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codhorariofornecedor)) {
            $this->sql .= " AND codhorariofornecedor = {$dados->codhorariofornecedor} ";
        }

        if (!empty($dados->diasemana)) {
            $this->sql .= " AND diasemana = {$dados->diasemana} ";
        }

        $this->sql .= " ORDER BY diasemana, horarioinicial ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(HorariosFornecedorVO $dados)
    {
        $dados->mandatoryProp(['codfornecedor']);

        $this->setTable($this->getSchema("horariosfornecedor"));
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number);
        $this->setReturningFields(["codhorariofornecedor"], ['proximocodigo']);

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(HorariosFornecedorVO $dados)
    {
        $dados->mandatoryProp(["codfornecedor"]);

        $this->setTable($this->getSchema("horariosfornecedor"));
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("diasemana", $dados->diasemana, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("horarioinicial", $dados->horarioinicial, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("horariofinal", $dados->horariofinal, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codhorariofornecedor", $dados->codhorariofornecedor, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
    }

    public function insertNew(HorariosFornecedorVO $dados)
    {
        if (empty($dados->codhorariofornecedor)) {
            $dados->codhorariofornecedor = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(["codhorariofornecedor", "codfornecedor"]);

        $this->alterarDadosAMF($dados);

        return $dados;
    }

    public function excluir(HorariosFornecedorVO $dados)
    {
        $dados->mandatoryProp(["codhorariofornecedor"]);
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("horariosfornecedor")} WHERE codhorariofornecedor = {$dados->codhorariofornecedor} ");
    }

    public function countData(HorariosFornecedorVO $dados)
    {
        if (empty($dados->codhorariofornecedor)) {
            $dados->mandatoryProp(["codfornecedor"]);
        }

        $this->sql = " SELECT count(codhorariofornecedor) FROM {$this->getSchema("horariosfornecedor")} WHERE 1=1 ";

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codhorariofornecedor)) {
            $this->sql .= " AND codhorariofornecedor = {$dados->codhorariofornecedor} ";
        }

        if (!empty($dados->diasemana)) {
            $this->sql .= " AND diasemana = {$dados->diasemana} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function checkConflitoHorario(HorariosFornecedorVO $dados)
    {
        $dados->mandatoryProp(["codfornecedor", "diasemana", "horarioinicial", "horariofinal"]);

        $this->sql = " SELECT count(codhorariofornecedor)
                        FROM {$this->getSchema("horariosfornecedor")}
                        WHERE codfornecedor = {$dados->codfornecedor}
                        AND diasemana = {$dados->diasemana}
                        AND inativar = false
                        AND (
                            '{$dados->horarioinicial}' BETWEEN horarioinicial AND horariofinal
                            OR
                            '{$dados->horariofinal}' BETWEEN horarioinicial AND horariofinal
                        ) ";

        if (!empty($dados->codhorariofornecedor)) {
            $this->sql .= " AND codhorariofornecedor <> {$dados->codhorariofornecedor} ";
        }

        parent::select($this->sql);

        $result = parent::getObjetoDados();

        if (!empty($result[0]->count)) {
            throw new SequenceException("Não foi possível salvar o registro pois ele conflita com outro horário deste fornecedor.");
        }
    }

    public function checkFornecedorAtendeHorario(HorariosFornecedorVO $dados)
    {
        $dados->mandatoryProp(["codfornecedor", "diasemana", "horarioinicial"]);

        $this->sql = " SELECT count(codhorariofornecedor)
                        FROM {$this->getSchema("horariosfornecedor")}
                        WHERE codfornecedor = {$dados->codfornecedor}
                        AND diasemana = {$dados->diasemana}
                        AND inativar = false 
                        AND '{$dados->horarioinicial}' BETWEEN horarioinicial AND horariofinal ";

        parent::select($this->sql);

        $result = parent::getObjetoDados();

        if (empty($result[0]->count)) {
            throw new SequenceException("Não foi possível salvar o registro pois o atendente não trabalha neste horário.");
        }
    }

}
