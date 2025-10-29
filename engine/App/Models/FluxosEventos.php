<?php

class FluxosEventos extends ADAO
{

    public function listarDadosAMF(FluxosEventosVO $dados)
    {
        $dados->mandatoryProp(array("codevento"));

        $this->sql = "SELECT
        codfluxoevento as id,
        (SELECT descricao FROM {$this->getSchema("tabelasgenericas")} WHERE codtabelagenerica = fe.codtabelagenerica ) as tabelagenerica,
        fe.*
         FROM {$this->getSchema("fluxoseventos")} fe
								WHERE codevento = {$dados->codevento}";

        if (!empty($dados->codfluxoevento)) {
            $this->sql .= " AND codfluxoevento = {$dados->codfluxoevento} ";
        }

        $this->sql .= " ORDER BY codfluxoevento ASC  ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(FluxosEventosVO $dados)
    {

        $dados->mandatoryProp(array("codevento"));

        $this->setTable($this->getSchema("fluxoseventos"));
        $this->setFieldAndValue("codevento", $dados->codevento, QueryManager::$tipo_number);
        $this->setReturningFields(array("codfluxoevento"), array("proximocodigo"));

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(FluxosEventosVO $dados)
    {

        $this->setTable($this->getSchema("fluxoseventos"));
        $this->setFieldAndValue("codtabelagenerica", $dados->codtabelagenerica, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("permitemultiplos", $dados->permitemultiplos, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("registrominimo", $dados->registrominimo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("registromaximo", $dados->registromaximo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codfluxoevento", $dados->codfluxoevento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(FluxosEventosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('fluxoseventos')}
								  WHERE codfluxoevento = {$dados->codfluxoevento}
								  AND codevento = {$dados->codevento} ");
        return $obQuery->getObjetoDados();

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(FluxosEventosVO $dados)
    {

        if (empty($dados->codfluxoevento)) {

            $dados->mandatoryProp(array("codtabelagenerica"));
            $dados->codfluxoevento = $this->inserirDadosAMF($dados)->codfluxoevento;
        }

        // if (empty($dados->inativar)) {
        //     $dados->inativar = 'f';
        // }

        $dados->mandatoryProp(array("codfluxoevento", "codevento", "codtabelagenerica"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    public function excluir(FluxosEventosVO $dados)
    {
        $dados->mandatoryProp(array("codfluxoevento"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("fluxoseventos")}
									WHERE codfluxoevento = {$dados->codfluxoevento} ");

    }

}
