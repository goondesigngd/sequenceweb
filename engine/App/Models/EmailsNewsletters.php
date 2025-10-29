<?php

class EmailsNewsletters extends ADAO
{

    public function listarDadosAMF(EmailsNewslettersFilterVO $dados)
    {
        $dados->mandatoryProp(array("codnewsletter"));

        $this->sql = " SELECT
		en.*,
		e.email,
		e.datacadastro,
        e.dataalteracao,
		e.descricao,
		e.descadastro,
		e.bouncemsg,
		e.bouncecode,
		e.codgrupoemail,
		ge.descricao AS grupoemail ";

        $this->sql .= $this->getFilter($dados);

        $this->sql .= " ORDER BY en.status DESC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function countData(EmailsNewslettersFilterVO $dados = null)
    {

        $sql = " SELECT
		count(en.codemailnewsletter) ";

        $sql .= $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getFilter(EmailsNewslettersFilterVO $dados = null)
    {

        $sql = "
        FROM {$this->getSchema("emailsnewsletters")}  en
		INNER JOIN {$this->getSchema("emails")} e ON e.codemail = en.codemail
		LEFT JOIN {$this->getSchema("grupoemails")} ge ON ge.codgrupoemail = e.codgrupoemail
		WHERE e.reciclar = false
		AND en.reciclar = false ";

        if (!empty($dados->status)) {
            $sql .= " AND en.status =  {$dados->status} ";
        }

        if (!empty($dados->codnewsletter)) {
            $sql .= " AND en.codnewsletter =  {$dados->codnewsletter} ";
        }

        if (!empty($dados->email)) {
            $sql .= " AND e.email ILIKE '%{$dados->email}%' ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND e.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->codgrupoemail)) {
            $sql .= " AND e.codgrupoemail = {$dados->codgrupoemail} ";
        }

        return $sql;

    }

    public function listarDadosSendMail(EmailsNewslettersVO $dados = null)
    {

        $sql = " SELECT en.*, e.email, e.descricao, e.datacadastro, e.dataalteracao, n.*
                FROM
                {$this->getSchema("emailsnewsletters")}  en
                INNER JOIN {$this->getSchema("emails")} e ON e.codemail = en.codemail
                INNER JOIN {$this->getSchema("newsletters")} n ON n.codnewsletter = en.codnewsletter
                WHERE e.reciclar = false
                AND en.reciclar = false
                AND n.reciclar = false
                --AND e.codemail = {$dados->codemail}
                --AND en.codnewsletter =  {$dados->codnewsletter}
                AND en.codemailnewsletter = {$dados->codemailnewsletter}
                LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista apra API, etc
     */
    public function listToServices(EmailsNewslettersVO $dados = null)
    {

        $this->sql = " SELECT
        en.*,
        e.email,
        e.descricao,
        e.datacadastro,
        e.dataalteracao,
        n.*
        from
        {$this->getSchema("emailsnewsletters")}  en
        INNER JOIN {$this->getSchema("emails")} e ON e.codemail = en.codemail
        INNER JOIN {$this->getSchema("newsletters")} n ON n.codnewsletter = en.codnewsletter
        WHERE e.reciclar = false
        AND en.reciclar = false
        AND n.reciclar = false
        AND n.inativar = false ";

        if (!empty($dados->codnewsletter)) {
            $this->sql .= " AND en.codnewsletter = {$dados->codnewsletter} ";
            $this->lock = false;
        }

        if (!empty($dados->codemailnewsletter)) {
            $this->sql .= " AND en.codemailnewsletter = {$dados->codemailnewsletter} ";
            $this->lock = false;
        }

        if (!empty($dados->hash)) {
            $this->sql .= " AND en.hash = '{$dados->hash}' ";
            $this->lock = false;
        }

        // se nao tiver filtro, trava!
        if ($this->lock) {
            $this->sql .= " AND en.codemailnewsletter = 0 ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

// /echo $this -> sql;

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista apra API, etc
     */
    public function checkedAccessLinkMailNews(EmailsNewslettersVO $dados)
    {

        $dados->mandatoryProp(array("hash"));

        $this->sql = " SELECT
        en.codemailnewsletter,
        en.codemail,
        en.codnewsletter
        from
        {$this->getSchema("emailsnewsletters")}  en
        WHERE en.dataacessolink is null
        AND en.hash = '{$dados->hash}'";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // funcao utilizada para resgatar apenas um emails
    public function getPreparedMails(EmailsNewslettersVO $dados = null)
    {
        $dados->mandatoryProp(array("codnewsletter"));

        $sql = " SELECT
                en.codemailnewsletter,
                en.codnewsletter,
                en.codemail,
                e.descricao,
                e.email
                from
                {$this->getSchema("emailsnewsletters")}  en
                INNER JOIN {$this->getSchema("emails")} e ON e.codemail = en.codemail
                WHERE en.reciclar = false
                AND en.codnewsletter = {$dados->codnewsletter}
                AND en.status = 1
                ORDER BY en.codemailnewsletter ASC
                LIMIT 5 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // Checa total de emails enviados no dia
    public function getTotalSentMail(EmailsNewslettersVO $dados)
    {
        $dados->mandatoryProp(array("dataenvio"));

        $sql = " SELECT
                count(en.codemailnewsletter) as qtdmail
                from
                {$this->getSchema("emailsnewsletters")}  en
                WHERE en.reciclar = false
                AND en.status = 3
				AND en.dataenvio = cast({$dados->dataenvio} as date) ";

        //AND en.codnewsletter = {$dados->codnewsletter}

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // funcao utilizada no momento dos disparos
    public function listarUltimoEmail(EmailsNewslettersVO $dados)
    {

        $sql = " SELECT
                    en.codnewsletter
                    from
                    {$this->getSchema("emailsnewsletters")} en
                    WHERE en.reciclar = false
                    AND en.codnewsletter = {$dados->codnewsletter}
                    AND en.status = 1 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // funcao utilizada no momento dos disparos
    public function checkTotalErrors(EmailsNewslettersVO $dados = null)
    {

        $sql = " SELECT
                    count(en.codemailnewsletter) as qtderro
                    from
                    {$this->getSchema("emailsnewsletters")} en
                    WHERE en.reciclar = false
                    AND en.codnewsletter = {$dados->codnewsletter}
                    AND en.status = 4 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function checkMailAdded(EmailsNewslettersVO $dados, EmailsVO $email)
    {

        $sql = " SELECT
                    en.codemail from {$this->getSchema('emailsnewsletters')} en
                    LEFT JOIN {$this->getSchema('emails')} e ON e.codemail = en.codemail
                    WHERE codnewsletter = {$dados->codnewsletter} 
                    AND lower(e.email) = lower('{$email->email}')
                    LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EmailsNewslettersVO $dados)
    {

        // somente havendo emails
        if (getCounter($dados->emails) > 0) {

            // embaralha ordem dos emails para evitarzz
            // cair na regra de identificacao de spam
            //shuffle($dados->emails);

            $values = "";

            for ($i = 0; $i < getCounter($dados->emails); $i++) {

                $email = $this->prepareVO($dados->emails[$i], new EmailsVO());

                if (count($this->checkMailAdded($dados, $email)) == 0) {
                    $values .= "({$dados->codnewsletter}, {$email->codemail}, 1,'{$this->compositeToken()}',CURRENT_DATE,'false'),";
                }

            }

            if (!empty($values)) {

                $obQuery = new QueryManager();
                $values = $obQuery->removeVirgula($values);

                $obQuery->insertDados("INSERT INTO {$obQuery->getSchema("emailsnewsletters")}(
						            codnewsletter,
						            codemail,
						            status,
									hash,
                                    datainsert,
						            reciclar
						            )VALUES {$values} ");

            }
        }

    }

    public function alterarDadosAMF(EmailsNewslettersVO $dados)
    {

        $this->setTable($this->getSchema("emailsnewsletters"));
        $this->setFieldAndValue("codemail", $dados->codemail, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codnewsletter", $dados->codnewsletter, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descadastro", $dados->descadastro, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("confirmacao", $dados->confirmacao, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("dataenvio", $dados->dataenvio, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaenvio", $dados->horaenvio, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("dataconfirmacao", $dados->dataconfirmacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaconfirmacao", $dados->horaconfirmacao, QueryManager::$tipo_time, $this->emptyRec);

        $this->setFieldAndValue("dataacessolink", $dados->dataacessolink, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaacessolink", $dados->horaacessolink, QueryManager::$tipo_time, $this->emptyRec);

        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codemailnewsletter", $dados->codemailnewsletter, QueryManager::$tipo_number);
        //echo $this -> getPreparedUpdateStatement();
        $this->update($this->getPreparedUpdateStatement());

        //return $this->getObjetoDados();
    }

    // troca os status de erro pra status pendente de envio
    public function setMailStatus(EmailsNewslettersVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->updateDados("
			UPDATE {$obQuery->getSchema('emailsnewsletters')} SET
			status = 1, mensagem = ''
			WHERE codnewsletter = {$dados->codnewsletter}
			AND status = 4  ");

    }

    public function deletarDadosAMF(EmailsVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados("DELETE FROM {$obQuery->getSchema("emails")} WHERE codestado = {$dados->codestado} ");

        //return $obQuery->getObjetoDados();

    }

    public function deleteByCodnewsletter(EmailsNewslettersVO $dados)
    {

        $dados->mandatoryProp(array("codnewsletter"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("emailsnewsletters")} WHERE codnewsletter = {$dados->codnewsletter} ");
        //return $obQuery->getObjetoDados();

    }

    // replace content variables
    public function replaceVariablesEmail($conteudo, EmailsNewsletters $emailsNewsletters, $loja)
    {

        // Replace palavras do conteudo do email
        // TROCA O A VARIAVEL "[email:name]" PELO NOME DO EMAIL
        $conteudo = str_replace(array("[email:name]"), ucwords($emailsNewsletters->result[0]->descricao), $conteudo);
        // TROCA O A VARIAVEL "[email:name]" PELO NOME DO EMAIL
        $conteudo = str_replace(array("[email:email]"), ucwords($emailsNewsletters->result[0]->email), $conteudo);
        $conteudo = str_replace(array("[email:data-dia-mes]"), $this->getDataDayMonth($emailsNewsletters->result[0]->datacadastro), $conteudo);
        $conteudo = str_replace(array("[emailnewsletter:data-dia-mes]"), $this->getDataDayMonth($emailsNewsletters->result[0]->datainsert), $conteudo);

        $conteudo = str_replace(array("[newsletters:emailresposta]"), $emailsNewsletters->get("emailresposta"), $conteudo);
        $conteudo = str_replace(array("[loja:fone]"), $loja->get("fone"), $conteudo);
        $conteudo = str_replace(array("[loja:site]"), $loja->get("site"), $conteudo);
        $conteudo = str_replace(array("[loja:email]"), $loja->get("email"), $conteudo);
        $conteudo = str_replace(array("[loja:razao]"), $loja->get("razao"), $conteudo);

        return $conteudo;
    }

    /**
     * Replace data create mail to birthday
     */
    public function getDataDayMonth($data)
    {

        return $this->getManipuledDataFromDB($data, "d-m");

    }

    public function excluir(EmailsNewslettersVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("emailsnewsletters")} WHERE codemailnewsletter = {$dados->codemailnewsletter} ");
        //return $obQuery->getObjetoDados();

    }

}
