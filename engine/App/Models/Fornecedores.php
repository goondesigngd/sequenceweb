<?php

class Fornecedores extends ADAO
{
    // Tipo fornecedor
    const TIPO_FORNECEDOR_DIRETO = 1;
    const TIPO_FORNECEDOR_INDIRETO = 2;

    // Tipo pessoa
    const TIPO_PESSOA_FISICA = 1;
    const TIPO_PESSOA_JURIDICA = 2;

    public function listarDadosAMF(FornecedoresVO $dados = null)
    {

        $this->sql = " SELECT
                        (SELECT descricao FROM {$this->getSchema("bairros")} WHERE codbairro = f.codbairro AND inativar = false) as bairro,
                        (SELECT descricao FROM {$this->getSchema("cidades")} WHERE codcidade = f.codcidade AND inativar = false) as cidade,
                        (SELECT sigla FROM {$this->getSchema("estados")} WHERE codestado = f.codestado AND inativar = false) as estado,
                        *
                        FROM {$this->getSchema("fornecedores")} f
						WHERE 1=1 ";

        if (!empty($dados->fornecedor)) {
            $this->sql .= " AND f.fornecedor = {$dados->fornecedor} ";
        }

        if (!empty($dados->transportadora)) {
            $this->sql .= " AND f.transportadora = {$dados->transportadora} ";
        }

        if (!empty($dados->colaborador)) {
            $this->sql .= " AND f.colaborador = {$dados->colaborador} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND f.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->tipo)) {
            $this->sql .= " AND f.tipo = {$dados->tipo} ";
        }

        $this->sql .= " ORDER BY f.razao ASC";
        //$sqlFiltro .= $this->stringFiltros($dados);

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    private function stringFiltros(FornecedoresVO $dados = null)
    {
        /*
    $sqlFiltro = '';
    // FILTROS
    if(!empty($dados->codcadastro)){
    $sqlFiltro .= "AND c.codcadastro = {$dados->codcadastro} ";
    }
    if(!empty($dados->tipopessoa)){
    $sqlFiltro .= "AND c.tipopessoa  = {$dados->tipopessoa} ";
    }
    if(!empty($dados->tipocadastro)){
    $sqlFiltro .= "AND c.tipocadastro = {$dados->tipocadastro} ";
    }
    if(!empty($dados->nome)){
    $sqlFiltro .= "AND c.nome ILIKE '%{$dados->nome}%' ";
    }
    if(!empty($dados->fantasia)){
    $sqlFiltro .= "AND c.fantasia ILIKE '%{$dados->fantasia}%' ";
    }
    if(!empty($dados->estadocivil)){
    $sqlFiltro .= "AND c.estadocivil = {$dados->estadocivil} ";
    }
    if(!empty($dados->sexo)){
    $sqlFiltro .= "AND c.sexo = {$dados->sexo} ";
    }
    if(!empty($dados->codindicacao)){
    $sqlFiltro .= "AND c.codindicacao = {$dados->codindicacao} ";
    }
    if(!empty($dados->codprofissao)){
    $sqlFiltro .= "AND c.codprofissao = {$dados->codprofissao} ";
    }
    if(!empty($dados->perfil)){
    $sqlFiltro .= "AND c.perfil = {$dados->perfil} ";
    }

    return $sqlFiltro .= " ORDER BY c.nome ASC";
     */

    }

    /**
     * Retorna aniversariantes estraindo as datas
     */
    public function getByBirthDay(FornecedoresVO $dados)
    {

        $this->sql = " SELECT
					*
					FROM {$this->getSchema('fornecedores')} f
					WHERE f.reciclar = false
                    AND f.inativar = false ";

        // Data nascimento específica
        if (!empty($dados->datanascimento)) {
            $this->sql .= " AND EXTRACT(MONTH FROM f.datanascimento )||'-'||EXTRACT(DAY FROM f.datanascimento ) = EXTRACT(MONTH FROM cast('$dados->datanascimento' as date))||'-'|| EXTRACT(DAY FROM cast('$dados->datanascimento' as date)) ";
            $this->lock = false;
        }

        if (!empty($dados->datanascimentoinicial)) {
            $this->sql .= " AND EXTRACT(MONTH FROM f.datanascimento )||'-'||EXTRACT(DAY FROM f.datanascimento ) = EXTRACT(MONTH FROM cast('$dados->datanascimentoinicial' as date))||'-'|| EXTRACT(DAY FROM cast('$dados->datanascimentoinicial' as date)) ";
            $this->lock = false;
        }

        if (!empty($dados->datanascimentofinal)) {
            $this->sql .= " AND EXTRACT(MONTH FROM f.datanascimento )||'-'||EXTRACT(DAY FROM f.datanascimento ) = EXTRACT(MONTH FROM cast('$dados->datanascimentofinal' as date))||'-'|| EXTRACT(DAY FROM cast('$dados->datanascimentofinal' as date)) ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND f.codfornecedor = 0 ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function getListToDashboardMap(PedidoVendasVO $dados = null)
    {

        $sql = " SELECT f.codestado AS codigoestado,
                    e.sigla AS sigla,
                    e.descricao AS estado,
                    count(*) AS qtdfornecedores
                    FROM {$this->getSchema('fornecedores')} f
                    LEFT JOIN {$this->getSchema('estados')} e ON e.codestado = f.codestado
                    WHERE f.codestado IS NOT NULL
                    AND (f. colaborador = true )
                    GROUP BY codigoestado, sigla, estado";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getListToDashboard(FornecedoresVO $dados = null)
    {
        $dataemissao = date("Y-m-01");

        $sql = " SELECT
                    (
                        SELECT count(p.codpedidovenda)
                        FROM {$this->getSchema("pedidovendas")} p
                        WHERE p.codfornecedor = f.codfornecedor
                        AND p.emissao >= '{$dataemissao}'
                    ) AS qtditens,
                    f.razao AS descricao
                    FROM {$this->getSchema('fornecedores')} f
                    WHERE (f. colaborador = true )
                    ORDER BY qtditens DESC, descricao ASC ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function getListToDashboardRanking(FornecedoresVO $dados = null)
    {
        $sql = " SELECT
                    ( SELECT count(p.codpedidovenda) FROM {$this->getSchema("pedidovendas")} p WHERE p.codfornecedor = f.codfornecedor ) AS qtditens,
                    f.razao AS descricao
                    FROM {$this->getSchema('fornecedores')} f
                    ORDER BY qtditens DESC, descricao ASC LIMIT 10 ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function getListToDashboardRankingAnalitico(FornecedoresVO $dados = null)
    {
        $sql = " SELECT x.qtditens, x.valorfinal, x.porcentagem, x.descricao
                    FROM (
                        SELECT
                        ( SELECT count(p.codpedidovenda) FROM {$this->getSchema("pedidovendas")} p WHERE p.codfornecedor = f.codfornecedor ) AS qtditens,
                        ( SELECT sum(coalesce(p.valorfinal, 0)) FROM {$this->getSchema("pedidovendas")} p WHERE p.codfornecedor = f.codfornecedor ) AS valorfinal,
                        ( (
                            (
                                SELECT sum(coalesce(p.valorfinal, 0)) FROM {$this->getSchema("pedidovendas")} p WHERE p.codfornecedor = f.codfornecedor
                            ) / (
                                SELECT sum(coalesce(p2.valorfinal, 0)) FROM {$this->getSchema("pedidovendas")} p2 WHERE p2.codfornecedor IS NOT NULL
                            )
                        ) * 100 ) AS porcentagem,
                        f.razao AS descricao
                        FROM {$this->getSchema('fornecedores')} f
                    ) x
                    WHERE x.valorfinal > 0
                    ORDER BY x.valorfinal DESC, x.descricao ASC LIMIT 10 ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(FornecedoresVO $dados = null)
    {

        $this->setTable($this->getSchema("fornecedores"));
        //$this->setFieldAndValue("identificador", $this->compositeToken(), QueryManager::$tipo_char);
        $this->setFieldAndValue("datacadastro", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setReturningFields(array("codfornecedor"), array("proximocodigo"));

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(FornecedoresVO $dados)
    {

        $this->setTable($this->getSchema("fornecedores"));
        $this->setFieldAndValue("razao", $dados->razao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("fantasia", $dados->fantasia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("estadocivil", $dados->estadocivil, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("sexo", $dados->sexo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("fone", $dados->fone, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("fax", $dados->fax, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cel", $dados->celular, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("email", $dados->email, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cnpj", $dados->cnpj, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ie", $dados->ie, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("endereco", $dados->endereco, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("numero", $dados->numero, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("complemento", $dados->complemento, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cep", $dados->cep, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codpais", $dados->codpais, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codestado", $dados->codestado, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcidade", $dados->codcidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codbairro", $dados->codbairro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codregiao", $dados->codregiao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupocolaborador", $dados->codgrupocolaborador, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("nascionalidade", $dados->nascionalidade, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("naturalidade", $dados->naturalidade, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datanascimento", $dados->datanascimento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("colaborador", $dados->colaborador, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("funcionario", $dados->funcionario, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("fornecedor", $dados->fornecedor, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("transportadora", $dados->transportadora, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("comissao", $dados->comissao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codmarca", $dados->codmarca, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codtransportadora", $dados->codtransportadora, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipo", $dados->tipo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipopessoa", $dados->tipopessoa, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("idexterno", $dados->idexterno, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("identificador", $dados->identificador, QueryManager::$tipo_char, $this->emptyRec);
        //$this->setFieldAndValue("datacadastro", $dados->datacadastro, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("coragenda", $dados->coragenda, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("participarsplit", $dados->participarsplit, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("sincronizaprodmktplace", $dados->sincronizaprodmktplace, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number);

        //dd($this->getPreparedUpdateStatement());

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(FornecedoresVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $fornecedoresVO = new FornecedoresVO();
                $fornecedoresVO->codfornecedor = $dados->selects[$i];
                $this->excluir($fornecedoresVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(FornecedoresVO $dados)
    {

        $dados->mandatoryProp(array("codfornecedor"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('fornecedores')}
								WHERE codfornecedor = {$dados->codfornecedor} ");

    }

    /**
     * Load all records
     */
    public function getAll(FornecedoresVO $dados = null)
    {

        $sql = " SELECT
                codfornecedor as id,
                codfornecedor as codtransportadora,
                cel as celular,
                * " . $this->getFilter($dados);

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

    public function toggleInativar(FornecedoresVO $dados)
    {
        $dados->mandatoryProp(["codfornecedor", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("fornecedores"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(FornecedoresVO $dados = null)
    {

        $sql = " SELECT count(codfornecedor) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(FornecedoresVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('fornecedores')}
	            WHERE reciclar = false ";

        if (!empty($dados->id)) {
            $sql .= " AND codfornecedor = {$dados->id} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->ids)) {
            $sql .= " AND codfornecedor in ({$dados->ids}) ";
        }

        if (!empty($dados->razao)) {
            //$sql .= " AND razao ilike '%{$dados->razao}%' ";

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||razao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->razao}'))||'%' ";
        }

        if (!empty($dados->fantasia)) {
            //$sql .= " AND fantasia ilike '%{$dados->fantasia}%' ";
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||fantasia||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->fantasia}'))||'%' ";
        }

        if (!empty($dados->colaborador)) {
            $sql .= " AND colaborador = '{$dados->colaborador}' ";
        }

        if (!empty($dados->fornecedor)) {
            $sql .= " AND fornecedor = '{$dados->fornecedor}' ";
        }

        if (!empty($dados->transportadora)) {
            $sql .= " AND transportadora = '{$dados->transportadora}' ";
        }

        if (!empty($dados->cnpj)) {
            $sql .= " AND cnpj = '{$dados->cnpj}' ";
        }

        if (!empty($dados->idexterno)) {
            $sql .= " AND idexterno = '{$dados->idexterno}' ";
        }

        if (!empty($dados->identificador)) {
            $sql .= " AND identificador = '{$dados->identificador}' ";
        }


        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(razao,'')||coalesce(fantasia,'')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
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

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(FornecedoresVO $dados)
    {

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codfornecedor)) {

            $this->lastOperation = QueryManager::$insert_op;
            $dados->codfornecedor = $this->inserirDadosAMF()->proximocodigo;
            $dados->identificador = $this->compositeToken();
            //$dados->datacadastro = $this->getCurrentDate();

            $dados->coragenda = $this->hexRange();

        }

        $dados->mandatoryProp(array("razao"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function listarDadosEscalaEsportiva(FornecedoresVO $dados = null)
    {
        $this->sql = " SELECT *  FROM {$this->getSchema("fornecedores")} f  WHERE 1=1 ";

        if (!empty($dados->fornecedores)) {
            $this->sql .= " AND f.codfornecedor IN ({$dados->fornecedores}) ";
        } else {
            $this->sql .= " AND f.codfornecedor = 0";
        }

        $this->sql .= " ORDER BY f.razao ASC";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosToApi(FornecedoresVO $dados = null)
    {
        $this->sql = " SELECT
                        codfornecedor AS id,
                        razao,
                        fantasia,
                        cnpj,
                        ie,
                        fone,
                        fax,
                        cel,
                        email,
                        endereco,
                        numero,
                        complemento,
                        cep,
                        codpais,
                        codestado,
                        codcidade,
                        codbairro,
                        observacoes,
                        idexterno,
                        identificador
                        FROM {$this->getSchema("fornecedores")}
						WHERE 1=1 ";
        //fornecedor = true

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->razao)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||razao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->razao}'))||'%' ";
        }

        if (!empty($dados->fantasia)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||fantasia||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->fantasia}'))||'%' ";
        }

        if (!empty($dados->cnpj)) {
            $this->sql .= " AND cnpj = '{$dados->cnpj}' ";
        }

        if (!empty($dados->idexterno)) {
            $this->sql .= " AND idexterno = '{$dados->idexterno}' ";
        }

        if ($this->getBoolean($dados->transportadora)) {
            $this->sql .= " AND transportadora = true ";
        }

        if ($this->getBoolean($dados->fornecedor)) {
            $this->sql .= " AND fornecedor = true ";
        }

        if ($this->getBoolean($dados->colaborador)) {
            $this->sql .= " AND colaborador = true ";
        }

        if ($this->getBoolean($dados->funcionario)) {
            $this->sql .= " AND funcionario = true ";
        }

        $this->sql .= " AND inativar = false ";

        $this->sql .= " ORDER BY razao ASC";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        //dd($this->sql);

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(FornecedoresVO $dados = null)
    {
        $this->sql = " SELECT count(codfornecedor) FROM {$this->getSchema("fornecedores")} WHERE fornecedor = true AND inativar = false ";

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->razao)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||razao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->razao}'))||'%' ";
        }

        if (!empty($dados->fantasia)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||fantasia||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->fantasia}'))||'%' ";
        }

        if (!empty($dados->cnpj)) {
            $this->sql .= " AND cnpj = '{$dados->cnpj}' ";
        }

        if (!empty($dados->idexterno)) {
            $this->sql .= " AND idexterno = '{$dados->idexterno}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
