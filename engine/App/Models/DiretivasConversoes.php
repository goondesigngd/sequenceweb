<?php

/**
 * Conversor de publicaçoes em newsletters ou notificaçoes
 */

class DiretivasConversoes extends ADAO
{

    /**
     * Modulo de origen, pelo qual será consultado os dados para obtenção das inforamcoes.
     * 1 = Cliente (Aniversariantes)
     * 2 = Publicacoes
     * 3 = Tabelas genericas
     * 4 = Produtos
     * 5 = Aglutinador (Publicacoes, Produtos)
     */
    const MODULO_ORIGEM_CLIENTE = 1;
    const MODULO_ORIGEM_PUBLICACAO = 2;
    const MODULO_ORIGEM_TAB_GENERICAS = 3;
    const MODULO_ORIGEM_PRODUTOS = 4;
    const MODULO_ORIGEM_AGLUTINADOR = 5;
    const MODULO_ORIGEM_FORNECEDORES = 6;

    /**
     * 1 = Newsletters
     * 2 = Webspush
     * 3 = SMS
     * 4 = Mailing List (Somente manter a tabela de emails atualizada)
     */
    const CANAL_DESTINO_NEWSLETTERS = 1;
    const CANAL_DESTINO_WEBPUSH = 2;
    const CANAL_DESTINO_SMS = 3;
    const CANAL_DESTINO_MAILING = 4;

    public function listarDadosAMF(DiretivasConversoesVO $dados = null)
    {

        $sql = " SELECT
				 coddiretivaconversao as id,
                 *
				 FROM  {$this->getSchema('diretivasconversoes')}
				 WHERE reciclar = false ";

        if (!empty($dados->inativar)) {
            //$sql .= " AND inativar = '{$dados -> inativar}' ";
        }

        if (!empty($dados->coddiretivaconversao)) {
            $sql .= " AND coddiretivaconversao = {$dados->coddiretivaconversao} ";
        }

        if (!empty($dados->cronminute)) {
            $sql .= " AND (cronminute = {$dados->cronminute} OR  cronminute IS NULL)";
        }

        if (!empty($dados->cronhour)) {
            $sql .= " AND (cronhour = {$dados->cronhour} OR  cronhour IS NULL)";
        }

        if (!empty($dados->cronmonth)) {
            $sql .= " AND (cronmonth = {$dados->cronmonth} OR  cronmonth IS NULL)";
        }

        if (!empty($dados->crondayweek)) {
            $sql .= " AND (crondayweek = {$dados->crondayweek} OR  crondayweek IS NULL)";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY descricao ASC";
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

    public function listToServices(DiretivasConversoesVO $dados = null)
    {

        $sql = " SELECT
				 *
				 FROM  {$this->getSchema('diretivasconversoes')}
				 WHERE reciclar = false ";

        if (!empty($dados->inativar)) {
            $sql .= " AND inativar = '{$dados->inativar}' ";
        }

        if (!empty($dados->coddiretivaconversao)) {
            $sql .= " AND coddiretivaconversao = {$dados->coddiretivaconversao} ";
        }

        if (!empty($dados->cronminute)) {
            $sql .= " AND (cronminute = {$dados->cronminute} OR  cronminute IS NULL)";
        }

        if (!empty($dados->cronhour)) {
            $sql .= " AND (cronhour = {$dados->cronhour} OR  cronhour IS NULL)";
        }

        if (!empty($dados->cronmonth)) {
            $sql .= " AND (cronmonth = {$dados->cronmonth} OR  cronmonth IS NULL)";
        }

        if (!empty($dados->crondayweek)) {
            $sql .= " AND (crondayweek = {$dados->crondayweek} OR  crondayweek IS NULL)";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    /**
     * Just list the disponibles content directives.
     */
    public function listAvailables(DiretivasConversoesVO $dados = null)
    {

        $sql = " SELECT
				 *
				 FROM  {$this->getSchema('diretivasconversoes')}
				 WHERE reciclar = false
				 AND inativar = false ";

        //$sql .= " AND cast(nextexecutedate||' '||nextexecutetime as timestamp) <= cast('{$dados->nextexecutedate} {$dados->nextexecutetime}' as timestamp)";
        $sql .= " AND (cast(nextexecutedate+nextexecutetime as timestamp) <= cast('{$dados->nextexecutedate} {$dados->nextexecutetime}' as timestamp) OR (cast(nextexecutedate+nextexecutetime as timestamp) is null))";

        $sql .= " ORDER BY nextexecutedate DESC, nextexecutetime DESC ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(DiretivasConversoesVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(coddiretivaconversao) AS coddiretivaconversao
												FROM {$obQuery->getSchema("diretivasconversoes")} p
												WHERE p.codloja is null
												AND p.reciclar = true ");

        $obQuery->setTable($obQuery->getSchema("diretivasconversoes"));
        //$obQuery -> setFieldAndValue("hash", $this -> getIdHash());
        $obQuery->setFieldAndValue("descricao", null);
        $obQuery->setReturningFields(array("coddiretivaconversao"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    // Alter
    public function alterarDadosAMF(DiretivasConversoesVO $dados)
    {

        $dados->mandatoryProp(array("coddiretivaconversao"));

        //$dados -> descricao = trim(TrataCaracteres::caracteresParaBanco($dados -> descricao));

        // Na edição da diretiva será verificado e informado o próximo timer
        // de dexecução

        if (empty($dados->nextexecutedate)) {

            throw new SequenceException($dados->nextexecutetime);
            $dados->nextexecutedate = $this->getCron($this->buildCronString($dados))->date;
            $dados->nextexecutetime = $this->getCron($this->buildCronString($dados))->time;
        }

        $this->setTable($this->getSchema("diretivasconversoes"));

        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codtabelagenerica", $dados->codtabelagenerica, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValue("assunto", $dados->assunto, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValue("codcamponome", $dados->codcamponome, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcampoemail", $dados->codcampoemail, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcampofone", $dados->codcampofone, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfiltrodata", $dados->codfiltrodata, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValue("codpagina", $dados->codpagina, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupoemail", $dados->codgrupoemail, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("moduloorigem", $dados->moduloorigem, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("canaldestino", $dados->canaldestino, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValue("filterday", $dados->filterday, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("filtermonth", $dados->filtermonth, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("filteryear", $dados->filteryear, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValue("cronminute", $dados->cronminute, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("cronday", $dados->cronday, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("cronhour", $dados->cronhour, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("cronmonth", $dados->cronmonth, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("crondayweek", $dados->crondayweek, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("lastexecuteddate", $dados->lastexecuteddate, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("lastexecutedtime", $dados->lastexecutedtime, QueryManager::$tipo_time, $this->emptyRec);

        $this->setFieldAndValue("nextexecutedate", $dados->nextexecutedate, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("nextexecutetime", $dados->nextexecutetime, QueryManager::$tipo_time, $this->emptyRec);

        //throw new Exception($dados -> nextexecutetime);
        if (isset($dados->envioautomatico)) {
            $this->setFieldAndValue("envioautomatico", $dados->envioautomatico, QueryManager::$tipo_bool, $this->emptyRec);
        }
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("coddiretivaconversao", $dados->coddiretivaconversao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(DiretivasConversoesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $diretivasConversoesVO = new DiretivasConversoesVO();
                $diretivasConversoesVO->coddiretivaconversao = $dados->selects[$i];
                $this->excluir($diretivasConversoesVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(DiretivasConversoesVO $dados)
    {

        $dados->mandatoryProp(array("coddiretivaconversao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema("diretivasconversoes")} WHERE coddiretivaconversao = {$dados->coddiretivaconversao}");
    }

    // Dados pronto para uso do conversor
    public function filterData(DiretivasConversoesVO $diretivasConversoesVO)
    {

        // colecao de arrays emailsVO
        $arr_collection_dt = array();

        /**
         * Clintes aniversariantes do periodo
         */
        if ($diretivasConversoesVO->moduloorigem == DiretivasConversoes::MODULO_ORIGEM_CLIENTE) {

            $cadastrosVO = new CadastrosVO();
            $cadastrosVO->datanascimento = $this->getCurrentDate();

            $cadastros = new Cadastros();
            $cadastros->getByBirthDay($cadastrosVO);

            /**
             * SE O DESTINO FOR NEWSLETTERS
             * SERÁ PREPARADOS OS DADOS DE EMAILS
             */
            if ($diretivasConversoesVO->canaldestino == DiretivasConversoes::CANAL_DESTINO_NEWSLETTERS) {

                $diretivasConversoesVO->mandatoryProp(array("codgrupoemail"));

                for ($i2 = 0; $i2 < $cadastros->countResults; $i2++) {

                    $email_description = $cadastros->getItemNew('nome', $i2);
                    $arr_extracted_emails = $this->explodeNoEmptyValue($cadastros->getItemNew('email', $i2), ";");

                    // tratamento de mais de um emails por campo
                    foreach ($arr_extracted_emails as $value_email) {

                        $emailsVO = new EmailsVO();
                        $emailsVO->codloja = $cadastros->getItemNew('codlojacadastro', $i2, false);
                        $emailsVO->descricao = $email_description;
                        $emailsVO->email = $value_email;
                        $emailsVO->codgrupoemail = $diretivasConversoesVO->codgrupoemail;

                        // cadastro dos emails
                        $emails = new Emails();
                        try {
                            $arr_collection_dt[] = $emails->insertNewEmail($emailsVO)[0];
                        } catch (SequenceException $e) {
                            // não impede o processo
                        }

                    }
                }

            }

        }

        /**
         * Fornecedores aniversariantes do periodo
         */
        if ($diretivasConversoesVO->moduloorigem == DiretivasConversoes::MODULO_ORIGEM_FORNECEDORES) {

            $fornecedoresVO = new FornecedoresVO();
            $fornecedoresVO->datanascimento = $this->getCurrentDate();

            $fornecedores = new Fornecedores();
            $fornecedores->getByBirthDay($fornecedoresVO);

            /**
             * SE O DESTINO FOR NEWSLETTERS
             * SERÁ PREPARADOS OS DADOS DE EMAILS
             */
            if ($diretivasConversoesVO->canaldestino == DiretivasConversoes::CANAL_DESTINO_NEWSLETTERS) {

                $diretivasConversoesVO->mandatoryProp(array("codgrupoemail"));

                for ($i2 = 0; $i2 < $fornecedores->countResults; $i2++) {

                    $email_description = $fornecedores->getItemNew('razao', $i2);
                    $arr_extracted_emails = $this->explodeNoEmptyValue($fornecedores->getItemNew('email', $i2), ";");

                    // tratamento de mais de um emails por campo
                    foreach ($arr_extracted_emails as $value_email) {

                        $emailsVO = new EmailsVO();
                        $emailsVO->codloja = $diretivasConversoesVO->codloja;
                        $emailsVO->descricao = $email_description;
                        $emailsVO->email = $value_email;
                        $emailsVO->codgrupoemail = $diretivasConversoesVO->codgrupoemail;

                        // cadastro dos emails
                        $emails = new Emails();
                        try {
                            $arr_collection_dt[] = $emails->insertNewEmail($emailsVO)[0];
                        } catch (SequenceException $e) {
                            // não impede o processo
                        }

                    }
                }

            }

        }

        /**
         * EXTRAÇÃO DOS DADOS TENDO COMO ORIGEM AS
         * TABELAS GENÉREICAS
         */
        if ($diretivasConversoesVO->moduloorigem == DiretivasConversoes::MODULO_ORIGEM_TAB_GENERICAS) {

            // Retorna os dados da tabela genérica
            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $diretivasConversoesVO->codtabelagenerica;

            //$campo_gen_filter_dt = 'dtaniversa';

            $campo_gen_filter_dt = $this->row("campostabelasgenericas", "codcampotabelagenerica", $diretivasConversoesVO->codfiltrodata)->get("nome");

            /**
             * Modos de extração dos dados de tabelas genericas
             */

            /**
             * Regras para tratamento de filtros de data:
             * Automático: Que leva em consideração Dia, Mes, ANO corrente
             * Específico: Que leva em consideração o Dia, Mês, ANO informado.
             */

            $more_and = "";

            // Por dia
            if ($diretivasConversoesVO->filterday == 0) {
                $diretivasConversoesVO->filterday = $this->getCurrentDay();
                //$more_and .= " AND EXTRACT(DAY FROM {$campo_gen_filter_dt} ) = EXTRACT(DAY FROM CURRENT_DATE ) ";
            }

            if ($diretivasConversoesVO->filterday >= 1) {
                $more_and .= " AND EXTRACT(DAY FROM {$campo_gen_filter_dt} ) = {$diretivasConversoesVO->filterday} ";
            }

            // Por mes
            if ($diretivasConversoesVO->filtermonth == 0) {
                $diretivasConversoesVO->filtermonth = $this->getCurrentMonth();
                //$more_and .= " AND EXTRACT(MONTH FROM {$campo_gen_filter_dt} ) = EXTRACT(MONTH FROM CURRENT_DATE ) ";
            }

            if ($diretivasConversoesVO->filtermonth >= 1) {
                $more_and .= " AND EXTRACT(MONTH FROM {$campo_gen_filter_dt} ) = {$diretivasConversoesVO->filtermonth}  ";
            }

            // Por ano
            if ($diretivasConversoesVO->filteryear == 0) {
                $diretivasConversoesVO->filteryear = $this->getCurrentYear();
                //$more_and .= " AND EXTRACT(YEAR FROM {$campo_gen_filter_dt} ) = EXTRACT(YEAR FROM CURRENT_DATE ) ";
            }

            if ($diretivasConversoesVO->filteryear >= 1) {
                //$more_and .= " AND EXTRACT(YEAR FROM {$campo_gen_filter_dt} ) = {$diretivasConversoesVO -> filteryear}  ";
            }

            // não trás os vazios
            $more_and .= " AND {$campo_gen_filter_dt} IS NOT NULL ";
            //exit;

            $tabelasGenericas = new TabelasGenericas();
            $tabelasGenericas->getData($tabelasGenericasVO, null, null, $more_and);

            //throw new SequenceException($tabelasGenericas -> countResults);

            if ($tabelasGenericas->countResults == 0) {
                throw new SequenceException("Não houveram registro disponiveis na tabela: {$tabelasGenericasVO->codtabelagenerica}");
            }

            /**
             * SE O DESTINO FOR NEWSLETTERS
             * SERÁ PREPARADOS OS DADOS DE EMAILS
             */
            if ($diretivasConversoesVO->canaldestino == DiretivasConversoes::CANAL_DESTINO_NEWSLETTERS) {

                $diretivasConversoesVO->mandatoryProp(array("codgrupoemail"));

                // Informar os campos da tabela generica na diretiva
                // (talvez precisaremos de uma tabela auxiliar campos-tabelas-genericas-diretivas-conversoes)
                $campo_gen_nome = $this->row("campostabelasgenericas", "codcampotabelagenerica", $diretivasConversoesVO->codcamponome)->get("nome");
                $campo_gen_email = $this->row("campostabelasgenericas", "codcampotabelagenerica", $diretivasConversoesVO->codcampoemail)->get("nome");
                //$campo_gen_nome = 'nomeclient';
                //$campo_gen_email = 'emailclien';

                // loop dos dados genericos
                for ($i2 = 0; $i2 < $tabelasGenericas->countResults; $i2++) {

                    // Verifica se o inscrito deseja receber emails
                    // Por ser campo de tabela genérica, pode ser que o campo não exista em alguns casos.
                    if (isset($tabelasGenericas->result[$i2]->aceitanews) && strtolower($tabelasGenericas->result[$i2]->aceitanews) == 'sim') {

                        $email_description = $tabelasGenericas->getItemNew($campo_gen_nome, $i2);
                        $arr_extracted_emails = $this->explodeNoEmptyValue($tabelasGenericas->getItemNew($campo_gen_email, $i2), ";");

                        // tratamento de mais de um emails por campo
                        foreach ($arr_extracted_emails as $value_email) {

                            try {

                                $emailsVO = new EmailsVO();
                                $emailsVO->codloja = $diretivasConversoesVO->codloja;
                                $emailsVO->descricao = $email_description;
                                $emailsVO->email = $value_email;
                                $emailsVO->codgrupoemail = $diretivasConversoesVO->codgrupoemail;

                                // cadastro dos emails
                                $emails = new Emails();
                                $arr_collection_dt[] = $emails->insertNewEmail($emailsVO)[0];

                            } catch (SequenceException $e) {
                                // não impede o processo
                            }

                        }

                    }
                }

            }

            /**
             * SE O DESTINO FOR SMS
             * SERÁ PREPARADOS OS DADOS CONTATO TELEFONICO
             */
            if ($diretivasConversoesVO->canaldestino == DiretivasConversoes::CANAL_DESTINO_SMS) {
                // Contexto
                foreach ($arr_extracted_fone as $value_fone) {
                }
            }

        }

        if (getCounter($arr_collection_dt) == 0) {
            throw new SequenceException("Não houveram emails disponíveis para converter.");
        }

        return $arr_collection_dt;

    }

    /**
     * Lista todas as diretivas e executa cada uma delas no loop
     */
    public function convertAll()
    {

        $diretivasConversoesVO = new DiretivasConversoesVO();
        $diretivasConversoesVO->nextexecutedate = $this->getCurrentDate();
        $diretivasConversoesVO->nextexecutetime = $this->getCurrentTime();
        //$diretivasConversoesVO -> cronminute = $this -> getCurrentMinute();
        //$diretivasConversoesVO -> cronhour = $this -> getCurrentHour();
        //$diretivasConversoesVO -> cronday = $this -> getCurrentDay();
        //$diretivasConversoesVO -> cronmonth = $this -> getCurrentMonth();
        //$diretivasConversoesVO -> inativar = 'f';

        $diretivasConversoes = new DiretivasConversoes();
        $diretivasConversoes->listAvailables($diretivasConversoesVO);

        // loop de diretivas chamadas pelo scheduler
        for ($i = 0; $i < $diretivasConversoes->countResults; $i++) {

            $diretivasConversoesVO->coddiretivaconversao = $diretivasConversoes->getItemNew("coddiretivaconversao", $i);

            $diretivasConversoesVO->moduloorigem = $diretivasConversoes->getItemNew("moduloorigem", $i);
            $diretivasConversoesVO->canaldestino = $diretivasConversoes->getItemNew("canaldestino", $i);

            $this->convert($diretivasConversoesVO);

        }

        return $diretivasConversoes->result;

    }

    /**
     * Executa a conversão de uma única diretiva
     */

    public function convert(DiretivasConversoesVO $diretivasConversoesVO)
    {

        $vo = new DiretivasConversoesVO();
        $vo->coddiretivaconversao = $diretivasConversoesVO->coddiretivaconversao;

        $diretivasConversoes = new DiretivasConversoes();
        $diretivasConversoes->listarDadosAMF($vo);

        $diretivasConversoesVO = new DiretivasConversoesVO();
        $diretivasConversoesVO->codloja = $diretivasConversoes->getItemNew("codloja");
        $diretivasConversoesVO->coddiretivaconversao = $diretivasConversoes->getItemNew("coddiretivaconversao");
        $diretivasConversoesVO->moduloorigem = $diretivasConversoes->getItemNew("moduloorigem");
        $diretivasConversoesVO->canaldestino = $diretivasConversoes->getItemNew("canaldestino");
        $diretivasConversoesVO->descricao = $diretivasConversoes->getItemNew("descricao");
        $diretivasConversoesVO->assunto = $diretivasConversoes->getItemNew("assunto");
        $diretivasConversoesVO->envioautomatico = $diretivasConversoes->getItemNew("envioautomatico");
        $diretivasConversoesVO->codpagina = $diretivasConversoes->getItemNew("codpagina");
        $diretivasConversoesVO->codgrupoemail = $diretivasConversoes->getItemNew("codgrupoemail");
        $diretivasConversoesVO->codcamponome = $diretivasConversoes->getItemNew("codcamponome");
        $diretivasConversoesVO->codcampoemail = $diretivasConversoes->getItemNew("codcampoemail");
        $diretivasConversoesVO->codcampofone = $diretivasConversoes->getItemNew("codcampofone");
        $diretivasConversoesVO->codfiltrodata = $diretivasConversoes->getItemNew("codfiltrodata");
        $diretivasConversoesVO->cronminute = $diretivasConversoes->getItemNew("cronminute");
        $diretivasConversoesVO->cronhour = $diretivasConversoes->getItemNew("cronhour");
        $diretivasConversoesVO->cronday = $diretivasConversoes->getItemNew("cronday");
        $diretivasConversoesVO->cronmonth = $diretivasConversoes->getItemNew("cronmonth");
        $diretivasConversoesVO->crondayweek = $diretivasConversoes->getItemNew("crondayweek");
        $diretivasConversoesVO->filterday = $diretivasConversoes->getItemNew("filterday");
        $diretivasConversoesVO->filtermonth = $diretivasConversoes->getItemNew("filtermonth");
        $diretivasConversoesVO->filteryear = $diretivasConversoes->getItemNew("filteryear");

        try {

            //*********************************************
            //INICIA A TRANSAÇÃO
            //*********************************************
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            //*********************************************
            // DESTINO NEWSLETTERS
            //*********************************************
            if ($diretivasConversoesVO->canaldestino == DiretivasConversoes::CANAL_DESTINO_NEWSLETTERS) {
                $diretivasConversoesVO->codgrupoemail = $diretivasConversoes->getItemNew("codgrupoemail");
            }

            //*********************************************
            // SE ANIVERSARIANTES DE CLIENTES
            //*********************************************
            if ($diretivasConversoesVO->moduloorigem == DiretivasConversoes::MODULO_ORIGEM_CLIENTE) {

                //*********************************************
                //EXTRAÇÃO DOS DADOS DA ORIGEM
                //*********************************************
                $arr_collection_dt = $this->filterData($diretivasConversoesVO);

                $this->insertNewsletters($diretivasConversoesVO, $arr_collection_dt);

            }

            //*********************************************
            // SE ANIVERSARIANTES DE FORNECEDORES
            //*********************************************
            if ($diretivasConversoesVO->moduloorigem == DiretivasConversoes::MODULO_ORIGEM_FORNECEDORES) {

                //*********************************************
                //EXTRAÇÃO DOS DADOS DA ORIGEM
                //*********************************************
                $arr_collection_dt = $this->filterData($diretivasConversoesVO);

                $this->insertNewsletters($diretivasConversoesVO, $arr_collection_dt);

            }

            //*********************************************
            // SE TABELAS GENÉRICAS
            //*********************************************
            if ($diretivasConversoesVO->moduloorigem == DiretivasConversoes::MODULO_ORIGEM_TAB_GENERICAS) {

                $diretivasConversoesVO->codtabelagenerica = $diretivasConversoes->getItemNew("codtabelagenerica");

                if ($diretivasConversoesVO->canaldestino < DiretivasConversoes::CANAL_DESTINO_MAILING) {

                    //*********************************************
                    //EXTRAÇÃO DOS DADOS DA ORIGEM PARA NEWSLETTERS
                    //*********************************************
                    $arr_collection_dt = $this->filterData($diretivasConversoesVO);

                    $this->insertNewsletters($diretivasConversoesVO, $arr_collection_dt);

                }

                /**
                 * SE O DESTINO FOR SOMENTE CADASTRO DE EMAILS
                 */
                if ($diretivasConversoesVO->canaldestino == DiretivasConversoes::CANAL_DESTINO_MAILING) {

                    // Contexto
                    $importaEmailsVO = new ImportaEmailsVO();

                    $importaEmailsVO->tabelagenerica = $diretivasConversoesVO->codtabelagenerica;
                    $importaEmailsVO->camponome = $diretivasConversoesVO->codcamponome;
                    $importaEmailsVO->campoemail = $diretivasConversoesVO->codcampoemail;
                    $importaEmailsVO->origemimportacao = ImportaEmails::ORIGEM_IMPORTACAO_TAB_GEN;
                    $importaEmailsVO->codgrupoemail = $diretivasConversoesVO->codgrupoemail;

                    $importaEmails = new ImportaEmails();
                    $importaEmails->import($importaEmailsVO);

                }

            }

            /**
             * Construção e envio de webpush
             */
            if ($diretivasConversoesVO->canaldestino == DiretivasConversoes::CANAL_DESTINO_WEBPUSH) {

                $notificacoesVO = new NotificacoesVO();
                $notificacoesVO->codloja = $diretivasConversoesVO->codloja;
                $notificacoesVO->codpagina = $diretivasConversoesVO->codpagina;

                if ($this->getBoolean($diretivasConversoesVO->envioautomatico)) {
                    $notificacoesVO->dataagenda = $this->setQuotationMarkToDb($this->getCurrentDate());
                    $notificacoesVO->horaagenda = $this->setQuotationMarkToDb($this->getCurrentTime());
                }

                //*********************************************
                // LISTA PUBLICAÇÕES
                //*********************************************
                // $publicacoesVO = new PublicacoesVO();
                // $publicacoesVO->codloja = $diretivasConversoesVO->codloja;
                // $publicacoesVO->codpagina = $diretivasConversoesVO->codpagina;
                // $publicacoesVO->addOrder('codpublicacao', 'ASC');

                // $publicacoes = new Publicacoes();
                // $publicacoes->getPublishesToApi($publicacoesVO);

                //*********************************************
                // SE PUBLICACOES
                //*********************************************
                if ($diretivasConversoesVO->moduloorigem == DiretivasConversoes::MODULO_ORIGEM_PUBLICACAO) {

                    //*********************************************
                    // Lista produtos
                    //*********************************************
                    $publicacoesVO = new PublicacoesVO();
                    $publicacoesVO->codloja = $notificacoesVO->codloja;
                    $publicacoesVO->justimg = 1;
                    $publicacoesVO->limite = 1;
                    $publicacoesVO->codpagina = $diretivasConversoesVO->codpagina;
                    $publicacoesVO->datapublicacao = $this->getCurrentDate();
                    $publicacoesVO->dataretirada = $this->getCurrentDate();
                    $publicacoesVO->horaretirada = $this->getCurrentTime();

                    $publicacoes = new Publicacoes();
                    $publicacoes->getPublishesToApi($publicacoesVO);

                    if (getCounter($publicacoes->result) == 0) {
                        throw new SequenceException("Não há publicações neste período para a diretiva de conversão {$diretivasConversoesVO->titulo}");
                    }

                    // criar um conversor de notificacoes assim como existe para newsletters
                    $notificacoes = new Notificacoes();
                    $notificacoes->notifyMultiOrigins($notificacoesVO, $publicacoes->result, null);

                }

                //*********************************************
                // SE TABELAS GENÉRICAS
                //*********************************************
                if ($diretivasConversoesVO->moduloorigem == DiretivasConversoes::MODULO_ORIGEM_PRODUTOS) {

                    //*********************************************
                    // Lista produtos
                    //*********************************************
                    $produtosVO = new ProdutosVO();
                    $produtosVO->codloja = $notificacoesVO->codloja;
                    $produtosVO->produtoimg = 1;
                    $produtosVO->limite = 1;

                    $produtos = new Produtos();
                    $produtos->getProdutosDestaque($produtosVO);

                    if (getCounter($produtos->result) == 0) {
                        $produtos->getProductsToApi($produtosVO);
                    }

                    if (getCounter($produtos->result) == 0) {
                        throw new SequenceException("Não há produtos para diretiva de conversão {$diretivasConversoesVO->titulo} ");
                    }

                    // criar um conversor de notificacoes assim como existe para newsletters
                    $notificacoes = new Notificacoes();
                    $notificacoes->notifyMultiOrigins($notificacoesVO, null, $produtos->result);

                }

            }

            //*********************************************
            // SE AGLUTINADOR
            //*********************************************
            if ($diretivasConversoesVO->moduloorigem == DiretivasConversoes::MODULO_ORIGEM_AGLUTINADOR) {

                /**
                 * Construção e envio de newsletters
                 */
                if ($diretivasConversoesVO->canaldestino == DiretivasConversoes::CANAL_DESTINO_NEWSLETTERS) {

                    $newslettersVO = new NewslettersVO();
                    $newslettersVO->codloja = $diretivasConversoesVO->codloja;
                    $newslettersVO->codpagina = $diretivasConversoesVO->codpagina;

                    if ($this->getBoolean($diretivasConversoesVO->envioautomatico)) {
                        $newslettersVO->dataagenda = $this->setQuotationMarkToDb($this->getCurrentDate());
                        $newslettersVO->agenda = 't';
                    }

                    //*********************************************
                    // LISTA PUBLICAÇÕES
                    //*********************************************
                    $publicacoesVO = new PublicacoesVO();
                    $publicacoesVO->codloja = $diretivasConversoesVO->codloja;
                    $publicacoesVO->codpagina = $diretivasConversoesVO->codpagina;
                    $publicacoesVO->addOrder('codpublicacao', 'ASC');

                    $publicacoes = new Publicacoes();
                    $publicacoes->getPublishesToApi($publicacoesVO);

                    //*********************************************
                    // Lista produtos
                    //*********************************************
                    $produtosVO = new ProdutosVO();
                    $produtosVO->codloja = $diretivasConversoesVO->codloja;
                    $produtosVO->produtoimg = 1;
                    $produtosVO->limite = 10;

                    $produtos = new Produtos();
                    $produtos->getProdutosDestaque($produtosVO);

                    //dd(getCounter($produtos->result), getCounter($publicacoes->result));

                    if (getCounter($produtos->result) == 0) {
                        $produtos->getProductsToApi($produtosVO);
                    }

                    $newsletters = new Newsletters();
                    $newsletters->newslettersMultiOrigins($newslettersVO, $publicacoes->result, $produtos->result);
                }

                /**
                 * Construção e envio de notificações para push
                 */

                if ($diretivasConversoesVO->canaldestino == DiretivasConversoes::CANAL_DESTINO_WEBPUSH) {

                    $notificacoesVO = new NotificacoesVO();
                    $notificacoesVO->codloja = $diretivasConversoesVO->codloja;
                    $notificacoesVO->codpagina = $diretivasConversoesVO->codpagina;

                    if ($this->getBoolean($diretivasConversoesVO->envioautomatico)) {
                        $notificacoesVO->dataagenda = $this->getCurrentDate();
                        $notificacoesVO->horaagenda = $this->getCurrentTime();
                    }

                    //*********************************************
                    // LISTA PUBLICAÇÕES
                    //*********************************************
                    $publicacoesVO = new PublicacoesVO();
                    $publicacoesVO->codloja = $notificacoesVO->codloja;
                    $publicacoesVO->codpagina = $notificacoesVO->codpagina;
                    $publicacoesVO->addOrder('codpublicacao', 'ASC');

                    $publicacoes = new Publicacoes();
                    $publicacoes->getPublishesToApi($publicacoesVO);

                    //*********************************************
                    // Lista produtos
                    //*********************************************
                    $produtosVO = new ProdutosVO();
                    $produtosVO->codloja = $diretivasConversoesVO->codloja;
                    $produtosVO->produtoimg = 1;
                    $produtosVO->limite = 1;

                    $produtos = new Produtos();
                    $produtos->getProdutosDestaque($produtosVO);

                    if (getCounter($produtos->result) == 0) {
                        $produtos->getProductsToApi($produtosVO);
                    }

                    $modelNotificacoes = new Notificacoes();
                    $modelNotificacoes->notifyMultiOrigins($notificacoesVO, $publicacoes->result, $produtos->result);
                }

            }

            $this->lastExecute($diretivasConversoesVO);

            //*********************************************
            //FINALIZA A TRANSAÇÃO
            //*********************************************
            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (SequenceException $e) {
            //throw new SequenceException($diretivasConversoesVO -> descricao." - ".$e -> getMessage());
        }

    }

    /**
     * Set newsletters
     */
    public function insertNewsletters(DiretivasConversoesVO $diretivasConversoesVO, array $arr_collection_dt)
    {

        $newslettersVO = new NewslettersVO();

        $newslettersVO->coddiretivaconversao = $diretivasConversoesVO->coddiretivaconversao;
        $newslettersVO->codloja = $diretivasConversoesVO->codloja;
        $newslettersVO->codgrupoemail = $diretivasConversoesVO->codgrupoemail;
        $newslettersVO->assunto = (!empty($diretivasConversoesVO->assunto) ? $diretivasConversoesVO->assunto : $diretivasConversoesVO->descricao);
        $newslettersVO->codpagina = $diretivasConversoesVO->codpagina;

        if ($this->getBoolean($diretivasConversoesVO->envioautomatico)) {
            $newslettersVO->dataagenda = $this->setQuotationMarkToDb($this->getCurrentDate());
            $newslettersVO->agenda = 't';
        }

        $newsletters = new Newsletters();
        $newsletters->newsletterGenerate($newslettersVO, $arr_collection_dt);

    }

    /**
     * Set new time to dispatch a new conversion
     */
    public function lastExecute(DiretivasConversoesVO $diretivasConversoesVO)
    {

        $dtVO = new DiretivasConversoesVO();
        $dtVO->coddiretivaconversao = $diretivasConversoesVO->coddiretivaconversao;

        $dtVO->lastexecuteddate = $this->setQuotationMarkToDb($this->getCurrentDate());
        $dtVO->lastexecutedtime = $this->setQuotationMarkToDb($this->getCurrentTime());

        $dtVO->nextexecutedate = $this->getCron($this->buildCronString($diretivasConversoesVO))->date;
        $dtVO->nextexecutetime = $this->getCron($this->buildCronString($diretivasConversoesVO))->time;

        $diretivasConversoes = new DiretivasConversoes();
        $diretivasConversoes->emptyRec = false;
        $diretivasConversoes->alterarDadosAMF($dtVO);

    }

    /**
     * Build * * * * * (cron format)
     */
    public function buildCronString(DiretivasConversoesVO $diretivasConversoesVO)
    {

        return $this->asteriscAsZero($diretivasConversoesVO->cronminute) . " " . $this->asteriscAsZero($diretivasConversoesVO->cronhour) . " " . $this->asteriscAsZero($diretivasConversoesVO->cronday) . " " . $this->asteriscAsZero($diretivasConversoesVO->cronmonth) . " " . $this->asteriscAsZero($diretivasConversoesVO->crondayweek);

    }

    /**
     * Build * * * * * (cron format)
     */
    public function asteriscAsZero($value)
    {
        return (empty($value) ? '*' : $value);
    }

    public function getCron($cron_value)
    {

        $cron = Cron\CronExpression::factory($cron_value);

        //return $cron->getNextRunDate()->format('Y-m-d H:i:s');

        $arr['datetime'] = $cron->getNextRunDate()->format('Y-m-d H:i:s');
        $arr['date'] = $cron->getNextRunDate()->format('Y-m-d');
        $arr['time'] = $cron->getNextRunDate()->format('H:i:s');

        return (object) $arr;
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewBlock(DiretivasConversoesVO $dados)
    {
        if (empty($dados->coddiretivaconversao)) {
            $dados->coddiretivaconversao = $this->inserirDadosAMF()->coddiretivaconversao;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codloja", "descricao", "coddiretivaconversao", "nextexecutedate"));

        $this->alterarDadosAMF($dados);

        return $dados->coddiretivaconversao;

    }

    public function toggleInativar(DiretivasConversoesVO $dados)
    {
        $dados->mandatoryProp(["coddiretivaconversao", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("diretivasconversoes"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("coddiretivaconversao", $dados->coddiretivaconversao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(DiretivasConversoesVO $dados = null)
    {

        $sql = "SELECT count(coddiretivaconversao) FROM {$this->getSchema("diretivasconversoes")} WHERE reciclar = false ";

        if (!empty($dados->inativar)) {
            //$sql .= " AND inativar = '{$dados -> inativar}' ";
        }

        if (!empty($dados->coddiretivaconversao)) {
            $sql .= " AND coddiretivaconversao = {$dados->coddiretivaconversao} ";
        }

        if (!empty($dados->cronminute)) {
            $sql .= " AND (cronminute = {$dados->cronminute} OR  cronminute IS NULL)";
        }

        if (!empty($dados->cronhour)) {
            $sql .= " AND (cronhour = {$dados->cronhour} OR  cronhour IS NULL)";
        }

        if (!empty($dados->cronmonth)) {
            $sql .= " AND (cronmonth = {$dados->cronmonth} OR  cronmonth IS NULL)";
        }

        if (!empty($dados->crondayweek)) {
            $sql .= " AND (crondayweek = {$dados->crondayweek} OR  crondayweek IS NULL)";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

}
