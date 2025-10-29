<?php

/**
 * Telefones notificações
 */

class TelefonesNotificacoes extends ADAO
{

    public function listarDadosAMF(TelefonesNotificacoesVO $dados)
    {

        $dados->mandatoryProp(array("codnotificacao"));

        $this->sql = " SELECT
		en.*,
		e.numero,
		e.datacadastro,
		e.descricao,
		ge.descricao AS grupotelefone
		from
		{$this->getSchema("telefonesnotificacoes")}  en
		LEFT JOIN {$this->getSchema("telefones")} e ON e.codtelefone = en.codtelefone
		LEFT JOIN {$this->getSchema("grupotelefones")} ge ON ge.codgrupotelefone = e.codgrupotelefone
		WHERE e.reciclar = false
		AND en.reciclar = false ";

        if (!empty($dados->status)) {
            $this->sql .= " AND en.status = '{$dados->status}' ";
        }

        if (!empty($dados->codnotificacao)) {
            $this->sql .= " AND en.codnotificacao = {$dados->codnotificacao} ";
        }

        $this->sql .= " ORDER BY en.status DESC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista os telefones para envio de SMS
     */
    public function listToSendSMS(TelefonesNotificacoesVO $dados)
    {

        $dados->mandatoryProp(array("codnotificacao"));

        $sql = " SELECT
        en.*,
        e.numero,
        e.descricao,
        e.datacadastro
        from
        {$this->getSchema("telefonesnotificacoes")}  en
        INNER JOIN {$this->getSchema("telefones")} e ON e.codtelefone = en.codtelefone
        WHERE e.reciclar = false
        AND en.reciclar = false
        AND en.codnotificacao =  {$dados->codnotificacao}
		--AND en.codtelefonenotificacao = {$dados->codtelefonenotificacao}
		";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista apra API, etc
     */
    public function listToServices(TelefonesNotificacoesVO $dados)
    {

        $dados->mandatoryProp(array("codnotificacao"));

        $this->sql = " SELECT
        en.*,
        e.numero,
        e.descricao,
        e.datacadastro,
        n.*
        from
        {$this->getSchema("telefonesnotificacoes")}  en
        INNER JOIN {$this->getSchema("telefones")} e ON e.codtelefone = en.codtelefone
        INNER JOIN {$this->getSchema("notificacoes")} n ON n.codnotificacao = en.codnotificacao
        WHERE e.reciclar = false
        AND en.reciclar = false
		AND n.reciclar = false ";

        $this->sql .= " AND en.codnotificacao = {$dados->codnotificacao} ";

        // --AND e.codtelefone = {$dados->codtelefone}
        // --AND en.codnotificacao =  {$dados->codnotificacao}
        // --AND en.codtelefonenotificacao = {$dados->codtelefonenotificacao}

        // if (!empty($dados -> codnotificacao)) {
        //     $this -> sql .= " AND en.codnotificacao = {$dados->codnotificacao} ";
        //     $this -> lock = false;
        // }

        if (!empty($dados->codtelefonenotificacao)) {
            $this->sql .= " AND en.codtelefonenotificacao = {$dados->codtelefonenotificacao} ";
            $this->lock = false;
        }

        if (!empty($dados->hash)) {
            $this->sql .= " AND en.hash = '{$dados->hash}' ";
            $this->lock = false;
        }

        // se nao tiver filtro, trava!
        if ($this->lock) {
            $this->sql .= " AND en.codtelefonenotificacao = 0 ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

// /echo $this -> sql;

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // funcao utilizada para resgatar apenas um fone
    public function getOnePhone(TelefonesNotificacoesVO $dados)
    {

        $dados->mandatoryProp(array("status"));

        $sql = " SELECT
                 en.codtelefonenotificacao,
                 en.codnotificacao,
                 en.providerid,
                 e.*,
				 n.codloja
                 FROM
                 {$this->getSchema("telefonesnotificacoes")}  en
                 INNER JOIN {$this->getSchema("telefones")} e ON e.codtelefone = en.codtelefone
				 INNER JOIN {$this->getSchema("notificacoes")} n ON n.codnotificacao = en.codnotificacao
                 WHERE en.reciclar = false
                 AND n.reciclar = false
				 AND e.reciclar = false
                 AND en.status != '{$dados->status}'
				 AND en.providerid IS NOT NULL
				 AND n.datatermino IS NULL
				 AND n.channel = 3
                 ORDER BY en.codtelefonenotificacao ASC
                 LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // funcao utilizada para verificar se atingil a cota do dia
    // public function checkLimitSendedSMS(TelefonesNotificacoesVO $dados = null) {

    //     $sql = " SELECT
    //             count(en.codtelefonenotificacao) as qtdfone
    //             from
    //             {$this->getSchema("telefonesnotificacoes")}  en
    //             WHERE en.reciclar = false
    //             AND en.status = 3
    //             AND en.codnotificacao = {$dados->codnotificacao}
    //             AND en.dataenvio = cast({$dados->dataenvio} as date) ";

    //     parent::select($sql);

    //     return parent::getObjetoDados();
    // }

    // funcao utilizada no momento dos disparos
    // public function listarUltimoPhone(TelefonesNotificacoesVO $dados) {

    //     $sql = " SELECT
    //                 en.codnotificacao
    //                 from
    //                 {$this->getSchema("telefonesnotificacoes")} en
    //                 WHERE en.reciclar = false
    //                 AND en.codnotificacao = {$dados->codnotificacao}
    //                 AND en.status = 1 ";

    //     parent::select($sql);

    //     return parent::getObjetoDados();
    // }

    // funcao utilizada no momento dos disparos
    // public function checkTotalErrors(TelefonesNotificacoesVO $dados = null) {

    //     $sql = " SELECT
    //                 count(en.codtelefonenotificacao) as qtderro
    //                 from
    //                 {$this->getSchema("telefonesnotificacoes")} en
    //                 WHERE en.reciclar = false
    //                 AND en.codnotificacao = {$dados->codnotificacao}
    //                 AND en.status = 4 ";

    //     parent::select($sql);

    //     return parent::getObjetoDados();
    // }

    public function inserirDadosAMF(TelefonesNotificacoesVO $dados)
    {

        // somente havendo emails
        if (getCounter($dados->telefones) > 0) {

            $obQuery = new QueryManager();

            $this->deleteByCodNotificacoes($dados);

            // embaralha ordem dos emails para evitar
            // cair na regra de identificacao de spam
            shuffle($dados->telefones);
            $values = "";

            for ($i = 0; $i < getCounter($dados->telefones); $i++) {

                $TelefonesVO = new TelefonesVO();
                $TelefonesVO->codtelefone = $dados->telefones[$i];

                $values .= "({$dados->codnotificacao}, {$TelefonesVO->codtelefone}, 1,'{$this->compositeToken()}','false'),";
            }

            $values = $obQuery->removeVirgula($values);

            $obQuery->insertDados("INSERT INTO {$obQuery->getSchema("telefonesnotificacoes")}(
						            codnotificacao,
						            codtelefone,
						            status,
									hash,
						            reciclar
						            )VALUES {$values} ");
        }

    }

    public function alterarDadosAMF(TelefonesNotificacoesVO $dados)
    {

        $this->setTable($this->getSchema("telefonesnotificacoes"));
        $this->setFieldAndValue("codtelefone", $dados->codtelefone, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codnotificacao", $dados->codnotificacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_number, $this->emptyRec);
        //$this -> setFieldAndValue("descadastro", $dados -> descadastro, QueryManager::$tipo_char, $this -> emptyRec);
        $this->setFieldAndValue("confirmacao", $dados->confirmacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataconfirmacao", $dados->dataconfirmacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaconfirmacao", $dados->horaconfirmacao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtelefonenotificacao", $dados->codtelefonenotificacao, QueryManager::$tipo_number);
        //echo $this -> getPreparedUpdateStatement();
        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // Insere o protocolo de retorno nos telefone das notificacoes
    public function recordProtocolos(TelefonesNotificacoesVO $dados)
    {

        $dados->mandatoryProp(array("codnotificacao", "codtelefone", "providerid"));

        $obQuery = new QueryManager();

        $obQuery->updateDados("
			UPDATE {$obQuery->getSchema('telefonesnotificacoes')} SET
			providerid = '{$dados->providerid}',
			status = '{$dados->status}',
			mensagem = '{$dados->mensagem}',
			dataenvio = CURRENT_DATE,
			horaenvio = CURRENT_TIME
			WHERE codnotificacao = {$dados->codnotificacao}
			AND codtelefone = {$dados->codtelefone} ");
    }

    // Insere o protocolo de retorno nos telefone das notificacoes
    public function changeStatus(TelefonesNotificacoesVO $dados)
    {

        $dados->mandatoryProp(array("codnotificacao", "providerid"));

        $obQuery = new QueryManager();

        $obQuery->updateDados("
			UPDATE {$obQuery->getSchema('telefonesnotificacoes')} SET
			status = '{$dados->status}'
			WHERE codnotificacao = {$dados->codnotificacao}
			AND providerid = '{$dados->providerid}' ");

    }

    public function deletarDadosAMF(TelefonesNotificacoesVO $dados)
    {

        $obQuery = new QueryManager();
        //    $obQuery -> deleteDados("DELETE FROM {$obQuery->getSchema("telefones")} WHERE codestado = {$dados->codestado} ");

        return $obQuery->getObjetoDados();

    }

    public function deleteByCodNotificacoes(TelefonesNotificacoesVO $dados)
    {

        $dados->mandatoryProp(array("codnotificacao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("telefonesnotificacoes")}
									WHERE codnotificacao = {$dados->codnotificacao} ");

        return $obQuery->getObjetoDados();

    }

    // replace content variables
    public function replaceVariablesTelefones($conteudo, stdClass $telefonesNotificacoes)
    {

        // Replace palavras do conteudo do telefone
        // TROCA O A VARIAVEL "[telefone:name]" PELO NOME DO EMAIL
        $conteudo = str_replace(array("[telefone:name]"), ucwords($telefonesNotificacoes->descricao), $conteudo);
        // TROCA O A VARIAVEL "[telefone:name]" PELO NOME DO EMAIL
        $conteudo = str_replace(array("[telefone:numero]"), $telefonesNotificacoes->numero, $conteudo);
        $conteudo = str_replace(array("[telefone:data-dia-mes]"), $this->getDataDayMonth($telefonesNotificacoes->datacadastro), $conteudo);

        return $conteudo;
    }

    /**
     * Replace data create mail to birthday
     */
    public function getDataDayMonth($data)
    {

        return $this->getManipuledDataFromDB($data, "d-m");

    }

}
