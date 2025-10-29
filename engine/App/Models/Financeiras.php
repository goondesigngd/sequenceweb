<?php

class Financeiras extends ADAO
{

    public function listarDadosAMF(FinanceirasVO $dados = null)
    {
        $this->sql = "SELECT codfinanceira as id, * FROM {$this->getSchema('financeiras')} WHERE reciclar = false ";

        if (!empty($dados->codfinanceira)) {
            $this->sql .= " AND codfinanceira = {$dados->codfinanceira} ";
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

    public function inserirDadosAMF(FinanceirasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codfinanceira) AS proximocodigo
												FROM {$obQuery->getSchema('financeiras')} a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('financeiras')}(
            									codfinanceira, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codfinanceira),0)) AS proximocodigo
												FROM {$obQuery->getSchema('financeiras')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(FinanceirasVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $obQuery->updateDados("
									UPDATE {$obQuery->getSchema('financeiras')} SET
									descricao 			= '{$dados->descricao}',
									tipo				= {$dados->tipo},
									calculo				= {$dados->calculo},
                                    visivelapi          = '{$dados->visivelapi}',
									inativar 			= '{$dados->inativar}',
									reciclar 			= false
									WHERE codfinanceira 	= {$dados->codfinanceira}
				");

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(FinanceirasVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados("
									DELETE FROM {$obQuery->getSchema('financeiras')}
									WHERE codfinanceira 	= {$dados->codfinanceira}
									");
        return $obQuery->getObjetoDados();

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(FinanceirasVO $dados)
    {
        if (empty($dados->codfinanceira)) {
            $dados->codfinanceira = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codfinanceira"));

        $this->alterarDadosAMF($dados);

        return $dados->codfinanceira;

    }
    public function excluir(FinanceirasVO $dados)
    {
        $dados->mandatoryProp(array("codfinanceira"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("financeiras")}
									WHERE codfinanceira = {$dados->codfinanceira} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(FinanceirasVO $dados)
    {
        $dados->mandatoryProp(["codfinanceira", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("financeiras"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codfinanceira", $dados->codfinanceira, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(FinanceirasVO $dados = null)
    {

        $this->sql = "SELECT count(codfinanceira) FROM {$this->getSchema("financeiras")} WHERE reciclar = false ";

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
