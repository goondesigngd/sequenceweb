<?php

class OrdemServicos extends ADAO
{

    public function listarDadosAMF(OrdemServicosVO $dados = null)
    {

        $sql = " SELECT os.codordemservico as id,
                os.* ,
                (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = os.codfornecedor ) AS fornecedor,
				(SELECT SUM(valortotalcomdesconto) FROM {$this->getSchema('produtosordemservicos')} WHERE reciclar = false AND codordemservico = os.codordemservico) AS valortotalitens,
		 		(SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = os.codloja AND reciclar = false  LIMIT 1) AS loja,
		 		coalesce((SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = os.codcliente AND reciclar = false LIMIT 1) ,'Cons. Final - PDV') AS cliente
				FROM {$this->getSchema('ordemservicos')} os 
				WHERE reciclar = false ";

        // FILTROS
        if (!empty($dados->codordemservico)) {
            $sql .= " AND os.codordemservico = {$dados->codordemservico} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND os.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND os.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND os.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->emissaoInicial)) {
            $sql .= " AND os.abertura >= {$dados->emissaoInicial} ";
        }

        if (!empty($dados->emissaoFinal)) {
            $sql .= " AND os.abertura <= {$dados->emissaoFinal} ";
        }

        $sql .= " ORDER BY os.abertura DESC, os.codordemservico DESC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT " . $dados->limite;
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(OrdemServicosVO $dados)
    {

        $dados->mandatoryProp(array("codusuario"));

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codordemservico) AS proximocodigo
												FROM {$obQuery->getSchema('ordemservicos')} p
												WHERE os.codusuario = {$dados->codusuario}
												AND os.codloja is null
												AND os.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('ordemservicos')} (
            									codordemservico, codusuario, codloja)
    											VALUES (null,{$dados->codusuario},null) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codordemservico),0)) AS proximocodigo
												FROM {$obQuery->getSchema('ordemservicos')}
												WHERE codusuario = {$dados->codusuario}
												AND reciclar = true");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(OrdemServicosVO $dados)
    {   

        $this->setTable($this->getSchema("ordemservicos"));
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codendereco", $dados->codendereco, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("abertura", $dados->abertura, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("dataagenda", $dados->dataagenda, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaagenda", $dados->horaagenda, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("observacao", $dados->observacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("parecertecnico", $dados->parecertecnico, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("previsaoentrega", $dados->previsaoentrega, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tagsordemservicos", $dados->tagsordemservicos, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codordemservico", $dados->codordemservico, QueryManager::$tipo_number);
        $this->update($this->getPreparedUpdateStatement());
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(OrdemServicosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new OrdemServicosVO();
                $vo->codordemservico = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(OrdemServicosVO $dados)
    {

        $dados->mandatoryProp(array("codordemservico"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('ordemservicos')}
								  WHERE codordemservico = {$dados->codordemservico} ");

    }

    /**
     * Load all records
     */
    public function getAll(OrdemServicosVO $dados = null)
    {

        $sql = " SELECT
                codordemservico as id,
                (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = os.codloja ) AS loja,
                f.razao AS fornecedor,
                c.nome AS cliente,
                (SELECT SUM(valortotalcomdesconto) FROM {$this->getSchema('produtosordemservicos')} WHERE  codordemservico = os.codordemservico) AS valortotal,
                os.* " . $this->getFilter($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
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

    /**
     * Load record just to count
     */
    public function countData(OrdemServicosVO $dados = null) {
        $sql = " SELECT count(os.codordemservico), (SELECT SUM(valortotalcomdesconto) FROM {$this->getSchema('produtosordemservicos')}) AS valortotal " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function toggleInativar(OrdemServicosVO $dados) {
        $dados->mandatoryProp(["codordemservico", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("ordemservicos"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codordemservico", $dados->codordemservico, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    /**
     * Filter SQL
     */
    public function getFilter(OrdemServicosVO $dados = null)
    {

        $sql = " FROM {$this->getSchema('ordemservicos')} os 
                LEFT JOIN {$this->getSchema('cadastros')} C ON c.codcadastro = os.codcliente 
                LEFT JOIN {$this->getSchema('fornecedores')} f ON f.codfornecedor = os.codfornecedor 
	            WHERE os.reciclar = false ";

        if (!empty($dados->codordemservico)) {
            $sql .= " AND os.codordemservico = {$dados->codordemservico} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND os.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND os.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND os.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->aberturaInicial)) {
            $sql .= " AND os.abertura >= '{$dados->aberturaInicial}' ";
        }

        if (!empty($dados->aberturaFinal)) {
            $sql .= " AND os.abertura <= '{$dados->aberturaFinal}' ";
        }

        if (!empty($dados->dataagendaInicial)) {
            $sql .= " AND os.dataagenda >= '{$dados->dataagendaInicial}' ";
        }

        if (!empty($dados->dataagendaFinal)) {
            $sql .= " AND os.dataagenda <= '{$dados->dataagendaFinal}' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(os.referencia,'')||coalesce(c.nome,'')||coalesce(f.razao,'')||coalesce(os.observacao,'')||' '))
			            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->tagsordemservicos)) {
            $sql .= " AND {$dados->inForMultiSelect('os.tagsordemservicos', $dados->tagsordemservicos)}";
        }

        return $sql;

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(OrdemServicosVO $dados)
    {
        $dados->mandatoryProp(array("codfornecedor")); // WP

        $model = new OrdemServicos();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codordemservico)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codordemservico = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;

    }


    public function listToReport(OrdemServicosFilterVO $dados = null)
    {

        $sql = " SELECT os.codordemservico as id, 
        os.* , 
        (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = os.codfornecedor ) AS fornecedor, 
        (SELECT SUM(valortotalcomdesconto) FROM {$this->getSchema('produtosordemservicos')} WHERE codordemservico = os.codordemservico) AS valortotalitens, 
        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = os.codloja) AS loja, 
        coalesce((SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = os.codcliente ) ,'Cons. Final - PDV') AS cliente  
        ". $this->getFilter($dados);


        $sql .= " ORDER BY os.abertura DESC, os.codordemservico DESC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT " . $dados->limite;
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }


/**
     * Obtem dados para etiqueta de expedição de pedido de venda
     */
    public function listarDadosImpressao(OrdemServicosVO $dados)
    {

        $sql = " SELECT
				c.nome AS nome_cliente,
				c.fantasia AS fantasia_cliente,
                c.usuario,
				pv.*,
				{$this->getSchema('retornaCpfCnpj(c.tipopessoa,pv.codcliente)')}  as cpf_cliente,
				{$this->getSchema('retornaRgIe(c.tipopessoa,pv.codcliente)')}  as rg_cliente,
				{$this->getSchema('retornaIe(c.tipopessoa,pv.codcliente)')}  as ie_cliente,
				e.codendereco,
                e.cep AS cep_cliente,
				e.endereco AS endereco_cliente,
				e.numero AS numero_cliente,
				e.complemento AS complemento_cliente,
                e.adicional1,
                e.adicional2,
				(SELECT max(numerodocumento) FROM {$this->getSchema('documentos')} WHERE codcadastro = pv.codcliente and tipodocumento = 8) AS inscmunicipal_cliente,
				(SELECT max(emailnfe) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = pv.codcliente) AS emailnfe_cliente,
				(SELECT max(telefone) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = pv.codcliente) AS telefone_cliente,
				(SELECT max(celular) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = pv.codcliente) AS celular_cliente,
				(SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = e.codbairro) AS bairro_cliente,
				(SELECT descricao FROM {$this->getSchema('estados')} WHERE codestado = e.codestado) AS estado_cliente,
				(SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS siglauf_cliente,
				(SELECT codigouf FROM {$this->getSchema('estados')} WHERE codestado = e.codestado) AS codigouf_cliente,
				(SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade_cliente,
				(SELECT ibge FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS ibge_cidade_cliente,
				(SELECT descricao FROM {$this->getSchema('paises')} WHERE codpais = e.codpais) AS pais_cliente,
				(SELECT codigopaisbacen FROM {$this->getSchema('paises')} WHERE codpais = e.codpais) AS bacen_cliente,
				c.tipopessoa as tipopessoa_cliente,
				(SELECT iest FROM {$this->getSchema('estados')} WHERE codestado = e.codestado) AS iest_loja,
				l.razao as razao_loja,
				l.fantasia as fantasia_loja,
				l.cnpj as cnpj_loja,
				l.ie as ie_loja,
				l.cnae as cnae_loja,
				l.inscmunicipal as inscmunicipal_loja,
				l.endereco AS endereco_loja,
				l.numero AS numero_loja,
				l.complemento AS complemento_loja,
				l.fone AS fone_loja,
				l.cep  AS cep_loja,
				l.crt  AS crt_loja,
                l.site as site_loja,
				(SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = l.codbairro) AS bairro_loja,
				(SELECT descricao FROM {$this->getSchema('estados')} WHERE codestado = l.codestado) AS estado_loja,
				(SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = l.codestado) AS siglauf_loja,
				(SELECT codigouf FROM {$this->getSchema('estados')} est WHERE est.codestado = l.codestado) AS codigouf_loja,
				(SELECT descricao FROM {$this->getSchema('cidades')} WHERE codcidade = l.codcidade) AS cidade_loja,
				(SELECT descricao FROM {$this->getSchema('paises')} WHERE codpais = l.codpais) AS pais_loja,
				(SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = l.codcidade) AS ibge_loja,
				(SELECT codigopaisbacen FROM {$this->getSchema('paises')}  WHERE codpais = l.codpais) AS bacen_loja,
                tec.razao as nometecnico,
                tec.tipopessoa as tipopessoa_tecnico,
				(SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = pv.codfornecedor) AS fornecedor 
				FROM {$this->getSchema('ordemservicos')} pv
				INNER JOIN {$this->getSchema('enderecos')}  e ON pv.codendereco = e.codendereco
				INNER JOIN {$this->getSchema('lojas')}  l ON pv.codloja = l.codloja
				INNER JOIN {$this->getSchema('cadastros')}  c ON pv.codcliente = c.codcadastro
				LEFT JOIN {$this->getSchema('fornecedores')}  tec ON tec.codfornecedor = pv.codfornecedor
				WHERE pv.reciclar = false 
				AND pv.codordemservico = {$dados->codordemservico}
				ORDER BY pv.codordemservico ASC
				LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }


/**
     * Disponibilza apra controleller o outros locais do sistema
     */
    public function printServiceOrder(OrdemServicosVO $vo)
    {

        $model = new OrdemServicos();
        $model->listarDadosImpressao($vo);

        $ProdutosOrdemServicosVO = new ProdutosOrdemServicosVO();
        $ProdutosOrdemServicosVO->codordemservico = $vo->codordemservico;

        //
        $ProdutosOrdemServicos = new ProdutosOrdemServicos();
        $ProdutosOrdemServicos->listToServices($ProdutosOrdemServicosVO);

        //dd($model->result);
        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result[0],
            "prod_result" => $ProdutosOrdemServicos->result,
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $gerador = new GeradorDePdf("Ordem de Serviço");
        $gerador->escreverPagina(view("reports.view-serviceorder", $arr_dados), null, null, $conf);

        return $gerador;

    }
    

    public function getForPrint(OrdemServicosVO $dados = null)
    {

        $sql = " SELECT
                codordemservico as id,
                l.razao AS loja,
                c.nome AS cliente, 
                e.endereco AS endereco_cliente, 
                e.numero AS numero_cliente, 
                e.complemento AS complemento_cliente, 
                (SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = e.codbairro) AS bairro_cliente, 
                e.cep AS cep_cliente, 
                (SELECT descricao FROM {$this->getSchema('cidades')} WHERE codcidade = e.codcidade) AS cidade_cliente, 
                (SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = e.codestado) AS siglauf_cliente, 
				(SELECT max(email) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = os.codcliente) AS email_cliente,
				(SELECT max(telefone) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = os.codcliente) AS telefone_cliente,
				(SELECT max(celular) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = os.codcliente) AS celular_cliente,
				{$this->getSchema('retornaCpfCnpj(c.tipopessoa,os.codcliente)')} AS cpf_cliente,
				{$this->getSchema('retornaRgIe(c.tipopessoa,os.codcliente)')} AS rg_cliente, 
				l.endereco AS endereco_loja,
				l.numero AS numero_loja,
				l.complemento AS complemento_loja,
				l.cep  AS cep_loja,
				(SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = l.codbairro) AS bairro_loja,
				(SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = l.codestado) AS siglauf_loja,
				(SELECT descricao FROM {$this->getSchema('cidades')} WHERE codcidade = l.codcidade) AS cidade_loja,
                (SELECT SUM(valortotalcomdesconto) FROM {$this->getSchema('produtosordemservicos')} WHERE reciclar = false AND codordemservico = os.codordemservico) AS valortotal,
                os.* 
                FROM {$this->getSchema('ordemservicos')} os
                LEFT JOIN {$this->getSchema('lojas')} l ON l.codloja = os.codloja 
                LEFT JOIN {$this->getSchema('cadastros')} c ON c.codcadastro = os.codcliente 
				LEFT JOIN {$this->getSchema('enderecos')} e ON c.codcadastro = e.codcadastro 
                WHERE os.codordemservico = {$dados->codordemservico} ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

}
