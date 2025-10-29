<?php

/*
 * Mudanças listToServices para listToServices
 */

class Pacientes extends ADAO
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

    public function listarDadosAMF(PacientesVO $dados = null)
    {
        $this->sql = " SELECT
                        c.codcadastro as id,
                        c.*,
                        f.fotopq,
                        f.fotogd,
                        (SELECT subform.telefone FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone,
                        (SELECT subform.celular FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.celular is not null LIMIT 1) AS celular,
                        (SELECT subform.email FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.email is not null LIMIT 1) AS email,
                        (SELECT subform.emailnfe FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.emailnfe is not null LIMIT 1) AS emailnfe,
                        {$this->getSchema('retornaCpfCnpj(c.tipopessoa,c.codcadastro)')} as cpf,
                        {$this->getSchema('retornaRgIe(c.tipopessoa,c.codcadastro)')}  as rg

                        FROM {$this->getSchema('cadastros')} c
                        LEFT JOIN {$this->getSchema('profissoes')} p ON c.codprofissao = p.codprofissao
                        LEFT JOIN {$this->getSchema('fotoscadastros')} f ON c.codcadastro = f.codcadastro
                        LEFT JOIN {$this->getSchema('dadospaciente')} dp ON c.codcadastro = dp.codcadastro
                        WHERE c.reciclar = false ";

        $this->sql .= $this->stringFiltros($dados);

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function listToServices(PacientesVO $dados)
    {

        $this->sql = " SELECT
		c.*,
		f.fotopq,
		f.fotogd,
		COALESCE(p.descricao,'Nao Informado') AS descprofissao,
		(SELECT count(*) FROM {$this->getSchema('projetos')} proj WHERE proj.codcliente = c.codcadastro LIMIT 1) AS quantprojetos,
		(SELECT count(*) FROM {$this->getSchema('agendas')} ag WHERE ag.codmodulo = c.codcadastro AND modulo = 7 LIMIT 1) AS quantpropeccao,
		(SELECT subform.telefone FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone IS NOT NULL LIMIT 1) AS telefone,
		(SELECT subform.celular FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.celular IS NOT NULL LIMIT 1) AS celular,
		(SELECT subform.email FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.email IS NOT NULL LIMIT 1) AS email,
		(SELECT subform.emailnfe FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.emailnfe IS NOT NULL LIMIT 1) AS emailnfe,
		{$this->getSchema('retornaCpfCnpj(c.tipopessoa,c.codcadastro)')} as cpf,
		{$this->getSchema('retornaRgIe(c.tipopessoa,c.codcadastro)')}  as rg
		FROM {$this->getSchema('cadastros')} c
		LEFT JOIN {$this->getSchema('profissoes')} p ON c.codprofissao = p.codprofissao
		LEFT JOIN {$this->getSchema('fotoscadastros')} f ON c.codcadastro = f.codcadastro
		WHERE c.reciclar = false ";

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND c.codcadastro = {$dados->codcadastro}";
            $this->lock = false;
        }

        if (!empty($dados->usuario)) {
            $this->sql .= "AND lower(c.usuario) = lower('{$dados->usuario}') ";
            $this->lock = false;
        }

        if (!empty($dados->hash)) {
            $this->sql .= "AND c.hash = '{$dados->hash}' ";
            $this->lock = false;
        }

        if (!empty($dados->senha)) {
            // Encrypt password autmaticaly

            $dados->senha = $this->encrypt($dados->senha);

            $this->sql .= "AND c.senha = '{$dados->senha}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND c.codcadastro = 0 ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function getListToDashboard()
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
    public function getByBirthDay(PacientesVO $dados)
    {

        $this->sql = " SELECT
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
            $this->sql .= " AND EXTRACT(MONTH FROM c.datanascimento )||'-'||EXTRACT(DAY FROM c.datanascimento ) = EXTRACT(MONTH FROM cast('$dados->datanascimento' as date))||'-'|| EXTRACT(DAY FROM cast('$dados->datanascimento' as date)) ";
            $this->lock = false;
        }

        if (!empty($dados->datanascimentoinicial)) {
            $this->sql .= " AND EXTRACT(MONTH FROM c.datanascimento )||'-'||EXTRACT(DAY FROM c.datanascimento ) = EXTRACT(MONTH FROM cast('$dados->datanascimentoinicial' as date))||'-'|| EXTRACT(DAY FROM cast('$dados->datanascimentoinicial' as date)) ";
            $this->lock = false;
        }

        if (!empty($dados->datanascimentofinal)) {
            $this->sql .= " AND EXTRACT(MONTH FROM c.datanascimento )||'-'||EXTRACT(DAY FROM c.datanascimento ) = EXTRACT(MONTH FROM cast('$dados->datanascimentofinal' as date))||'-'|| EXTRACT(DAY FROM cast('$dados->datanascimentofinal' as date)) ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND c.codcadastro = 0 ";
        }

        //echo $this -> sql;

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    // public function listarDadosAniversariantes(PacientesVO $dados = null) {

    //     $obQuery = new QueryManager();

    //     $this->sql = "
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

    //     $this->sql .= $this -> stringFiltros($dados);

    //     $obQuery -> selectDados($this->sql);

    //     return $obQuery -> getObjetoDados();
    // }

    private function stringFiltros(PacientesVO $dados = null)
    {

        $sql = '';
        // FILTROS
        if (!empty($dados->codcadastro)) {
            $sql .= "AND c.codcadastro = {$dados->codcadastro} ";
        }
        if (!empty($dados->tipopessoa)) {
            $sql .= "AND c.tipopessoa  = {$dados->tipopessoa} ";
        }
        if (!empty($dados->tipocadastro)) {
            $sql .= "AND c.tipocadastro = {$dados->tipocadastro} ";
        }
        if (!empty($dados->nome)) {
            $sql .= "AND c.nome ILIKE '%{$dados->nome}%' ";
        }
        if (!empty($dados->usuario)) {
            $sql .= "AND c.usuario ILIKE '%{$dados->usuario}%' ";
        }
        if (!empty($dados->fantasia)) {
            $sql .= "AND c.fantasia ILIKE '%{$dados->fantasia}%' ";
        }
        if (!empty($dados->estadocivil)) {
            $sql .= "AND c.estadocivil = {$dados->estadocivil} ";
        }
        if (!empty($dados->sexo)) {
            $sql .= "AND c.sexo = {$dados->sexo} ";
        }
        if (!empty($dados->codindicacao)) {
            $sql .= "AND c.codindicacao = {$dados->codindicacao} ";
        }
        if (!empty($dados->codlojacadastro)) {
            $sql .= "AND ( c.codlojacadastro = {$dados->codlojacadastro} OR c.codlojacadastro IS NULL )";
        }
        if (!empty($dados->codprofissao)) {
            $sql .= "AND c.codprofissao = {$dados->codprofissao} ";
        }
        if (!empty($dados->perfil)) {
            $sql .= "AND c.perfil = {$dados->perfil} ";
        }

        return $sql .= " ORDER BY c.nome ASC, c.codcadastro DESC";

    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkExistentName(PacientesVO $dados)
    {

        $dados->mandatoryProp(array('codlojacadastro', 'codcadastro', 'nome'));

        $this->select("SELECT codcadastro FROM {$this->getSchema('cadastros')} c
						WHERE c.codcadastro != {$dados->codcadastro}
                        AND lower(c.nome) = lower('{$dados->nome}')
                        AND c.codlojacadastro = {$dados->codlojacadastro} ");

        return ($this->countResults > 0);

    }

    /**
     * Verifica se o usuário cadastrador é único na loja
     * @param PacientesVO $dados
     * @return type
     *
     */
    public function checkExistentUser(PacientesVO $dados)
    {

        $dados->mandatoryProp(array('codlojacadastro', 'codcadastro', 'usuario'));

        $sql = " SELECT codcadastro FROM {$this->getSchema('cadastros')} c
                 WHERE c.codcadastro != {$dados->codcadastro} AND
                 lower(c.usuario) = lower('{$dados->usuario}') AND
                 c.codlojacadastro = {$dados->codlojacadastro} AND
                 c.origem in (1,2) ";

        //throw new SequenceException($sql);

        $this->select($sql);

        return ($this->countResults > 0);

    }

    //    /**
    //  * Verifica se já existe usuário cadastrado se a origem for loja ou sistema.
    //  */
    // public function checkUserExists(PacientesVO $dados)
    // {

    //     $sql = " SELECT * FROM {$this->getSchema('cadastros')} c
    //             WHERE c.reciclar = false
    //             AND c.codcadastro != {$dados->codcadastro}
    //             AND c.usuario = '{$dados->usuario}'
    //             ";

    //     parent::select($sql);

    //     return getCounter($this->result) > 0;
    // }

    public function inserirDadosAMF(PacientesVO $dados = null)
    {

        //    $dados -> mandatoryProp(array("cadastros"));

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcadastro) AS codcadastro
												   FROM {$obQuery->getSchema("cadastros")} c
												   WHERE c.reciclar = true AND c.nome is null ");

        $obQuery->setTable($obQuery->getSchema("cadastros"));
        $obQuery->setFieldAndValue("codcadastro", null, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("hash", $this->compositeToken(), QueryManager::$tipo_char);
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

    public function alterarDadosAMF(PacientesVO $dados)
    {

        // Esta gambiarra existe por causa do FLEX.
        if (!empty($dados->codloja)) {
            $dados->codlojacadastro = &$dados->codloja;
        }

        $dados->nome = TrataCaracteres::caracteresParaBanco($dados->nome);
        $dados->fantasia = TrataCaracteres::caracteresParaBanco($dados->fantasia);

        $dados->refcomercial = TrataCaracteres::caracteresParaBanco($dados->refcomercial);
        $dados->refpessoal = TrataCaracteres::caracteresParaBanco($dados->refpessoal);
        $dados->observacoes = TrataCaracteres::caracteresParaBanco($dados->observacoes);
        $dados->usuario = TrataCaracteres::caracteresParaBanco($dados->usuario);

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
        if (!empty($dados->nome) && !$this->checkName($dados->nome)) {
            throw new SequenceException("O nome '{$dados->nome}' informado não cumpre os requisitos.");
        }

        /**
         * Verifica a origem do cadastro do usuário
         * Se for 1 deve retornar Sequence
         * Se for 2 deve retornar API
         * Utiliza-se da função checkOrigem em App/Tools/Tools.php
         */
        if ($dados->origem === Pacientes::ORIGEM_SEQUENCE) {

            if (!empty($dados->nome) && $this->checkExistentName($dados)) {
                throw new SequenceException("O nome \"{$dados->nome}\" já existe para esta loja.");
            }

            if (!empty($dados->usuario) && $this->checkExistentUser($dados)) {
                // throw new SequenceException("O usuário \"{$dados->usuario}\" já existe para esta loja.");

                $dados->usuario = $dados->usuario . $dados->codcadastro;
            }

        }

        /**
         * Verifica se a origem do cadastro é API
         * Utiliza-se da função checkOrigem em App/Tools/Tools.php
         */
        if ($dados->origem === Pacientes::ORIGEM_API) {

            if (!empty($dados->usuario) && $this->checkExistentUser($dados)) {
                throw new SequenceException("O usuário \"{$dados->usuario}\" já existe para esta loja.");
            }

        }

        // criptografa a senha
        if (!empty($dados->senha)) {
            $dados->senha = $this->encrypt($dados->senha);
        }

        //throw new SequenceException("O nome \"{$dados -> nome}\" já existe para esta loja");

        $this->setTable($this->getSchema("cadastros"));
        //$this->setFieldAndValue("codindicacao", $dados->codindicacao, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("codrelacaocadastro", $dados->codrelacaocadastro, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("codprofissao", $dados->codprofissao, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("codcargo", $dados->codcargo, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("codgrupo", $dados->codgrupo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codlojacadastro", $dados->codlojacadastro, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("codrelacaocontato", $dados->codrelacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipopessoa", $dados->tipopessoa, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipocadastro", $dados->tipocadastro, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("estadocivil", $dados->estadocivil, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("sexo", $dados->sexo, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("perfil", $dados->perfil, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("fantasia", $dados->fantasia, QueryManager::$tipo_char, $this->emptyRec);
        //$this->setFieldAndValue("periodotrabalho", $dados->periodotrabalho, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nascionalidade", $dados->nascionalidade, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("naturalidade", $dados->naturalidade, QueryManager::$tipo_char, $this->emptyRec);
        //$this->setFieldAndValue("rendaextra", $dados->rendaextra, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("rendafixa", $dados->rendafixa, QueryManager::$tipo_number, $this->emptyRec);
        // $this->setFieldAndValue("refcomercial", $dados->refcomercial, QueryManager::$tipo_char, $this->emptyRec);
        // $this->setFieldAndValue("refpessoal", $dados->refpessoal, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datacadastro", $dados->datacadastro, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("datanascimento", $dados->datanascimento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("usuario", $dados->usuario, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("senha", $dados->senha, QueryManager::$tipo_char, $this->emptyRec);
        // $this->setFieldAndValue("confirmacao", $dados->confirmacao, QueryManager::$tipo_bool, $this->emptyRec);
        // $this->setFieldAndValue("origem", $dados->origem, QueryManager::$tipo_number, $this->emptyRec);
        // $this->setFieldAndValue("codplano", $dados->codplano, QueryManager::$tipo_number, $this->emptyRec);
        // $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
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
    public function insertNewBlock(PacientesVO $dados)
    {
        $this->lastOperation = QueryManager::$update_op;

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if (empty($dados->codcadastro)) {
            $dados->mandatoryProp(array('nome', 'tipopessoa', 'tipocadastro'));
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
        $dados->mandatoryProp(array('codcadastro', 'origem'));

        if (!empty($dados->nome) && empty($dados->fantasia)) {
            $dados->fantasia = $dados->nome;
        }

        // valida existencia da data no calendario gregoriano
        if (!$this->checkData($dados->datanascimento)) {
            throw new SequenceException("O Campo data nascimento não possui uma data válida");
        }

        //throw new SequenceException($dados->codcadastro);

        //echo $dados -> codproduto;
        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        // RESGATA O REGISTRO DO CADASTRO

        // Salva o endereço simplificado
        if (isset($dados->endereco) && getCounter($dados->endereco) > 0) {

            if ($this->getValParamForceFalse("cadastroenderecoindividual")) {

                $voEnderecos = $this->prepareVO($dados->endereco, new EnderecosVO);

                if (!empty($voEnderecos->codendereco)) {
                    $voEnderecos->codendereco = $this->row("enderecos", "codcadastro", $dados->codcadastro, false)->get("codendereco");
                }

                $voEnderecos->codcadastro = $dados->codcadastro;
                $voEnderecos->principal = "t";
                $voEnderecos->tipoimovel = 1;

                $modelEnderecos = new Enderecos();
                $modelEnderecos->insertNew($voEnderecos);
            }
        }

        // Salva a forma de contato simplificada

        if (isset($dados->formacontato) && getCounter($dados->formacontato) > 0) {

            if ($this->getValParamForceFalse("cadastrocontatoindividual")) {

                $voFormaContato = $this->prepareVO($dados->formacontato, new FormasContatosVO);

                if (!empty($voFormaContato->codformacontato)) {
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

                if (isset($dados->documentos)) {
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
        }

        // Salva o dado do paciente
        if (isset($dados->dadopaciente) && getCounter($dados->dadopaciente) > 0) {

            $voDadopaciente = $this->prepareVO($dados->dadopaciente, new DadosPacienteVO);
            $voDadopaciente->codcadastro = $dados->codcadastro;
            $voDadopaciente->coddadopaciente = $this->row("dadospaciente", "codcadastro", $dados->codcadastro, false)->get("coddadopaciente");

            $modelDadopaciente = new DadosPaciente();
            $modelDadopaciente->insertNew($voDadopaciente);

        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        if ($this->lastOperation == QueryManager::$insert_op) {
            $this->prepareNotification($dados);
        }

        return $dados;

    }

    // Notificação Novo Cadastro
    public function prepareNotification(PacientesVO $dados)
    {
        $dados->mandatoryProp(array("codcadastro"));

        $cadastros = new Pacientes();
        $cadastros->listToServices($dados);

        $title = "Novo paciente {$cadastros->get('nome')} inserido no sistema";
        $msg = "O cadastros de : <strong>{$cadastros->get('nome')}</strong>, código {$cadastros->get('codcadastro')}, foi inserido no sistema. <br/>";

        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $dados->codcadastro;

        $endereco = new Enderecos();
        $endereco->listToServices($enderecosVO);

        if (!empty($endereco->get('endereco'))) {
            $msg .= "Endereço: {$endereco->get('endereco')}, {$endereco->get('numero')} <br/>";
            $msg .= "CEP: {$endereco->get('cep')} <br/>";
            $msg .= "Bairro: {$endereco->get('descbairro')} <br/>";
            $msg .= "Cidade: {$endereco->get('desccidade')} <br/>";
        }

        if (!empty($cadastros->get('codplano'))) {

            $planos = $this->row("planos", "codplano", $cadastro->get('codplano'));

            if (getCounter($planos->result) > 0) {
                $msg .= "Plano Selecionado: <strong>{$planos->get('descricao')}</strong>";
            }
        }

        if ($cadastros->get('codlojacadastro')) {

            $lojas = $this->row("lojas", "codloja", $cadastros->get('codlojacadastro'));
            $email = $cadastros->get("email") . ";" . $lojas->get("email");
            // Cria notificação para o cliente
            $this->createMailNotification($msg, $title, $email, $cadastros->get('codlojacadastro'));
        }

    }

    public function listToReport(PacientesVO $dados = null)
    {
        $this->sql = "SELECT c.*, f.fotopq, f.fotogd, COALESCE(p.descricao,'Nao Informado') AS descprofissao, "
        . "(SELECT count(*) FROM " . $this->getSchema('projetos') . " proj WHERE proj.codcliente = c.codcadastro LIMIT 1) AS quantprojetos, "
        . "(SELECT subform.telefone FROM " . $this->getSchema('formascontatos') . " subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone, "
        . "(SELECT subform.celular FROM " . $this->getSchema('formascontatos') . " subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS celular, "
        . "(SELECT subform.email FROM " . $this->getSchema('formascontatos') . " subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS email "
        . "FROM " . $this->getSchema('cadastros') . " c "
        . "LEFT JOIN " . $this->getSchema('profissoes') . " p ON c.codprofissao = p.codprofissao "
        . "LEFT JOIN " . $this->getSchema('fotoscadastros') . " f ON c.codcadastro = f.codcadastro WHERE c.reciclar = false "
            . " AND c.inativar = false ";

        if (!is_null($dados->codcadastro)) {
            $this->sql .= " AND c.codcadastro = " . $dados->codcadastro;
        }

        if (!is_null($dados->tipopessoa)) {
            $this->sql .= " AND c.tipopessoa = " . $dados->tipopessoa;
        }

        if (!is_null($dados->tipocadastro)) {
            $this->sql .= " AND c.tipocadastro = " . $dados->tipocadastro;
        }

        if (!is_null($dados->estadocivil)) {
            $this->sql .= " AND c.estadocivil = " . $dados->estadocivil;
        }

        if (!is_null($dados->codrelacao)) {
            $this->sql .= " AND c.codrelacao = " . $dados->codrelacao;
        }

        if (!is_null($dados->sexo)) {
            $this->sql .= " AND c.sexo = " . $dados->sexo;
        }

        $this->sql .= " ORDER BY c.codcadastro DESC";
        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function listToReportIndicacoes(PacientesVO $dados = null)
    {
        $this->sql = "SELECT MAX(i.descricao) AS descricao, COUNT(i.codindicacao) AS clientes FROM " . $this->getSchema('cadastros') . " c "
        . "INNER JOIN " . $this->getSchema('indicacoes') . " i ON i.codindicacao = c.codindicacao WHERE 1=1 ";

        if (!is_null($dados->codcadastro)) {
            $this->sql .= " AND c.codcadastro = " . $dados->codcadastro;
        }

        if (!is_null($dados->tipopessoa)) {
            $this->sql .= " AND c.tipopessoa = " . $dados->tipopessoa;
        }

        if (!is_null($dados->tipocadastro)) {
            $this->sql .= " AND c.tipocadastro = " . $dados->tipocadastro;
        }

        if (!is_null($dados->estadocivil)) {
            $this->sql .= " AND c.estadocivil = " . $dados->estadocivil;
        }

        if (!is_null($dados->codrelacao)) {
            $this->sql .= " AND c.codrelacao = " . $dados->codrelacao;
        }

        if (!is_null($dados->sexo)) {
            $this->sql .= " AND c.sexo = " . $dados->sexo;
        }

        $this->sql .= " GROUP BY i.codindicacao";
        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function listToReportAniversariantes(PacientesVO $dados = null)
    {
        $this->sql = "SELECT c.codcadastro, c.nome, c.datanascimento, "
        . "(SELECT subform.telefone FROM " . $this->getSchema('formascontatos') . " subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone, "
        . "(SELECT subform.celular FROM " . $this->getSchema('formascontatos') . " subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS celular, "
        . "(SELECT subform.email FROM " . $this->getSchema('formascontatos') . " subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS email "
        . "FROM " . $this->getSchema('cadastros') . " c WHERE 1=1 ";

        if (!is_null($dados->codcadastro)) {
            $this->sql .= " AND c.codcadastro = " . $dados->codcadastro;
        }

        if (!is_null($dados->tipopessoa)) {
            $this->sql .= " AND c.tipopessoa = " . $dados->tipopessoa;
        }

        if (!is_null($dados->tipocadastro)) {
            $this->sql .= " AND c.tipocadastro = " . $dados->tipocadastro;
        }

        if (!is_null($dados->estadocivil)) {
            $this->sql .= " AND c.estadocivil = " . $dados->estadocivil;
        }

        if (!is_null($dados->codrelacao)) {
            $this->sql .= " AND c.codrelacao = " . $dados->codrelacao;
        }

        if (!is_null($dados->sexo)) {
            $this->sql .= " AND c.sexo = " . $dados->sexo;
        }

        $this->sql .= " ORDER BY datanascimento ASC ";
        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function listToReportProfissoes(PacientesVO $dados = null)
    {
        $this->sql = "SELECT MAX(p.descricao) AS descricao, COUNT(p.codprofissao) AS clientes  "
        . "FROM " . $this->getSchema('cadastros') . " c "
        . "INNER JOIN " . $this->getSchema('profissoes') . " p ON p.codprofissao = c.codprofissao WHERE 1=1 ";

        if (!is_null($dados->codcadastro)) {
            $this->sql .= " AND c.codcadastro = " . $dados->codcadastro;
        }

        if (!is_null($dados->tipopessoa)) {
            $this->sql .= " AND c.tipopessoa = " . $dados->tipopessoa;
        }

        if (!is_null($dados->tipocadastro)) {
            $this->sql .= " AND c.tipocadastro = " . $dados->tipocadastro;
        }

        if (!is_null($dados->estadocivil)) {
            $this->sql .= " AND c.estadocivil = " . $dados->estadocivil;
        }

        if (!is_null($dados->codrelacao)) {
            $this->sql .= " AND c.codrelacao = " . $dados->codrelacao;
        }

        if (!is_null($dados->sexo)) {
            $this->sql .= " AND c.sexo = " . $dados->sexo;
        }

        $this->sql .= " ORDER BY clientes DESC ";
        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(PacientesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new PacientesVO();
                $vo->codcadastro = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(PacientesVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('cadastros')}
								  WHERE codcadastro = {$dados->codcadastro} ");

    }

    /**
     * Load all records
     */
    public function getAll(PacientesVO $dados = null)
    {

        $sql = " SELECT
                c.codcadastro as id,
                (SELECT dp.passivo FROM {$this->getSchema('dadospaciente')} dp WHERE dp.codcadastro = c.codcadastro LIMIT 1) AS passivo,
                (SELECT subform.telefone FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone,
                (SELECT subform.celular FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.celular is not null LIMIT 1) AS celular,
                (SELECT subform.email FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.email is not null LIMIT 1) AS email,
                (SELECT subform.emailnfe FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.emailnfe is not null LIMIT 1) AS emailnfe,
                (SELECT codfotocadastro FROM {$this->getSchema('fotoscadastros')} WHERE codcadastro = c.codcadastro AND fotocapa = 1 LIMIT 1 ) as codfotocadastro,
                c.* " . $this->getFilter($dados);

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

    public function toggleInativar(PacientesVO $dados)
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
    public function countData(PacientesVO $dados = null)
    {

        $sql = " SELECT count(c.codcadastro) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(PacientesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('cadastros')} c
                 LEFT JOIN {$this->getSchema("dadospaciente")} da ON da.codcadastro = c.codcadastro
	             WHERE reciclar = false ";

        if (!empty($dados->id)) {
            $sql .= " AND c.codcadastro = {$dados->id} ";
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND c.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND c.codlojacadastro = {$dados->codloja} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND c.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND c.descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->nome)) {
            $sql .= " AND c.nome ilike '%{$dados->nome}%' ";
        }

        if (!empty($dados->seek)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(fantasia,'')||' '||coalesce(nome,'')||' '||coalesce(da.descricaodeficiencia,'')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";

        }

        // Passivo
        if (isset($dados->passivo)) {
            if ($this->getBoolean($dados->passivo)) {
                $sql .= " AND da.passivo = true ";
            } else {
                $sql .= " AND da.passivo = false ";
            }
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND c.inativar = true ";
            } else {
                $sql .= " AND c.inativar = false ";
            }
        }

        return $sql;

    }

}
