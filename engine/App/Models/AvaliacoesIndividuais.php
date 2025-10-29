<?php

class AvaliacoesIndividuais extends ADAO
{

    public function listarDadosAMF(AvaliacoesIndividuaisVO $dados = null)
    {
        $this->sql = " SELECT ai.codavaliacaoindividual as id,
                                ai.*,
                                (SELECT f.razao FROM {$this->getSchema("fornecedores")} f WHERE f.codfornecedor = ai.codfornecedor ) AS fornecedor,
                                (SELECT oai.descricao FROM {$this->getSchema("objetivosavaliacaoindividual")} oai WHERE oai.codobjetivoavaliacaoindividual = ai.codobjetivoavaliacaoindividual ) AS objetivo,
                                (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = ai.codatleta ) AS atleta
                                FROM {$this->getSchema('avaliacoesindividuais')} ai
                                WHERE 1=1 ";

        if (!empty($dados->codavaliacaoindividual)) {
            $this->sql .= " AND ai.codavaliacaoindividual = {$dados->codavaliacaoindividual} ";
        }

        if (!empty($dados->notadescritiva)) {
            $this->sql .= " AND ai.notadescritiva ilike '%{$dados->notadescritiva}%' ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND ai.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND ai.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codobjetivoavaliacaoindividual)) {
            $this->sql .= " AND ai.codobjetivoavaliacaoindividual = {$dados->codobjetivoavaliacaoindividual} ";
        }

        if (!empty($dados->codatleta)) {
            $this->sql .= " AND ai.codatleta = {$dados->codatleta} ";
        }

        if (!empty($dados->codavaliacaocoletiva)) {
            $this->sql .= " AND ai.codavaliacaocoletiva = {$dados->codavaliacaocoletiva} ";
        }

        if (!empty($dados->dataaberturainicial)) {
            $this->sql .= " AND ai.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $this->sql .= " AND ai.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        if (!empty($dados->dataefetivacaoinicial)) {
            $this->sql .= " AND ai.dataefetivacao >= '{$dados->dataefetivacaoinicial}' ";
        }

        if (!empty($dados->dataefetivacaofinal)) {
            $this->sql .= " AND ai.dataefetivacao <= '{$dados->dataefetivacaofinal}' ";
        }

        if ($dados->status == 1) {
            $this->sql .= " AND ai.dataefetivacao is not null ";
        }

        if ($dados->status == 2) {
            $this->sql .= " AND ai.dataefetivacao is null ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND ai.inativar = true ";
            } else {
                $this->sql .= " AND ai.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY ai.dataabertura DESC";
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

    public function inserirDadosAMF(AvaliacoesIndividuaisVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codavaliacaoindividual) AS proximocodigo FROM {$obQuery->getSchema('avaliacoesindividuais')} i WHERE i.codloja is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('avaliacoesindividuais')}(codavaliacaoindividual, codloja) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codavaliacaoindividual),0)) AS proximocodigo FROM {$obQuery->getSchema('avaliacoesindividuais')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(AvaliacoesIndividuaisVO $dados)
    {
        $this->setTable($this->getSchema("avaliacoesindividuais"));

        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codobjetivoavaliacaoindividual", $dados->codobjetivoavaliacaoindividual, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codatleta", $dados->codatleta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codavaliacaocoletiva", $dados->codavaliacaocoletiva, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("dataabertura", $dados->dataabertura, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("horaabertura", $dados->horaabertura, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("notadescritiva", $dados->notadescritiva, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataefetivacao", $dados->dataefetivacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codavaliacaoindividual", $dados->codavaliacaoindividual, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(AvaliacoesIndividuaisVO $dados)
    {
        if (empty($dados->codavaliacaoindividual)) {
            $dados->codavaliacaoindividual = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codloja", "codfornecedor", "codobjetivoavaliacaoindividual", "codatleta", "dataabertura", "codavaliacaoindividual"));

        $this->alterarDadosAMF($dados);

        return $dados->codavaliacaoindividual;

    }

    public function excluir(AvaliacoesIndividuaisVO $dados)
    {
        $dados->mandatoryProp(array("codavaliacaoindividual"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("avaliacoesindividuais")} WHERE codavaliacaoindividual = {$dados->codavaliacaoindividual} ");
    }

    public function toggleInativar(AvaliacoesIndividuaisVO $dados)
    {
        $dados->mandatoryProp(["codavaliacaoindividual", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("avaliacoesindividuais"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codavaliacaoindividual", $dados->codavaliacaoindividual, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(AvaliacoesIndividuaisVO $dados = null)
    {
        $this->sql = "SELECT count(codavaliacaoindividual) FROM {$this->getSchema("avaliacoesindividuais")} WHERE 1=1 ";

        if (!empty($dados->codavaliacaoindividual)) {
            $this->sql .= " AND codavaliacaoindividual = {$dados->codavaliacaoindividual} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codobjetivoavaliacaoindividual)) {
            $this->sql .= " AND codobjetivoavaliacaoindividual = {$dados->codobjetivoavaliacaoindividual} ";
        }

        if (!empty($dados->codatleta)) {
            $this->sql .= " AND codatleta = {$dados->codatleta} ";
        }

        if (!empty($dados->codavaliacaocoletiva)) {
            $this->sql .= " AND codavaliacaocoletiva = {$dados->codavaliacaocoletiva} ";
        }

        if (!empty($dados->dataaberturainicial)) {
            $this->sql .= " AND dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $this->sql .= " AND dataabertura <= '{$dados->dataaberturafinal}' ";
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

    public function getListToDashboard(AvaliacoesIndividuaisVO $dados = null)
    {
        $dataabertura = $this->getDate("Y-m-01");

        $sql = " SELECT * FROM {$this->getSchema('avaliacoesindividuais')} WHERE dataabertura >= '{$dataabertura}' ORDER BY dataabertura DESC ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listToReport(AvaliacoesIndividuaisFilterVO $dados)
    {

        $this->sql = " SELECT
                ai.codavaliacaoindividual AS id,
                c.nome AS atleta,
                f.razao AS fornecedor,
				oai.descricao AS objetivo,
				ai.*
				FROM {$this->getSchema("avaliacoesindividuais")} ai
				LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = ai.codatleta
				LEFT JOIN {$this->getSchema("fornecedores")} f ON f.codfornecedor = ai.codfornecedor
				LEFT JOIN {$this->getSchema("objetivosavaliacaoindividual")} oai ON oai.codobjetivoavaliacaoindividual = ai.codobjetivoavaliacaoindividual
				WHERE 1=1";

        if (!empty($dados->codatleta)) {
            $this->sql .= " AND ai.codatleta = {$dados->codatleta} ";
        }

        if (!empty($dados->codobjetivoavaliacaoindividual)) {
            $this->sql .= " AND ai.codobjetivoavaliacaoindividual = {$dados->codobjetivoavaliacaoindividual} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND ai.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND ai.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->dataaberturainicial)) {
            $this->sql .= " AND ai.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $this->sql .= " AND ai.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        $this->sql .= " ORDER BY dataabertura DESC, atleta ASC, fornecedor ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToBi(AvaliacoesIndividuaisVO $dados)
    {

        $this->sql = " SELECT
                ai.codavaliacaoindividual AS id,
                c.nome AS atleta,
                f.razao AS profissional,
				oai.descricao AS objetivo,
				ta.descricao AS turma,
				psq.titulo AS pesquisa,
                ai.dataabertura AS dataabertura,
                ai.horaabertura AS horaabertura,
				pp.pergunta AS pergunta,
				rpp.codavaliacaoindividual AS codavaliacaoindividualresposta,
				rpp.resposta AS resposta
				FROM {$this->getSchema("respostaperguntapesquisa")} rpp
				LEFT JOIN {$this->getSchema("perguntaspesquisa")} pp ON pp.codperguntapesquisa = rpp.codperguntapesquisa
				LEFT JOIN {$this->getSchema("avaliacoesindividuais")} ai ON ai.codavaliacaoindividual = rpp.codavaliacaoindividual
				LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = ai.codatleta
				LEFT JOIN {$this->getSchema("fornecedores")} f ON f.codfornecedor = ai.codfornecedor
				LEFT JOIN {$this->getSchema("objetivosavaliacaoindividual")} oai ON oai.codobjetivoavaliacaoindividual = ai.codobjetivoavaliacaoindividual
				LEFT JOIN {$this->getSchema("dadosatleta")} da ON da.codcadastro = c.codcadastro
				LEFT JOIN {$this->getSchema("turmasatleta")} ta ON ta.codturmaatleta = da.codturmaatleta
				LEFT JOIN {$this->getSchema("pesquisas")} psq ON psq.codpesquisa = oai.codpesquisa
				WHERE rpp.codavaliacaoindividual IS NOT NULL
                AND rpp.resposta IS NOT NULL
                AND rpp.resposta <> ''
                AND rpp.resposta <> '0' ";

        if (!empty($dados->id)) {
            $this->sql .= " AND ai.codavaliacaoindividual = {$dados->id} ";
        }

        if (!empty($dados->codatleta)) {
            $this->sql .= " AND ai.codatleta = {$dados->codatleta} ";
        }

        if (!empty($dados->codobjetivoavaliacaoindividual)) {
            $this->sql .= " AND ai.codobjetivoavaliacaoindividual = {$dados->codobjetivoavaliacaoindividual} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND ai.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND ai.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->dataaberturainicial)) {
            $this->sql .= " AND ai.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $this->sql .= " AND ai.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        if (!empty($dados->notadescritiva)) {
            $this->sql .= " AND ai.notadescritiva ilike '%{$dados->notadescritiva}%' ";
        }

        if (!empty($dados->perguntas)) {
            $this->sql .= " AND pp.codperguntapesquisa IN ({$dados->perguntas}) ";
        }

        $this->sql .= " ORDER BY dataabertura DESC, horaabertura DESC, atleta ASC, fornecedor ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
