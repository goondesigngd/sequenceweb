<?php

class AvaliacoesProdutos extends ADAO
{

    // RECOMENDARIA PRODUTO
    const RECOMENDACAO_SIM = 1;
    const RECOMENDACAO_NAO = 2;

    // SITUACAO AVALIACAO
    const SITUACAO_PENDENTE = 1;
    const SITUACAO_APROVADO = 2;

    public function listarDadosAMF(AvaliacoesProdutosVO $dados = null)
    {

        $this->sql = " SELECT
				 ap.codavaliacaoproduto as id,
                 *,
                 (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = ap.codcliente ) AS cliente,
                 (SELECT descricao FROM {$this->getSchema('produtos')} WHERE codproduto = ap.codproduto ) AS produto
				 FROM  {$this->getSchema('avaliacoesprodutos')} ap
				 WHERE ap.reciclar = false ";

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND ap.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND ap.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->pontuacao)) {
            $this->sql .= " AND ap.pontuacao = {$dados->pontuacao} ";
        }

        if (!empty($dados->situacao)) {
            $this->sql .= " AND ap.situacao = {$dados->situacao} ";
        }

        if (!empty($dados->codavaliacaoproduto)) {
            $this->sql .= " AND ap.codavaliacaoproduto = {$dados->codavaliacaoproduto} ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND ap.inativar = true ";
            } else {
                $this->sql .= " AND ap.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY cliente ASC";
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

    public function listToServices(AvaliacoesProdutosVO $dados)
    {

        $sql = " SELECT
        *,
        (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = ap.codcliente) AS cliente
        FROM  {$this->getSchema('avaliacoesprodutos')} ap
        WHERE ap.reciclar = false ";

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
            $this->lock = false;
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND codcliente = {$dados->codcliente} ";
            $this->lock = false;
        }

        if (!empty($dados->pontuacao)) {
            $sql .= " AND pontuacao = {$dados->pontuacao} ";
            $this->lock = false;
        }

        if (!empty($dados->situacao)) {
            $sql .= " AND situacao = {$dados->situacao} ";
            $this->lock = false;
        }

        if (!empty($dados->codavaliacaoproduto)) {
            $sql .= " AND codavaliacaoproduto = {$dados->codavaliacaoproduto} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND c.codavaliacaoproduto = 0 ";
        }

        $sql .= " ORDER BY codavaliacaoproduto DESC ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getListToDashboard(AvaliacoesProdutosVO $dados = null)
    {

        $sql = " SELECT
        ap.*
        FROM  {$this->getSchema('avaliacoesprodutos')} ap
        WHERE ap.reciclar = false ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    // analisa a melhor pontuação para o produto;
    public function getBetterPoint(AvaliacoesProdutosVO $dados)
    {

        $dados->mandatoryProp(array("codproduto"));

        // calcula pontuacao somente de produtos aprovados (2)
        $sql = " SELECT
            count(codproduto) as counter,
            pontuacao,
            max(codproduto) as codproduto
            FROM {$this->getSchema('avaliacoesprodutos')}
            WHERE codproduto = {$dados->codproduto}
            --AND dataavaliacao >= (current_date - 30)
            AND situacao = 2
            group by pontuacao
            ORDER BY counter DESC, pontuacao DESC
            LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    // Atualiza produto de acordo com a melhor pontuação
    public function setNewPointProduct(AvaliacoesProdutosVO $dados)
    {
        $dados->mandatoryProp(array("codproduto"));

        $arr_point = $this->getBetterPoint($dados);

        if (getCounter($arr_point) > 0) {

            $produtosVO = new ProdutosVO();
            $produtosVO->codproduto = $dados->codproduto;
            $produtosVO->pontuacao = $arr_point[0]->pontuacao;

            $produtos = new Produtos();
            $produtos->forceFieldsEmpty(false);
            $produtos->alterarDadosAMF($produtosVO);

        }

    }

    public function inserirDadosAMF(AvaliacoesProdutosVO $dados = null)
    {
        $this->setTable($this->getSchema("avaliacoesprodutos"));
        $this->setFieldAndValue("codavaliacaoproduto", null, QueryManager::$tipo_number);
        // $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number);
        //$this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
        $this->setReturningFields(array("codavaliacaoproduto"), array("proximocodigo"));

        return $this->getNewCodeByInsert();

    }

    /**
     * Check if exist the same ID
     */
    public function checkExist(AvaliacoesProdutosVO $dados)
    {

        $dados->mandatoryProp(array("codavaliacaoproduto"));

        $sql = " SELECT * FROM {$this->getSchema('avaliacoesprodutos')}
				    WHERE codavaliacaoproduto != {$dados->codavaliacaoproduto}
                    AND codproduto = {$dados->codproduto}
                    AND codcliente = {$dados->codcliente}
                    AND codloja = {$dados->codloja}
                    AND reciclar = false ";

        parent::select($sql);

        return getCounter($this->result) > 0;

    }

    public function alterarDadosAMF(AvaliacoesProdutosVO $dados)
    {

        if ($this->checkExist($dados)) {
            throw new SequenceException("Já houve avaliação para este produto.");
        }

        $dados->comentario = trim($dados->comentario);

        $this->setTable($this->getSchema("avaliacoesprodutos"));
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("comentario", $dados->comentario, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("pontuacao", $dados->pontuacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("recomendacao", $dados->recomendacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("dataavaliacao", $dados->dataavaliacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaavaliacao", $dados->horaavaliacao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("situacao", $dados->situacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codavaliacaoproduto", $dados->codavaliacaoproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        $this->setNewPointProduct($dados);

        if ($dados->situacao == AvaliacoesProdutos::SITUACAO_PENDENTE) {
            $this->setNotifications($dados);
        }

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(AvaliacoesProdutosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $AvaliacoesProdutosVO = new AvaliacoesProdutosVO();
                $AvaliacoesProdutosVO->codavaliacaoproduto = $dados->selects[$i];
                $this->excluir($AvaliacoesProdutosVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(AvaliacoesProdutosVO $dados)
    {

        $dados->mandatoryProp(array("codavaliacaoproduto"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('avaliacoesprodutos')}
								  WHERE codavaliacaoproduto = {$dados->codavaliacaoproduto} ");

        return $obQuery->getObjetoDados();
    }

    /**
     * Insert or update AvaliacoesProdutos
     * @param Variable type of AvaliacoesProdutosVO
     */
    public function insertNewBlock(AvaliacoesProdutosVO $dados)
    {

        $dados->mandatoryProp(array("pontuacao", "recomendacao", "codcliente", "codproduto", "codloja"));

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $avaliacoesProdutos = new AvaliacoesProdutos();

        $avaliacoesProdutos->lastOperation = QueryManager::$update_op;

        if (empty($dados->codavaliacaoproduto)) {

            $avaliacoesProdutos->lastOperation = QueryManager::$insert_op;
            $dados->codavaliacaoproduto = $avaliacoesProdutos->inserirDadosAMF($dados)->proximocodigo;
            $dados->dataavaliacao = $this->getCurrentDate();
            $dados->horaavaliacao = $this->getCurrentTime();
            $dados->situacao = AvaliacoesProdutos::SITUACAO_PENDENTE;
        }

        $avaliacoesProdutos->forceFieldsEmpty(false);
        $avaliacoesProdutos->alterarDadosAMF($dados);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        $this->result = array($dados);

    }

    public function setNotifications(AvaliacoesProdutosVO $dados)
    {

        $produto = $this->row("produtos", "codproduto", $dados->codproduto);
        $cliente = $this->row("cadastros", "codcadastro", $dados->codcliente);

        $title = "Nova avaliação para o produto {$produto->get('descricao')}.";

        $msg = "Houve uma nova avaliação para o produto <strong>{$produto->get('codproduto')} - {$produto->get('descricao')}</strong> em sua loja virtual ";
        $msg .= "feita por <strong>{$cliente->get('nome')}</strong> que avaliou com <strong>{$dados->pontuacao} estrela(s)</strong>.<br/><br/>";
        $msg .= "Confira mais informações no módulo de avaliações de produtos do Sequence.<br/><br/>";

        $this->createMailNotification($msg, $title, "", $dados->codloja);

        $this->createSoundNotification("aval-prod.ogg", $title);

    }

    /**
     * Load all records
     */
    public function getAll(AvaliacoesProdutosVO $dados = null)
    {

        $sql = " SELECT
        p.*,
        (select count(*) FROM  {$this->getSchema('avaliacoesprodutos')}
        where codavaliacaoproduto = p.codavaliacaoproduto ) as qtdpub " . $this->getFilter($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function toggleInativar(AvaliacoesProdutosVO $dados)
    {
        $dados->mandatoryProp(["codavaliacaoproduto", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("avaliacoesprodutos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codavaliacaoproduto", $dados->codavaliacaoproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(AvaliacoesProdutosVO $dados = null)
    {

        $sql = " SELECT count(p.*) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(AvaliacoesProdutosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('avaliacoesprodutos')} p
	            WHERE reciclar = false ";

        if (!empty($dados->codavaliacaoproduto)) {
            $sql .= " AND codavaliacaoproduto = {$dados->codavaliacaoproduto} ";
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

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        return $sql;

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewAvaliacoesProdutos(AvaliacoesProdutosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if (empty($dados->codavaliacaoproduto)) {
            $dados->codavaliacaoproduto = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codproduto", "codcliente", "pontuacao", "recomendacao", "situacao", "codavaliacaoproduto"));

        $this->alterarDadosAMF($dados);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $dados;

    }

    public function countDados(AvaliacoesProdutosVO $dados = null)
    {

        $this->sql = "SELECT count(codavaliacaoproduto) FROM {$this->getSchema("avaliacoesprodutos")} WHERE reciclar = false ";

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->pontuacao)) {
            $this->sql .= " AND pontuacao = {$dados->pontuacao} ";
        }

        if (!empty($dados->situacao)) {
            $this->sql .= " AND situacao = {$dados->situacao} ";
        }

        if (!empty($dados->codavaliacaoproduto)) {
            $this->sql .= " AND codavaliacaoproduto = {$dados->codavaliacaoproduto} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
