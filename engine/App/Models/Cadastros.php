<?php

/*
 * Mudanças listToServices para listToServices
 */

class Cadastros extends ADAO
{

    // Tipo pessoa
    const TIPO_PESSOA_FISICA = 1;
    const TIPO_PESSOA_JURIDICA = 2;

    // Tipo cadastro
    const TIPO_CADASTRO_FUTURO_PROSPEC = 1;
    const TIPO_CADASTRO_PROSPEC = 2;
    const TIPO_CADASTRO_CLIENTE = 3;

    // Origem
    const ORIGEM_SEQUENCE = 1;
    const ORIGEM_API = 2;
    const ORIGEM_MARKETPLACE = 3;

    public function listarDadosAMF(CadastrosVO $dados = null)
    {
        $sql = " SELECT
                        c.codcadastro as id,
                        c.codcadastro,
                        c.codrelacaocadastro,
                        c.codindicacao,
                        c.codprofissao,
                        c.codempresa,
                        c.codcargo,
                        c.codgrupo,
                        c.codlojacadastro,
                        c.codrelacaocontato,
                        c.tipopessoa,
                        c.tipocadastro,
                        c.estadocivil,
                        c.sexo,
                        c.perfil,
                        c.nome,
                        c.fantasia,
                        c.periodotrabalho,
                        c.nascionalidade,
                        c.naturalidade,
                        c.rendaextra,
                        c.rendafixa,
                        c.refcomercial,
                        c.refpessoal,
                        c.observacoes,
                        c.motivoinativacao,
                        c.datacadastro,
                        c.datanascimento,
                        c.tipocliente,
                        c.tipofornecedor,
                        c.tipocolaborador,
                        c.tipotransportadora,
                        c.contato,
                        c.reciclar,
                        c.inativar,
                        c.usuario,
                        c.confirmacao,
                        c.origem,
                        c.hash,
                        c.codplano,
                        c.codfornecedor,
                        c.codtransportadora,
                        c.codvendedor,
                        (SELECT COALESCE(descricao,'Nao Informado') FROM {$this->getSchema('profissoes')} WHERE codprofissao = c.codprofissao ) AS descprofissao,
                        (SELECT count(*) FROM {$this->getSchema('projetos')} proj WHERE proj.codcliente = c.codcadastro LIMIT 1) AS quantprojetos,
                        (SELECT count(*) FROM {$this->getSchema('agendas')} ag WHERE ag.codmodulo = c.codcadastro AND modulo = 7 LIMIT 1) AS quantpropeccao,
                        (SELECT subform.telefone FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone,
                        (SELECT subform.celular FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.celular is not null LIMIT 1) AS celular,
                        (SELECT subform.email FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.email is not null LIMIT 1) AS email,
                        (SELECT subform.emailnfe FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.emailnfe is not null LIMIT 1) AS emailnfe,
                        {$this->getSchema('retornaCpfCnpj(c.tipopessoa,c.codcadastro)')} as cpf,
                        {$this->getSchema('retornaRgIe(c.tipopessoa,c.codcadastro)')}  as rg
                        FROM {$this->getSchema('cadastros')} c
                        WHERE c.reciclar = false ";

        $sql .= $this->stringFiltros($dados);

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function listToServices(CadastrosVO $dados)
    {

        $sql = " SELECT
        c.codcadastro as id,
        c.codcadastro,
        c.codrelacaocadastro,
        c.codindicacao,
        c.codprofissao,
        c.codempresa,
        c.codcargo,
        c.codgrupo,
        c.codlojacadastro,
        c.codrelacaocontato,
        c.tipopessoa,
        c.tipocadastro,
        c.estadocivil,
        c.sexo,
        c.perfil,
        c.nome,
        c.fantasia,
        c.periodotrabalho,
        c.nascionalidade,
        c.naturalidade,
        c.rendaextra,
        c.rendafixa,
        c.refcomercial,
        c.refpessoal,
        c.motivoinativacao,
        c.observacoes,
        c.datacadastro,
        c.datanascimento,
        c.tipocliente,
        c.tipofornecedor,
        c.tipocolaborador,
        c.tipotransportadora,
        c.contato,
        c.reciclar,
        c.inativar,
        c.usuario,
        c.confirmacao,
        c.origem,
        c.hash,
        c.codplano,
        c.codfornecedor,
        c.codtransportadora,
        c.codvendedor,
		(SELECT COALESCE(descricao,'Nao Informado') FROM {$this->getSchema('profissoes')} WHERE codprofissao = c.codprofissao ) AS descprofissao,
		(SELECT count(*) FROM {$this->getSchema('projetos')} proj WHERE proj.codcliente = c.codcadastro LIMIT 1) AS quantprojetos,
		(SELECT count(*) FROM {$this->getSchema('agendas')} ag WHERE ag.codmodulo = c.codcadastro AND modulo = 7 LIMIT 1) AS quantpropeccao,
		(SELECT subform.telefone FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone IS NOT NULL LIMIT 1) AS telefone,
		(SELECT subform.celular FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.celular IS NOT NULL LIMIT 1) AS celular,
		(SELECT subform.email FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.email IS NOT NULL LIMIT 1) AS email,
		(SELECT subform.emailnfe FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.emailnfe IS NOT NULL LIMIT 1) AS emailnfe,
		{$this->getSchema('retornaCpfCnpj(c.tipopessoa,c.codcadastro)')} as cpf,
		{$this->getSchema('retornaRgIe(c.tipopessoa,c.codcadastro)')}  as rg
		FROM {$this->getSchema('cadastros')} c
		WHERE c.reciclar = false 
        AND c.inativar = false ";

        if (!empty($dados->codcadastro)) {
            $sql .= " AND c.codcadastro = {$dados->codcadastro}";
            $this->lock = false;
        }

        if (!empty($dados->usuario)) {
            $sql .= "AND lower(c.usuario) = lower('{$dados->usuario}') ";
            $this->lock = false;
        }

        if (!empty($dados->hash)) {
            $sql .= "AND c.hash = '{$dados->hash}' ";
            $this->lock = false;
        }

        if (!empty($dados->senha)) {
            // Encrypt password autmaticaly

            $dados->senha = $this->encrypt($dados->senha);

            $sql .= "AND c.senha = '{$dados->senha}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND c.codcadastro = 0 ";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function listToEfetivacao(CadastrosVO $dados)
    {
        $dados->mandatoryProp(array('codcadastro'));

        $ql = " SELECT
                        c.*,
                        (SELECT subform.telefone FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone,
                        (SELECT subform.celular FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.celular is not null LIMIT 1) AS celular,
                        (SELECT subform.email FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.email is not null LIMIT 1) AS email,
                        (SELECT subform.emailnfe FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.emailnfe is not null LIMIT 1) AS emailnfe,
                        {$this->getSchema('retornaCpfCnpj(c.tipopessoa,c.codcadastro)')} as cpfcnpj,
                        {$this->getSchema('retornaRgIe(c.tipopessoa,c.codcadastro)')}  as rgie
                        FROM {$this->getSchema('cadastros')} c
                        WHERE c.reciclar = false
                        AND c.codcadastro = {$dados->codcadastro} ";

        parent::select($ql);

        return parent::getObjetoDados();

    }

    public function getListTotal()
    {

        $sql = " SELECT
        count(c.codcadastro) as total
		FROM {$this->getSchema('cadastros')} c
        WHERE c.reciclar = false
        AND c.inativar = false";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getTotalCreditos()
    {

        $sql = " SELECT
        sum(c.creditofinanceiro) as total
		FROM {$this->getSchema('cadastros')} c
        WHERE c.reciclar = false
        AND c.inativar = false";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getClientesMes()
    {

        $sql = " SELECT
        c.*
		FROM {$this->getSchema('cadastros')} c
        WHERE c.reciclar = false
        AND c.datacadastro >= CAST( EXTRACT(YEAR FROM current_date)||'-'||EXTRACT(MONTH FROM current_date)||'-01' AS DATE ) ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Retorna aniversariantes estraindo as datas
     */
    public function getByBirthDay(CadastrosVO $dados)
    {

        $sql = " SELECT
					c.datanascimento,
					c.nome,
					c.fantasia,
					fc.telefone,
					fc.fax,
					fc.celular,
					fc.email
					FROM {$this->getSchema('cadastros')} c
					INNER JOIN {$this->getSchema('formascontatos')} fc ON c.codcadastro = fc.codcadastro
					WHERE c.reciclar = false ";

        // Data nascimento específica
        if (!empty($dados->datanascimento)) {
            $sql .= " AND EXTRACT(MONTH FROM c.datanascimento )||'-'||EXTRACT(DAY FROM c.datanascimento ) = EXTRACT(MONTH FROM cast('$dados->datanascimento' as date))||'-'|| EXTRACT(DAY FROM cast('$dados->datanascimento' as date)) ";
            $this->lock = false;
        }

        if (!empty($dados->datanascimentoinicial)) {
            $sql .= " AND EXTRACT(MONTH FROM c.datanascimento )||'-'||EXTRACT(DAY FROM c.datanascimento ) = EXTRACT(MONTH FROM cast('$dados->datanascimentoinicial' as date))||'-'|| EXTRACT(DAY FROM cast('$dados->datanascimentoinicial' as date)) ";
            $this->lock = false;
        }

        if (!empty($dados->datanascimentofinal)) {
            $sql .= " AND EXTRACT(MONTH FROM c.datanascimento )||'-'||EXTRACT(DAY FROM c.datanascimento ) = EXTRACT(MONTH FROM cast('$dados->datanascimentofinal' as date))||'-'|| EXTRACT(DAY FROM cast('$dados->datanascimentofinal' as date)) ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND c.codcadastro = 0 ";
        }

        //echo $this -> sql;

        parent::select($sql);

        return parent::getObjetoDados();

    }

    // public function listarDadosAniversariantes(CadastrosVO $dados = null) {

    //     $obQuery = new QueryManager();

    //     $sqlFiltro = "
    //     SELECT
    //     c.*,
    //     f.fotopq,
    //     f.fotogd,
    //     COALESCE(p.descricao,'Nao Informado') AS descprofissao,

    //     (SELECT subform.telefone FROM {$obQuery->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro LIMIT 1) AS telefone,
    //     (SELECT subform.celular FROM {$obQuery->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro LIMIT 1) AS celular,
    //     (SELECT subform.email FROM {$obQuery->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro LIMIT 1) AS email

    //     FROM {$obQuery->getSchema('cadastros')} c
    //     LEFT JOIN {$obQuery->getSchema('profissoes')} p ON c.codprofissao = p.codprofissao
    //     LEFT JOIN {$obQuery->getSchema('fotoscadastros')} f ON c.codcadastro = f.codcadastro
    //     WHERE c.reciclar = false ";

    //     $sqlFiltro .= $this -> stringFiltros($dados);

    //     $obQuery -> selectDados($sqlFiltro);

    //     return $obQuery -> getObjetoDados();
    // }

    private function stringFiltros(CadastrosVO $dados = null)
    {

        $sqlFiltro = '';
        // FILTROS
        if (!empty($dados->codcadastro)) {
            $sqlFiltro .= "AND c.codcadastro = {$dados->codcadastro} ";
        }
        if (!empty($dados->tipopessoa)) {
            $sqlFiltro .= "AND c.tipopessoa  = {$dados->tipopessoa} ";
        }
        if (!empty($dados->tipocadastro)) {
            $sqlFiltro .= "AND c.tipocadastro = {$dados->tipocadastro} ";
        }
        if (!empty($dados->nome)) {
            $sqlFiltro .= "AND c.nome ILIKE '%{$dados->nome}%' ";
        }
        if (!empty($dados->usuario)) {
            $sqlFiltro .= "AND c.usuario ILIKE '%{$dados->usuario}%' ";
        }
        if (!empty($dados->fantasia)) {
            $sqlFiltro .= "AND c.fantasia ILIKE '%{$dados->fantasia}%' ";
        }
        if (!empty($dados->shortid)) {
            $sqlFiltro .= "AND c.shortid ILIKE '{$dados->shortid}' ";
        }
        if (!empty($dados->estadocivil)) {
            $sqlFiltro .= "AND c.estadocivil = {$dados->estadocivil} ";
        }
        if (!empty($dados->sexo)) {
            $sqlFiltro .= "AND c.sexo = {$dados->sexo} ";
        }
        if (!empty($dados->codindicacao)) {
            $sqlFiltro .= "AND c.codindicacao = {$dados->codindicacao} ";
        }
        if (!empty($dados->codlojacadastro)) {
            $sqlFiltro .= "AND ( c.codlojacadastro = {$dados->codlojacadastro} OR c.codlojacadastro IS NULL )";
        }
        if (!empty($dados->codprofissao)) {
            $sqlFiltro .= "AND c.codprofissao = {$dados->codprofissao} ";
        }
        if (!empty($dados->perfil)) {
            $sqlFiltro .= "AND c.perfil = {$dados->perfil} ";
        }

        return $sqlFiltro .= " ORDER BY c.nome ASC, c.codcadastro DESC";

    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkExistentName(CadastrosVO $dados)
    {

        $dados->mandatoryProp(array('codlojacadastro', 'codcadastro', 'nome'));

        $sql = "SELECT codcadastro FROM {$this->getSchema('cadastros')} c
        WHERE c.codcadastro != {$dados->codcadastro} AND
        lower(c.nome) = lower('{$dados->nome}') AND
        c.codlojacadastro = {$dados->codlojacadastro} ";

        $this->select($sql);

        return ($this->countResults > 0);

    }

    /**
     * Verifica se o usuário cadastrador é único na loja
     * @param CadastrosVO $dados
     * @return type
     *
     */
    public function checkExistentUser(CadastrosVO $dados)
    {

        $dados->mandatoryProp(array('codlojacadastro', 'codcadastro', 'usuario'));

        $sql = " SELECT codcadastro FROM {$this->getSchema('cadastros')} c
                 WHERE c.codcadastro != {$dados->codcadastro}
                 AND lower(c.usuario) = lower('{$dados->usuario}')
                 AND c.codlojacadastro = {$dados->codlojacadastro}
                 AND c.origem in (1,2) ";

        //throw new SequenceException($sql);

        $this->select($sql);

        return ($this->countResults > 0);

    }

    //    /**
    //  * Verifica se já existe usuário cadastrado se a origem for loja ou sistema.
    //  */
    // public function checkUserExists(CadastrosVO $dados)
    // {

    //     $sql = " SELECT * FROM {$this->getSchema('cadastros')} c
    //             WHERE c.reciclar = false
    //             AND c.codcadastro != {$dados->codcadastro}
    //             AND c.usuario = '{$dados->usuario}'
    //             ";

    //     parent::select($sql);

    //     return getCounter($this->result) > 0;
    // }

    public function inserirDadosAMF(CadastrosVO $dados = null)
    {

        //    $dados -> mandatoryProp(array("cadastros"));

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcadastro) AS codcadastro
												   FROM {$obQuery->getSchema("cadastros")} c
												   WHERE c.reciclar = true AND c.nome is null ");

        $obQuery->setTable($obQuery->getSchema("cadastros"));
        $obQuery->setFieldAndValue("codcadastro", null, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("shortid", $this->humanId(), QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("hash", $this->compositeToken(), QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("datacadastro", $this->getCurrentDate(), QueryManager::$tipo_data);

        //$obQuery -> setFieldAndValue("codcadastro", $dados -> codcadastro, QueryManager::$tipo_number);
        $obQuery->setReturningFields(array("codcadastro"));

        //throw new \Exception($this->getIdH ash());

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());

        // $obQuery = new QueryManager();
        //
        // $obQuery -> setSqlVerificaRegistroPerdido(" SELECT MIN(codcadastro) AS proximocodigo
        // FROM {$obQuery->getSchema('cadastros')} c
        // WHERE c.nome is null
        // AND codcadastro is null
        // AND c.reciclar = true ");
        //
        // $obQuery -> setSqlGeraProximoCodigo("      INSERT INTO {$obQuery->getSchema('cadastros')}(codcadastro)
        // VALUES (null) ");
        //
        // $obQuery -> setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codcadastro),0)) AS proximocodigo
        // FROM {$obQuery->getSchema('cadastros')} ");
        //
        // return $obQuery -> getCodigoRegistro();
    }

    public function alterarDadosAMF(CadastrosVO $dados)
    {

        // Esta gambiarra existe por causa do FLEX.
        if (!empty($dados->codloja)) {
            $dados->codlojacadastro = &$dados->codloja;
        }

        // $dados->nome = TrataCaracteres::caracteresParaBanco($dados->nome);
        // $dados->fantasia = TrataCaracteres::caracteresParaBanco($dados->fantasia);
        // $dados->refcomercial = TrataCaracteres::caracteresParaBanco($dados->refcomercial);
        // $dados->refpessoal = TrataCaracteres::caracteresParaBanco($dados->refpessoal);
        // $dados->observacoes = TrataCaracteres::caracteresParaBanco($dados->observacoes);
        // $dados->usuario = TrataCaracteres::caracteresParaBanco($dados->usuario);

        // $dados->codindicacao = TrataCaracteres::controleValorZerado($dados->codindicacao);
        // $dados->codprofissao = TrataCaracteres::controleValorZerado($dados->codprofissao);
        // $dados->codcargo = TrataCaracteres::controleValorZerado($dados->codcargo);
        // $dados->codgrupo = TrataCaracteres::controleValorZerado($dados->codgrupo);
        // $dados->codlojacadastro = TrataCaracteres::controleValorZerado($dados->codlojacadastro);
        // $dados->codrelacao = TrataCaracteres::controleValorZerado($dados->codrelacao);
        // $dados->origem = TrataCaracteres::controleValorZerado($dados->origem);

        /**
         * Verifica se o nome é válido, não contendo caracteres estranhos, excesso de espaços, etc
         * Retorna true ou false
         * Utiliza-se da função checkName em App/Tools/Tools.php
         */
        // if (!empty($dados->nome) && !$this->checkName($dados->nome)) {
        //     throw new SequenceException("O nome '{$dados->nome}' informado não cumpre os requisitos.");
        // }

        /**
         * Verifica a origem do cadastro do usuário
         * Se for 1 deve retornar Sequence
         * Se for 2 deve retornar API
         * Utiliza-se da função checkOrigem em App/Tools/Tools.php
         */
        if ($dados->origem === Cadastros::ORIGEM_SEQUENCE) {

            // if (!empty($dados->nome) && $this->checkExistentName($dados)) {
            //     throw new SequenceException("O nome \"{$dados->nome}\" já existe para esta loja.");
            // }

            if (!empty($dados->usuario) && $this->checkExistentUser($dados)) {
                throw new SequenceException("O usuário \"{$dados->usuario}\" já existe para esta loja.");
            }

        }

        /**
         * Verifica se a origem do cadastro é API
         * Utiliza-se da função checkOrigem em App/Tools/Tools.php
         */
        if ($dados->origem === Cadastros::ORIGEM_API) {

            if (!empty($dados->usuario) && $this->checkExistentUser($dados)) {
                throw new SequenceException("O usuário \"{$dados->usuario}\" já existe para esta loja.");
            }

        }

        //throw new SequenceException("O nome \"{$dados -> nome}\" já existe para esta loja");

        $this->setTable($this->getSchema("cadastros"));
        $this->setFieldAndValue("codindicacao", $dados->codindicacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codrelacaocadastro", $dados->codrelacaocadastro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codprofissao", $dados->codprofissao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcargo", $dados->codcargo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupo", $dados->codgrupo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codlojacadastro", $dados->codlojacadastro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codrelacaocontato", $dados->codrelacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipopessoa", $dados->tipopessoa, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipocadastro", $dados->tipocadastro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("estadocivil", $dados->estadocivil, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("sexo", $dados->sexo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("perfil", $dados->perfil, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("fantasia", $dados->fantasia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("periodotrabalho", $dados->periodotrabalho, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nascionalidade", $dados->nascionalidade, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("naturalidade", $dados->naturalidade, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("rendaextra", $dados->rendaextra, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("rendafixa", $dados->rendafixa, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("refcomercial", $dados->refcomercial, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("refpessoal", $dados->refpessoal, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("motivoinativacao", $dados->motivoinativacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datacadastro", $dados->datacadastro, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("datanascimento", $dados->datanascimento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("usuario", $dados->usuario, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("confirmacao", $dados->confirmacao, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("estrangeiro", $dados->estrangeiro, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("origem", $dados->origem, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codplano", $dados->codplano, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codtransportadora", $dados->codtransportadora, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codvendedor", $dados->codvendedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("creditofinanceiro", $dados->creditofinanceiro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("margemdesconto", $dados->margemdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tagscadastros", $dados->tagscadastros, QueryManager::$tipo_char, $this->emptyRec);

        // criptografa a senha
        if (!empty($dados->senha)) {
            // $dados->senha = $this->encrypt($dados->senha);
            $this->setFieldAndValue("senha", $this->encrypt($dados->senha), QueryManager::$tipo_char, $this->emptyRec);
        }

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    /**
     * Insert new customer just if it does not exists, else update it
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(CadastrosVO $dados)
    {
        $this->lastOperation = QueryManager::$update_op;

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if (empty($dados->codcadastro)) {

            $dados->mandatoryProp(array('nome', 'tipopessoa', 'tipocadastro', 'codloja'));
            $dados->codlojacadastro = $dados->codloja;
            $dados->codcadastro = $this->inserirDadosAMF($dados)->codcadastro;
            $this->lastOperation = QueryManager::$insert_op;
        }

        /**
         * Check ready exist users
         */
        // if (!empty($dados->usuario) && $this->checkExistentUser($dados)) {
        //     throw new SequenceException("Desculpe, mas o usuário {$dados->usuario} já existe.");
        // }

        // Encrypt password autmaticaly
        if (!empty($dados->senha)) {
            //$dados->senha = $this->encrypt($dados->senha);
        }

        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array('codcadastro'));

        if (!empty($dados->nome) && empty($dados->fantasia)) {
            $dados->fantasia = $dados->nome;
        }

        // valida existencia da data no calendario gregoriano
        if (!$this->checkData($dados->datanascimento)) {
            throw new SequenceException("O Campo data nascimento não possui uma data válida");
        }

        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        // Se o endereço vir como uma array
        if (isset($dados->enderecos) && getCounter($dados->enderecos) > 0) {

            for ($i = 0; $i < getCounter($dados->enderecos); $i++) {

                $enderecoVO = $this->prepareVO($dados->enderecos[$i], new EnderecosVO);

                // Se o endereço for simplipficado, usar o mesmo ID sempre
                if ($this->getValParamForceFalse("cadastroenderecoindividual")) {
                    $enderecoVO->codendereco = $this->row("enderecos", "codcadastro", $dados->codcadastro, false)->get("codendereco");
                }

                $enderecoVO->codcadastro = $dados->codcadastro;

                $enderecoVO->principal = "t";

                if ($enderecoVO->tipoimovel <= 0) {
                    $enderecoVO->tipoimovel = 1;
                }

                if ($enderecoVO->tipoendereco <= 0) {
                    $enderecoVO->tipoendereco = 1;
                }

                $modelEnderecos = new Enderecos();
                $modelEnderecos->insertNew($enderecoVO);
            }

        }

        // Salva a forma de contato simplificada
        if (isset($dados->formacontato) && getCounter($dados->formacontato) > 0) {

            $voFormaContato = $this->prepareVO($dados->formacontato, new FormasContatosVO);

            if ($this->getValParamForceFalse("cadastrocontatoindividual")) {
                $voFormaContato->codformacontato = $this->row("formascontatos", "codcadastro", $dados->codcadastro, false)->get("codformacontato");
            }

            $voFormaContato->codcadastro = $dados->codcadastro;

            $modelFormaContato = new FormasContatos();
            $modelFormaContato->insertNew($voFormaContato);

        }

        // Salva a forma de contato se vir como uma array
        if (isset($dados->formacontatos) && getCounter($dados->formacontatos) > 0) {

            for ($i = 0; $i < getCounter($dados->formacontatos); $i++) {

                $voFormaContato = $this->prepareVO($dados->formacontatos[$i], new FormasContatosVO);

                if ($this->getValParamForceFalse("cadastrocontatoindividual")) {
                    $voFormaContato->codformacontato = $this->row("formascontatos", "codcadastro", $dados->codcadastro, false)->get("codformacontato");
                }

                $voFormaContato->codcadastro = $dados->codcadastro;

                $modelFormaContato = new FormasContatos();
                $modelFormaContato->insertNew($voFormaContato);
            }

        }

        // Salva o documento simplificado
        if (isset($dados->documentos) && getCounter($dados->documentos) > 0) {

            if ($this->getValParamForceFalse("cadastrodocumentoindividual")) {

                $voDocumentos = new DocumentosVO();
                $voDocumentos->codcadastro = $dados->codcadastro;

                $modelDocumentos = new Documentos();
                $modelDocumentos->deleteFromCodCadastro($voDocumentos);

                foreach ($dados->documentos as $doc) {
                    $voDocumentos = $this->prepareVO($doc, new DocumentosVO);

                    if (empty($voDocumentos->numerodocumento)) {
                        continue;
                    }

                    $voDocumentos->coddocumento = null;
                    $voDocumentos->codcadastro = $dados->codcadastro;

                    $modelDocumentos = new Documentos();
                    $modelDocumentos->insertNew($voDocumentos);
                }

            }
        }

        if (isset($dados->relacionados) && getCounter($dados->relacionados) > 0) {

            foreach ($dados->relacionados as $relacionado) {

                $cadastrosRelacionadosVO = $this->prepareVO($relacionado, new CadastrosRelacionadosVO);
                //$cadastrosRelacionadosVO->codrelacionado = $dados->codcadastro;
                $cadastrosRelacionadosVO->codcadastro = $dados->codcadastro;

                //dd($cadastrosRelacionadosVO);

                $cadastrosRelacionados = new CadastrosRelacionados();
                $cadastrosRelacionados->insertNew($cadastrosRelacionadosVO);
            }

        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        // if ($this->lastOperation == QueryManager::$insert_op) {
        //     $this->prepareNotification($dados);
        // }

        return $dados;

    }

    // Notificação Novo Cadastro
    public function prepareNotification(CadastrosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $dados->codcadastro;

        $cadastros = new Cadastros();
        $cadastros->listToServices($cadastrosVO);

        $title = "Cadastro de {$cadastros->get('nome')} ";
        $msg = "O cadastro de <strong>{$cadastros->get('nome')}</strong>, código {$cadastros->get('codcadastro')}, foi inserido no sistema. <br/>";

        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $dados->codcadastro;

        $endereco = new Enderecos();
        $endereco->listToServices($enderecosVO);

        if (getCounter($endereco->result) > 0 && !empty($endereco->get('endereco'))) {
            $msg .= "<br/>";
            $msg .= "Endereço: {$endereco->get('endereco')}, {$endereco->get('numero')} <br/>";
            $msg .= "CEP: {$endereco->get('cep')} <br/>";
            $msg .= "Bairro: {$endereco->get('descbairro')} <br/>";
            $msg .= "Cidade: {$endereco->get('desccidade')}, {$endereco->get('uf')} <br/>";
        }

        if (!empty($cadastros->get('codlojacadastro'))) {

            $lojas = $this->row("lojas", "codloja", $cadastros->get('codlojacadastro'));
            //$email = $cadastros->get("email") . ";" . $lojas->get("email");
            $email = $lojas->get("email");

            if (!empty($email)) {

                if (!empty($cadastros->get('usuario'))) {
                    if (!empty(DOMAIN_PAINEL_CLIENTE)) {
                        $msg .= "<br>";
                        $msg .= "<strong>Dados de Acesso:</strong><br>";
                        $msg .= "Acesse: " . DOMAIN_PAINEL_CLIENTE . "<br>";
                        $msg .= "Usuário: {$cadastros->get('usuario')}<br>";

                        if (!empty($dados->senha)) {
                            $msg .= "Senha: {$dados->senha}<br><br>";
                        }
                    }
                }

                if (!empty($cadastros->get('observacoes'))) {
                    $msg .= "<br>";
                    $msg .= "<strong>Observações do Cadastro:</strong><br>";
                    $msg .= "{$cadastros->get('observacoes')}<br><br>";
                }

                // Cria notificação para a loja
                $this->createMailNotification($msg, $title, $email, $cadastros->get('codlojacadastro'));
            }
        }

        if ($this->getValParamForceFalse("notificaacessopainelnovocliente") == 'S') {

            // Rodrigo - comentado 25/11
            // if (!empty($cadastros->get('usuario'))) {
            //     throw new SequenceException("Não existe e-mail de usuário neste cadastrado para notificar acesso.");
            // }

            if (!empty($cadastros->get('codlojacadastro')) && !empty($cadastros->get('usuario'))) {

                // Notificação para acesso ao Painel
                // $formasContatosVO = new FormasContatosVO();
                // $formasContatosVO->codcadastro = $dados->codcadastro;

                // $formasContatos = new FormasContatos();
                // $formasContatos->listarDadosAMF($formasContatosVO);

                $email = "";

                // Valida se o usuário do cadastro é um email
                if ($this->validaMailPadrao($cadastros->get('usuario'))) {

                    // Notificação de cadastro, deve ser realizado apenas para o usuário de acesso;
                    $email .= $cadastros->get('usuario') . ";";

                    $title = "Confirmação de cadastro de {$this->firstWordOfSentence($cadastros->get('nome'))}";
                    $msg = "Prezado(a) <strong>{$cadastros->get('nome')}</strong>. <br> Informamos que o seu cadastro foi realizado em nosso sistema.<br><br>";

                    if (!empty(DOMAIN_PAINEL_CLIENTE)) {

                        if (!empty($cadastros->get('usuario'))) {

                            $tokenSenhasVO = new TokenSenhasVO();
                            $tokenSenhasVO->codcadastro = $dados->codcadastro;
                            $tokenSenhasVO = (new TokenSenhas())->newRegister($tokenSenhasVO);

                            $msg .= "Para obter acesso ao painel do cliente, clique no link abaixo e utilize o usuário <strong>{$cadastros->get('usuario')}</strong> na área de login.<br><br>";
                            $hash = DOMAIN_PAINEL_CLIENTE . "password/check-token/{$tokenSenhasVO->token}";
                            $link_painel = '<a href="' . $hash . '">Acesse o painel</a><br>';
                            $msg .= $link_painel;
                            $msg .= "<br>";

                        }
                    }

                    // Cria notificação para o cliente
                    $this->createMailNotification($msg, $title, $email, $cadastros->get('codlojacadastro'));
                }
            }
        }

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $cadastros->get('codcadastro');
        $cadastrosVO->nome = $cadastros->get('nome');
        $cadastrosVO->usuario = $cadastros->get('usuario');

        return $cadastrosVO;

    }

    public function listToReport(CadastrosVO $dados = null)
    {
        $sql = " SELECT
                        c.*,
                        (SELECT subform.telefone FROM  {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone,
                        (SELECT subform.celular FROM  {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.celular is not null LIMIT 1) AS celular,
                        (SELECT subform.email FROM  {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.email is not null LIMIT 1) AS email,
                        (SELECT p.descricao FROM {$this->getSchema('profissoes')} p WHERE c.codprofissao = p.codprofissao) AS profissao
                        FROM  {$this->getSchema('cadastros')}  c
                        WHERE c.reciclar = false
                        AND c.inativar = false ";

        if (!is_null($dados->codcadastro)) {
            $sql .= " AND c.codcadastro =  {$dados->codcadastro} ";
        }

        if (!is_null($dados->tipopessoa)) {
            $sql .= " AND c.tipopessoa =  {$dados->tipopessoa} ";
        }

        if (!is_null($dados->tipocadastro)) {
            $sql .= " AND c.tipocadastro =  {$dados->tipocadastro} ";
        }

        if (!is_null($dados->estadocivil)) {
            $sql .= " AND c.estadocivil =  {$dados->estadocivil} ";
        }

        if (!is_null($dados->codrelacao)) {
            $sql .= " AND c.codrelacao =  {$dados->codrelacao} ";
        }

        if (!is_null($dados->codcargo)) {
            $sql .= " AND c.codcargo =  {$dados->codcargo} ";
        }

        if (!is_null($dados->codgrupo)) {
            $sql .= " AND c.codgrupo =  {$dados->codgrupo} ";
        }

        if (!is_null($dados->sexo)) {
            $sql .= " AND c.sexo =  {$dados->sexo} ";
        }

        $sql .= " ORDER BY c.nome ASC ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listToReportIndicacoes(CadastrosVO $dados = null)
    {
        $sql = "SELECT MAX(i.descricao) AS descricao, COUNT(i.codindicacao) AS clientes FROM " . $this->getSchema('cadastros') . " c "
        . "INNER JOIN " . $this->getSchema('indicacoes') . " i ON i.codindicacao = c.codindicacao WHERE 1=1 ";

        if (!is_null($dados->codcadastro)) {
            $sql .= " AND c.codcadastro = " . $dados->codcadastro;
        }

        if (!is_null($dados->tipopessoa)) {
            $sql .= " AND c.tipopessoa = " . $dados->tipopessoa;
        }

        if (!is_null($dados->tipocadastro)) {
            $sql .= " AND c.tipocadastro = " . $dados->tipocadastro;
        }

        if (!is_null($dados->estadocivil)) {
            $sql .= " AND c.estadocivil = " . $dados->estadocivil;
        }

        if (!is_null($dados->codrelacao)) {
            $sql .= " AND c.codrelacao = " . $dados->codrelacao;
        }

        if (!is_null($dados->sexo)) {
            $sql .= " AND c.sexo = " . $dados->sexo;
        }

        $sql .= " GROUP BY i.codindicacao";
        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listToReportAniversariantes(CadastrosVO $dados = null)
    {
        $sql = "SELECT c.codcadastro, c.nome, c.datanascimento, "
        . "(SELECT subform.telefone FROM " . $this->getSchema('formascontatos') . " subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone, "
        . "(SELECT subform.celular FROM " . $this->getSchema('formascontatos') . " subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS celular, "
        . "(SELECT subform.email FROM " . $this->getSchema('formascontatos') . " subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS email "
        . "FROM " . $this->getSchema('cadastros') . " c WHERE 1=1 ";

        if (!is_null($dados->codcadastro)) {
            $sql .= " AND c.codcadastro = " . $dados->codcadastro;
        }

        if (!is_null($dados->tipopessoa)) {
            $sql .= " AND c.tipopessoa = " . $dados->tipopessoa;
        }

        if (!is_null($dados->tipocadastro)) {
            $sql .= " AND c.tipocadastro = " . $dados->tipocadastro;
        }

        if (!is_null($dados->estadocivil)) {
            $sql .= " AND c.estadocivil = " . $dados->estadocivil;
        }

        if (!is_null($dados->codrelacao)) {
            $sql .= " AND c.codrelacao = " . $dados->codrelacao;
        }

        if (!is_null($dados->sexo)) {
            $sql .= " AND c.sexo = " . $dados->sexo;
        }

        $sql .= " ORDER BY datanascimento ASC ";
        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listToReportProfissoes(CadastrosVO $dados = null)
    {
        $sql = " SELECT MAX(p.descricao) AS descricao,
                     COUNT(p.codprofissao) AS clientes  "
        . " FROM " . $this->getSchema('cadastros') . " c "
        . " INNER JOIN " . $this->getSchema('profissoes')
            . " p ON p.codprofissao = c.codprofissao WHERE 1=1 ";

        if (!is_null($dados->codcadastro)) {
            $sql .= " AND c.codcadastro = " . $dados->codcadastro;
        }

        if (!is_null($dados->tipopessoa)) {
            $sql .= " AND c.tipopessoa = " . $dados->tipopessoa;
        }

        if (!is_null($dados->tipocadastro)) {
            $sql .= " AND c.tipocadastro = " . $dados->tipocadastro;
        }

        if (!is_null($dados->estadocivil)) {
            $sql .= " AND c.estadocivil = " . $dados->estadocivil;
        }

        if (!is_null($dados->codrelacao)) {
            $sql .= " AND c.codrelacao = " . $dados->codrelacao;
        }

        if (!is_null($dados->sexo)) {
            $sql .= " AND c.sexo = " . $dados->sexo;
        }

        $sql .= " ORDER BY clientes DESC ";
        parent::select($sql);
        return parent::getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(CadastrosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new CadastrosVO();
                $vo->codcadastro = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(CadastrosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('cadastros')}
								  WHERE codcadastro = {$dados->codcadastro} ");

    }

    /**
     * Load all records
     */
    public function listarDadosApi(CadastrosVO $dados = null)
    {

        $sql = " SELECT
                codcadastro,
                codcadastro as id,
                (SELECT f.razao FROM {$this->getSchema('fornecedores')} f WHERE f.codfornecedor = codvendedor ) AS vendedor,
                codlojacadastro,
                tipopessoa,
                tipocadastro,
                datacadastro,
                datanascimento,
                nome,
                fantasia,
                usuario,
                observacoes,
                motivoinativacao,
                shortid,
                creditofinanceiro,
                margemdesconto,
                hash,
                {$this->getSchema('retornaCpfCnpj(CAST(1 AS smallint), codcadastro)')} AS cpf,
                {$this->getSchema('retornaCpfCnpj(CAST(2 AS smallint), codcadastro)')} AS cnpj,
                {$this->getSchema('retornaRgIe(CAST(1 AS smallint), codcadastro)')} AS rg,
                {$this->getSchema('retornaRgIe(CAST(2 AS smallint), codcadastro)')} AS ie,
                {$this->getSchema('retornaPassaporte(codcadastro)')} AS passaporte
                FROM  {$this->getSchema('cadastros')}
                WHERE reciclar = false ";

        if (!empty($dados->codcadastro)) {
            $sql .= " AND codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND ( codfornecedor = {$dados->codfornecedor} OR codfornecedor IS NULL ) ";
        }

        if (!empty($dados->codvendedor)) {
            $sql .= " AND codvendedor = {$dados->codvendedor} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->nome)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||nome||' '))
                        ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->nome}'))||'%' ";
        }

        if (!empty($dados->fantasia)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||fantasia||' '))
                        ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->fantasia}'))||'%' ";
        }

        if (!empty($dados->usuario)) {
            $sql .= " AND usuario ilike '{$dados->usuario}' ";
        }

        if (!empty($dados->shortid)) {
            $sql .= " AND shortid ilike '{$dados->shortid}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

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

    public function countDataToApi(CadastrosVO $dados = null)
    {
        $sql = " SELECT count(codcadastro) FROM {$this->getSchema('cadastros')} WHERE reciclar = false ";

        if (!empty($dados->codcadastro)) {
            $sql .= " AND codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND ( codfornecedor = {$dados->codfornecedor} OR codfornecedor IS NULL ) ";
        }

        if (!empty($dados->codvendedor)) {
            $sql .= " AND codvendedor = {$dados->codvendedor} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->nome)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||nome||' '))
                        ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->nome}'))||'%' ";
        }

        if (!empty($dados->fantasia)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||fantasia||' '))
                        ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->fantasia}'))||'%' ";
        }

        if (!empty($dados->usuario)) {
            $sql .= " AND usuario ilike '%{$dados->usuario}%' ";
        }

        if (!empty($dados->shortid)) {
            $sql .= " AND shortid ilike '{$dados->shortid}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getAll(CadastrosFilterVO $dados = null)
    {

        // listando todos os campos, para inibir o campo senha do cadastro
        $sql = " SELECT
                codcadastro as id,
                (SELECT f.razao FROM {$this->getSchema('fornecedores')} f WHERE f.codfornecedor = codvendedor ) AS vendedor,
                codcadastro,
                codrelacaocadastro,
                codindicacao,
                codprofissao,
                codempresa,
                codcargo,
                codgrupo,
                codlojacadastro,
                codrelacaocontato,
                tipopessoa,
                tipocadastro,
                estadocivil,
                sexo,
                perfil,
                nome,
                fantasia,
                periodotrabalho,
                nascionalidade,
                naturalidade,
                rendaextra,
                rendafixa,
                refcomercial,
                refpessoal,
                observacoes,
                motivoinativacao,
                datacadastro,
                datanascimento,
                tipocliente,
                tipofornecedor,
                tipocolaborador,
                tipotransportadora,
                contato,
                reciclar,
                inativar,
                usuario,
                confirmacao,
                origem,
                shortid,
                hash,
                shortid,
                codplano,
                codfornecedor,
                codtransportadora,
                codvendedor,
                creditofinanceiro,
                margemdesconto,
                tagscadastros,
                '' AS senha,
                {$this->getSchema('retornaCpfCnpj(tipopessoa,codcadastro)')} as cpfcnpj,
                {$this->getSchema('retornaRgIe(tipopessoa,codcadastro)')}  as rgie
                " . $this->getFilter($dados);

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

    public function toggleInativar(CadastrosVO $dados)
    {
        $dados->mandatoryProp(["codcadastro", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("cadastros"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(CadastrosFilterVO $dados = null)
    {

        $sql = " SELECT count(codcadastro) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(CadastrosFilterVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('cadastros')}
	            WHERE reciclar = false ";

        if (!empty($dados->codcadastro)) {
            $sql .= " AND codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->tagscadastros)) {
            $sql .= " AND " . $dados->inForMultiSelect("tagscadastros", $dados->tagscadastros);
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND ( codfornecedor = {$dados->codfornecedor} OR codfornecedor IS NULL ) ";
        }

        if (!empty($dados->codvendedor)) {
            $sql .= " AND codvendedor = {$dados->codvendedor} ";
        }

        if (!empty($dados->cpfcnpj)) {
            $sql .= " AND codcadastro in
            (SELECT codcadastro FROM {$this->getSchema('documentos')} WHERE {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||numerodocumento||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->cpfcnpj}'))||'%') ";
        }

        if (!empty($dados->nome)) {
            //$sql .= " AND nome ilike '%{$dados->nome}%' ";

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(nome,'')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->nome}'))||'%' ";
        }

        if (!empty($dados->fantasia)) {
            //$sql .= " AND fantasia ilike '%{$dados->fantasia}%' ";

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||fantasia||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->fantasia}'))||'%' ";

        }

        if (!empty($dados->seek)) {
            //$sql .= " AND fantasia ilike '%{$dados->fantasia}%' ";

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||nome||fantasia||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";

        }

        if (!empty($dados->usuario)) {
            $sql .= " AND usuario ilike '%{$dados->usuario}%' ";
        }

        if (!empty($dados->shortid)) {
            $sql .= " AND shortid ilike '{$dados->shortid}' ";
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

    // Downloag plan of products
    public function listToDownloadPlan(CadastrosVO $dados)
    {

        //$dados->mandatoryProp(array("codloja"));

        $sql = "    SELECT
                    c.codcadastro AS id,
                    c.nome,
                    c.fantasia,
                    c.codfornecedor,
                    c.codvendedor,
                    (CASE c.tipopessoa WHEN 1 THEN 'F' ELSE 'J' END) AS tipopessoa,
                    {$this->getSchema('retornaCpfCnpj(c.tipopessoa,c.codcadastro)')}  as cpfcnpj,
                    {$this->getSchema('retornaRgIe(c.tipopessoa,c.codcadastro)')}  as rgie,
                    (SELECT subform.telefone FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone,
                    (SELECT subform.email FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.email is not null LIMIT 1) AS email,
                    e.endereco AS endereco,
                    e.numero AS numero,
                    e.complemento AS complemento,
                    e.adicional2 AS bairro,
                    e.cep AS cep,
                    (SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS uf,
                    (SELECT coalesce(descricao,e.adicional1) FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade,
                    (SELECT descricao FROM {$this->getSchema('paises')} WHERE codpais = e.codpais) AS pais,
                    c.codlojacadastro as codloja
                    FROM {$this->getSchema("cadastros")} c
                    LEFT JOIN {$this->getSchema("enderecos")} e ON e.codcadastro = c.codcadastro
                    WHERE 1=1 ";

        if (!empty($dados->id)) {
            $sql .= " AND c.codcadastro = {$dados->id} ";
        }

        if (!empty($dados->nome)) {
            $sql .= " AND c.nome ilike '%{$dados->nome}%' ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND ( c.codfornecedor = {$dados->codfornecedor} OR c.codfornecedor IS NULL) ";
        }

        if (!empty($dados->codvendedor)) {
            $sql .= " AND c.codvendedor = {$dados->codvendedor} ";
        }

        // if (!empty($dados->codfornecedor)) {
        //     $sql .= " AND c.codfornecedor = {$dados->codfornecedor} ";
        // }

        $sql .= " ORDER BY c.codcadastro ASC ";

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getAniversariantesToDashboard(CadastrosVO $dados)
    {
        $dados->datanascimento = $this->getDate("Y-m-d");

        $sql = " SELECT count(c.codcadastro) AS qtdeaniversariantes FROM {$this->getSchema('cadastros')} c
                        INNER JOIN {$this->getSchema('formascontatos')} fc ON c.codcadastro = fc.codcadastro
                        WHERE c.reciclar = false
                        AND EXTRACT(MONTH FROM c.datanascimento )||'-'||EXTRACT(DAY FROM c.datanascimento ) = EXTRACT(MONTH FROM cast('$dados->datanascimento' as date))||'-'|| EXTRACT(DAY FROM cast('$dados->datanascimento' as date)) ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getListAniversariantes(CadastrosFilterVO $dados)
    {

        $sql = " SELECT c.codcadastro AS id,
                        coalesce((SELECT max(email) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = c.codcadastro), c.usuario) AS email,
                        (SELECT max(celular) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = c.codcadastro) AS celular,
                        (SELECT count(*) FROM {$this->getSchema('pedidovendas')} pv WHERE pv.codcliente = c.codcadastro ) AS qtdepedidos,
                        (SELECT avg(p.valorfinal) FROM {$this->getSchema('pedidovendas')} p WHERE p.codcliente = c.codcadastro LIMIT 1) AS valormediopedido,
                        (SELECT f.razao FROM {$this->getSchema('fornecedores')} f WHERE f.codfornecedor = c.codfornecedor LIMIT 1) AS fornecedor,
                        (SELECT v.razao FROM {$this->getSchema('fornecedores')} v WHERE v.codfornecedor = c.codvendedor LIMIT 1) AS vendedor,
                        c.*
                        FROM {$this->getSchema('cadastros')} c
                        WHERE c.reciclar = false
                        AND c.datanascimento is not null ";

        if (!empty($dados->mes)) {
            $sql .= " AND EXTRACT(MONTH FROM c.datanascimento ) = {$dados->mes} ";
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND c.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND ( c.codfornecedor = {$dados->codfornecedor} OR c.codfornecedor IS NULL) ";
        }

        if (!empty($dados->codvendedor)) {
            $sql .= " AND c.codvendedor = {$dados->codvendedor} ";
        }

        if (!empty($dados->nome)) {
            $sql .= " AND c.nome ilike '%{$dados->nome}%' ";
        }

        if (!empty($dados->fantasia)) {
            $sql .= " AND c.fantasia ilike '%{$dados->fantasia}%' ";
        }


        
        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||c.nome||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        $sql .= ' ORDER BY EXTRACT(MONTH FROM c.datanascimento ), EXTRACT(DAY FROM c.datanascimento ) ';

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function listarDadosApiLogin(CadastrosVO $dados = null)
    {
        $dados->mandatoryProp(["usuario", "senha"]);

        $sql = " SELECT
                codcadastro,
                codcadastro as id,
                shortid,
                (SELECT f.razao FROM {$this->getSchema('fornecedores')} f WHERE f.codfornecedor = codvendedor ) AS vendedor,
                codlojacadastro,
                tipopessoa,
                tipocadastro,
                datacadastro,
                datanascimento,
                nome,
                fantasia,
                observacoes,
                motivoinativacao,
                confirmacao,
                hash,
                creditofinanceiro,
                margemdesconto
                FROM  {$this->getSchema('cadastros')}
                WHERE reciclar = false
                AND lower(usuario) = lower('{$dados->usuario}')
                AND senha = '{$this->encrypt($dados->senha)}'
                LIMIT 1 OFFSET 0 ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function listarDadosApiHash(CadastrosVO $dados = null)
    {
        $dados->mandatoryProp(["hash"]);

        $sql = " SELECT
                codcadastro,
                codcadastro as id,
                (SELECT f.razao FROM {$this->getSchema('fornecedores')} f WHERE f.codfornecedor = codvendedor ) AS vendedor,
                codlojacadastro,
                tipopessoa,
                tipocadastro,
                datacadastro,
                datanascimento,
                nome,
                fantasia,
                observacoes,
                motivoinativacao,
                hash
                FROM  {$this->getSchema('cadastros')}
                WHERE reciclar = false
                AND hash = '{$dados->hash}'
                LIMIT 1 OFFSET 0 ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function insertNewBlockChangePassword(CadastrosVO $dados)
    {
        $this->lastOperation = QueryManager::$update_op;

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $this->alterarDadosChangePassword($dados);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $dados;
    }

    public function alterarDadosChangePassword(CadastrosVO $dados)
    {
        $this->setTable($this->getSchema("cadastros"));

        // criptografa a senha
        if (!empty($dados->senha)) {
            $this->setFieldAndValue("senha", $this->encrypt($dados->senha), QueryManager::$tipo_char, $this->emptyRec);
        }

        $this->setFieldAndValueWhereCondition("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

}
