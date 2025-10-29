<?php

class Leads extends ADAO
{

    public function listarDadosAMF(LeadsVO $dados = null)
    {

        $sql = " SELECT
                 codlead as id,
                 (SELECT nome FROM {$this->getSchema("usuarios")} where codusuario = l.codusuario ) as usuario,
                 (SELECT descricao FROM {$this->getSchema("statusleads")} where codstatuslead = l.codstatuslead ) as statuslead,
                 (SELECT descricao FROM {$this->getSchema("origensleads")} where codorigemlead = l.codorigemlead ) as origemlead,
                 (SELECT descricao FROM {$this->getSchema("classificacoesleads")} where codclassificacaolead = l.codclassificacaolead ) as classificacaolead,
                 (SELECT razao FROM {$this->getSchema("fornecedores")} where codfornecedor = l.codproprietariolead ) as proprietario,
                 *
                 FROM {$this->getSchema("leads")} l
                 WHERE reciclar = false ";

        if (!empty($dados->codlead)) {
            $sql .= " AND codlead = {$dados->codlead} ";
        }

        if (!empty($dados->tagsleads)) {
            $sql .= " AND " . $dados->inForMultiSelect("l.tagsleads", $dados->tagsleads);
        }

        $sql .= " ORDER BY assunto ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(LeadsVO $dados = null)
    {

        $this->setTable($this->getSchema("leads"));
        $this->setFieldAndValue("datacadastro", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setReturningFields(array("codlead"), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(LeadsVO $dados)
    {

        $this->setTable($this->getSchema("leads"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("assunto", $dados->assunto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nomecontato", $dados->nomecontato, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("telefone", $dados->telefone, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("celular", $dados->celular, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("email", $dados->email, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nomeinstituicao", $dados->nomeinstituicao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("website", $dados->website, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("endereco", $dados->endereco, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("complemento", $dados->complemento, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("bairro", $dados->bairro, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("numero", $dados->numero, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cpf", $dados->cpf, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cnpj", $dados->cnpj, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cep", $dados->cep, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("valorestimado", $dados->valorestimado, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valordisponivel", $dados->valordisponivel, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcargo", $dados->codcargo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codregiao", $dados->codregiao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codestado", $dados->codestado, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcidade", $dados->codcidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpais", $dados->codpais, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codorigemlead", $dados->codorigemlead, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codclassificacaolead", $dados->codclassificacaolead, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codproprietariolead", $dados->codproprietariolead, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codstatuslead", $dados->codstatuslead, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codusuario", $dados->codusuario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("previsaocompra", $dados->previsaocompra, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("tagsleads", $dados->tagsleads, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codlead", $dados->codlead, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(LeadsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new LeadsVO();
                $vo->codlead = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(LeadsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $dados->mandatoryProp(array("codlead"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('leads')}
								  WHERE codlead = {$dados->codlead} ");

        $this->dropFormActivities(ADAO::MODULO_LEADS, $dados->codlead);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    /**
     * Load all records
     */
    public function getAll(LeadsVO $dados = null)
    {

        $sql = " SELECT
                codlead as id,
                 (SELECT nome FROM {$this->getSchema("usuarios")} where codusuario = l.codusuario ) as usuario,
                 (SELECT descricao FROM {$this->getSchema("statusleads")} where codstatuslead = l.codstatuslead ) as statuslead,
                 (SELECT descricao FROM {$this->getSchema("origensleads")} where codorigemlead = l.codorigemlead ) as origemlead,
                 (SELECT descricao FROM {$this->getSchema("classificacoesleads")} where codclassificacaolead = l.codclassificacaolead ) as classificacaolead,
                 (SELECT razao FROM {$this->getSchema("fornecedores")} where codfornecedor = l.codproprietariolead ) as proprietario,
                * " . $this->getFilter($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    // public function toggleInativar(LeadsVO $dados)
    // {
    //     $dados->mandatoryProp(["codlead", "inativar"]);

    //     $this->forceFieldsEmpty();

    //     $this->setTable($this->getSchema("leads"));

    //     $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
    //     $this->setFieldAndValue("reciclar", 'false');

    //     $this->setFieldAndValueWhereCondition("codlead", $dados->codlead, QueryManager::$tipo_number);

    //     $this->update($this->getPreparedUpdateStatement());

    //     return $dados;
    // }

    /**
     * Load record just to count
     */
    public function countData(LeadsVO $dados = null)
    {

        $sql = " SELECT count(codlead), sum(valorestimado) AS valorestimado " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(LeadsVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('leads')} l
	            WHERE reciclar = false ";

        if (!empty($dados->codlead)) {
            $sql .= " AND codlead = {$dados->codlead} ";
        }

        if (!empty($dados->tagsleads)) {
            $sql .= " AND " . $dados->inForMultiSelect("l.tagsleads", $dados->tagsleads);
        }

        if (!empty($dados->assunto)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||assunto||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->assunto}'))||'%' ";
        }

        if (!empty($dados->seek)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(assunto,'')||' '||coalesce(nomecontato,'')||' '||coalesce(nomeinstituicao,'')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";

        }

        if (!empty($dados->codproprietariolead)) {
            $sql .= " AND codproprietariolead = {$dados->codproprietariolead} ";
        }

        if (!empty($dados->codstatuslead)) {
            $sql .= " AND codstatuslead = {$dados->codstatuslead} ";
        }

        if (!empty($dados->codclassificacaolead)) {
            $sql .= " AND codclassificacaolead = {$dados->codclassificacaolead} ";
        }

        if (!empty($dados->codorigemlead)) {
            $sql .= " AND codorigemlead = {$dados->codorigemlead} ";
        }

        // Inativos
        // if (isset($dados->inativar)) {
        //     if ($this->getBoolean($dados->inativar)) {
        //         $sql .= " AND inativar = true ";
        //     } else {
        //         $sql .= " AND inativar = false ";
        //     }
        // }

        return $sql;

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNew(LeadsVO $dados)
    {

        $model = new Leads();
        $model->lastOperation = QueryManager::$update_op;

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if (empty($dados->codlead)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codlead = $dados->id = $model->inserirDadosAMF($dados)->proximocodigo;

            $this->newFlowStageForIdForm(1, 1, 'leads', $dados->codlead);
            /**
             * Criará primeiro estágio do fluxo empresarial
             * se houver fluxo criado
             */
            // $fluxosEmpresariaisVO = new FluxosEmpresariaisVO();
            // $fluxosEmpresariaisVO->modulo = 'leads';

            // $fluxosEmpresariais = new FluxosEmpresariais();
            // $fluxosEmpresariais->getListData($fluxosEmpresariaisVO);

            // if (getCounter($fluxosEmpresariais->result) > 0) {

            //     $dadosEstagiosFluxosEmpresariaisVO = new DadosEstagiosFluxosEmpresariaisVO();
            //     $dadosEstagiosFluxosEmpresariaisVO->codmodulo = $dados->codlead;
            //     $dadosEstagiosFluxosEmpresariaisVO->modulo = $fluxosEmpresariaisVO->modulo;
            //     $dadosEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = 1;
            //     $dadosEstagiosFluxosEmpresariaisVO->codfluxoempresarial = $fluxosEmpresariais->get('codfluxoempresarial');

            //     (new DadosEstagiosFluxosEmpresariais())->insertNew($dadosEstagiosFluxosEmpresariaisVO);
            // }

        }

        if (!empty($dados->email) && !$this->validaMailPadrao($dados->email)) {
            throw new SequenceException("{$dados->email} não é um email válido");
        }

        $dados->mandatoryProp(array("assunto"));

        //$model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $dados;
    }

}
