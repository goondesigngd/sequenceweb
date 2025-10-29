<?php

class Projetos extends ADAO
{

    public function listarDadosAMF(ProjetosVO $dados = null)
    {

        $obQuery = new QueryManager();

        $sqlFiltro = "
			SELECT
            (cast(p.codprojeto as character varying)||' '||p.titulo) AS seek,
			p.*,
            p.codprojeto AS id,
			c.nome,
			e.endereco,
			e.numero,
			COALESCE((SELECT SUM(quantidade) 	FROM {$obQuery->getSchema('ambientesprojetos')} WHERE codprojeto = p.codprojeto ),0) AS contaambientes,
			COALESCE((SELECT SUM(quantidade) 	FROM {$obQuery->getSchema('produtosprojetos ')}	WHERE codprojeto = p.codprojeto ),0) AS contaprodutos,
			(SELECT codcontrato FROM {$obQuery->getSchema('contratos')} WHERE codprojeto = p.codprojeto ) AS codcontrato
			 ";

        $sqlFiltro .= $this->filter($dados);

        $sqlFiltro .= " ORDER BY p.codprojeto DESC";

        parent::select($sqlFiltro);

        return parent::getObjetoDados();
    }

    public function countData(ProjetosVO $dados = null)
    {
        $sql = " SELECT count(codprojeto), sum(valortotalprodutos) AS valortotalprodutos " . $this->filter($dados);

        parent::select($sql);
        return parent::getObjetoDados();
    }

    private function filter(ProjetosVO $dados = null)
    {

        $sqlFiltro = " FROM {$this->getSchema('projetos')} p
			LEFT JOIN {$this->getSchema('cadastros')} c ON c.codcadastro = p.codcliente
			LEFT JOIN {$this->getSchema('enderecos')} e ON e.codendereco = p.codendereco
			WHERE 1=1  ";

        // FILTROS
        if (!empty($dados->codprojeto) && $dados->codprojeto != 0) {
            $sqlFiltro .= "AND p.codprojeto = {$dados->codprojeto} ";
        }
        if (!empty($dados->codorcamentovenda) && $dados->codorcamentovenda != 0) {
            $sqlFiltro .= "AND p.codorcamentovenda = {$dados->codorcamentovenda} ";
        }
        if (!empty($dados->codloja) && $dados->codloja != 0) {
            $sqlFiltro .= "AND p.codloja  = {$dados->codloja} ";
        }
        if (!empty($dados->codclassificacaoprojeto) && $dados->codclassificacaoprojeto != 0) {
            $sqlFiltro .= "AND p.codclassificacaoprojeto = {$dados->codclassificacaoprojeto} ";
        }
        if (!empty($dados->codcliente) && $dados->codcliente != 0) {
            $sqlFiltro .= "AND p.codcliente = {$dados->codcliente} ";
        }
        if (!empty($dados->codindicacao) && $dados->codindicacao != 0) {
            $sqlFiltro .= "AND p.codindicacao = {$dados->codindicacao} ";
        }
        if (!empty($dados->endereco)) {
            $sqlFiltro .= "AND e.endereco ILIKE '%{$dados->endereco}%' ";
        }
        if (!empty($dados->potencial) && $dados->potencial != 0) {
            $sqlFiltro .= "AND p.potencial = {$dados->potencial} ";
        }
        if (!empty($dados->datainclusao) && $dados->datainclusao != 0) {
            $sqlFiltro .= "AND p.datainclusao = {$dados->datainclusao} ";
        }

        if (!empty($dados->seek)) {
            $sqlFiltro .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(p.titulo,'')||' '||coalesce(CAST(p.codprojeto AS CHARACTER VARYING),'')||' '))
			            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        return $sqlFiltro;
    }

    public function fichaProjeto(ProjetosVO $dados)
    {

        $sql = " SELECT
				 p.*,
                 o.*,
                 (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro=o.codcliente ) as cliente
				 FROM {$this->getSchema('projetos')} p
                 LEFT JOIN {$this->getSchema('orcamentovendas')} o ON p.codorcamentovenda = o.codorcamentovenda
				 WHERE p.codprojeto = {$dados->codprojeto} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function geraFichaMedida(AmbientesProjetosVO $dados = null)
    {

        $obQuery = new QueryManager();

        $sqlFiltro = "
			SELECT
			p.*,
			(SELECT descricao FROM ambientes WHERE codambiente = ap.codambiente) AS descambiente,
			(SELECT nome FROM cadastros WHERE codcadastro = p.codcliente) AS nomecliente
			FROM {$obQuery->getSchema("projetos")} p
			INNER JOIN {$obQuery->getSchema("ambientesprojetos")} ap ON ap.codprojeto = p.codprojeto
			WHERE 1=1 ";

        if (!empty($dados->codprojeto)) {
            $sqlFiltro .= " AND p.codprojeto = {$dados->codprojeto} ";
        }

        if (!empty($dados->codambienteprojeto)) {
            $sqlFiltro .= " AND ap.codambienteprojeto = {$dados->codambienteprojeto} ";
        }

        $sqlFiltro .= " AND p.reciclar = false ";

        $obQuery->selectDados($sqlFiltro);

        return $obQuery->getObjetoDados();
    }

    // relatorio projetos situa��o
    public function listaProjetosSituacao(FiltroProjetosVO $dados = null)
    {

        $obQuery = new QueryManager();

        $sqlFiltro = "
				SELECT
				MAX((SELECT nome FROM cadastros WHERE p.codcliente = codcadastro )) AS nome,
				p.codprojeto,
				MAX(p.datainclusao) AS datainclusao,
				MAX(p.descricao) AS descricao,
				MAX(CURRENT_DATE-p.datainclusao) AS dias,
				MAX((SELECT MAX(dataagenda) FROM agendas WHERE codmodulo = p.codprojeto AND modulo = 1)) AS dataagenda,
				p.valortotalambientes,
				p.valortotalprodutos,
				MAX((SELECT count(*)
					FROM {$obQuery->getSchema("projetos")} p1
					INNER JOIN orcamentos o1 ON o1.codprojeto = p1.codprojeto)) AS projcomorcamento

				FROM {$obQuery->getSchema("ambientesprojetos")} ap
				LEFT JOIN {$obQuery->getSchema("projetos")} p ON  ap.codprojeto = p.codprojeto AND p.codcliente is not null
				LEFT JOIN envolvidosprojetos ep ON p.codprojeto = ep.codprojeto
				WHERE 1=1
		";

        if (!empty($dados->posicao)) {
            $sqlFiltro .= " AND posicao = {$dados->posicao} ";
        }

        if (!empty($dados->codcliente)) {
            $sqlFiltro .= " AND p.codcliente = {$dados->codcliente}";
        }

        if (!empty($dados->codloja)) {
            $sqlFiltro .= " AND p.codloja = {$dados->codloja}";
        }

        if (!empty($dados->codcolaborador)) {
            $sqlFiltro .= " AND ep.codcolaborador = {$dados->codcolaborador} ";
        }

        if (!empty($dados->datainclusaoinicial)) {
            $sqlFiltro .= " AND p.datainclusao >= {$dados->datainclusaoinicial} ";
        }

        if (!empty($dados->datainclusaofinal)) {
            $sqlFiltro .= " AND p.datainclusao <= {$dados->datainclusaofinal} ";
        }

        $sqlFiltro .= "
			GROUP BY p.codprojeto,p.valortotalambientes,p.valortotalprodutos ";

        $sqlFiltro .= "
			ORDER BY {$dados->ordenacao} ";

        $obQuery->selectDados($sqlFiltro);

        return $obQuery->getObjetoDados();
    }

    public function inserirDadosAMF(ProjetosVO $dados = null)
    {

        $this->setTable($this->getSchema("projetos"));
        $this->setFieldAndValue("datainclusao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setReturningFields(array("codprojeto"), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());

    }

    public function alterarDadosAMF(ProjetosVO $dados)
    {

        $this->setTable($this->getSchema("projetos"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codorcamentovenda", $dados->codorcamentovenda, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codindicacao", $dados->codindicacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codclassificacaoprojeto", $dados->codclassificacaoprojeto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codendereco", $dados->codendereco, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datacancelamento", $dados->datacancelamento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("cancelado", $dados->cancelado, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("titulo", $dados->titulo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codprojeto", $dados->codprojeto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(ProjetosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new ProjetosVO();
                $vo->codprojeto = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(ProjetosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $dados->mandatoryProp(array("codprojeto"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('projetos')}
								  WHERE codprojeto = {$dados->codprojeto} ");

        $this->dropFormActivities(ADAO::MODULO_LEADS, $dados->codprojeto);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function listToReport(ProjetosVO $dados = null)
    {
        $this->sql = "SELECT p.codprojeto, (SELECT nome FROM " . $this->getSchema('cadastros') . " WHERE codcadastro = p.codcliente) AS nome, p.datainclusao "
        . "FROM " . $this->getSchema('projetos') . " p WHERE 1=1 AND p.reciclar = false";
        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function insertNew(ProjetosVO $dados)
    {
        if (empty($dados->codprojeto)) {

            $dados->mandatoryProp(array("codcliente"));
            $dados->id = $dados->codprojeto = $this->inserirDadosAMF($dados)->proximocodigo;

            // Ponto de entrada para função do usuário
            $func = $this->getUserFunction("proj001");

            if (!empty($func)) {
                eval("{$func};");
            }

        }

        $dados->mandatoryProp(array("codprojeto"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function printPreOrderProjet(ProjetosVO $vo)
    {

        $model = new Projetos();
        $model->fichaProjeto($vo);

        $produtosProjetosVO = new ProdutosProjetosVO();
        $produtosProjetosVO->codprojeto = $vo->codprojeto;

        //
        $produtosProjetos = new ProdutosProjetos();
        $produtosProjetos->listarDadosAMF($produtosProjetosVO);

        // $enderecosVO = new EnderecosVO();
        // $enderecosVO->codcadastro = $model->get("codcliente");

        // $enderecos = new Enderecos();
        // $enderecos->getEnderecoEntrega($enderecosVO);

        foreach ($produtosProjetos->result as $key => $item) {

            $filesVO = new FilesVO();
            $filesVO->codprodutoprojeto = $produtosProjetos->getItemNew('codprodutoprojeto', $key);

            $arr_files = (new Files())->listToServices($filesVO);

            for ($i = 0; $i < count($arr_files); $i++) {
                # code...
                $produtosProjetos->result[$key]->files[] = (object) array('src' => Helpers::getUrlFile($arr_files[$i]->codfile));
            }

        }

        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result[0],
            "prod_result" => $produtosProjetos->result,
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $gerador = new GeradorDePdf("Projeto");

        //return view("reports." . VIEW_PREORDER_PROJECT, $arr_dados);

        if ($this->getEnv("user_view_preorder_project")) {
            $gerador->escreverPagina(view($this->getEnv("user_view_preorder_project"), $arr_dados, $this->getUserPath("resources")), null, null, $conf);
        } else {
            $gerador->escreverPagina(view("reports." . VIEW_PREORDER_PROJECT, $arr_dados), null, null, $conf);
        }

        return $gerador;

    }

}
