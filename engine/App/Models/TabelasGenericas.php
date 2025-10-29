<?php

class TabelasGenericas extends ADAO
{

    public function listarDadosAMF(TabelasGenericasVO $dados = null)
    {

        $this->sql = " SELECT
                p.codtabelagenerica as id,
				 p.*,
				 (select count(*) from {$this->getSchema('campostabelasgenericas')} where p.codtabelagenerica = codtabelagenerica and reciclar = false ) as qtdcampos
				 FROM  {$this->getSchema('tabelasgenericas')} p
				 WHERE reciclar = false ";

        if (!empty($dados->codtabelagenerica)) {
            $this->sql .= " AND codtabelagenerica = {$dados->codtabelagenerica} ";
        }

        if (!empty($dados->nome)) {
            $this->sql .= " AND nome ILIKE '%{$dados->nome}%' ";
        }

        if (!empty($dados->pertence)) {
            $this->sql .= " AND pertence = '{$dados->pertence}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND p.inativar = true ";
            } else {
                $this->sql .= " AND p.inativar = false ";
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

    public function listToServices(TabelasGenericasVO $dados = null)
    {

        $sql = " SELECT
				 t.*
				 FROM  {$this->getSchema('tabelasgenericas')} t
				 WHERE t.reciclar = false
				 AND t.pertence = 2 ";

        if (!empty($dados->nome)) {
            $sql .= " AND t.nome = '{$dados->nome}' ";
        }

        if (!empty($dados->codtabelagenerica)) {
            $sql .= " AND t.codtabelagenerica = {$dados->codtabelagenerica} ";
        }

        if (getCounter($dados->in) > 0) {
            $sql .= $this->queryManager->getPreparedIn($dados->in);
        }

        $sql .= " ORDER BY nome ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista registros da tabela generica com base no campo principal
     * @param TabelasGenericasVO $dados
     * @param $field_where nome do campo para filtro
     * @param TabelasGenericasVO $dados
     * @return result (data collection)
     */
    public function getLastEvents(TabelasGenericasVO $dados, $field_where, $value_where)
    {

        // Check noma da tabela no dicionário
        $this->listToServices($dados);

        $nome = $this->getSchema(COMP_TAB_GEN . $this->get('nome'));

        $sql = " SELECT * FROM {$nome} WHERE 1=1 ";

        // if (!empty($nome)) {
        // $sql .= " AND t.nome = {$nome} ";
        // }

        $sql .= " AND {$field_where}='{$value_where}' ";

        $id_field = (COMP_TAB_GEN . ID_NAME_TAB_GEN);

        $sql .= " ORDER BY {$id_field} DESC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Funcao para eventos, verifica se j existe registro para este particpante
     * @param codevento
     * @param codevento
     */
    public function checkReadyExists(TabelasGenericasVO $dados, $codevento, $field_where, $value_where)
    {

        $this->listToServices($dados);

        $nome = $this->getSchema(COMP_TAB_GEN . $this->get('nome'));

        $sql = " SELECT * FROM {$nome} WHERE 1=1 ";

        // if (!empty($nome)) {
        // $sql .= " AND t.nome = {$nome} ";
        // }

        $sql .= " AND codevento = {$codevento} ";
        $sql .= " AND {$field_where}='{$value_where}' ";

        // $sql .= " ORDER BY nome ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista um determinado registro de um evento expecifico
     * @param $dados
     * @param $codevento
     * @param $id registro generic
     * @return data collection
     */
    public function getGenericDataFromEvent(TabelasGenericasVO $dados, $codevento, $hash)
    {

        $this->listToServices($dados);

        $nome = $this->getSchema(COMP_TAB_GEN . $this->get('nome'));

        $sql = " SELECT * FROM {$nome} WHERE 1=1 ";

        // if (!empty($nome)) {
        // $sql .= " AND t.nome = {$nome} ";
        // }

        $sql .= " AND codevento = {$codevento} ";
        //$sql .= " AND " . (COMP_TAB_GEN . ID_NAME_TAB_GEN) . " = {$id} ";
        $sql .= " AND hash_id = '{$hash}' ";

        // $sql .= " ORDER BY nome ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista registros da tabela genérica
     * @param $dados
     * @param $filter_dt filtro de dados
     * @param $filter_col filtro de colunas
     * @return array
     */
    public function getData(TabelasGenericasVO $dados, array $filter_dt = null, array $filter_col = null, $more_and = "")
    {

        $dados->mandatoryProp(array("codtabelagenerica"));

        $tabelasGenericas = new TabelasGenericas();
        $tabelasGenericas->listToServices($dados);

        $nome = $this->getSchema(COMP_TAB_GEN . $tabelasGenericas->get('nome'));

        $sql = " SELECT * FROM {$nome} WHERE 1=1 ";

        // valida tipos
        for ($i = 0; $i < getCounter($filter_dt); $i++) {

            // Traformar array em objeto
            $filter_dt[$i] = (object) $filter_dt[$i];

            if (!isset($filter_dt[$i]->operation) || empty($filter_dt[$i]->operation)) {

                throw new SequenceException("Operação não especificada.");

            }

            // Salta em casos de operadores de final de SQL
            if ($filter_dt[$i]->operation == "limit") {
                continue;
            }

            // Verifica se está sendo utilizar o campo interno da tabela
            // como filtro de dados.
            if ($filter_dt[$i]->column != COMP_TAB_GEN . ID_NAME_TAB_GEN) {

                $camposTabelasGenericasVO = new CamposTabelasGenericasVO();
                $camposTabelasGenericasVO->codtabelagenerica = $dados->codtabelagenerica;
                $camposTabelasGenericasVO->nome = $filter_dt[$i]->column;

                $camposTabelasGenericas = new CamposTabelasGenericas();
                $camposTabelasGenericas->getFieldIfExists($camposTabelasGenericasVO);

                // just if exists em field tables
                if ($camposTabelasGenericas->countResults == 0) {
                    throw new SequenceException("Campo '{$camposTabelasGenericasVO->nome}' não existente no cadastro de campos da tabela genérica " . $tabelasGenericas->get('descricao'));
                }

                switch ($filter_dt[$i]->operation) {

                    case 'like':
                    case 'ilike':
                        $filter_dt[$i]->value = "'%{$filter_dt[$i]->value}%'";
                        break;
                    default:

                        /* Verificação dos tipos aceitos pelo campos do banco
                         * 1 = Inteiros
                         * 2 = Numéricos
                         * 3 = Textos
                         * 4 = Caracters
                         * 5 = Data
                         * 6 = Booleans
                         * */

                        switch ($camposTabelasGenericas->result[0]->tipo) {
                            case 1:
                            case 2:
                            case 8:
                                $filter_dt[$i]->value = "cast({$filter_dt[$i]->value} AS CHARACTER VARYING)";
                                break;
                            case 3:
                            case 4:
                                $filter_dt[$i]->value = "'{$filter_dt[$i]->value}'";
                                break;
                            case 5:
                                break;
                            case 6:
                                $filter_dt[$i]->value = "'{$filter_dt[$i]->value}'";
                                break;
                            default:
                                throw new SequenceException("Tipo não localizado em " . __METHOD__);
                                break;
                        }

                        break;
                }

                $sql .= " AND cast({$filter_dt[$i]->column} AS CHARACTER VARYING) {$filter_dt[$i]->operation} {$filter_dt[$i]->value} ";

            } else {

                $sql .= " AND {$filter_dt[$i]->column} {$filter_dt[$i]->operation} {$filter_dt[$i]->value} ";

            }

        }

        // Concatena novas condições
        $sql .= $more_and;

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        //dd($filter_dt);

        // Restringe retorno demasiados de registros
        for ($i = 0; $i < getCounter($filter_dt); $i++) {

            if (isset($filter_dt[$i]->operation) && strtolower($filter_dt[$i]->operation) == "limit" && ($filter_dt[$i]->value > 0)) {

                $sql .= " LIMIT " . $filter_dt[$i]->value;
                break;
            }
        }

        // if (!empty($dados->limite)) {
        // }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista registros da tabela generica pelo ID
     * @param $dados
     * @param $id = id do registro
     * @return data collection
     */
    public function getGenericDataById(TabelasGenericasVO $dados, $id = "")
    {

        $this->listToServices($dados);

        $table_name = $this->getSchema(COMP_TAB_GEN . $this->get('nome'));

        $sql = " SELECT * FROM {$table_name} WHERE 1=1 ";

        if ($id != "") {
            $sql .= " AND " . (COMP_TAB_GEN . ID_NAME_TAB_GEN) . " = " . $id;
        }

        $sql .= " ORDER BY " . (COMP_TAB_GEN . ID_NAME_TAB_GEN) . " ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getTableIfExist(TabelasGenericasVO $dados = null)
    {

        $sql = " SELECT
                 p.*
                 FROM  {$this->getSchema('tabelasgenericas')} p
                 WHERE reciclar = false ";

        //if (!empty($dados -> codtabelagenerica)) {
        $sql .= " AND codtabelagenerica = {$dados->codtabelagenerica} ";
        //}

        //$sql .= " ORDER BY nome ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TabelasGenericasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codtabelagenerica) AS codtabelagenerica
                                                FROM {$obQuery->getSchema("tabelasgenericas")} p
                                                WHERE p.nome is null
                                                AND p.reciclar = true ");

        $obQuery->setTable($obQuery->getSchema("tabelasgenericas"));
        $obQuery->setFieldAndValue("nome", null);
        $obQuery->setFieldAndValue("descricao", null);
        $obQuery->setReturningFields(array("codtabelagenerica"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(TabelasGenericasVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->nome = strtolower(trim(TrataCaracteres::caracteresParaBanco($dados->nome)));
        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $utils = new Utils();
        $dados->dataalteracao = $utils->setQuotationMarkToDb($utils->getCurrentDate());

        $this->setTable($obQuery->getSchema("tabelasgenericas"));
        $this->setFieldAndValue("nome", $dados->nome);
        $this->setFieldAndValue("descricao", $dados->descricao);
        $this->setFieldAndValue("titulo", $dados->titulo);
        $this->setFieldAndValue("texto", $dados->texto);
        $this->setFieldAndValue("dataalteracao", $dados->dataalteracao, QueryManager::$tipo_data);
        $this->setFieldAndValue("pertence", $dados->pertence, QueryManager::$tipo_number);
        $this->setFieldAndValue("inativar", $dados->inativar);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtabelagenerica", $dados->codtabelagenerica, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function deletarDadosAMF(TabelasGenericasVO $dados = null)
    {

        $this->executeSql("BEGIN TRANSACTION");

        $this->delete(" DELETE FROM  {$this->getSchema('tabelasgenericas')}
									WHERE codtabelagenerica = {$dados->codtabelagenerica}
									AND inativar = true ");

        $sql = " DROP TABLE {$this->getSchema($dados->nome)} CASCADE ";
        $this->executeSql($sql);

        $this->executeSql("COMMIT");

    }

    /**
     * Insert data from array
     * it could come from HTML or API by JSON
     */

    public function insertData(TabelasGenericasVO $tabelasGenericasVO, array $field_and_values)
    {

        /**
         * Se for identificado que a tabela utiliza
         * campo de referencia para controle próprio
         * do usuário o valor deverá ser true
         */
        $control_by_reference = false;

        /**
         * Se existe registro na tabela generica
         * o valor deverá ser true
         */
        $check_existent_row = false;

        $tabelasGenericasVO->mandatoryProp(array("codtabelagenerica"));

        if (empty($tabelasGenericasVO->nome)) {
            $tabelasGenericasVO->nome = $this->queryManager->getRowByKey("tabelasgenericas", "codtabelagenerica", $tabelasGenericasVO->codtabelagenerica)->get("nome");
        }

        $camposTabelaGenericasVO = new CamposTabelasGenericasVO();
        $camposTabelaGenericasVO->codtabelagenerica = $tabelasGenericasVO->codtabelagenerica;

        // Set table
        $obQueryPrepare = new QueryManager();
        $obQueryPrepare->setTable($obQueryPrepare->getSchema(COMP_TAB_GEN . $tabelasGenericasVO->nome));

        /**
         * Lista dos campos da tabela para validação e preechimento do SQL
         */
        $modelCamposTabelasGenericas = new CamposTabelasGenericas();
        $modelCamposTabelasGenericas->listToServices($camposTabelaGenericasVO);

        // Ponto de entrada para função do usuário
        $func = $this->getUserFunction("tbg001");

        if (!empty($func)) {
            eval("{$func};");
        }

        /**
         * Primeiro loop dos campos da tabela
         * (identificacao do campo de referencia)
         */
        for ($i = 0; $i < $modelCamposTabelasGenericas->countResults; $i++) {

            $field_name = $modelCamposTabelasGenericas->getItemNew('nome', $i);

            /**
             * Faz a checagem do campo de referencia da tabela, o campo de controle do cliente
             * Se encontrado é pq o cliente trabalhar com campo de controle particular
             * normalmente utilizado para que envia dados pela API do sequence
             */
            if ($this->getBoolean($modelCamposTabelasGenericas->getItemNew('referenciaapi', $i))) {

                $key = $field_name;

                if (!isset($field_and_values[$key])) {
                    throw new SequenceException("Campo {$key} de referencia não informado");
                }

                $value = $field_and_values[$key];

                if (empty($value)) {
                    throw new SequenceException("Não foi informado valor de referencia no campo {$key} para este registro");
                }

                $control_by_reference = true;
                //$modelCamposTabelasGenericas -> getItemNew('reference', $i);
                $name_id_field_reference = $field_name;
                $type_id_field_reference = $this->getConvertedType($modelCamposTabelasGenericas->getItemNew('tipo', $i));
                $value_id_field_reference = $value;
                break;
            }

        }

        /**
         * Verifica existencia de registro na tabela genérica através do campo de referencia na tabela de campos genéricos
         */
        if ($control_by_reference) {

            $dtTabelasGenericas = new TabelasGenericas();
            $dtTabelasGenericas->getData($tabelasGenericasVO, array(array('column' => $name_id_field_reference, 'operation' => '=', 'value' => $value_id_field_reference)));

            $check_existent_row = ($dtTabelasGenericas->countResults > 0);
        }

        /**
         * Segundo loop dos campos da tabela
         * (validacao dos campos e valores enviados)
         */

        for ($i = 0; $i < $modelCamposTabelasGenericas->countResults; $i++) {

            /**
             * Declaration of importants variables
             */
            $key = $modelCamposTabelasGenericas->getItemNew('nome', $i);

            // Seta campos ausentes
            if (!isset($field_and_values[$key])) {
                $field_and_values[$key] = "";
            }

            /**
             * Declaration of importants variables
             */

            $value = $field_and_values[$key];
            $file_size = '5M';

            /**
             * Validação para upload de imagens/files
             */
            if ($modelCamposTabelasGenericas->getItemNew('formatacao', $i) == 7) {

                // Analise se tem valor e se a origem é API (base64)
                if (!empty($value) && $this->isFromApi($field_and_values)) {

                    /**
                     * tratamento para arquivos base64
                     * se não estiver vazio, pode ser base64
                     */

                    // testa tamanho
                    if (strlen($value) > $this->return_bytes($file_size)) {
                        throw new SequenceException("A string base64 é maior que {$file_size} para o campo: " . $key);
                    }

                    $file = $this->saveBase64AsFile($value);

                    // verifica typo de arquivos
                    if ($this->checkAllowedFileType($this->explodeNoEmptyValue($modelCamposTabelasGenericas->getItemNew('opcoes', $i)), $file->getExtension()) == false) {
                        throw new SequenceException("O arquivo enviado o mime type: {$file->getMime()}, que resulta em: {$file->getExtension()}, e este tipo não é permitido para o campo: " . $key);
                    }

                    // verifica tamanho do arquivo
                    if ($this->checkFileSize($file->getSize(), $file_size) == false) {
                        throw new SequenceException("O arquivo enviado deve ser menor que {$file_size} para o campo: " . $key);
                    }

                    $name = $file->getName() . "_tbg_." . $file->getExtension();
                    $new_dir = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR;

                    $value = "";

                    if ($file->copyFile($new_dir . $name)) {
                        $value = $name;
                    }

                } else {

                    // Check there's any file uploaded
                    if ($this->checkAnyUploadedFileExists($key)) {

                        $obImag = new Imagens($key, null, 99);

                        // se for obrigatório envio de arquivos, teste se existe arquivos
                        if ($this->getBoolean($modelCamposTabelasGenericas->getItemNew('obrigatorio', $i)) && !$obImag->checkThereIsFile()) {
                            throw new SequenceException("É necessário " . $modelCamposTabelasGenericas->getItemNew('titulo', $i));
                        }

                        if ($obImag->checkThereIsFile()) {

                            $modelCamposTabelasGenericas->result[$i]->opcoes = trim($modelCamposTabelasGenericas->getItemNew('opcoes', $i));

                            if (empty($modelCamposTabelasGenericas->getItemNew('opcoes', $i))) {
                                throw new SequenceException("Tipo de arquivos não foram definidos no campo: " . $modelCamposTabelasGenericas->getItemNew('titulo', $i));
                            }

                            // verifica typo de arquivos
                            if ($obImag->checkType($this->explodeNoEmptyValue($modelCamposTabelasGenericas->getItemNew('opcoes', $i))) == false) {
                                throw new SequenceException("O tipo de arquivo não é permitido.");
                            }

                            // verifica tamanho do arquivo
                            if ($obImag->checkSize($file_size) == false) {
                                throw new SequenceException("O arquivo enviado deve ser menor que {$file_size}");
                            }

                            $obImag->carregaImagem(900, '_tbg_' . $tabelasGenericasVO->codtabelagenerica, DIRFOTOS, ConexaoPadrao::getSchema());
                            $value = $obImag->getNovoNome();

                        }
                    }
                }
            }

            /**
             * Valida se já existe registro para este referencia eo campo for vazio.
             * Então informa o valor padrão do campo
             */
            if ($check_existent_row === false && strlen($value) == 0 && empty($field_and_values[COMP_TAB_GEN . ID_NAME_TAB_GEN])) {
                $value = $modelCamposTabelasGenericas->getItemNew('valorpadrao', $i, false);
            }

            /**
             * Verifica campos obrigatórios que precisar ter algum valor
             */
            if ($this->getBoolean($modelCamposTabelasGenericas->getItemNew('obrigatorio', $i))) {
                if (strlen($value) == 0) {
                    //throw new SequenceException("Favor, preencher o campo " . $modelCamposTabelasGenericas->getItemNew('nome', $i) . ":" . $modelCamposTabelasGenericas->getItemNew('titulo', $i));
                    throw new SequenceException("Favor, preencher o campo " . $modelCamposTabelasGenericas->getItemNew('titulo', $i));
                }
            }

            // get database field types
            $type = $this->getConvertedType($modelCamposTabelasGenericas->getItemNew('tipo', $i));

            switch ($type) {
                case QueryManager::$tipo_data:

                    // não havendo valor, nao entra na validação
                    if (!empty($value)) {

                        if ($this->validateAmericanData($value)) {
                            //throw new SequenceException("O Campo {$modelCamposTabelasGenericas->getItemNew('titulo', $i)} nao cumpre o formato 0000-00-00, informado {$value}");
                            $value = $this->convertDataToBrasilian($value);
                        }

                        // se é data vinda da API, tratamento diferente
                        // if ($this->isFromApi($field_and_values)) {
                        // }

                        // valida formatacao da data
                        if (!$this->validateData($value)) {
                            throw new SequenceException("O Campo {$modelCamposTabelasGenericas->getItemNew('titulo', $i)} nao cumpre o formato 00/00/0000, informado {$value}");
                        }

                        // valida existencia da data no calendario gregoriano
                        if (!$this->checkData($value)) {
                            throw new SequenceException("O Campo {$modelCamposTabelasGenericas->getItemNew('titulo', $i)} nao possui uma data valida, informado {$value}");
                        }
                    }

                    break;
            }

            // Se for do tipo CPF ou CNPJ
            if (($modelCamposTabelasGenericas->getItemNew('formatacao', $i) == 2) || ($modelCamposTabelasGenericas->getItemNew('formatacao', $i) == 3)) {

                if ($value !== "") {
                    // Checka CPF ou CNPJ se e valido
                    $validaCpfCnpj = new \App\Tools\ValidaCpfCnpj($value);

                    $test_chave = $validaCpfCnpj->valida();

                    if ($test_chave === false) {
                        throw new SequenceException("Dados informados no {$modelCamposTabelasGenericas->getItemNew('titulo', $i)} s&atilde;o invalidos para prosseguir, favor verifique.");
                    }
                }

            }

            // Se for do tipo E-mail
            if ($modelCamposTabelasGenericas->getItemNew('formatacao', $i) == 4) {

                // Checka e-mail válido
                if (!$this->validaMailPadrao($value)) {
                    throw new SequenceException("Favor, informe um e-mail válido");
                }

                if (isset($field_and_values['aceitanews']) && strtolower($field_and_values['aceitanews']) == 'sim') {

                    $arr_emails = $this->explodeNoEmptyValue($value);

                    foreach ($arr_emails as $key_mail => $value_mail) {

                        try {
                            $emailsVO = new EmailsVO();
                            $emailsVO->email = $value_mail;

                            $emails = new Emails();
                            $emails->insertNewItens($emailsVO);
                        } catch (SequenceException $e) {
                            //throw new SequenceException($e->message);
                        }

                    }

                }

            }

            $obQueryPrepare->setFieldAndValue($key, $value, $type, true, true);

        }

        /**
         * Gerenciamento de Insert ou Update do registro
         * de tabela enviados pela API
         */
        if ($control_by_reference) {

            if ($check_existent_row === false) {

                // Insert hash_id
                $obQueryPrepare->setFieldAndValue('hash_id', $this->compositeToken(), QueryManager::$tipo_char);

                // nao havendo ID, insert
                $obQueryPrepare->setReturningFields(array(COMP_TAB_GEN . ID_NAME_TAB_GEN));

                parent::executeSql($obQueryPrepare->getPreparedInsertStatement());

                return parent::getObjetoDados();

            } else {

                // havendo ID, update
                $obQueryPrepare->setFieldAndValueWhereCondition($name_id_field_reference, $field_and_values[$name_id_field_reference], $type_id_field_reference);

                $obQueryPrepare->setReturningFields(array(COMP_TAB_GEN . ID_NAME_TAB_GEN));

                parent::executeSql($obQueryPrepare->getPreparedUpdateStatement());

                return parent::getObjetoDados();

            }

        } else {

            /**
             * Gerenciamento de Insert ou Update do registro
             * de tabela enviados pelo form HTML
             */

            if (isset($field_and_values[COMP_TAB_GEN . ID_NAME_TAB_GEN]) && $field_and_values[COMP_TAB_GEN . ID_NAME_TAB_GEN] > 0) {
                // havendo ID, update
                $obQueryPrepare->setFieldAndValueWhereCondition(COMP_TAB_GEN . ID_NAME_TAB_GEN, $field_and_values[COMP_TAB_GEN . ID_NAME_TAB_GEN], QueryManager::$tipo_number);

                $obQueryPrepare->setReturningFields(array(COMP_TAB_GEN . ID_NAME_TAB_GEN));

                //dd($obQueryPrepare->getPreparedUpdateStatement(), $field_and_values);

                parent::executeSql($obQueryPrepare->getPreparedUpdateStatement());

                return parent::getObjetoDados();

            } else {

                // Insert hash_id
                $obQueryPrepare->setFieldAndValue('hash_id', $this->compositeToken(), QueryManager::$tipo_char);

                // nao havendo ID, insert
                $obQueryPrepare->setReturningFields(array(COMP_TAB_GEN . ID_NAME_TAB_GEN));

                parent::executeSql($obQueryPrepare->getPreparedInsertStatement());

                return parent::getObjetoDados();

            }
        }

    }

    // Utilizado pra inserir valor internamente, não oriundo de formulários
    public function internalInsertData(TabelasGenericasVO $tabelasGenericasVO, array $field_and_values)
    {

        $tabelasGenericasVO->mandatoryProp(array("codtabelagenerica"));

        if (empty($tabelasGenericasVO->nome)) {
            $tabelasGenericasVO->nome = $this->queryManager->getRowByKey("tabelasgenericas", "codtabelagenerica", $tabelasGenericasVO->codtabelagenerica)->get("nome");
        }

        $camposTabelaGenericasVO = new CamposTabelasGenericasVO();
        $camposTabelaGenericasVO->codtabelagenerica = $tabelasGenericasVO->codtabelagenerica;

        // Set table
        $obQueryPrepare = new QueryManager();
        $obQueryPrepare->setTable($obQueryPrepare->getSchema(COMP_TAB_GEN . $tabelasGenericasVO->nome));

        /**
         * Lista dos campos da tabela para validação e preechimento do SQL
         */
        $modelCamposTabelasGenericas = new CamposTabelasGenericas();
        $modelCamposTabelasGenericas->listToServices($camposTabelaGenericasVO);

        // Ponto de entrada para função do usuário
        // $func = $this->getUserFunction("tbg001");

        // if (!empty($func)) {
        //     eval("{$func};");
        // }

        /**
         * Segundo loop dos campos da tabela
         * (validacao dos campos e valores enviados)
         */

        for ($i = 0; $i < $modelCamposTabelasGenericas->countResults; $i++) {

            /**
             * Declaration of importants variables
             */
            $key = $modelCamposTabelasGenericas->getItemNew('nome', $i);

            // Ignora campos ausentes
            if (!isset($field_and_values[$key])) {
                continue;
            }

            /**
             * Declaration of importants variables
             */
            $value = $field_and_values[$key];
            $file_size = '5M';

            /**
             * Validação para upload de imagens/files
             */
            if ($modelCamposTabelasGenericas->getItemNew('formatacao', $i) == 7) {

                // Analise se tem valor e se a origem é API (base64)
                if (!empty($value) && $this->isFromApi($field_and_values)) {

                    /**
                     * tratamento para arquivos base64
                     * se não estiver vazio, pode ser base64
                     */

                    // testa tamanho
                    if (strlen($value) > $this->return_bytes($file_size)) {
                        throw new SequenceException("A string base64 é maior que {$file_size} para o campo: " . $key);
                    }

                    $file = $this->saveBase64AsFile($value);

                    // verifica typo de arquivos
                    if ($this->checkAllowedFileType($this->explodeNoEmptyValue($modelCamposTabelasGenericas->getItemNew('opcoes', $i)), $file->getExtension()) == false) {
                        throw new SequenceException("O arquivo enviado o mime type: {$file->getMime()}, que resulta em: {$file->getExtension()}, e este tipo não é permitido para o campo: " . $key);
                    }

                    // verifica tamanho do arquivo
                    if ($this->checkFileSize($file->getSize(), $file_size) == false) {
                        throw new SequenceException("O arquivo enviado deve ser menor que {$file_size} para o campo: " . $key);
                    }

                    $name = $file->getName() . "_tbg_." . $file->getExtension();
                    $new_dir = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR;

                    $value = "";

                    if ($file->copyFile($new_dir . $name)) {
                        $value = $name;
                    }

                } else {

                    // Check there's any file uploaded
                    if ($this->checkAnyUploadedFileExists($key)) {

                        $obImag = new Imagens($key, null, 99);

                        // se for obrigatório envio de arquivos, teste se existe arquivos
                        if ($this->getBoolean($modelCamposTabelasGenericas->getItemNew('obrigatorio', $i)) && !$obImag->checkThereIsFile()) {
                            throw new SequenceException("É necessário " . $modelCamposTabelasGenericas->getItemNew('titulo', $i));
                        }

                        if ($obImag->checkThereIsFile()) {

                            $modelCamposTabelasGenericas->result[$i]->opcoes = trim($modelCamposTabelasGenericas->getItemNew('opcoes', $i));

                            if (empty($modelCamposTabelasGenericas->getItemNew('opcoes', $i))) {
                                throw new SequenceException("Tipo de arquivos não foram definidos no campo: " . $modelCamposTabelasGenericas->getItemNew('titulo', $i));
                            }

                            // verifica typo de arquivos
                            if ($obImag->checkType($this->explodeNoEmptyValue($modelCamposTabelasGenericas->getItemNew('opcoes', $i))) == false) {
                                throw new SequenceException("O tipo de arquivo não é permitido.");
                            }

                            // verifica tamanho do arquivo
                            if ($obImag->checkSize($file_size) == false) {
                                throw new SequenceException("O arquivo enviado deve ser menor que {$file_size}");
                            }

                            $obImag->carregaImagem(900, '_tbg_' . $tabelasGenericasVO->codtabelagenerica, DIRFOTOS, ConexaoPadrao::getSchema());
                            $value = $obImag->getNovoNome();

                        }
                    }
                }
            }

            /**
             * Verifica campos obrigatórios que precisar ter algum valor
             */
            if ($this->getBoolean($modelCamposTabelasGenericas->getItemNew('obrigatorio', $i))) {
                if (strlen($value) == 0) {
                    //throw new SequenceException("Favor, preencher o campo " . $modelCamposTabelasGenericas->getItemNew('nome', $i) . ":" . $modelCamposTabelasGenericas->getItemNew('titulo', $i));
                    throw new SequenceException("Favor, preencher o campo " . $modelCamposTabelasGenericas->getItemNew('titulo', $i));
                }
            }

            /**
             * Se não for obrigatório e tambem não possuir valor, poderá ser desprezado
             */

            if (empty($value)) {
                continue;
            }

            // get database field types
            $type = $this->getConvertedType($modelCamposTabelasGenericas->getItemNew('tipo', $i));

            switch ($type) {
                case QueryManager::$tipo_data:

                    // não havendo valor, nao entra na validação
                    if (!empty($value)) {

                        if ($this->validateAmericanData($value)) {
                            //throw new SequenceException("O Campo {$modelCamposTabelasGenericas->getItemNew('titulo', $i)} nao cumpre o formato 0000-00-00, informado {$value}");
                            $value = $this->convertDataToBrasilian($value);
                        }

                        // se é data vinda da API, tratamento diferente
                        // if ($this->isFromApi($field_and_values)) {

                        //     if (!$this->validateAmericanData($value)) {
                        //         throw new SequenceException("O Campo {$modelCamposTabelasGenericas->getItemNew('titulo', $i)} nao cumpre o formato 0000-00-00, informado {$value}");
                        //     }

                        //     $value = $this->convertDataToBrasilian($value);

                        // }

                        // valida formatacao da data
                        if (!$this->validateData($value)) {
                            throw new SequenceException("O Campo {$modelCamposTabelasGenericas->getItemNew('titulo', $i)} nao cumpre o formato 00/00/0000, informado {$value}");
                        }

                        // valida existencia da data no calendario gregoriano
                        if (!$this->checkData($value)) {
                            throw new SequenceException("O Campo {$modelCamposTabelasGenericas->getItemNew('titulo', $i)} nao possui uma data valida, informado {$value}");
                        }
                    }

                    break;
            }

            // Se for do tipo CPF ou CNPJ
            if (($modelCamposTabelasGenericas->getItemNew('formatacao', $i) == 2) || ($modelCamposTabelasGenericas->getItemNew('formatacao', $i) == 3)) {

                if ($value !== "") {
                    // Checka CPF ou CNPJ se e valido
                    $validaCpfCnpj = new \App\Tools\ValidaCpfCnpj($value);

                    $test_chave = $validaCpfCnpj->valida();

                    if ($test_chave === false) {
                        throw new SequenceException("Dados informados no {$modelCamposTabelasGenericas->getItemNew('titulo', $i)} s&atilde;o invalidos para prosseguir, favor verifique.");
                    }
                }

            }

            // Se for do tipo E-mail
            if ($modelCamposTabelasGenericas->getItemNew('formatacao', $i) == 4) {

                // Checka e-mail válido
                if (!$this->validaMailPadrao($value)) {
                    throw new SequenceException("Favor, informe um e-mail válido");
                }

                if (isset($field_and_values['aceitanews']) && strtolower($field_and_values['aceitanews']) == 'sim') {

                    $arr_emails = $this->explodeNoEmptyValue($value);

                    foreach ($arr_emails as $key_mail => $value_mail) {

                        try {
                            $emailsVO = new EmailsVO();
                            $emailsVO->email = $value_mail;

                            $emails = new Emails();
                            $emails->insertNewItens($emailsVO);
                        } catch (SequenceException $e) {
                            //throw new SequenceException($e->message);
                        }

                    }

                }

            }

            $obQueryPrepare->setFieldAndValue($key, $value, $type);

        }

        /**
         * Gerenciamento de Insert ou Update do registro
         * de tabela enviados pelo form HTML
         */

        if (isset($field_and_values[COMP_TAB_GEN . ID_NAME_TAB_GEN]) && $field_and_values[COMP_TAB_GEN . ID_NAME_TAB_GEN] > 0) {
            // havendo ID, update
            $obQueryPrepare->setFieldAndValueWhereCondition(COMP_TAB_GEN . ID_NAME_TAB_GEN, $field_and_values[COMP_TAB_GEN . ID_NAME_TAB_GEN], QueryManager::$tipo_number);

            $obQueryPrepare->setReturningFields(array(COMP_TAB_GEN . ID_NAME_TAB_GEN));

            parent::executeSql($obQueryPrepare->getPreparedUpdateStatement());

            return parent::getObjetoDados();

        } else {

            // Insert hash_id
            $obQueryPrepare->setFieldAndValue('hash_id', $this->compositeToken(), QueryManager::$tipo_char);

            // nao havendo ID, insert
            $obQueryPrepare->setReturningFields(array(COMP_TAB_GEN . ID_NAME_TAB_GEN));

            parent::executeSql($obQueryPrepare->getPreparedInsertStatement());

            return parent::getObjetoDados();

        }

    }

    /**
     * Delete data
     * @param $id = Originado do formulário html
     * @param $field_and_values = Originado da API de integrção
     */
    public function deleteData(TabelasGenericasVO $dados, $id = null, array $field_and_values = null)
    {

        $dados->mandatoryProp(array("codtabelagenerica"));

        // Por padrão será utilizado do ID padrão da tabela
        $name_id_field_reference = (COMP_TAB_GEN . ID_NAME_TAB_GEN);
        $value_id_field_reference = (int) $id;

        $this->listToServices($dados);
        $table_name = $this->getSchema(COMP_TAB_GEN . $this->get('nome'));

        /**
         * verifica existencia de relacionamentos antes de excluir
         */
        $relacoesTabelasGenericasVO = new RelacoesTabelasGenericasVO();
        $relacoesTabelasGenericasVO->codtabelarelacional = $dados->codtabelagenerica;

        $relacoesTabelasGenericas = new RelacoesTabelasGenericas();
        $relacoesTabelasGenericas->listRelations($relacoesTabelasGenericasVO);

        for ($i = 0; $i < getCounter($relacoesTabelasGenericas->result); $i++) {

            $tmpTabelasGenericasVO = new TabelasGenericasVO();
            $tmpTabelasGenericasVO->codtabelagenerica = $relacoesTabelasGenericas->getItemNew("codtabelagenerica", $i);

            $tabelasGenericasRelations = new TabelasGenericas();
            $tabelasGenericasRelations->getData($tmpTabelasGenericasVO, [
                ['column' => $relacoesTabelasGenericas->getItemNew('descricao', $i), 'operation' => '=', 'value' => $value_id_field_reference],
            ]);

            $tab = $this->row("tabelasgenericas", "codtabelagenerica", $tmpTabelasGenericasVO->codtabelagenerica);

            if (getCounter($tabelasGenericasRelations->result) > 0) {
                throw new SequenceException("Não pode ser excluído pois está relacionado com um registro de " . $tab->get("descricao"));
            }

        }

        $sql = " DELETE FROM {$table_name} ";

        // A prioridade é do ID que vem do formulario do site

        if (is_null($id)) {

            /**
             * Lista dos campos da tabela para em busca da existencia de cmapos de referencia
             */
            $camposTabelaGenericasVO = new CamposTabelasGenericasVO();
            $camposTabelaGenericasVO->codtabelagenerica = $dados->codtabelagenerica;

            $modelCamposTabelasGenericas = new CamposTabelasGenericas();
            $modelCamposTabelasGenericas->listToServices($camposTabelaGenericasVO);

            for ($i = 0; $i < $modelCamposTabelasGenericas->countResults; $i++) {

                // check reference field
                // validadete reference field
                if ($this->getBoolean($modelCamposTabelasGenericas->getItemNew('referenciaapi', $i))) {

                    $name_id_field_reference = $modelCamposTabelasGenericas->getItemNew('nome', $i);
                    //$type_id_field_reference = $this -> getConvertedType($modelCamposTabelasGenericas -> getItemNew('tipo', $i));
                    //$value_id_field_reference = $field_and_values[$name_id_field_reference];
                    $value_id_field_reference = $field_and_values[$name_id_field_reference];
                }

            }
        }

        $sql .= " WHERE " . $name_id_field_reference . " = '" . $value_id_field_reference . "'";

        parent::delete($sql);

        return parent::getObjetoDados();
    }

    // get type from generica fields
    public function getConvertedType($tipo)
    {
        $type = QueryManager::$tipo_char;
        /* verificacao dos tipos aceitos pelo campos do banco
         * 1 = Inteiros
         * 2 = Numericos
         * 3 = Textos
         * 4 = Caracters
         * 5 = Data
         * 6 = Booleans
         * */
        switch ($tipo) {
            case 1:
            case 2:
            case 8:
                $type = QueryManager::$tipo_number;
                break;
            case 3:
            case 4:
                $type = QueryManager::$tipo_char;
                break;
            case 5:
                $type = QueryManager::$tipo_data;
                break;
            case 6:
                $type = QueryManager::$tipo_bool;
                break;
            case 7:
                $type = QueryManager::$tipo_time;
                break;
            default:
                throw new SequenceException("Tipo nao localizado em " . __METHOD__);
                break;
        }

        return $type;
    }

    /**
     * Test if the data comeing from API (controller)
     * @param $arr is array of data that come from API or HTML FORMS
     * @return boolean
     */
    public function isFromApi(array $arr)
    {
        return (isset($arr['dt_origem']) && $arr['dt_origem'] == 'api');
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(TabelasGenericasVO $dados)
    {
        if (empty($dados->codtabelagenerica)) {
            $dados->codtabelagenerica = $this->inserirDadosAMF()->codtabelagenerica;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("nome", "pertence", "codtabelagenerica"));

        $this->alterarDadosAMF($dados);

        return $dados->codtabelagenerica;

    }
    public function excluir(TabelasGenericasVO $dados)
    {
        $dados->mandatoryProp(array("codtabelagenerica"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("tabelasgenericas")}
									WHERE codtabelagenerica = {$dados->codtabelagenerica} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(TabelasGenericasVO $dados)
    {
        $dados->mandatoryProp(["codtabelagenerica", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("tabelasgenericas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtabelagenerica", $dados->codtabelagenerica, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(TabelasGenericasVO $dados = null)
    {

        $this->sql = "SELECT count(codtabelagenerica) FROM {$this->getSchema("tabelasgenericas")} WHERE reciclar = false ";

        if (!empty($dados->codtabelagenerica)) {
            $this->sql .= " AND codtabelagenerica = {$dados->codtabelagenerica} ";
        }

        if (!empty($dados->nome)) {
            $this->sql .= " AND nome ILIKE '%{$dados->nome}%' ";
        }

        if (!empty($dados->pertence)) {
            $this->sql .= " AND pertence = '{$dados->pertence}' ";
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
