<?php

class OrcamentosPaineisEnergia extends ADAO
{

    public function listarDadosAMF(OrcamentosPaineisEnergiaVO $dados = null)
    {
        $this->sql = " SELECT ope.codorcamentopainelenergia as id,
                        (SELECT f.razao FROM {$this->getSchema("fornecedores")} f WHERE f.codfornecedor = ope.codvendedor ) AS vendedor,
                        (SELECT c.descricao FROM {$this->getSchema("cidades")} c WHERE c.codcidade = ope.codcidade ) AS cidadeprospecto,
                        (SELECT pk.descricao FROM {$this->getSchema("produtos")} pk WHERE pk.codproduto = ope.codkit ) AS kit,
                        (SELECT (
                            SELECT ppt.descricao FROM {$this->getSchema("produtos")} ppt WHERE pt.codagregado = ppt.codproduto
                        ) FROM {$this->getSchema("produtosagregados")} pt WHERE pt.codprodutoagregado = ope.codtelhado ) AS telhado,
                        dpe.inversor,
                        dpe.quantidadepaineis,
                        dpe.potencia,
                        ope.*
                        FROM {$this->getSchema('orcamentospaineisenergia')} ope
                        LEFT JOIN {$this->getSchema("dadospaineisenergia")} dpe ON dpe.codproduto = ope.codkit
                        WHERE 1=1 ";

        if (!empty($dados->codorcamentopainelenergia)) {
            $this->sql .= " AND ope.codorcamentopainelenergia = {$dados->codorcamentopainelenergia} ";
        }

        if (!empty($dados->id)) {
            $this->sql .= " AND ope.codorcamentopainelenergia = {$dados->id} ";
        }

        if (!empty($dados->codkit)) {
            $this->sql .= " AND ope.codkit = {$dados->codkit} ";
        }

        if (!empty($dados->tipopadrao)) {
            $this->sql .= " AND ope.tipopadrao = {$dados->tipopadrao} ";
        }

        if (!empty($dados->codvendedor)) {
            $this->sql .= " AND ope.codvendedor = {$dados->codvendedor} ";
        }

        if (!empty($dados->codcidade)) {
            $this->sql .= " AND ope.codcidade = {$dados->codcidade} ";
        }

        if (!empty($dados->codtelhado)) {
            $this->sql .= " AND ope.codtelhado = {$dados->codtelhado} ";
        }

        if (!empty($dados->prospecto)) {
            $this->sql .= " AND ope.prospecto ILIKE '%{$dados->prospecto}%' ";
        }

        if (!empty($dados->datacriacaoinicial)) {
            $this->sql .= " AND ope.datacriacao >= '{$dados->datacriacaoinicial}' ";
        }

        if (!empty($dados->datacriacaofinal)) {
            $this->sql .= " AND ope.datacriacao <= '{$dados->datacriacaofinal}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY ope.datacriacao DESC, ope.horacriacao DESC ";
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

    public function listToReport(OrcamentosPaineisEnergiaVO $dados)
    {
        $dados->mandatoryProp(["codorcamentopainelenergia"]);

        $this->sql = " SELECT ope.codorcamentopainelenergia AS id,
                            f.razao AS vendedor,
                            f.fone AS vendedorfone,
                            (SELECT pk.descricao FROM {$this->getSchema("produtos")} pk WHERE pk.codproduto = ope.codkit ) AS kit,
                            (SELECT descricao FROM {$this->getSchema("marcas")} WHERE codmarca = pd.codmarca ) AS marca,
                            (SELECT c.descricao FROM {$this->getSchema("cidades")} c WHERE c.codcidade = ope.codcidade ) AS cidadeprospecto,
                            (SELECT (
                                SELECT ppt.descricao FROM {$this->getSchema("produtos")} ppt WHERE pt.codagregado = ppt.codproduto
                            ) FROM {$this->getSchema("produtosagregados")} pt WHERE pt.codprodutoagregado = ope.codtelhado ) AS telhado,
                            dpe.inversor,
                            dpe.quantidadepaineis,
                            dpe.potencia,
                            ope.*,
                            pd.fichatecnica,
                            pd.observacao
                            FROM {$this->getSchema('orcamentospaineisenergia')} ope
                            LEFT JOIN {$this->getSchema("dadospaineisenergia")} dpe ON dpe.codproduto = ope.codkit
                            LEFT JOIN {$this->getSchema("produtos")} pd ON pd.codproduto = ope.codkit
                            LEFT JOIN {$this->getSchema("fornecedores")} f ON f.codfornecedor = ope.codvendedor
                            WHERE ope.codorcamentopainelenergia = {$dados->codorcamentopainelenergia} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(OrcamentosPaineisEnergiaVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codorcamentopainelenergia) AS proximocodigo FROM {$obQuery->getSchema('orcamentospaineisenergia')} i WHERE i.prospecto is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('orcamentospaineisenergia')}(codorcamentopainelenergia, prospecto) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codorcamentopainelenergia),0)) AS proximocodigo FROM {$obQuery->getSchema('orcamentospaineisenergia')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(OrcamentosPaineisEnergiaVO $dados)
    {

        $this->setTable($this->getSchema("orcamentospaineisenergia"));

        $this->setFieldAndValue("datacriacao", $dados->datacriacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("horacriacao", $dados->horacriacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("prospecto", $dados->prospecto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cidade", $dados->cidade, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("consumomedio", $dados->consumomedio, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipopadrao", $dados->tipopadrao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("potencianecessaria", $dados->potencianecessaria, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codtelhado", $dados->codtelhado, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valortelhado", $dados->valortelhado, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("margem", $dados->margem, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("percdesconto", $dados->percdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codkit", $dados->codkit, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorkit", $dados->valorkit, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorimpostokit", $dados->valorimpostokit, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("perccomissao", $dados->perccomissao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorcomissao", $dados->valorcomissao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorlucro", $dados->valorlucro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valoradicional", $dados->valoradicional, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorinstalacao", $dados->valorinstalacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorprojeto", $dados->valorprojeto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codvendedor", $dados->codvendedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcidade", $dados->codcidade, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codorcamentopainelenergia", $dados->codorcamentopainelenergia, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(OrcamentosPaineisEnergiaVO $dados)
    {
        $this->lastOperation = QueryManager::$update_op;

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if (empty($dados->codorcamentopainelenergia)) {
            $dados->codorcamentopainelenergia = $this->inserirDadosAMF()->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;
        }

        $dados->mandatoryProp(array("prospecto", "codcidade", "codtelhado", "codkit", "datacriacao", "horacriacao", "codvendedor", "codorcamentopainelenergia"));

        $this->alterarDadosAMF($dados);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $dados->codorcamentopainelenergia;

    }

    public function excluir(OrcamentosPaineisEnergiaVO $dados)
    {
        $dados->mandatoryProp(array("codorcamentopainelenergia"));
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("orcamentospaineisenergia")} WHERE codorcamentopainelenergia = {$dados->codorcamentopainelenergia} ");
    }

    public function toggleInativar(OrcamentosPaineisEnergiaVO $dados)
    {
        $dados->mandatoryProp(["codorcamentopainelenergia", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("orcamentospaineisenergia"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codorcamentopainelenergia", $dados->codorcamentopainelenergia, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(OrcamentosPaineisEnergiaVO $dados = null)
    {
        $this->sql = "SELECT count(ope.codorcamentopainelenergia) FROM {$this->getSchema("orcamentospaineisenergia")} ope WHERE 1=1 ";

        if (!empty($dados->codorcamentopainelenergia)) {
            $this->sql .= " AND ope.codorcamentopainelenergia = {$dados->codorcamentopainelenergia} ";
        }

        if (!empty($dados->id)) {
            $this->sql .= " AND ope.codorcamentopainelenergia = {$dados->id} ";
        }

        if (!empty($dados->codkit)) {
            $this->sql .= " AND ope.codkit = {$dados->codkit} ";
        }

        if (!empty($dados->tipopadrao)) {
            $this->sql .= " AND ope.tipopadrao = {$dados->tipopadrao} ";
        }

        if (!empty($dados->codvendedor)) {
            $this->sql .= " AND ope.codvendedor = {$dados->codvendedor} ";
        }

        if (!empty($dados->codcidade)) {
            $this->sql .= " AND ope.codcidade = {$dados->codcidade} ";
        }

        if (!empty($dados->codtelhado)) {
            $this->sql .= " AND ope.codtelhado = {$dados->codtelhado} ";
        }

        if (!empty($dados->prospecto)) {
            $this->sql .= " AND ope.prospecto ILIKE '%{$dados->prospecto}%' ";
        }

        if (!empty($dados->datacriacaoinicial)) {
            $this->sql .= " AND ope.datacriacao >= '{$dados->datacriacaoinicial}' ";
        }

        if (!empty($dados->datacriacaofinal)) {
            $this->sql .= " AND ope.datacriacao <= '{$dados->datacriacaofinal}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    function print(OrcamentosPaineisEnergiaVO $vo) {

        $model = new OrcamentosPaineisEnergia();
        $model->listToReport($vo);

        $lojaVO = new LojasVO();
        $lojaVO->codloja = $model->get("codloja");
        $loja = new Lojas();
        $loja->listarDadosAMF($lojaVO);

        $valorfinanciado = $model->result[0]->valortotal + 699;

        $condicoesFinanceira = new CondicoesFinanceira();
        $condicoesFinanceira->listarDadosAMF();

        for ($i = 0; $i < getCounter($condicoesFinanceira->result); $i++) {
            $condicoesFinanceira->result[$i]->valorparcela = ($valorfinanciado * ($condicoesFinanceira->getItemNew("coeficiente", $i) / 100) / (1 - (1 + ($condicoesFinanceira->getItemNew("coeficiente", $i) / 100)) ** (-$condicoesFinanceira->getItemNew("parcela", $i))));
        }

        $logo = get_logo($model->get("codloja"), 'codloja', 1000);

        $arr_dados = [
            "logo" => $logo,
            "loja_result" => $loja->result[0],
            "ob_result" => $model->result[0],
            "ob_valorfinanciado" => $valorfinanciado,
            "ob_parc_financiamento" => $condicoesFinanceira->result,
        ];

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $rodape = "<div style='width: 100%; text-align: center;'><img src='" . $logo . "' style='max-width: 100px;'></div>";

        $gerador = new GeradorDePdf("Proposta Comercial {$model->get("codorcamentopainelenergia")} - {$model->get("prospecto")}", "", "", false, "roboto");

        $gerador->escreverPagina(view("reports.view-preorder-painel", $arr_dados), null, $rodape, $conf);

        return $gerador;

    }

}
