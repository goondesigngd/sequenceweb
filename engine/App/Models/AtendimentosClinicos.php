<?php

class AtendimentosClinicos extends ADAO
{

    public function listarDadosAMF(AtendimentosClinicosFilterVO $dados = null)
    {
        $sql = " SELECT ac.codatendimentoclinico as id,
                                ac.*, 
                                f.razao AS profissional, 
                                c.nome AS paciente, 
                                fac.descricao AS finalidade 
                                " . $this->filter($dados);

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY ac.dataabertura DESC";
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


    public function countData(AtendimentosClinicosFilterVO $dados = null)
    {
        $sql = " SELECT count(codatendimentoclinico) ". $this->filter($dados);

        parent::select($sql); 
        return parent::getObjetoDados();
    }

    private function filter(AtendimentosClinicosFilterVO $dados = null)
    {

        $sql = " FROM {$this->getSchema('atendimentosclinicos')} ac 
                LEFT JOIN {$this->getSchema('cadastros')} c ON c.codcadastro = ac.codpaciente 
                LEFT JOIN {$this->getSchema('fornecedores')} f ON f.codfornecedor = ac.codprofissional 
                LEFT JOIN {$this->getSchema("finalidadesatendimentoclinico")} fac ON fac.codfinalidadeatendimentoclinico = ac.codfinalidadeatendimentoclinico 
                WHERE 1=1 ";

        if (!empty($dados->codatendimentoclinico)) {
            $sql .= " AND ac.codatendimentoclinico = {$dados->codatendimentoclinico} ";
        }

        if (!empty($dados->informacoes)) {
            $sql .= " AND ac.informacoes ilike '%{$dados->informacoes}%' ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ac.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codprofissional)) {
            $sql .= " AND ac.codprofissional = {$dados->codprofissional} ";
        }

        if (!empty($dados->codfinalidadeatendimentoclinico)) {
            $sql .= " AND ac.codfinalidadeatendimentoclinico = {$dados->codfinalidadeatendimentoclinico} ";
        }

        if (!empty($dados->codpaciente)) {
            $sql .= " AND ac.codpaciente = {$dados->codpaciente} ";
        }

        if (!empty($dados->dataaberturainicial)) {
            $sql .= " AND ac.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $sql .= " AND ac.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(f.razao,' ')||coalesce(c.nome,' ')||coalesce(ac.informacoes,' ')||coalesce(ac.anotacoes,' ')||coalesce(ac.parecer,' ')||coalesce(fac.descricao,' ')))
                    ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        return $sql;

    }


    public function inserirDadosAMF(AtendimentosClinicosVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codatendimentoclinico) AS proximocodigo FROM {$obQuery->getSchema('atendimentosclinicos')} i WHERE i.codloja is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('atendimentosclinicos')}(codatendimentoclinico, codloja) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codatendimentoclinico),0)) AS proximocodigo FROM {$obQuery->getSchema('atendimentosclinicos')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(AtendimentosClinicosVO $dados)
    {
        $this->setTable($this->getSchema("atendimentosclinicos"));

        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codprofissional", $dados->codprofissional, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfinalidadeatendimentoclinico", $dados->codfinalidadeatendimentoclinico, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpaciente", $dados->codpaciente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("dataabertura", $dados->dataabertura, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("horaabertura", $dados->horaabertura, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("informacoes", $dados->informacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("anotacoes", $dados->anotacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("parecer", $dados->parecer, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codatendimentoclinico", $dados->codatendimentoclinico, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(AtendimentosClinicosVO $dados)
    {
        if (empty($dados->codatendimentoclinico)) {

            $dados->mandatoryProp(array("codfinalidadeatendimentoclinico", "codpaciente"));
            // valida anamnese em duplicidade
            $cod_anamnese = (int) $this->getValParameter("codigoanamnese");

            if ($cod_anamnese > 0 && $cod_anamnese == $dados->codfinalidadeatendimentoclinico) {

                $atVO = new AtendimentosClinicosFilterVO();
                $atVO->codpaciente = $dados->codpaciente;
                $atVO->codfinalidadeatendimentoclinico = $dados->codfinalidadeatendimentoclinico;

                $this->listarDadosAMF($atVO);

                if (getCounter($this->result) > 0) {
                    throw new SequenceException("Já existe uma anamnese para este paciente.");
                }
            }

            $dados->codatendimentoclinico = $this->inserirDadosAMF()->proximocodigo;

            $this->iniciarTratamento($dados);
        }

        $dados->mandatoryProp(array("codloja", "codprofissional", "codfinalidadeatendimentoclinico", "codpaciente", "dataabertura", "codatendimentoclinico"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function iniciarTratamento(AtendimentosClinicosVO $dados)
    {

        $dados->mandatoryProp(array("codfinalidadeatendimentoclinico", "codpaciente", "codprofissional", "codatendimentoclinico"));

        // a cada altaração de atendimento será verificado a existencia de tratamento.
        // não havendo, será criado.
        $tratamentosPacientesVO = new TratamentosPacientesVO();
        $tratamentosPacientesVO->codfinalidadeatendimentoclinico = $dados->codfinalidadeatendimentoclinico;
        $tratamentosPacientesVO->codpaciente = $dados->codpaciente;
        $tratamentosPacientesVO->status = TratamentosPacientes::STATUS_TRATAMENTO_EM_TRATAMENTO;

        $tratamentosPacientes = new TratamentosPacientes();
        $tratamentosPacientes->getAll($tratamentosPacientesVO);

        if (count($tratamentosPacientes->result) == 0) {

            $tratamentosPacientesVO->codatendimentoclinicoinicio = $dados->codatendimentoclinico;
            $tratamentosPacientesVO->codprofissionalinicio = $dados->codprofissional;
            $tratamentosPacientesVO->datainicio = $this->getCurrentDate();
            $tratamentosPacientesVO->horainicio = $this->getCurrentTime();

            $tratamentosPacientes = new TratamentosPacientes();
            $tratamentosPacientes->insertNewBlock($tratamentosPacientesVO);

        }

    }

    public function excluir(AtendimentosClinicosVO $dados)
    {
        $dados->mandatoryProp(array("codatendimentoclinico"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("atendimentosclinicos")} WHERE codatendimentoclinico = {$dados->codatendimentoclinico} ");
    }

    public function getListToDashboard(AtendimentosClinicosVO $dados = null)
    {
        $dataabertura = $this->getDate("Y-m-01");

        $sql = " SELECT * FROM {$this->getSchema('atendimentosclinicos')} WHERE dataabertura >= '{$dataabertura}' ORDER BY dataabertura DESC ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listToReport(AtendimentosClinicosFilterVO $dados)
    {

        $sql = " SELECT
                ac.codatendimentoclinico AS id,
                c.nome AS paciente,
                f.razao AS profissional,
				fac.descricao AS finalidadeatendimentoclinico,
				ac.*,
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
				(SELECT codigopaisbacen FROM {$this->getSchema('paises')}  WHERE codpais = l.codpais) AS bacen_loja
				FROM {$this->getSchema("atendimentosclinicos")} ac
				LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = ac.codpaciente
				LEFT JOIN {$this->getSchema("fornecedores")} f ON f.codfornecedor = ac.codprofissional
				LEFT JOIN {$this->getSchema("finalidadesatendimentoclinico")} fac ON fac.codfinalidadeatendimentoclinico = ac.codfinalidadeatendimentoclinico
                LEFT JOIN {$this->getSchema("lojas")} l ON l.codloja = ac.codloja
				WHERE 1=1";

        if (!empty($dados->codatendimentoclinico)) {
            $sql .= " AND ac.codatendimentoclinico = {$dados->codatendimentoclinico} ";
        }

        if (!empty($dados->codpaciente)) {
            $sql .= " AND ac.codpaciente = {$dados->codpaciente} ";
        }

        if (!empty($dados->codfinalidadeatendimentoclinico)) {
            $sql .= " AND ac.codfinalidadeatendimentoclinico = {$dados->codfinalidadeatendimentoclinico} ";
        }

        if (!empty($dados->codprofissional)) {
            $sql .= " AND ac.codprofissional = {$dados->codprofissional} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ac.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->dataaberturainicial)) {
            $sql .= " AND ac.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $sql .= " AND ac.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        $sql .= " ORDER BY ac.dataabertura ASC, ac.codatendimentoclinico ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Disponibilza para controleller o outros locais do sistema
     */
    public function printAtendimento(AtendimentosClinicosFilterVO $vo)
    {

        $model = new AtendimentosClinicos();
        $model->listToReport($vo);

        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result[0],
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $gerador = new GeradorDePdf("Atendimento Clínico");

        if ($this->getEnv("user_view_atendimentoclinico")) {
            $gerador->escreverPagina(view("view-atendimentoclinico", $arr_dados, $this->getUserPath("resources")), null, null, $conf);
        } else {
            $gerador->escreverPagina(view("reports.view-atendimentoclinico", $arr_dados), null, null, $conf);
        }

        return $gerador;

    }

}
