<?php

class AvaliacoesPublicacoes extends ADAO
{

    // OPCOES DE AVALIAÇÃO
    const AVALIACAO_POSITIVA = 1;
    const AVALIACAO_NEGATIVA = 2;

    public function listarDadosAMF(AvaliacoesPublicacoesVO $dados = null)
    {

        $sql = " SELECT
				 *
				 FROM  {$this->getSchema('avaliacoespublicacoes')} ap
				 WHERE ap.reciclar = false ";

        if (!empty($dados->codpublicacao)) {
            $sql .= " AND ap.codpublicacao = {$dados->codpublicacao} ";
        }

        if (!empty($dados->codavaliacaopublicacao)) {
            $sql .= " AND ap.codavaliacaopublicacao = {$dados->codavaliacaopublicacao} ";
        }

        $sql .= " ORDER BY ap.codavaliacaopublicacao DESC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(AvaliacoesPublicacoesVO $dados)
    {

        $sql = " SELECT
        *
        FROM  {$this->getSchema('avaliacoespublicacoes')} ap
        WHERE ap.reciclar = false ";

        if (!empty($dados->codpublicacao)) {
            $sql .= " AND ap.codpublicacao = {$dados->codpublicacao} ";
            $this->lock = false;
        }

        if (!empty($dados->avaliacao)) {
            $sql .= " AND ap.avaliacao = {$dados->avaliacao} ";
            $this->lock = false;
        }

        if (!empty($dados->avaliador)) {
            $sql .= " AND ap.avaliador = '{$dados->avaliador}' ";
            $this->lock = false;
        }

        if (!empty($dados->codavaliacaopublicacao)) {
            $sql .= " AND ap.codavaliacaopublicacao = {$dados->codavaliacaopublicacao} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND cap.codavaliacaopublicacao = 0 ";
        }

        $sql .= " ORDER BY ap.codavaliacaopublicacao DESC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getListToDashboard(AvaliacoesPublicacoesVO $dados = null)
    {

        $sql = " SELECT
        ap.*
        FROM  {$this->getSchema('avaliacoespublicacoes')} ap
        WHERE ap.reciclar = false ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    // analisa a melhor pontuação para o publicacao;
    public function setBetterPoint(AvaliacoesPublicacoesVO $dados)
    {

        $dados->mandatoryProp(array("codpublicacao"));

        // calcula avaliacao somente de publicacoes aprovados (2)
        $sql = " UPDATE {$this->getSchema('publicacoes')} SET
                 avaliacaopositiva=(SELECT count(codavaliacaopublicacao) FROM {$this->getSchema('avaliacoespublicacoes')} WHERE codpublicacao = {$dados->codpublicacao} AND avaliacao=1 LIMIT 1 ),
                 avaliacaonegativa=(SELECT count(codavaliacaopublicacao) FROM {$this->getSchema('avaliacoespublicacoes')} WHERE codpublicacao = {$dados->codpublicacao} AND avaliacao=2 LIMIT 1 )
                 WHERE codpublicacao = {$dados->codpublicacao} ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(AvaliacoesPublicacoesVO $dados)
    {
        $this->setTable($this->getSchema("avaliacoespublicacoes"));
        $this->setFieldAndValue("codavaliacaopublicacao", null, QueryManager::$tipo_number);
        $this->setFieldAndValue("codpublicacao", $dados->codpublicacao, QueryManager::$tipo_number);
        $this->setReturningFields(array("codavaliacaopublicacao"), array("proximocodigo"));

        return $this->getNewCodeByInsert();

    }

    /**
     * Check if exist the same ID
     */
    public function checkExist(AvaliacoesPublicacoesVO $dados)
    {

        $dados->mandatoryProp(array("codpublicacao", "avaliador"));

        $sql = " SELECT * FROM {$this->getSchema('avaliacoespublicacoes')}
                 WHERE codpublicacao = {$dados->codpublicacao}
                 AND avaliador = '{$dados->avaliador}'
                 AND reciclar = false ";

        return count(parent::select($sql)) > 0;

    }

    public function alterarDadosAMF(AvaliacoesPublicacoesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        //** VERIFICA SE JÁ EXISTE UMA RELACAO PRA O PEDIDO COM A MESMA SEQUENCIA
        if ($this->checkExist($dados)) {
            throw new SequenceException("Já houve avaliação para esta publicação.");
        }

        $this->setTable($this->getSchema("avaliacoespublicacoes"));
        $this->setFieldAndValue("codpublicacao", $dados->codpublicacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("avaliacao", $dados->avaliacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("avaliador", $dados->avaliador, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataavaliacao", $dados->dataavaliacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaavaliacao", $dados->horaavaliacao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codavaliacaopublicacao", $dados->codavaliacaopublicacao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        $this->setBetterPoint($dados);

        $this->setNotifications($dados);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(AvaliacoesPublicacoesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $AvaliacoesPublicacoesVO = new AvaliacoesPublicacoesVO();
                $AvaliacoesPublicacoesVO->codavaliacaopublicacao = $dados->selects[$i];
                $this->excluir($AvaliacoesPublicacoesVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(AvaliacoesPublicacoesVO $dados)
    {

        $dados->mandatoryProp(array("codavaliacaopublicacao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('avaliacoespublicacoes')}
								  WHERE codavaliacaopublicacao = {$dados->codavaliacaopublicacao} ");

        return $obQuery->getObjetoDados();
    }

    /**
     * Insert or update AvaliacoesPublicacoes
     * @param Variable type of AvaliacoesPublicacoesVO
     */
    public function insertNewBlock(AvaliacoesPublicacoesVO $dados)
    {

        $dados->mandatoryProp(array("avaliacao", "avaliador", "codpublicacao"));

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $avaliacoesPublicacoes = new AvaliacoesPublicacoes();
        $avaliacoesPublicacoes->lastOperation = QueryManager::$update_op;

        if (empty($dados->codavaliacaopublicacao)) {

            $avaliacoesPublicacoes->lastOperation = QueryManager::$insert_op;
            $dados->codavaliacaopublicacao = $avaliacoesPublicacoes->inserirDadosAMF($dados)->proximocodigo;
            $dados->dataavaliacao = $this->getCurrentDate();
            $dados->horaavaliacao = $this->getCurrentTime();

        }

        $avaliacoesPublicacoes->forceFieldsEmpty(false);
        $avaliacoesPublicacoes->alterarDadosAMF($dados);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        $this->result[] = $dados;

    }

    public function setNotifications(AvaliacoesPublicacoesVO $dados)
    {

        $publicacao = $this->row("publicacoes", "codpublicacao", $dados->codpublicacao);

        $title = "Nova avaliação para o publicação {$publicacao->get('descricao')}.";

        $msg = "Houve uma nova avaliação para a publicação <strong>{$publicacao->get('codpublicacao')} - {$publicacao->get('titulo')}</strong> em seu site.<br/><br/>";
        $msg .= "Confira mais informações no módulo de publicações do Sequence Web.<br/><br/>";

        $this->createMailNotification($msg, $title, "", $dados->codloja);

    }

    /**
     * Load all records
     */
    public function getAll(AvaliacoesPublicacoesVO $dados = null)
    {

        $sql = " SELECT p.*, (select count(*) FROM  {$this->getSchema('avaliacoespublicacoes')}
                 WHERE codavaliacaopublicacao = p.codavaliacaopublicacao ) AS qtdpub " . $this->getFilter($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function toggleInativar(AvaliacoesPublicacoesVO $dados) {
        $dados->mandatoryProp(["codavaliacaopublicacao", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("avaliacoespublicacoes"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codavaliacaopublicacao", $dados->codavaliacaopublicacao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(AvaliacoesPublicacoesVO $dados = null)
    {

        $sql = " SELECT count(p.*) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(AvaliacoesPublicacoesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('avaliacoespublicacoes')} p
	            WHERE reciclar = false ";

        if (!empty($dados->codavaliacaopublicacao)) {
            $sql .= " AND codavaliacaopublicacao = {$dados->codavaliacaopublicacao} ";
        }

        if (!empty($dados->codgrupoemail)) {
            $sql .= " AND codgrupoemail = {$dados->codgrupoemail} ";
        }

        if (!empty($dados->comentario)) {
            $sql .= " AND comentario = '{$dados->comentario}' ";
        }

        if (!empty($dados->pagename)) {
            $sql .= " AND pagename = '{$dados->pagename}' ";
        }

        return $sql;

    }

}
