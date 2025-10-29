<?php

//ini_set('default_charset', 'UTF-8');
//header('Content-type: text/html; charset=UTF-8');

class QueryManager
{

    private $sqlVerificaRegistroPerdido = "";
    private $sqlGeraProximoCodigo;
    private $sqlRecuperaProximoCodigo;
    private $proximoCodigo;
    private $returnObject;
    private $sqlCorrente;
    private $keepPdoInstance;
    private $arrFieldRemSlash;

    private $schema;
    private $conn;
    private $table;
    private $arrFields;
    private $arrFieldsWhere;
    private $arrReturningFields;
    private $arrReturningLike;
    public $arrResult;
    private $extractField;

    public $codLojaMain;

    // Save Id of Transaction during the script execution.
    // and doesn`t allow other transaction start before the first transaction finish.
    public static $transactionID = "";

    /* it is going be deprecated, and i'll turn private soon */
    //public $emptyRec;

    public static $tipo_time = "T";
    public static $tipo_data = "D";
    public static $tipo_number = "N";
    public static $tipo_char = "S";
    public static $tipo_bool = "B";
    public static $tipo_number_precision = "P";

    /**
     * static operations;
     */
    public static $insert_op = 'insert';
    public static $select_op = 'select';
    public static $update_op = 'update';
    public static $delete_op = 'delete';

    use Tools;

    public function __construct($servidorVO = null)
    {
        $this->keepPdoInstance = ConexaoPdo::getConexao($servidorVO);
        $this->schema = ConexaoPdo::getSchema();
        $this->codLojaMain = ConexaoPdo::getCodigoLojaUso();

        $this->returnObject = array();
        $this->arrFieldRemSlash = array();
        $this->arrReturningFields = array();

        $this->loadUserEnv();
    }

    public function setReturningFields(array $arrReturningFields, array $arrReturningLike = null)
    {
        $this->arrReturningFields = $arrReturningFields;
        $this->arrReturningLike = $arrReturningLike;
    }


    public function setArrFieldRemSlash($arrFieldRemSlash)
    {
        $this->arrFieldRemSlash = $arrFieldRemSlash;
    }

    public function getSchema($tabela = null)
    {
        if ($tabela == null) {
            return $this->schema;
        }

        return $this->schema . "." . $tabela;
    }

    public function getLojaMain()
    {
        return $this->codLojaMain;
    }

    // METODOS PARA TRATAMENTO DE CODIGOS DE REGISTROS
    public function setSqlVerificaRegistroPerdido($sql)
    {
        $this->sqlVerificaRegistroPerdido = $sql;
    }

    public function setSqlGeraProximoCodigo($sql)
    {
        $this->sqlGeraProximoCodigo = $sql;
    }

    public function setSqlRecuperaProximoCodigo($sql)
    {
        $this->sqlRecuperaProximoCodigo = $sql;
    }

    public function getCodigoRegistro()
    {
        
        try{

            $rs = $this->keepPdoInstance->query($this->sqlVerificaRegistroPerdido);

        } catch (PDOException $e) {

            $this->monitorErro($this->sqlVerificaRegistroPerdido." ".$e->getMessage());
            $this->returnObject = array();
            $this->returnObject["sql"] = $this->returnTypesSQLWrong($e->getMessage(), $this->sqlVerificaRegistroPerdido);
            return $this->returnObject;
        }

        $sqlObjetos = $rs->fetch(PDO::FETCH_OBJ);

        if (isset($sqlObjetos->proximocodigo)) {
            $this->returnObject = $sqlObjetos;
        } else {

            try{
                
                $rs = $this->keepPdoInstance->query($this->sqlGeraProximoCodigo);

            } catch (PDOException $e) {

                $this->monitorErro($this->sqlVerificaRegistroPerdido." ".$e->getMessage());
                $this->returnObject = array();
                $this->returnObject["sql"] = $this->returnTypesSQLWrong($e->getMessage(), $this->sqlVerificaRegistroPerdido);
                return $this->returnObject;
                
            }
        
            $rsRecup = $this->keepPdoInstance->query($this->sqlRecuperaProximoCodigo);

            $sqlCodigo = $rsRecup->fetch(PDO::FETCH_OBJ);

            if (!$sqlCodigo) {
                $this->returnObject['sql'] = $sql;
                return $this->returnObject;
            }
            $this->returnObject = $sqlCodigo;
        }
        
        return $this->returnObject;
    }

    /**
     * Gera um novo código na tabela e retorna o ID novo
     */

    public function getNewCodeByInsert($sqlStatement = "")
    {

        $this->sqlGeraProximoCodigo = $sqlStatement;

        if ($this->sqlGeraProximoCodigo == "") {
            $this->sqlGeraProximoCodigo = $this->getPreparedInsertStatement();
        }

        if (getCounter($this->arrReturningFields) == 0) {
            throw new SequenceException("Sorry, but was not informed return's field to insert SQl");
        }

        $field_return = $this->arrReturningFields[0];

        if ($this->sqlVerificaRegistroPerdido !== "") {

            // Se passado um SQL, então a função dará preferencia para este SQL
            // logo este SQl tem o intuito de buscar um registro especifico

            try{

                $rs = $this->keepPdoInstance->query($this->sqlVerificaRegistroPerdido);

            } catch (PDOException $e) {

                $this->monitorErro($this->sqlVerificaRegistroPerdido." ".$e->getMessage());
                $this->returnObject = array();
                $this->returnObject["sql"] = $this->returnTypesSQLWrong($e->getMessage(), $this->sqlVerificaRegistroPerdido);
                return $this->returnObject;
            }

            $row_fetched = $rs->fetch(PDO::FETCH_OBJ);

            if (!property_exists($row_fetched, $field_return)) {
                throw new SequenceException("Propriedade " . $field_return . " não encontrada no SQL de registros perdidos na tabela " . $this->table);
            }

            $this->returnObject = $row_fetched;

        }

        // check if exists value into propertie, and if was found any rows into select
        if (!isset($this->returnObject->$field_return)) {

            try{

                // Insert com os returning, podendo ser mais que um campo
                $rs = $this->keepPdoInstance->query($this->sqlGeraProximoCodigo);

            } catch (PDOException $e) {

                $this->monitorErro($this->sqlGeraProximoCodigo." ".$e->getMessage());
                $this->returnObject = array();
                $this->returnObject["sql"] = $this->returnTypesSQLWrong($e->getMessage(), $this->sqlGeraProximoCodigo);
                return $this->returnObject;
            }

            $this->returnObject = $rs->fetch(PDO::FETCH_OBJ);

            if (!$this->returnObject) {
                $this->returnObject['sql'] = $this->sqlGeraProximoCodigo;
                return $this->returnObject;
            }
        }

        if (getCounter($this->arrReturningLike) > 0) {
            $field_fake = $this->arrReturningLike[0];
            $this->returnObject->$field_fake = &$this->returnObject->$field_return;
        }

        return $this->returnObject;
    }

    public function selectDados($sql)
    {

        $this->returnObject = null;
        $this->arrResult = [];
        $this->sqlCorrente = $sql;

        if (!empty($sql)) {

            try {
                
                $rs = $this->keepPdoInstance->query($this->sqlCorrente);

            } catch (PDOException $e) {

                $this->monitorErro($this->sqlCorrente." ".$e->getMessage());
                $this->returnObject = array();
                $this->returnObject["sql"] = $this->returnTypesSQLWrong($e->getMessage(), $this->sqlCorrente);
                return false;
            }
                
            $contaLinhas = $rs->rowCount();
            
            $this->returnObject = array();

            // limpa a array para reutiliza-la
            while ($row = $rs->fetch(PDO::FETCH_OBJ)) {

                $this->returnObject[] = $row;
            }
            
            $this->arrResult = $this->returnObject;
            
        }

        return $this->arrResult;
    }

    /**
     * @return Sql string
     */
    public function getSql()
    {
        return $this->sqlCorrente;
    }

    public function insertDados($sql)
    {

        $this->sqlCorrente = $sql;

        if (empty($this->sqlCorrente)) {
            $this->sqlCorrente = $this->getPreparedInsertStatement();
        }


        $this->table = $this->getTableFromInsert($this->sqlCorrente);
        
        try{

            $rs = $this->keepPdoInstance->query($this->sqlCorrente);
            
        } catch (PDOException $e) {

            $this->monitorErro($this->sqlCorrente." ".$e->getMessage());
            $this->returnObject = array();
            $this->returnObject["sql"] = $this->returnTypesSQLWrong($e->getMessage(), $this->sqlCorrente);
            return false;
        }
        
        $contaLinhas = $rs->rowCount();

        return $this->sqlCorrente;
    }

    public function updateDados($sql = "")
    {
        $this->sqlCorrente = $sql;

        if (empty($this->sqlCorrente)) {
            $this->sqlCorrente = $this->getPreparedUpdateStatement();
        }

        try{

            $rsSql = $this->keepPdoInstance->query($this->sqlCorrente);

        } catch (PDOException $e) {

            $this->monitorErro($this->sqlCorrente. " ".$e->getMessage());
            $this->returnObject = array();
            $this->returnObject["sql"] = $this->returnTypesSQLWrong($e->getMessage(), $this->sqlCorrente);
            return false;
        }

        return $this->sqlCorrente;
    }

    public function deleteDados($sql)
    {
        $this->sqlCorrente = $sql;
        
        try {
            
            $rsSql = $this->keepPdoInstance->query($this->sqlCorrente);

        } catch (PDOException $e) {

            $this->monitorErro($this->sqlCorrente. " ".$e->getMessage());
            $this->returnObject = array();
            $this->returnObject["sql"] = $this->returnTypesSQLWrong($e->getMessage(), $this->sqlCorrente);
            return false;
        }

        return $this->sqlCorrente;
    }

    public function executeSql($sql)
    {

        $this->returnObject = null;
        $this->arrResult = [];
        $this->sqlCorrente = $sql;

        $rs = $this->keepPdoInstance->query($this->sqlCorrente);

        if (!$rs) {
            $this->monitorErro($this->sqlCorrente);
            $this->returnObject = array();
            $this->returnObject["sql"] = $this->sqlCorrente;
            return false;

        }
            
        while ($row = $rs->fetch(PDO::FETCH_OBJ)) {

            $this->returnObject[] = $row;

        }

        $this->arrResult = $this->returnObject;

        return true;
        
        
    }

    private function returnTypesSQLWrong($error, $sql)
    {

        if (strchr($error, "chave estrangeira") || strchr($error, "foreign key constraint")) {
            //return $sql . " -> " . $error;
            return "Nao foi possível remover este registro, pois esta sendo usado por outro cadastro. Talvez você possa inativa-lo.";
        }

        return $sql . " -> " . $error;
    }

    private function monitorErro($sql)
    {
        if ($sql) { // pega erro do sql e joga em um log TXT
            
            $msg = $this->returnTypesSQLWrong("", $sql);

            $obErro = new GeraLogErros();
            $obErro->setErrorBanco($msg);
            $obErro->setErrorDescricao("Erro de SQL:" . $msg, __FILE__, __LINE__, $sql);
            $obErro->executaLogErros();
            throw new SequenceException($msg);

        }
    }

    public function forcaLogErro($sql = null)
    {

        if ($sql == null) {
            $sql = $this->sqlCorrente;
        }

        $obErro = new GeraLogErros();
        $obErro->setErrorBanco("SQL");
        $obErro->setErrorDescricao("Erro de SQL:" . __FILE__, __LINE__, $sql);
        $obErro->executaLogErros();
        throw new SequenceException($sql);
    }


    public function getSqlCorrente()
    {
        return $this->sqlCorrente;
    }

    public function getObjetoDados()
    {
        return $this->returnObject;
    }

    // nova adaptacao parta gerenciamento dos sqls

    public function removeVirgula($value)
    {
        $value = trim($value);
        return substr($value, 0, (strlen($value) - 1));
    }

    public function removeCharEnd($value, $char_count = 1)
    {
        $value = trim($value);
        return substr($value, 0, (strlen($value) - $char_count));
    }

    public function removeAnd($value)
    {
        $value = trim($value);
        return substr($value, 0, (strlen($value) - 3));
    }

    public function setTable($table)
    {

        /* verifica se existe schema, a tabela deverá estar sempre acompanhado do schema
         * sch_teste.tabela */

        if (strpos($table, ".") === false) {
            $table = $this->getSchema($table);
            //    throw new Exception($table);
        }

        $this->table = $table;
        $this->arrFields = array();
        $this->arrFieldsWhere = array();
    }

    public function getTable()
    {

        return $this->table;
        
    }

    /**
     * Retorna uma string separada por virgula ex: 1,3,6
     * @param array(1,3,6,...)
     * @return String
     */
    public function getPreparedOrder(array $arrFields)
    {

        $sql = "";
        if (getCounter($arrFields) > 0) {

            $sql = " ORDER BY ";

            foreach ($arrFields as $key => $value) {
                $sql .= $key . " " . $value . ",";
            }

            $sql = $this->removeVirgula($sql);
        }
        return " " . $sql . " ";
    }

    /**
     * Retorna uma string de IN ex: IN (1,3,6,...)
     * @param array(1,3,6,...)
     * @param $operador
     * @return String
     */
    public function getPreparedIn(array $arrFields, $op = 'IN')
    {

        $sql = "";
        if (getCounter($arrFields) > 0) {

            $sql = $op . " (";

            foreach ($arrFields as $key => $value) {
                $sql .= "'" . $value . "',";
            }

            $sql = $this->removeVirgula($sql);
        }
        return "  " . $sql . ") ";
    }

    /**
     * Retorna uma string de IN ex: IN (1,3,6,...)
     * @param array(1,3,6,...)
     * @param $operador NOT IN | IN
     * @return String
     */
    public function getInWithField(array $arrFields, $field = "", $op = 'IN')
    {

        $sql = "";
        if (getCounter($arrFields) > 0) {

            $sql = $op . " (";

            foreach ($arrFields as $key => $value) {
                $sql .= "'" . $value . "',";
            }

            $sql = $this->removeVirgula($sql);
        }

        return $field . "  " . $sql . ") ";
    }

    public function getPreparedExtract(array $arrProp)
    {


        $sql = "";
        if (getCounter($arrProp) > 0) {

            $sql = "(";

            $ext_left = "";
            $ext_right = "";
            foreach ($arrProp as $key => $value) {

                if ($value == '') {
                    throw new SequenceException("O elemento {$key} do array extract esta vazia");
                }

                if ($key !== 'field') {
                    $ext_left .= "EXTRACT({$key} FROM {$arrProp['field']})||''||";

                    $ext_right .= "'{$arrProp[$key]}'||";
                }

                if ($key == 'field') {
                    $this->extractField = $value;
                }

            }

            $ext_left = $this->removeCharEnd($ext_left, 6);
            $ext_right = $this->removeCharEnd($ext_right, 2);

            $sql .= '(' . $ext_left . ') = (' . $ext_right . ')';

            $sql .= ")";

        }
        return " " . $sql . " ";
    }

    public function getExtractedField(array $arrProp)
    {

        $this->getPreparedExtract($arrProp);
        if ($this->extractField == "") {
            throw new SequenceException("No houve retorno de campo a ser extraido");
        }

        return $this->extractField;

    }

    /**
     * Retorna uma string separada por AND ex: AND campo = (1,3,6) AND campo = (1,3,6)
     * @param array(' campo = (1,3,6) ')
     * @return String
     */
    public function getPreparedSqlCondition(array $arrFields)
    {

        $sql = "";
        if (getCounter($arrFields) != 0) {
            for ($i = 0; $i < getCounter($arrFields); $i++) {
                if (!empty($arrFields[$i])) {
                    $sql .= " AND " . $arrFields[$i];
                }
            }
        }

        return $sql . " ";

    }

    public function trataTypeFieldToDb($value, $type)
    {
        switch ($type) {
            case self::$tipo_char:
                return "'" . $value . "'";
                break;
            case self::$tipo_data:
                // se data
                return "'" . $value . "'";
                break;
            case self::$tipo_number:
                // se numerico
                return $value;
                break;
        }

        return $value;
    }

    public function setFieldAndValue($field, $value = null, $type = 'S', $emptyRec = true, $zero_force = false)
    {
        // se permite vazio

        $ob = new stdClass();
        $ob->field = $field;
        $ob->value = 'null';

        // Em caso de atributos
        if (($type == self::$tipo_bool) && (is_null($value)) && ($emptyRec === true)) {
            //$value = false; Rodrigo 16/set/2021
            $zero_force = true;
        }

        //se vir algo
        if (($value != null) || ($value === false) || ($zero_force == true)) {
            // echo $value."-".strlen($value)."-\r\n";            // echo $field;
            switch ($type) {
                case self::$tipo_char:
                    $ob->value = "'" . TrataCaracteres::scapes($value) . "'";
                    break;
                case self::$tipo_data:
                    // se data
                    //$value = trim((string)$value);

                    $value = Utils::convertDataToDb($value);
                    //throw new SequenceException($value);
                    // se vir do flex
                    if (($value != "null") && !is_null($value)) {
                        //echo 'nao tem';
                        if (strpos($value, "'") === false) {
                            //throw new SequenceException("nao tem slashes");
                            if (empty($value)) {
                                $ob->value = "null";
                            } else {
                                $ob->value = "'" . $value . "'";
                            }
                        } else {
                            //throw new SequenceException(" tem slashes");
                            $ob->value = $value;
                        }
                        //throw new SequenceException("sequence ");
                        //exit ;
                        //
                    }

                    break;
                case self::$tipo_bool:

                    if (strtolower($value) === 't' || strtolower($value) === 'true' || $value === true) {
                        $value = 'true';
                    } else {
                        $value = 'false';
                    }

                    $ob->value = $value;

                    break;
                case self::$tipo_time:
                    // se data
                    $value = trim((string) $value);

                    if (strpos($value, "'") !== 0) {
                        $value = "'" . $value . "'";
                    }
                    $ob->value = $value;
                    break;
                case self::$tipo_number:
                    // se numerico

                    $ob->value = $this->monetaryRound((float) $this->convertNumberToDb($value));

                    break;
                case self::$tipo_number_precision:
                    // se numerico
                    $ob->value = (float) $this->convertNumberToDb($value);
                    break;
            }
        }

        // use a propriedade $this->emptyRec
        // se precisar forçar que os outros campos nao tenham o valor trocado na tabela
        if ($emptyRec) {
            // obriga que carregue vazio;
            $this->arrFields[] = $ob;
        } else {
            if ($value !== null) {
                $this->arrFields[] = $ob;
            }
        }

    }

    public function setFieldAndValueWhereCondition($field, $value = null, $type = 'S', $espression = null)
    {

        if ($value != null) {
            $ob = new stdClass();
            $ob->field = $field;
            $ob->expression = ($espression == null ? "=" : $espression);

            switch ($type) {
                case self::$tipo_char:
                    $ob->value = "'" . $value . "'";
                    break;
                case self::$tipo_data:
                    // se data
                    $ob->value = "'" . Util::formataDatasToBd($value) . "'";
                    break;
                case self::$tipo_number:
                    // se numerico
                    $ob->value = $value;
                    break;
            }
            
            $this->arrFieldsWhere[] = $ob;
        }
    }

    public function getPreparedUpdateStatement()
    {

        $sql = " UPDATE  ";
        $sql .= $this->table;
        $sql .= " SET  ";

        foreach ($this->arrFields as $key => $element) {
            $sql .= $element->field . "=" . $element->value . ", ";
        }

        $sql = $this->removeVirgula($sql);

        $sql .= " WHERE  ";

        foreach ($this->arrFieldsWhere as $key => $element) {
            $sql .= $element->field . " " . $element->expression . " " . $element->value . " AND ";
        }

        $sql = $this->removeAnd($sql);

        if (getCounter($this->arrReturningFields) > 0) {
            $sql .= " RETURNING ";
            foreach ($this->arrReturningFields as $key => $value) {
                $sql .= $value;
            }
        }

        $this->arrReturningFields = null;
        $this->arrFields = null;
        $this->arrFieldsWhere = null;
        return $sql;

    }

    public function getPreparedInsertStatement()
    {

        $sql = "INSERT INTO ";
        $sql .= $this->table;
        $sql .= " ( ";

        foreach ($this->arrFields as $key => $element) {
            $sql .= $element->field . ",";
        }

        $sql = $this->removeVirgula($sql);
        $sql .= " )VALUES( ";

        foreach ($this->arrFields as $key => $element) {
            $sql .= $element->value . ",";
        }

        $sql = $this->removeVirgula($sql);
        $sql .= " )";

        if (getCounter($this->arrReturningFields) > 0) {
            $sql .= " RETURNING ";
            foreach ($this->arrReturningFields as $key => $value) {
                $sql .= $value;
            }
        }

        //$this -> arrReturningFields = null;
        $this->arrFields = null;

        return $sql;

    }


    public function getPreparedDeleteStatement()
    {

        $sql = " DELETE FROM  ";
        $sql .= $this->table;
        $sql .= " WHERE  ";

        foreach ($this->arrFieldsWhere as $key => $element) {
            $sql .= $element->field . " " . $element->expression . " " . $element->value . " AND ";
        }

        $sql = $this->removeAnd($sql);

        $this->arrFieldsWhere = null;

        return $sql;

    }

    public function getTableFromInsert($sql)
    {
        $pos = strpos(strtolower($sql), 'into');
        if ($pos === false) {
            throw new SequenceException("Into nao foi encdontrado em :" . $sql);

        }
        $pos += 4;
        $part = substr($sql, $pos);
        $lenght = strpos($part, '(');
        $table = substr($part, 0, $lenght);
        return trim($table);
    }


    public function getPreparedAuditStatement($codusuario, $contexto, $operacao, $informacao)
    {

        if (empty($codusuario)) {
            throw new SequenceException("Código de usuário não informado para auditoria.");
        }

        $informacao = TrataCaracteres::scapes($informacao);

        return " INSERT INTO {$this->getSchema('auditoria')} (id,codusuario,contexto, operacao, informacao, dataoperacao, horaoperacao) 
        VALUES ('{$this->compositeToken()}',{$codusuario}, '{$contexto}', '{$operacao}', '{$informacao}', current_date, current_time)";
    }

    /*
     * SE HOUVER REGISTROS RETORNARA OS REGISTRO, CASO CONTRARIO RETORNA FALSE OU EXCEPTION;
     */
    public function getRowByKey($table, $pkey, $id, $throwEx = true)
    {

        // Retorna apenas um único registro
        $arr = $this->selectDados(" SELECT * FROM {$this->getSchema($table)}
                                    WHERE lower(CAST({$pkey} AS CHARACTER VARYING )) = lower(CAST('{$id}' AS CHARACTER VARYING))
                                    -- AND reciclar = false
                                    LIMIT 1 ");

        if (getCounter($arr) > 0) {
            return new RowObj($arr[0]);
        }

        if ($throwEx) {
            throw new SequenceException("Não houve registro para este item ({$id}) na tabela '" . $table . "', campo:" . $pkey . ", indice: " . $id);
        }
        return new RowObj(array());

    }

    /*
     * SE HOUVER REGISTROS RETORNARA OS REGISTRO, CASO CONTRARIO RETORNA FALSE OU EXCEPTION;
     */
    public function getAllRowByKey($table, $pkey, $id, $throwEx = true, $orderField = null, $orderType = 'ASC')
    {

        $sql = " SELECT * FROM {$this->getSchema($table)} WHERE {$pkey}='{$id}' ";

        if (!is_null($orderField)) {
            $sql .= " ORDER BY {$orderField} $orderType ";
        }

        $arr = $this->selectDados($sql);

        if (getCounter($arr) > 0) {
            return new AllRowsObj($arr);
        }

        if ($throwEx) {
            throw new SequenceException("Não houve registro para este item ({$id}) na tabela '" . $table . "', campo:" . $pkey . ", indice: " . $id);
        }
        return new AllRowsObj(array());

    }

    /*
     * SE HOUVER REGISTROS RETORNARA OS REGISTRO, CASO CONTRARIO RETORNA FALSE;
     */
    public function getPosicionedKey($table, $pkey, $id)
    {

        return $this->getRowByKey($table, $pkey, $id, false);
        //return new RowObj( array());

    }

    /**
     * Havendo identificador, o commit também dependerá do
     * identificador do start para concluir.
     */
    public function strartTransaction($id = "")
    {

        /**
         * Is there is not a name, set new name
         */
        if (empty(QueryManager::$transactionID)) {
            QueryManager::$transactionID = $id;
        }

        $this->executeSql("START TRANSACTION");

    }

    public function commitTransaction($id = "")
    {

        if (QueryManager::$transactionID === $id) {
            $this->executeSql("COMMIT");
        }

    }

    public function rollbackTransaction()
    {
        $this->executeSql("ROLLBACK");
    }

    public function isRemote()
    {
        return (ConexaoPdo::getBancoUso() == 'goondesign1' ? true : false);
    }

    public function dropInstanceConnection()
    {
        ConexaoPdo::dropInstance();
    }

    public function isConnected()
    {
        return $this->keepPdoInstance;
    }

}

class RowObj
{

    public $obj_result;

    public function __construct($obj)
    {

        $this->obj_result = $obj;
    }

    public function getItem($property, $empty = true)
    {

        $new_val = null;

        if (isset($this->obj_result->$property)) {
            $new_val = $this->obj_result->$property;
        }

        if ($empty == false && is_null($new_val)) {

            throw new SequenceException("propriedade $property nao pode ser vazia");

        }

        return $new_val;

    }

    public function set($property, $value)
    {

        if (!is_null($this->obj_result)) {
            $this->obj_result->$property = $value;
        }

    }

    public function get($property, $empty = true)
    {
        return $this->getItem($property, $empty);
    }

    public function getArray()
    {
        return array($this->obj_result);
    }

}

class AllRowsObj
{

    public $obj_result;

    public function __construct(array $array)
    {
        $this->obj_result = $array;
    }

    public function getCount()
    {
        return getCounter($this->obj_result);
    }

    public function get($property, $index = 0, $empty = true)
    {
        return $this->getItem($property, $index, $empty);
    }

    public function getItem($property, $index = 0, $empty = true)
    {

        $new_val = null;

        if (isset($this->obj_result[$index]->$property)) {
            $new_val = $this->obj_result[$index]->$property;
        }

        if ($empty == false && is_null($new_val)) {

            throw new SequenceException("propriedade $property nao pode ser vazia");

        }

        return $new_val;

    }

    public function getArray()
    {
        return (array) $this->obj_result;
    }

}
