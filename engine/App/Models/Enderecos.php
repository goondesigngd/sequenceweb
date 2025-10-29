<?php

class Enderecos extends ADAO
{

    public function listarDadosAMF(EnderecosVO $dados)
    {
        $this->sql = "SELECT
                        (SELECT descricao FROM {$this->getSchema('paises')}  WHERE codpais = e.codpais) AS descpais,
                        (SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS descbairro,
                        (SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS desccidade,
                        (SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS descestado,
                        (SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = e.codcidade) AS ibge,
                        (
                            coalesce(e.endereco,'')||' '||
                            coalesce(e.numero,'')||' '||
                            coalesce((SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro),'') ||' '||
                            coalesce((SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade),'') ||' '||
                            coalesce((SELECT descricao FROM {$this->getSchema('paises')}  WHERE codpais = e.codpais),'') ||' '||
                            (
                                CASE
                                    WHEN e.tipoendereco = 1 THEN ' - Entrega'
                                ELSE
                                    ' - Cobrança'
                                END
                            )

                        ) as enderecocompleto,
                        e.*
                        FROM
                        {$this->getSchema('enderecos')} e
                        WHERE 1 = 1 ";

        if (!empty($dados->codendereco)) {
            $this->sql .= " AND e.codendereco = {$dados->codendereco} ";
        } else {
            $dados->mandatoryProp(array("codcadastro"));
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND e.codcadastro = {$dados->codcadastro}  ";
        }

        $this->sql .= " ORDER BY e.principal DESC, e.codendereco ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosApi(EnderecosVO $dados)
    {
        $this->sql = "SELECT
                        (SELECT descricao FROM {$this->getSchema('paises')}  WHERE codpais = e.codpais) AS descpais,
                        (SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS descbairro,
                        (SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS desccidade,
                        (SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS descestado,
                        (
                            (SELECT cast(codigouf as character varying ) FROM {$this->getSchema('estados')} WHERE codestado = e.codestado)||
                            (SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = e.codcidade)
                        ) AS ibge,
                        e.codendereco,
                        e.tipoimovel,
                        e.descricaoimovel,
                        e.endereco,
                        e.numero,
                        e.complemento,
                        e.cep,
                        e.tipoendereco,
                        e.principal
                        FROM
                        {$this->getSchema('enderecos')} e
                        WHERE 1 = 1 ";

        if (!empty($dados->codendereco)) {
            $this->sql .= " AND e.codendereco = {$dados->codendereco} ";
        } else {
            $dados->mandatoryProp(array("codcadastro"));
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND e.codcadastro = {$dados->codcadastro}  ";
        }

        $this->sql .= " ORDER BY e.principal DESC, e.codendereco ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function getAll(EnderecosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = " SELECT
						(SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS bairro,
						(SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade,
                        (SELECT descricao FROM {$this->getSchema('paises')}  WHERE codpais = e.codpais) AS pais,
						(SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS uf,
						(SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = e.codcidade) AS ibge,
						e.*
						FROM {$this->getSchema('enderecos')} e
						WHERE e.codcadastro = {$dados->codcadastro} ";

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND e.codcadastro = {$dados->codcadastro} ";
            $this->lock = false;
        }

        if (!empty($dados->codendereco)) {
            $this->sql .= " AND e.codendereco = {$dados->codendereco} ";
            $this->lock = false;
        }

        if (!empty($dados->cep)) {
            $this->sql .= " AND e.cep = '{$dados->cep}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND e.codendereco = 0 ";
        }

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY e.principal DESC, e.codendereco ASC  ";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function listToServices(EnderecosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = " SELECT
						(SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS descbairro,
						(SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS desccidade,
						(SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS uf,
						(SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = e.codcidade) AS ibge,
						e.*
						FROM {$this->getSchema('enderecos')} e
						WHERE e.codcadastro = {$dados->codcadastro} ";

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND e.codcadastro = {$dados->codcadastro} ";
            $this->lock = false;
        }

        if (!empty($dados->codendereco)) {
            $this->sql .= " AND e.codendereco = {$dados->codendereco} ";
            $this->lock = false;
        }

        if (!empty($dados->cep)) {
            $this->sql .= " AND e.cep = '{$dados->cep}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND e.codendereco = 0 ";
        }

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY e.principal DESC, e.codendereco ASC  ";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function getEnderecoEntrega(EnderecosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $sql = "SELECT
                        (SELECT descricao FROM {$this->getSchema('paises')}  WHERE codpais = e.codpais) AS pais,
                        (SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS bairro,
                        (SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade,
                        (SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS uf,
                        (SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = e.codcidade) AS ibge,
                        e.*
                        FROM
                        {$this->getSchema('enderecos')} e
                        WHERE tipoendereco = 1 ";

        $sql .= " AND e.codcadastro = {$dados->codcadastro}  ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getEnderecoPrincipal(EnderecosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $sql = " SELECT
                (SELECT descricao FROM {$this->getSchema('paises')}  WHERE codpais = e.codpais) AS pais,
                (SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS bairro,
                (SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade,
                (SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS uf,
                (SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = e.codcidade) AS ibge,
                e.*
                FROM
                {$this->getSchema('enderecos')} e
                WHERE tipoendereco = 1
                AND principal = 't'
                AND e.codcadastro = {$dados->codcadastro} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // criado para ser usado na gravacao dos dados do PDV.
    public function getOnlyCodByCostumer(EnderecosVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->selectDados("
								SELECT
								(SELECT descricao FROM {$obQuery->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS descbairro,
								(SELECT descricao FROM {$obQuery->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS desccidade,
								(SELECT ibge FROM {$obQuery->getSchema('cidades')} WHERE codcidade = e.codcidade) AS ibge,
								e.*
								FROM
								{$obQuery->getSchema('enderecos')} e
								WHERE e.codcadastro = {$dados->codcadastro}
								");

        return $obQuery->getObjetoDados();
    }

    public function inserirDadosAMF(EnderecosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codendereco) AS codendereco
												   FROM {$obQuery->getSchema("enderecos")} e
												   WHERE e.codendereco is null
												   AND e.reciclar = true  ");

        $obQuery->setTable($obQuery->getSchema("enderecos"));
        //$obQuery -> setFieldAndValue("codendereco", null, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);
        $obQuery->setReturningFields(array("codendereco"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());

    }

    public function alterarDadosAMF(EnderecosVO $dados)
    {

        $obQuery = new QueryManager();

        if (!empty($dados->cep) && strlen($this->cleanTexts($dados->cep)) != 8) {
            throw new SequenceException("CEP informado não é válido, verifique.");
        }

        $this->setTable($this->getSchema("enderecos"));
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number, $this->emptyRec);

        if (!isset($dados->principal)) {
            $dados->principal = false;
        }

        $this->setFieldAndValue("principal", $dados->principal, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("tipoimovel", $dados->tipoimovel, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codedificio", $dados->codedificio, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricaoimovel", $dados->descricaoimovel, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("endereco", $dados->endereco, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("numero", $dados->numero, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("complemento", $dados->complemento, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cep", $dados->cep, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codpais", $dados->codpais, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codestado", $dados->codestado, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcidade", $dados->codcidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codbairro", $dados->codbairro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codregiao", $dados->codregiao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("horarioentregainicio", $dados->horarioentregainicio, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("horarioentregatermino", $dados->horarioentregatermino, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("horariomontageminicio", $dados->horariomontageminicio, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("horariomontagemtermino", $dados->horariomontagemtermino, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("elevadoraltura", $dados->elevadoraltura, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("elevadorlargura", $dados->elevadorlargura, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("elevadorprofundidade", $dados->elevadorprofundidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("escadaaltura", $dados->escadaaltura, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("escadalargura", $dados->escadalargura, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("latitude", $dados->latitude, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("longitude", $dados->longitude, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("adicional1", $dados->adicional1, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("adicional2", $dados->adicional2, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tipoendereco", $dados->tipoendereco, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codendereco", $dados->codendereco, QueryManager::$tipo_number);

        //throw new Exception($this -> getPreparedUpdateStatement());

        // echo $this -> getPreparedUpdateStatement();
        // exit();
        $this->update($this->getPreparedUpdateStatement());

        // valida endereço principal
        if ($this->getBoolean($dados->principal) === true) {
            $this->setPrincipal($dados);
        }

        //return $this->getObjetoDados();
    }

    public function deletarDadosAMF(EnderecosVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('enderecos')}
									WHERE codendereco = {$dados->codendereco}
									AND codcadastro	= {$dados->codcadastro} ");
        return $obQuery->getObjetoDados();

    }

    /**
     * Insert new customer just if it does not exists, else update it
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewEndereco(EnderecosVO $dados)
    {

        //$dados -> codcadastro = 1;

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codendereco)) {
            $dados->codendereco = $this->inserirDadosAMF($dados)->codendereco;
            $this->lastOperation = QueryManager::$insert_op;
        }

        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array('codendereco', 'endereco', 'tipoimovel'));

        if (empty($dados->descricaoimovel)) {
            $dados->descricaoimovel = $dados->endereco;

        }

        //echo $dados -> codproduto;
        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        return $dados;
        // RESGATA O REGISTRO DO CADASTRO

        // $enderecosVO = new EnderecosVO();
        // $enderecosVO->codcadastro = $dados->codcadastro;
        // $enderecosVO->codendereco = $dados->codendereco;

        // return $this->listToServices($enderecosVO);

    }

    /**
     * Marca todos os demais endereços como falso, mantendo o atual
     */
    public function setPrincipal(EnderecosVO $dados)
    {
        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array('codendereco', 'codcadastro'));

        // $this->executeSql(" UPDATE {$this->getSchema('enderecos')} SET principal = false
        //                     WHERE codcadastro = {$dados->codcadastro}
        //                     AND codendereco != {$dados->codendereco} ");

        $obQuery = new QueryManager();
        $dados->principal = false;
        $obQuery->setTable($obQuery->getSchema("enderecos"));
        $obQuery->setFieldAndValue("principal", $dados->principal, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValueWhereCondition("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);
        $obQuery->setFieldAndValueWhereCondition("codendereco", $dados->codendereco, QueryManager::$tipo_number, "!=");
        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(EnderecosVO $dados)
    {
        if (empty($dados->codendereco)) {
            $dados->codendereco = $this->inserirDadosAMF($dados)->codendereco;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codendereco", "codcadastro"));

        // va
        if (!empty($dados->adicional1)) {

            $cidade_livre = $this->getValParameter("cidadelivreendereco", "S");

            if ($cidade_livre) {

                if (empty($dados->codestado)) {
                    throw new SequenceException("CEP informado não é válido, verifique.");
                }

                $estado = $this->row("estados", "codestado", $dados->codestado);

                $cidadesVO = new CidadesVO();
                $cidadesVO->descricao = $dados->adicional1;
                $cidadesVO->siglaestado = $estado->get("sigla");

                $cidadesModel = new Cidades();
                $cidadesModel->consultaPorNome($cidadesVO);

                if (empty($cidadesModel->result)) {

                    $cidadesVO = new CidadesVO();
                    $cidadesVO->descricao = $dados->adicional1;
                    $cidadesVO->siglaestado = $estado->get("sigla");

                    $cidadesModel = new Cidades();
                    $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);

                    $dados->codcidade = $cidadesVO->codcidade;

                } else {
                    $dados->codcidade = $cidadesModel->get('codcidade');
                }

            }
        }

        $this->alterarDadosAMF($dados);

        return $dados->codendereco;

    }
    public function excluir(EnderecosVO $dados)
    {
        $dados->mandatoryProp(array("codendereco"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("enderecos")}
									WHERE codendereco = {$dados->codendereco} ");
        //return $obQuery->getObjetoDados();
    }

    public function checkEnderecoPorConjuntoDados(EnderecosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = "SELECT
                        (SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS descbairro,
                        (SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS desccidade,
                        (SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS descestado,
                        (SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = e.codcidade) AS ibge,
                        e.*
                        FROM
                        {$this->getSchema('enderecos')} e
                        WHERE e.codcadastro = {$dados->codcadastro}  ";

        if (!empty($dados->endereco)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(e.endereco))
            = {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->endereco}')) ";
        }

        if (!empty($dados->numero)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(e.numero))
            = {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->numero}')) ";
        }

        if (!empty($dados->complemento)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(e.complemento))
            = {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->complemento}')) ";
        }

        if (!empty($dados->cep)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(e.cep))
            = {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->cep}')) ";
        }

        $this->sql .= " ORDER BY e.principal DESC, e.codendereco ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function insertNewApi(EnderecosVO $dados)
    {
        if (empty($dados->codendereco)) {
            $dados->codendereco = $this->inserirDadosAMF($dados)->codendereco;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codendereco", "codcadastro"));

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados;
    }

    public function listarDadosToApi(EnderecosVO $dados)
    {
        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = " SELECT
						(SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS bairro,
						(SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade,
                        (SELECT descricao FROM {$this->getSchema('paises')}  WHERE codpais = e.codpais) AS pais,
						(SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS uf,
						(SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = e.codcidade) AS ibge,
						e.*
						FROM {$this->getSchema('enderecos')} e
						WHERE e.codcadastro = {$dados->codcadastro} ";

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND e.codcadastro = {$dados->codcadastro} ";
            $this->lock = false;
        }

        if (!empty($dados->codendereco)) {
            $this->sql .= " AND e.codendereco = {$dados->codendereco} ";
            $this->lock = false;
        }

        if (!empty($dados->cep)) {
            $this->sql .= " AND e.cep = '{$dados->cep}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND e.codendereco = 0 ";
        }

        $this->sql .= " ORDER BY e.principal DESC, e.codendereco ASC ";

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function countDataToApi(EnderecosVO $dados)
    {
        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = " SELECT count(e.codendereco) FROM {$this->getSchema('enderecos')} e WHERE e.codcadastro = {$dados->codcadastro} ";

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND e.codcadastro = {$dados->codcadastro} ";
            $this->lock = false;
        }

        if (!empty($dados->codendereco)) {
            $this->sql .= " AND e.codendereco = {$dados->codendereco} ";
            $this->lock = false;
        }

        if (!empty($dados->cep)) {
            $this->sql .= " AND e.cep = '{$dados->cep}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND e.codendereco = 0 ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function listToReport(EnderecosVO $dados)
    {

        //$dados->mandatoryProp(array("codcadastro"));

        $sql = " SELECT
                (SELECT descricao FROM {$this->getSchema('paises')}  WHERE codpais = e.codpais) AS pais,
                (SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS bairro,
                (SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade,
                (SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS uf,
                (SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = e.codcidade) AS ibge,
                e.*,
                c.nome
                FROM {$this->getSchema('enderecos')} e
                LEFT JOIN {$this->getSchema('cadastros')} c ON c.codcadastro = e.codcadastro
                WHERE c.reciclar=false ";

        if (!empty($dados->codcadastro)) {
            $sql .= " AND e.codcadastro = {$dados->codcadastro}  ";

        }

        if (!empty($dados->codcidade)) {
            $sql .= " AND e.codcidade = {$dados->codcidade}  ";
        }

        //$sql .= " ORDER BY c.codcadastro ASC, e.codendereco ASC ";
        $sql .= " ORDER BY c.nome ASC, e.codendereco ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToReportCadastrosEnderecos(EnderecosVO $dados)
    {
        $sql = " SELECT
                c.*,
                dp.nomepai,
                dp.nomemae,
                (SELECT subform.telefone FROM  {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone,
                (SELECT subform.celular FROM  {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS celular,
                (SELECT subform.email FROM  {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS email,
                (SELECT p.descricao FROM {$this->getSchema('profissoes')} p WHERE c.codprofissao = p.codprofissao) AS profissao,

                (SELECT descricao FROM {$this->getSchema('paises')}  WHERE codpais = e.codpais) AS pais,
                (SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS bairro,
                (SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade,
                (SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS uf,
                (SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = e.codcidade) AS ibge,
                e.cep,
                e.endereco,
                ({$this->getSchema('str_finalidades_atendimentos_clinicos')}(e.codcadastro,1)) as finalidadeatendimentoclinico
                FROM  {$this->getSchema('cadastros')}  c
                LEFT JOIN {$this->getSchema('dadospaciente')} dp ON c.codcadastro = dp.codcadastro
                LEFT JOIN {$this->getSchema('enderecos')} e ON c.codcadastro = e.codcadastro
                WHERE c.reciclar = false
                AND c.inativar = false ";

        if (!empty($dados->codcadastro)) {
            $sql .= " AND e.codcadastro = {$dados->codcadastro}  ";
        }

        if (!empty($dados->codcidade)) {
            $sql .= " AND e.codcidade = {$dados->codcidade}  ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND c.codlojacadastro = {$dados->codloja}  ";
        }

        $sql .= " ORDER BY c.nome ASC ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

}
