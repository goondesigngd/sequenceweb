<?php

class AvaliacoesColetivas extends ADAO
{

    public function listarDadosAMF(AvaliacoesColetivasVO $dados = null)
    {
        $this->sql = " SELECT ac.codavaliacaocoletiva as id,
                                ac.*,
                                (SELECT count(r.codavaliacaocoletiva) FROM {$this->getSchema("relacaoatletasavaliacoescoletivas")} r WHERE r.codavaliacaocoletiva = ac.codavaliacaocoletiva ) AS totalatletas,
                                (SELECT f.razao FROM {$this->getSchema("fornecedores")} f WHERE f.codfornecedor = ac.codfornecedor ) AS fornecedor,
                                (SELECT fac.descricao FROM {$this->getSchema("finalidadesavaliacaocoletiva")} fac WHERE fac.codfinalidadeavaliacaocoletiva = ac.codfinalidadeavaliacaocoletiva ) AS finalidade,
                                (SELECT ca.descricao FROM {$this->getSchema("categoriasatleta")} ca WHERE ca.codcategoriaatleta = ac.codcategoriaatleta ) AS categoria,
                                (SELECT ta.descricao FROM {$this->getSchema("turmasatleta")} ta WHERE ta.codturmaatleta = ac.codturmaatleta ) AS turma,
                                (SELECT la.descricao FROM {$this->getSchema("locaisavaliacao")} la WHERE la.codlocalavaliacao = ac.codlocalavaliacao ) AS local
                                FROM {$this->getSchema('avaliacoescoletivas')} ac
                                WHERE 1=1 ";

        if (!empty($dados->codavaliacaocoletiva)) {
            $this->sql .= " AND ac.codavaliacaocoletiva = {$dados->codavaliacaocoletiva} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND ac.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->notadescritiva)) {
            $this->sql .= " AND ac.notadescritiva ilike '%{$dados->notadescritiva}%' ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND ac.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codfinalidadeavaliacaocoletiva)) {
            $this->sql .= " AND ac.codfinalidadeavaliacaocoletiva = {$dados->codfinalidadeavaliacaocoletiva} ";
        }

        if (!empty($dados->codcategoriaatleta)) {
            $this->sql .= " AND ac.codcategoriaatleta = {$dados->codcategoriaatleta} ";
        }

        if (!empty($dados->codturmaatleta)) {
            $this->sql .= " AND ac.codturmaatleta = {$dados->codturmaatleta} ";
        }

        if (!empty($dados->codlocalavaliacao)) {
            $this->sql .= " AND ac.codlocalavaliacao = {$dados->codlocalavaliacao} ";
        }

        if (!empty($dados->dataaberturainicial)) {
            $this->sql .= " AND ac.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $this->sql .= " AND ac.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        if (!empty($dados->dataefetivacaoinicial)) {
            $this->sql .= " AND ac.dataefetivacao >= '{$dados->dataefetivacaoinicial}' ";
        }

        if (!empty($dados->dataefetivacaofinal)) {
            $this->sql .= " AND ac.dataefetivacao <= '{$dados->dataefetivacaofinal}' ";
        }

        if ($dados->status == 1) {
            $this->sql .= " AND ac.dataefetivacao is not null ";
        }

        if ($dados->status == 2) {
            $this->sql .= " AND ac.dataefetivacao is null ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND ac.inativar = true ";
            } else {
                $this->sql .= " AND ac.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY ac.dataabertura DESC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        //dd($this->sql);

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(AvaliacoesColetivasVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codavaliacaocoletiva) AS proximocodigo FROM {$obQuery->getSchema('avaliacoescoletivas')} i WHERE i.codloja is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('avaliacoescoletivas')}(codavaliacaocoletiva, codloja) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codavaliacaocoletiva),0)) AS proximocodigo FROM {$obQuery->getSchema('avaliacoescoletivas')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(AvaliacoesColetivasVO $dados)
    {
        $this->setTable($this->getSchema("avaliacoescoletivas"));

        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfinalidadeavaliacaocoletiva", $dados->codfinalidadeavaliacaocoletiva, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcategoriaatleta", $dados->codcategoriaatleta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codturmaatleta", $dados->codturmaatleta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codlocalavaliacao", $dados->codlocalavaliacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("dataabertura", $dados->dataabertura, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("horaabertura", $dados->horaabertura, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("notadescritiva", $dados->notadescritiva, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataefetivacao", $dados->dataefetivacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codavaliacaocoletiva", $dados->codavaliacaocoletiva, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        $relacao = new RelacaoAtletasAvaliacoesColetivas();
        $relacao->inserirDadosAMF($dados);

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(AvaliacoesColetivasVO $dados)
    {
        if (empty($dados->codavaliacaocoletiva)) {
            $dados->codavaliacaocoletiva = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codloja", "codfornecedor", "codfinalidadeavaliacaocoletiva", "codcategoriaatleta", "codturmaatleta", "codlocalavaliacao", "dataabertura", "codavaliacaocoletiva"));

        $this->alterarDadosAMF($dados);

        return $dados->codavaliacaocoletiva;

    }

    public function excluir(AvaliacoesColetivasVO $dados)
    {
        $dados->mandatoryProp(array("codavaliacaocoletiva"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("avaliacoescoletivas")} WHERE codavaliacaocoletiva = {$dados->codavaliacaocoletiva} ");
    }

    public function toggleInativar(AvaliacoesColetivasVO $dados)
    {
        $dados->mandatoryProp(["codavaliacaocoletiva", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("avaliacoescoletivas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codavaliacaocoletiva", $dados->codavaliacaocoletiva, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(AvaliacoesColetivasVO $dados = null)
    {
        $this->sql = "SELECT count(codavaliacaocoletiva) FROM {$this->getSchema("avaliacoescoletivas")} WHERE 1=1 ";

        if (!empty($dados->codavaliacaocoletiva)) {
            $this->sql .= " AND codavaliacaocoletiva = {$dados->codavaliacaocoletiva} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codfinalidadeavaliacaocoletiva)) {
            $this->sql .= " AND codfinalidadeavaliacaocoletiva = {$dados->codfinalidadeavaliacaocoletiva} ";
        }

        if (!empty($dados->codcategoriaatleta)) {
            $this->sql .= " AND codcategoriaatleta = {$dados->codcategoriaatleta} ";
        }

        if (!empty($dados->codturmaatleta)) {
            $this->sql .= " AND codturmaatleta = {$dados->codturmaatleta} ";
        }

        if (!empty($dados->codlocalavaliacao)) {
            $this->sql .= " AND codlocalavaliacao = {$dados->codlocalavaliacao} ";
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

    public function getListToDashboard(AvaliacoesColetivasVO $dados = null)
    {
        $dataabertura = $this->getDate("Y-m-01");

        $sql = " SELECT * FROM {$this->getSchema('avaliacoescoletivas')} WHERE dataabertura >= '{$dataabertura}' ORDER BY dataabertura DESC ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function getListToDashboardAtletas(AvaliacoesColetivasVO $dados = null)
    {
        $dataabertura = $this->getDate("Y-m-01");

        $sql = " SELECT raac.codatleta, count(raac.codavaliacaocoletiva) AS qtdtreinos, c.nome AS atleta
                    FROM {$this->getSchema('relacaoatletasavaliacoescoletivas')} raac
                    LEFT JOIN {$this->getSchema('avaliacoescoletivas')} ac ON ac.codavaliacaocoletiva = raac.codavaliacaocoletiva
                    LEFT JOIN {$this->getSchema('cadastros')} c ON c.codcadastro = raac.codatleta
                    WHERE ac.dataabertura >= '{$dataabertura}'
                    GROUP BY raac.codatleta, atleta
                    ORDER BY qtdtreinos DESC ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listToReport(AvaliacoesColetivasFilterVO $dados)
    {

        $this->sql = " SELECT
                ac.codavaliacaocoletiva AS id,
                ca.descricao AS categoria,
                ta.descricao AS turma,
                f.razao AS fornecedor,
				la.descricao AS local,
                fac.descricao AS finalidade,
				ac.*
				FROM {$this->getSchema("avaliacoescoletivas")} ac
				LEFT JOIN {$this->getSchema("categoriasatleta")} ca ON ca.codcategoriaatleta = ac.codcategoriaatleta
				LEFT JOIN {$this->getSchema("turmasatleta")} ta ON ta.codturmaatleta = ac.codturmaatleta
				LEFT JOIN {$this->getSchema("fornecedores")} f ON f.codfornecedor = ac.codfornecedor
				LEFT JOIN {$this->getSchema("locaisavaliacao")} la ON la.codlocalavaliacao = ac.codlocalavaliacao
				LEFT JOIN {$this->getSchema("finalidadesavaliacaocoletiva")} fac ON fac.codfinalidadeavaliacaocoletiva = ac.codfinalidadeavaliacaocoletiva
				WHERE 1=1";

        if (!empty($dados->codcategoriaatleta)) {
            $this->sql .= " AND ac.codcategoriaatleta = {$dados->codcategoriaatleta} ";
        }

        if (!empty($dados->codturmaatleta)) {
            $this->sql .= " AND ac.codturmaatleta = {$dados->codturmaatleta} ";
        }

        if (!empty($dados->codfinalidadeavaliacaocoletiva)) {
            $this->sql .= " AND ac.codfinalidadeavaliacaocoletiva = {$dados->codfinalidadeavaliacaocoletiva} ";
        }

        if (!empty($dados->codlocalavaliacao)) {
            $this->sql .= " AND ac.codlocalavaliacao = {$dados->codlocalavaliacao} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND ac.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND ac.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->dataaberturainicial)) {
            $this->sql .= " AND ac.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $this->sql .= " AND ac.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        $this->sql .= " ORDER BY dataabertura DESC, categoria ASC, turma ASC, fornecedor ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function printScout(AvaliacoesColetivasVO $vo)
    {

        $model = new AvaliacoesColetivas();
        $model->listarDadosAMF($vo);

        $finalidadeVO = new FinalidadesAvaliacaoColetivaVO();
        $finalidadeVO->codfinalidadeavaliacaocoletiva = $model->get("codfinalidadeavaliacaocoletiva");
        $finalidadeModel = new FinalidadesAvaliacaoColetiva();
        $finalidadeModel->listarDadosAMF($finalidadeVO);

        $atletasVO = new RelacaoAtletasAvaliacoesColetivasVO();
        $atletasVO->codavaliacaocoletiva = $vo->codavaliacaocoletiva;
        $atletasModel = new RelacaoAtletasAvaliacoesColetivas();
        $atletasModel->listarDadosAMF($atletasVO);

        $perguntasVO = new PerguntasPesquisasVO();
        $perguntasVO->codpesquisa = $finalidadeModel->get("codpesquisa");
        $perguntasModel = new PerguntasPesquisa();
        $perguntasModel->listarDadosAMF($perguntasVO);

        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ac_result" => $model->result[0],
            "atl_result" => $atletasModel->result,
            "perg_result" => $perguntasModel->result,
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);
        $conf->setOrientacao("L");

        $gerador = new GeradorDePdf("Scout Avaliação Coletiva");
        $gerador->escreverPagina(view("reports.view-scout", $arr_dados), null, null, $conf);

        return $gerador;

    }

    public function listToBi(AvaliacoesColetivasVO $dados)
    {

        $this->sql = " SELECT
                ac.codavaliacaocoletiva AS id, ";

        if (!empty($dados->codatleta)) {
            $this->sql .= " ( SELECT nome FROM {$this->getSchema("cadastros")} WHERE codcadastro = {$dados->codatleta} ) AS atleta, ";
        } else {
            $this->sql .= " '' AS atleta, ";
        }

        $this->sql .= "
                f.razao AS profissional,
				fac.descricao AS finalidade,
				ta.descricao AS turma,
				ca.descricao AS categoria,
				la.descricao AS local,
				psq.titulo AS pesquisa,
                ac.dataabertura AS dataabertura,
                ac.horaabertura AS horaabertura,
				pp.pergunta AS pergunta,
				rpp.codavaliacaocoletiva AS codavaliacaocoletivaresposta,
				rpp.resposta AS resposta
				FROM {$this->getSchema("respostaperguntapesquisa")} rpp
				LEFT JOIN {$this->getSchema("perguntaspesquisa")} pp ON pp.codperguntapesquisa = rpp.codperguntapesquisa
				LEFT JOIN {$this->getSchema("avaliacoescoletivas")} ac ON ac.codavaliacaocoletiva = rpp.codavaliacaocoletiva
				LEFT JOIN {$this->getSchema("fornecedores")} f ON f.codfornecedor = ac.codfornecedor
				LEFT JOIN {$this->getSchema("finalidadesavaliacaocoletiva")} fac ON fac.codfinalidadeavaliacaocoletiva = ac.codfinalidadeavaliacaocoletiva
				LEFT JOIN {$this->getSchema("turmasatleta")} ta ON ta.codturmaatleta = ac.codturmaatleta
				LEFT JOIN {$this->getSchema("categoriasatleta")} ca ON ca.codcategoriaatleta = ac.codcategoriaatleta
				LEFT JOIN {$this->getSchema("locaisavaliacao")} la ON la.codlocalavaliacao = ac.codlocalavaliacao
				LEFT JOIN {$this->getSchema("pesquisas")} psq ON psq.codpesquisa = fac.codpesquisa
				WHERE rpp.codavaliacaocoletiva IS NOT NULL
                AND rpp.resposta IS NOT NULL
                AND rpp.resposta <> ''
                AND rpp.resposta <> '0' ";

        if (!empty($dados->id)) {
            $this->sql .= " AND ac.codavaliacaocoletiva = {$dados->id} ";
        }

        if (!empty($dados->codfinalidadeavaliacaocoletiva)) {
            $this->sql .= " AND ac.codfinalidadeavaliacaocoletiva = {$dados->codfinalidadeavaliacaocoletiva} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND ac.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND ac.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codturmaatleta)) {
            $this->sql .= " AND ac.codturmaatleta = {$dados->codturmaatleta} ";
        }

        if (!empty($dados->codcategoriaatleta)) {
            $this->sql .= " AND ac.codcategoriaatleta = {$dados->codcategoriaatleta} ";
        }

        if (!empty($dados->codlocalavaliacao)) {
            $this->sql .= " AND ac.codlocalavaliacao = {$dados->codlocalavaliacao} ";
        }

        if (!empty($dados->codatleta)) {
            $this->sql .= " AND ac.codavaliacaocoletiva IN ( SELECT raca.codavaliacaocoletiva FROM {$this->getSchema("relacaoatletasavaliacoescoletivas")} raca WHERE raca.codatleta = {$dados->codatleta} )";
        }

        if (!empty($dados->dataaberturainicial)) {
            $this->sql .= " AND ac.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $this->sql .= " AND ac.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        if (!empty($dados->notadescritiva)) {
            $this->sql .= " AND ac.notadescritiva ilike '%{$dados->notadescritiva}%' ";
        }

        if (!empty($dados->perguntas)) {
            $this->sql .= " AND pp.codperguntapesquisa IN ({$dados->perguntas}) ";
        }

        $this->sql .= " ORDER BY dataabertura DESC, horaabertura DESC, categoria ASC, fornecedor ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
