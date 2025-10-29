<?php

class ImportaEmails extends ADAO
{

    /**
     * SEPARADOS POR PONTO E VÍRGULA
     */
    const ORIGEM_IMPORTACAO_TXT = 1;

    /**
     * TABELA GENÉRICA
     */
    const ORIGEM_IMPORTACAO_TAB_GEN = 2;

    /**
     * TABELA DE FORNECEDORES
     */
    const ORIGEM_IMPORTACAO_FONEC = 3;

    public function inserirDadosAMF(ImportaEmailsVO $dados)
    {

        $this->import($dados);

    }

    /**
     * Importa e-mails separados por ;
     */
    public function import(ImportaEmailsVO $dados)
    {

        $dados->mandatoryProp(array("codgrupoemail", "origemimportacao"));

        if ($dados->origemimportacao < 1) {
            throw new SequenceException("Favor, informe a origem da importação.");
        }

        // importacao de emails separado por ponto e virgula
        if ($dados->origemimportacao == self::ORIGEM_IMPORTACAO_TXT) {

            $arrEmails = array();
            $arrEmails = $this->explodeNoEmptyValue($dados->emails, ";");

            foreach ($arrEmails as $key => $value) {

                $value = strtolower(trim($value));

                $util = new Utils();

                if ($util->validaMailPadrao($value)) {

                    $emailVO = new EmailsVO();
                    $emailVO->codloja = $dados->codloja;
                    $emailVO->descricao = $util->explodeEmail($value);
                    $emailVO->email = $value;
                    $emailVO->codemail = null;
                    $emailVO->codgrupoemail = $dados->codgrupoemail;

                    $emails = new Emails();

                    if (getCounter($emails->listarDadosImport($emailVO)) == 0) {

                        try {

                            // cadastro dos emails
                            $emailsImport = new Emails();
                            $emailsImport->insertNewEmail($emailVO);

                        } catch (SequenceException $e) {

                            // não impede o processo

                        }

                        // $obQuery = new QueryManager();

                        // $obQuery -> setTable($obQuery -> getSchema("emails"));
                        // $obQuery -> setFieldAndValue("codgrupoemail", $emailVO -> codgrupoemail, QueryManager::$tipo_number);
                        // $obQuery -> setFieldAndValue("email", $emailVO -> email, QueryManager::$tipo_char);
                        // $obQuery -> setFieldAndValue("descricao", $emailVO -> descricao, QueryManager::$tipo_char);
                        // $obQuery -> setFieldAndValue("reciclar", "false");

                        // $obQuery -> insertDados($obQuery -> getPreparedInsertStatement());
                    }

                }
            }
        }

        // Importação de tabelas genéricas
        if ($dados->origemimportacao == self::ORIGEM_IMPORTACAO_TAB_GEN) {

            $dados->mandatoryProp(array("camponome", "campoemail"));

            // Retorna os dados da tabela genérica
            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $dados->tabelagenerica;

            $filter_dt = array();
            if (!empty($dados->codevento)) {
                $filter_dt[] = array('column' => 'codevento', 'operation' => '=', 'value' => $dados->codevento);
            }

            $tabelasGenericas = new TabelasGenericas();
            $tabelasGenericas->getData($tabelasGenericasVO, $filter_dt);

            if ($tabelasGenericas->countResults == 0) {
                throw new SequenceException("Não houveram registro disponíveis na tabela: {$tabelasGenericasVO->codtabelagenerica}. ");
            }

            // Informar os campos da tabela generica na diretiva
            // (talvez precisaremos de uma tabela auxiliar campos-tabelas-genericas-diretivas-conversoes)
            $campo_gen_nome = $this->row("campostabelasgenericas", "codcampotabelagenerica", $dados->camponome)->get("nome");
            $campo_gen_email = $this->row("campostabelasgenericas", "codcampotabelagenerica", $dados->campoemail)->get("nome");

            // loop dos dados genericos
            for ($i2 = 0; $i2 < $tabelasGenericas->countResults; $i2++) {

                $email_description = $tabelasGenericas->getItemNew($campo_gen_nome, $i2);

                $arr_extracted_emails = $this->explodeNoEmptyValue($tabelasGenericas->getItemNew($campo_gen_email, $i2), ";");

                //throw new SequenceException($email_description);

                // tratamento de mais de um emails por campo
                foreach ($arr_extracted_emails as $value_email) {

                    $emailsVO = new EmailsVO();

                    $emailsVO->codloja = $dados->codloja;
                    $emailsVO->descricao = $email_description;
                    $emailsVO->email = $value_email;
                    $emailsVO->codgrupoemail = $dados->codgrupoemail;

                    try {

                        // cadastro dos emails
                        $emails = new Emails();
                        $emails->insertNewEmail($emailsVO);

                    } catch (SequenceException $e) {

                        //throw new SequenceException($e->getMessage());

                    }

                }
            }

        }

        // Importação da tabela de fornecedores
        // Apenas os colaboradores
        if ($dados->origemimportacao == self::ORIGEM_IMPORTACAO_FONEC) {

            $colaboradores = new Colaboradores();
            $colaboradores->listToExport();

            // loop dos dados genericos
            for ($i2 = 0; $i2 < $colaboradores->countResults; $i2++) {

                $email_description = $colaboradores->getItem($i2, "fantasia");

                $arr_extracted_emails = $this->explodeNoEmptyValue($colaboradores->getItem($i2, "email"), ";");

                // tratamento de mais de um emails por campo
                foreach ($arr_extracted_emails as $value_email) {

                    $emailsVO = new EmailsVO();

                    $emailsVO->codloja = $dados->codloja;
                    $emailsVO->descricao = $email_description;
                    $emailsVO->email = $value_email;
                    $emailsVO->codgrupoemail = $dados->codgrupoemail;

                    try {

                        // cadastro dos emails
                        $emails = new Emails();
                        $emails->insertNewEmail($emailsVO);

                    } catch (SequenceException $e) {

                        // não impede o processo

                    }

                }
            }

        }

    }

}
