<?php

/**
 * Trait que disponibilza todas as funções necessárias para classes modais
 *
 */

//namespace App\ModalTools;

trait ModelTools
{

    /**
     * @var string
     */
    //public $table_name;

    /**
     * @var array
     */
    public $result = array();

    /**
     * @var App/Tools/Utils
     */
    public $utils;

    /**
     * @var integer
     */
    public $countResults;

    /**
     * @var boolean
     */
    public $lock;

    /**
     * @var string
     */
    public $sql;

    /**
     * informação da operação
     *
     * @var string
     */

    public $arrInfOper;

    /** record the last operation
     * * select
     * * insert
     * * update
     * * delete
     */
    public $lastOperation = "";

    /**
     * padrão true, se false os demais campos irão gravar vazio (campos vazios serao ignorados).
     */
    public $emptyRec;

    /**
     * @var $queryManager
     */
    public $queryManager;

    public static $TYPED_STRING = 'str';
    public static $TYPED_NUMBER = 'num';
    public static $TYPED_BOOL = 'bool';

    public function init()
    {
        // remove it in the future
        $this->utils = new Utils();

        $this->queryManager = new QueryManager();

        $this->forceFieldsEmpty(true);

        $this->lock = true;

        $this->sql = "";

        $this->lastOperation = QueryManager::$update_op;

    }

    public function getCodEmpresa()
    {
        return $this->queryManager->codLojaMain;
    }

    /**
     * Busca loja Default do Sistema,
     * a única que possui o código do foca.
     * É a primeira a ser criada no sistema
     */
    public function getLojaMain()
    {

        return $this->queryManager->getRowByKey("lojas", "codlojafoca", $this->getCodEmpresa());

    }

    public function getSchema($tab = null)
    {
        return $this->queryManager->getSchema($tab);
    }

    public function select($sql)
    {
        $this->queryManager->selectDados($sql);
        return $this->setResult($this->queryManager->arrResult);

    }

    public function setResult(array $result)
    {
        $this->result = $result;
        $this->countResults = getCounter($this->result);
        return $this->result;
    }

    public function getResult()
    {
        return $this->result;
    }

    public function setSql()
    {
        $this->sql;
    }

    public function getSql()
    {
        return $this->queryManager->getSql();
    }

    public function insert($sql = null)
    {
        $sql = $this->queryManager->insertDados($sql);

        $this->audit("insert", $sql);
    }

    public function update($sql = null)
    {
        $sql = $this->queryManager->updateDados($sql);

        $this->audit("update", $sql);
    }

    public function delete($sql = null)
    {
        
        $sql =  $this->queryManager->deleteDados($sql);
        $this->audit("delete", $sql);
    }

    public function executeSql($sql)
    {
        $this->queryManager->executeSql($sql);

        if (getCounter($this->queryManager->arrResult) > 0) {
            $this->setResult($this->queryManager->arrResult);
        }

        return $this;
    }

    public function getObjetoDados()
    {
        return $this->queryManager->getObjetoDados();
    }

    public function setTable($table)
    {
        $this->queryManager->setTable($table);
    }

    public function setReturningFields(array $arrReturningFields, array $arrReturningLike = null)
    {
        $this->queryManager->setReturningFields($arrReturningFields, $arrReturningLike);
    }

    public function getNewCodeByInsert($sqlStatement = "")
    {
        return $this->queryManager->getNewCodeByInsert($sqlStatement);
    }

    /**
     * $emptyRec = faz com que todos os campos da tabela recebam nulo na ausência de valor
     */
    public function setFieldAndValue($field, $value = null, $type = 'S', $emptyRec = true, $force_zero = false)
    {
        $this->queryManager->setFieldAndValue($field, $value, $type, $emptyRec, $force_zero);
    }

    /**
     * Metodo ao qual se passa o objeto VO para trocar a variável de condiçao where.
     * @param $prop, Uma propriedade vio que estancia AVO.
     * @param $field nome do campo definitivo, caso nao existe AVO->where_field.
     * @param $type define o tipo de variável
     * @return nada!
     */
    public function setPropWhereCondition($prop, $field, $type = 'S', $espression = null)
    {

        $value = null;
        if (getCounter($prop->arr_where_field) == 2) {
            $field = $prop->arr_where_field['field'];
            $type = $prop->arr_where_field['type'];
        }

        $value = $prop->$field;

        //throw new SequenceException("entrou");

        $prop->mandatoryProp(array($field));

        $this->setFieldAndValueWhereCondition($field, $value, $type, $espression);
    }

    public function setFieldAndValueWhereCondition($field, $value = null, $type = 'S', $espression = null)
    {
        $this->queryManager->setFieldAndValueWhereCondition($field, $value, $type, $espression);
    }

    public function getPreparedUpdateStatement()
    {
        return $this->queryManager->getPreparedUpdateStatement();
    }

    public function getPreparedInsertStatement()
    {
        return $this->queryManager->getPreparedInsertStatement();
    }

    public function getPreparedDeleteStatement()
    {
        return $this->queryManager->getPreparedDeleteStatement();
    }

    public function getItem($index, $prop, $throwable = true)
    {

        if (isset($this->result[$index]) && property_exists($this->result[$index], $prop)) {
            return $this->result[$index]->$prop;
        } else {
            if ($throwable) {
                throw new SequenceException("Nao foi encontrado propriedade: " . $prop);
            }

            return null;
        }
    }

    /** Rodrigo Werlin - 25/07/2017 (Shopping bento)
     * Retrive the an especific property from first row of array $this->result.
     * but, if it does not exist any row, return null;
     */
    public function get($prop_name, $fource_type = "")
    {

        $value = null;

        if (getCounter($this->result) > 0) {

            //$value = isset($this->result[0]->$prop_name) ? $this->result[0]->$prop_name : null;

            // adotado o uso do coalesce ??
            $value = ($this->result[0]->$prop_name ?? null);

            switch ($fource_type) {
                case 'b':
                    $value = ($value == 't');
                    break;

                default:
                    break;
            }
        }

        return $value;

    }

    // Define uma propriedade do primeiro item da model $this->result[0]
    public function set($prop_name, $value)
    {
        if (getCounter($this->result) > 0) {
            $this->result[0]->$prop_name = $value;
        }
    }

    /**
     * Return properties and it him value with possible exception
     */
    public function getItemNew($prop, $index = 0, $throwable = true)
    {

        return $this->getItem($index, $prop, $throwable);
    }

    /**
     * Simplely don't return exceptions
     */
    public function getSimpleProp($prop, $index = 0)
    {
        return $this->getItem($index, $prop, false);
    }

    public function getTypedItem($index, $prop, $type = 'str')
    {
        switch ($type) {
            case ADAO::$TYPED_STRING:
                return "'" . $this->getItem($index, $prop, $type) . "'";
                break;
            case ADAO::$TYPED_NUMBER:
                return $this->getItem($index, $prop, $type);
                break;
        }
    }

    /**
     *  This function force the other fields empty when the sql is building
     * @param true or false
     * where true keep the other field empty on build sql and
     * false ignore the other fields.
     * */
    public function forceFieldsEmpty($value = false)
    {
        $this->emptyRec = $value;
    }

    public function getEmptyRec()
    {
        return $this->emptyRec;
    }

    /**
     * @param $arr_prop um arry de variaveis que serao validadas
     * @param $msg um arry de variaveis que serao validadas
     * @param $local um arry de variaveis que serao validadas
     */
    public function mandatoryPars(array $arr_prop, $msg = "", $local = "")
    {

        foreach ($arr_prop as $key => $value) {

            if ($value == "") {
                if ($msg == "") {
                    $msg = "Exite uma uma obrigatoriedade no elemento " . $key . " do array" . ($local != "" ? " in local: " . $local : "");
                }
                throw new SequenceException($msg);
            }
        }

    }

    public function audit($operacao, $informacao)
    {

        if(!empty(SEQUENCE_AUDIT_TABLES)){

            
            if($this->queryManager->getTable() != $this->queryManager->getSchema("auditoria")){

                $allowed_tables = explode(",",SEQUENCE_AUDIT_TABLES);

                foreach ($allowed_tables as $key => $table) {

                    if($this->queryManager->getSchema($table) == $this->queryManager->getTable()){

                        $global = $GLOBALS['global_sequence_session_date'];

                        $informacao = TrataCaracteres::scapes($informacao);

                        $this->executeSql($this->queryManager->getPreparedAuditStatement($global->sequence_user_id,$this->queryManager->getSchema($table), $operacao, $informacao));
                    
                        break;

                    }

                }

            }

        }
        
    }


    public function auditLogin($informacao)
    {

        if(!empty(SEQUENCE_AUDIT_LOGIN) || SEQUENCE_AUDIT_LOGIN===true){

            $global = $GLOBALS['global_sequence_session_date'];

            $informacao = TrataCaracteres::scapes($informacao);

            $this->executeSql($this->queryManager->getPreparedAuditStatement($global->sequence_user_id,"login", "select", $informacao));
            
        }

    }

    /**
     * Return count rows of last result
     */
    public function getCount()
    {
        //
        return $this->countResults;
    }

    public function newFlowStageForIdForm($fluxo, $estagio, $modulo, $codmodulo, $moduloprev = null, $codmoduloprev = null)
    {

        if (empty($modulo)) {
            throw new SequenceException("O módulo de destino deve ser informado para o novo estágio do fluxo empresarial.");
        }

        if (empty($codmodulo)) {
            throw new SequenceException("O código do módulo de destino deve ser informado para o novo estágio do fluxo empresarial.");
        }

        if (!empty($moduloprev) && empty($codmoduloprev)) {
            throw new SequenceException("O código do módulo anterior deve ser informado para o novo estágio do fluxo empresarial.");
        }

        /**
         * Criação de fluxo empresarial
         * para Leads
         */
        $fluxosEmpresariaisVO = new FluxosEmpresariaisVO();
        $fluxosEmpresariaisVO->codfluxoempresarial = $fluxo;
        //$fluxosEmpresariaisVO->modulo = 'leads';

        $fluxosEmpresariais = new FluxosEmpresariais();
        $fluxosEmpresariais->getListData($fluxosEmpresariaisVO);

        if (getCounter($fluxosEmpresariais->result) > 0) {

            $dadosEstagiosFluxosEmpresariaisVO = new DadosEstagiosFluxosEmpresariaisVO();

            $dadosEstagiosFluxosEmpresariaisVO->codmodulo = $codmodulo;
            $dadosEstagiosFluxosEmpresariaisVO->modulo = $modulo;

            $dadosEstagiosFluxosEmpresariaisVO->codmoduloprev = $codmoduloprev;
            $dadosEstagiosFluxosEmpresariaisVO->moduloprev = $moduloprev;

            $dadosEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = $estagio;
            $dadosEstagiosFluxosEmpresariaisVO->codfluxoempresarial = $fluxosEmpresariais->get('codfluxoempresarial');
            $dadosEstagiosFluxosEmpresariaisVO->ativo = true;

            (new DadosEstagiosFluxosEmpresariais())->insertNew($dadosEstagiosFluxosEmpresariaisVO);

            // // vamso inserir as etapas do estágio
            // $etapasEstagiosFluxosEmpresariaisVO = new EtapasEstagiosFluxosEmpresariaisVO();
            // $etapasEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = $estagio;

            // $etapasEstagiosFluxosEmpresariais = new EtapasEstagiosFluxosEmpresariais();
            // $etapasEstagiosFluxosEmpresariais->listarDadosAMF($etapasEstagiosFluxosEmpresariaisVO);

            // for ($i = 0; $i < getCounter($etapasEstagiosFluxosEmpresariais->result); $i++) {
            //     # code...

            //     $dadosEtapasEstagiosFluxosEmpresariaisVO = new DadosEtapasEstagiosFluxosEmpresariaisVO();
            //     $dadosEtapasEstagiosFluxosEmpresariaisVO->codfluxoempresarial = $fluxosEmpresariais->get('codfluxoempresarial');
            //     $dadosEtapasEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = $etapasEstagiosFluxosEmpresariais->getItemNew('codestagiofluxoempresarial', $i);
            //     $dadosEtapasEstagiosFluxosEmpresariaisVO->codetapaestagiofluxoempresarial = $etapasEstagiosFluxosEmpresariais->getItemNew('codetapaestagiofluxoempresarial', $i);
            //     $dadosEtapasEstagiosFluxosEmpresariaisVO->codmodulo = $codmodulo;
            //     $dadosEtapasEstagiosFluxosEmpresariaisVO->modulo = $modulo;
            //     $dadosEtapasEstagiosFluxosEmpresariaisVO->valor = false;

            //     (new DadosEtapasEstagiosFluxosEmpresariais())->insertNew($dadosEstagiosFluxosEmpresariaisVO);

            // }

            //)->insertNew($dadosEstagiosFluxosEmpresariaisVO);

        }

    }

    public function tbgSeek(string $tableName, array $filter_dt = null, array $filter_col = null, $more_and = "")
    {

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->nome = $tableName;
        $tabelasGenericasVO->mandatoryProp(array('nome'));

        $tabelasGenericasVO->codtabelagenerica = (new TabelasGenericas())->row("tabelasgenericas", "nome", $tabelasGenericasVO->nome)->get("codtabelagenerica");

        //dd($tabelasGenericasVO);

        $tabelasGenericas = new TabelasGenericas();
        $tabelasGenericas->getData($tabelasGenericasVO, $filter_dt);

        return $tabelasGenericas->result;

    }

    public function tbgSave(string $tableName, array $arr_data)
    {

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->nome = $tableName;
        $tabelasGenericasVO->mandatoryProp(array('nome'));

        $tabelasGenericasVO->codtabelagenerica = (new TabelasGenericas())->row("tabelasgenericas", "nome", $tabelasGenericasVO->nome)->get("codtabelagenerica");

        $tabelasGenericasInsert = new TabelasGenericas();
        return $tabelasGenericasInsert->internalInsertData($tabelasGenericasVO, $arr_data);

    }

}
