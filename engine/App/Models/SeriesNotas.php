<?php

class SeriesNotas extends ADAO {

    const TIPO_NFE = 1;
    const TIPO_NFSE = 2;
    const TIPO_CONTINUO = 3;

    public function listarDadosAMF(SeriesNotasVO $dados = null) {
        $this->sql = " SELECT s.codserienota as id, 
                        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = s.codloja AND reciclar = false  LIMIT 1) AS loja, 
                        s.* 
                        FROM {$this->getSchema("seriesnotas")} s 
                        WHERE s.reciclar = false ";

        if (!empty($dados->id)) {
            $this->sql .= " AND s.codserienota = {$dados->id} ";
        }

        if (!empty($dados->codserienota)) {
            $this->sql .= " AND s.codserienota = {$dados->codserienota} ";
        }

        if (!empty($dados->numserie)) {
            $this->sql .= " AND s.numserie = '{$dados->numserie}' ";
        }

        if (!empty($dados->tipo)) {
            $this->sql .= " AND s.tipo = {$dados->tipo} ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND s.inativar = true ";
            } else {
                $this->sql .= " AND s.inativar = false ";
            }
        }
        
        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY s.numserie ASC";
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

    public function inserirDadosAMF(SeriesNotasVO $dados = null) {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codserienota) AS proximocodigo
												FROM {$obQuery->getSchema("seriesnotas")} p
												WHERE p.numserie is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("seriesnotas")}(
            									codserienota, numserie)
    											VALUES (null,null)  ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codserienota),0)) AS proximocodigo
												FROM {$obQuery->getSchema("seriesnotas")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(SeriesNotasVO $dados) {
        $this->setTable($this->getSchema("seriesnotas"));

        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("numserie", $dados->numserie, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("modelonf", $dados->modelonf, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("lotede", $dados->lotede, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("loteate", $dados->loteate, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("proximanota", $dados->proximanota, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipo", $dados->tipo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codserienota", $dados->codserienota, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function deletarDadosAMF(SeriesNotasVO $dados) {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("seriesnotas")} WHERE codserienota = {$dados->codserienota} ");
        return $obQuery->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(SeriesNotasVO $dados) {
        if (empty($dados->codserienota)) {
            $dados->codserienota = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("numserie", "codserienota"));

        $this->alterarDadosAMF($dados);

        return $dados->codserienota;

    }

    public function excluir(SeriesNotasVO $dados) {
        $dados->mandatoryProp(array("codserienota"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("seriesnotas")} WHERE codserienota = {$dados->codserienota} ");
    }

    public function toggleInativar(SeriesNotasVO $dados) {
        $dados->mandatoryProp(["codserienota", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("seriesnotas"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codserienota", $dados->codserienota, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(SeriesNotasVO $dados = null) {
        $this->sql = "SELECT count(codserienota) FROM {$this->getSchema("seriesnotas")} WHERE reciclar = false ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codserienota = {$dados->id} ";
        }

        if (!empty($dados->codserienota)) {
            $this->sql .= " AND codserienota = {$dados->codserienota} ";
        }

        if (!empty($dados->numserie)) {
            $this->sql .= " AND numserie = '{$dados->numserie}' ";
        }

        if (!empty($dados->tipo)) {
            $this->sql .= " AND tipo = {$dados->tipo} ";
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
