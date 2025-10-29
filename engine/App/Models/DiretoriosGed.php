<?php

class DiretoriosGed extends ADAO
{

    public function listarDadosAMF(DiretoriosGedVO $dados = null)
    {
        $this->sql = " SELECT dg.coddiretorioged as id,
                        coalesce((SELECT dp.nome FROM {$this->getSchema("diretoriosged")} dp WHERE dp.coddiretorioged = dg.coddiretoriopai ) ,'Raiz') AS diretoriopai,
                        dg.*
                        FROM {$this->getSchema('diretoriosged')} dg WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND dg.coddiretorioged = {$dados->id} ";
        }

        if (!empty($dados->coddiretorioged)) {
            $this->sql .= " AND dg.coddiretorioged = {$dados->coddiretorioged} ";
        }

        if (!empty($dados->notcoddiretoriopai)) {
            $this->sql .= " AND dg.coddiretorioged <> {$dados->notcoddiretoriopai} ";
        }

        if (!empty($dados->coddiretoriopai)) {
            $this->sql .= " AND dg.coddiretoriopai = {$dados->coddiretoriopai} ";
        }

        if (!empty($dados->nome)) {
            $this->sql .= " AND dg.nome ILIKE '%{$dados->nome}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND dg.inativar = true ";
            } else {
                $this->sql .= " AND dg.inativar = false ";
            }
        }
        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY dg.nome ASC";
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

    public function inserirDadosAMF(DiretoriosGedVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(coddiretorioged) AS proximocodigo FROM {$obQuery->getSchema('diretoriosged')} i WHERE i.nome is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('diretoriosged')}(coddiretorioged, nome) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(coddiretorioged),0)) AS proximocodigo FROM {$obQuery->getSchema('diretoriosged')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(DiretoriosGedVO $dados)
    {
        $this->setTable($this->getSchema("diretoriosged"));

        $this->setFieldAndValue("coddiretoriopai", $dados->coddiretoriopai, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddiretorioged", $dados->coddiretorioged, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(DiretoriosGedVO $dados)
    {
        if (empty($dados->coddiretorioged)) {
            $dados->coddiretorioged = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(["nome", "coddiretorioged"]);

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(DiretoriosGedVO $dados)
    {
        $dados->mandatoryProp(["coddiretorioged"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("diretoriosged")} WHERE coddiretorioged = {$dados->coddiretorioged} ");
    }

    public function toggleInativar(DiretoriosGedVO $dados)
    {
        $dados->mandatoryProp(["coddiretorioged", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("diretoriosged"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddiretorioged", $dados->coddiretorioged, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(DiretoriosGedVO $dados = null)
    {
        $this->sql = "SELECT count(coddiretorioged) FROM {$this->getSchema("diretoriosged")} WHERE 1=1 ";

        if (!empty($dados->coddiretorioged)) {
            $this->sql .= " AND coddiretorioged = {$dados->coddiretorioged} ";
        }

        if (!empty($dados->id)) {
            $this->sql .= " AND coddiretorioged = {$dados->id} ";
        }

        if (!empty($dados->coddiretoriopai)) {
            $this->sql .= " AND coddiretoriopai = {$dados->coddiretoriopai} ";
        }

        if (!empty($dados->notcoddiretoriopai)) {
            $this->sql .= " AND coddiretorioged <> {$dados->notcoddiretoriopai} ";
        }

        if (!empty($dados->nome)) {
            $this->sql .= " AND nome ILIKE '%{$dados->nome}%' ";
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

    public function listarDadosArvore(DiretoriosGedFilterVO $dados = null)
    {
        $sql = " SELECT ";

        if (!empty($dados->codcadastro)) {
            $sql .= " (SELECT count(codarquivoged) FROM {$this->getSchema('arquivosged')}
                    WHERE codcadastro = {$dados->codcadastro} AND coddiretorioged = dg.coddiretorioged) as countfiles, ";
        }

        $sql .= "
                 coddiretorioged as id,
                 *
                 FROM {$this->getSchema('diretoriosged')} dg
                 WHERE dg.inativar = false ";

        if (!empty($dados->codcadastro)) {
            // não eficiente, pois a lista entra em uma chamada recursiva.
            // $sql .= " AND dg.coddiretorioged IN
            //                     (SELECT coddiretorioged FROM {$this->getSchema('arquivosged')}
            //                             WHERE codcadastro = {$dados->codcadastro}
            //                                 GROUP BY coddiretorioged ) ";
        }

        $sql .= " ORDER BY dg.coddiretoriopai DESC, dg.nome ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

}
