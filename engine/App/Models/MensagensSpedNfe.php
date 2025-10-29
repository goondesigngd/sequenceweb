<?php

////////////////////////////////////////////////////
// MensagensSpedNfe - Classe de operacoes PHP
//
// Class para executar operacoes de notas fiscal
// eletrônicas.
//
// Copyright (C) Goon Design and Technology
//
////////////////////////////////////////////////////

/**
 * SpedNfe - transmissao,consulta e cancelamento de notas de âmbito federativo ou municipal
 * @package SpedNfe
 * @author Rodrigo Werlin de Oliveira
 * @copyright 2016 - 2016 Rodrigo Werlin
 */

class MensagensSpedNfe extends ADAO
{

    public static $cstat_autorizado = '100';
    public static $cstat_cancelamento = '101';
    public static $cstat_inutilizacoo = '102';
    public static $cstat_lote_recebido = '103';
    public static $cstat_lote_processado = '104';
    public static $cstat_lote_processando = '105';

    /**
     * 0 = ASSINCRONO = necessita consutla do status a partir de uma nova operacao, travz apenas o recibo
     */
    const METODO_ASSINCRONO = 0;

    /**
     * 1 = SINCRONO
     *  traz o protocolo na mesma operacao de envio, sem necessidade de nova consulta
     *  porem somente alguns servidores disponibilizam este recurso.
     */
    const METODO_SINCRONO = 1;

    public function listarDadosAMF(MensagensSpedNfeVO $dados)
    {
        $this->sql = "SELECT * FROM {$this->getSchema('mensagensspednfe')} WHERE reciclar = false ";

        if (!empty($dados->codmensagenspednfe)) {
            $this->sql .= " AND codmensagenspednfe = {$dados->codmensagenspednfe} ";
        }

        if (!empty($dados->id)) {
            $this->sql .= " AND codmensagenspednfe = {$dados->id} ";
        }

        if (!empty($dados->chavenfe)) {
            $this->sql .= " AND chavenfe = '{$dados->chavenfe}' ";
        }

        if (!empty($dados->codspednfe)) {
            $this->sql .= " AND codspednfe = {$dados->codspednfe} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->numeronf)) {
            $this->sql .= " AND numeronf = {$dados->numeronf} ";
        }

        if (!empty($dados->recibo)) {
            $this->sql .= " AND recibo = '{$dados->numeronf}' ";
        }

        if (!empty($dados->serie)) {
            $this->sql .= " AND serie = '{$dados->serie}' ";
        }

        // if ($this->lock) {
        //     $this->sql .= " AND codspednfe = 0 ";
        // }

        $this->sql .= " ORDER BY codmensagenspednfe ASC";

        if ($dados->limite > 0) {
            $this->sql .= " limit {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listLastMsg(MensagensSpedNfeVO $dados)
    {
        $sql = "SELECT * FROM {$this->getSchema('mensagensspednfe')} WHERE reciclar = false ";

        if (!empty($dados->codmensagenspednfe)) {
            $sql .= " AND codmensagenspednfe = {$dados->codmensagenspednfe} ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND codmensagenspednfe = {$dados->id} ";
        }

        if (!empty($dados->chavenfe)) {
            $sql .= " AND chavenfe = '{$dados->chavenfe}' ";
        }

        if (!empty($dados->codspednfe)) {
            $sql .= " AND codspednfe = {$dados->codspednfe} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->numeronf)) {
            $sql .= " AND numeronf = {$dados->numeronf} ";
        }

        if (!empty($dados->recibo)) {
            $sql .= " AND recibo = '{$dados->numeronf}' ";
        }

        if (!empty($dados->serie)) {
            $sql .= " AND serie = '{$dados->serie}' ";
        }

        // if ($this->lock) {
        //     $sql .= " AND codspednfe = 0 ";
        // }

        $sql .= " ORDER BY codmensagenspednfe DESC";

        if ($dados->limite > 0) {
            $sql .= " limit {$dados->limite} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listByChave(MensagensSpedNfeVO $dados)
    {

        $sql = "SELECT * FROM {$this->getSchema('mensagensspednfe')} WHERE reciclar = false ";

        //$this -> sql .= " AND codloja = {$dados->codloja} ";

        $sql .= " AND chavenfe = '{$dados->chavenfe}' ";

        $sql .= " AND operacaofiscal = '{$dados->operacaofiscal}' ";

        if (!empty($dados->status)) {
            $sql .= " AND status = '{$dados->status}' ";
        }

        if (!empty($dados->recibo)) {
            $sql .= " AND recibo = '{$dados->recibo}' ";
        }

//        throw new SequenceException($sql);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(MensagensSpedNfeVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codmensagenspednfe) AS proximocodigo
                                                FROM {$obQuery->getSchema('mensagensspednfe')}  p
                                                WHERE p.numeronf is null
                                                AND p.codmensagenspednfe is null
                                                AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo("   INSERT INTO {$obQuery->getSchema('mensagensspednfe')}
                                                (codmensagenspednfe, numeronf)
                                                VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codmensagenspednfe),0)) AS proximocodigo
                                                FROM {$obQuery->getSchema('mensagensspednfe')}   ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(MensagensSpedNfeVO $dados)
    {

        $this->setTable($this->getSchema("mensagensspednfe"));
        $this->setFieldAndValue("codspednfe", $dados->codspednfe, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("numeronf", $dados->numeronf, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("serie", $dados->serie, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datarecebido", $dados->datarecebido, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horarecebido", $dados->horarecebido, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("xmlrecebido", $dados->xmlrecebido, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("chavenfe", $dados->chavenfe, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("motivo", $dados->motivo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ambiente", $dados->ambiente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("metodo", $dados->metodo, QueryManager::$tipo_number, $this->emptyRec, true);
        $this->setFieldAndValue("protocolo", $dados->protocolo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("veraplic", $dados->veraplic, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("recibo", $dados->recibo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("digval", $dados->digval, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("operacaofiscal", $dados->operacaofiscal, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codmensagenspednfe", $dados->codmensagenspednfe, QueryManager::$tipo_number);

        //dd($this->getPreparedUpdateStatement());

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();

    }

    //********************************************
    //**** INSERE NOVO REGISTRO NO SPEDNFE
    //**** CRIA NOVO XML E PREENCHE OS CAMPOS OBIGATÓRIOS
    //********************************************
    public function insertNewMsgSped(MensagensSpedNfeVO $dados)
    {

        $this->mandatoryProp($dados, array("codloja", "datarecebido", "horarecebido", "numeronf", "serie", "codspednfe", "xmlrecebido", "operacaofiscal", "motivo"));

        // gera novo ID
        $dados->codmensagenspednfe = $this->inserirDadosAMF()->proximocodigo;

        $this->mandatoryProp($dados, array("codmensagenspednfe"));

        $this->forceFieldsEmpty();
        $this->alterarDadosAMF($dados);

        return $dados;

    }

    //********************************************
    //**** FERRAMENTAS GERAIS
    //********************************************
    public function checkStatusMessNfe(MensagensSpedNfeVO $mensagensSpedNfeVO)
    {

        // Check status NFE
        $mensagensSpedNfeVO->mandatoryProp(array("operacaofiscal", "chavenfe", "status"));

        $mensagensSpedNfe = new MensagensSpedNfe();
        $mensagensSpedNfe->listByChave($mensagensSpedNfeVO);

        if ($mensagensSpedNfe->countResults > 0) {
            return true;
        }

        return false;
    }

}
