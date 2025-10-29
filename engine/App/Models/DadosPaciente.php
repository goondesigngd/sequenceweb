<?php

class DadosPaciente extends ADAO
{

    public function listarDadosAMF(DadosPacienteVO $dados = null)
    {
        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = " SELECT * FROM {$this->getSchema("dadospaciente")}
                       WHERE 1=1
                       AND codcadastro = {$dados->codcadastro} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(DadosPacienteVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $this->setTable($this->getSchema("dadospaciente"));
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);
        $this->setReturningFields(array("coddadopaciente"));

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(DadosPacienteVO $dados)
    {

        $this->setTable($this->getSchema("dadospaciente"));

        $this->setFieldAndValue("nomeresponsavel", $dados->nomeresponsavel, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nascimentomae", $dados->nascimentomae, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("nascimentopai", $dados->nascimentopai, QueryManager::$tipo_data, $this->emptyRec);

        $this->setFieldAndValue("profissaomae", $dados->profissaomae, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("profissaopai", $dados->profissaopai, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("escolaridademae", $dados->escolaridademae, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("escolaridadepai", $dados->escolaridadepai, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValue("nomepai", $dados->nomepai, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nomemae", $dados->nomemae, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricaodeficiencia", $dados->descricaodeficiencia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("passivo", $dados->passivo, QueryManager::$tipo_bool, $this->emptyRec);

        //$this->setFieldAndValue("coddeficienciapaciente", $dados->coddeficienciapaciente, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddadopaciente", $dados->coddadopaciente, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(DadosPacienteVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('dadospaciente')} WHERE coddadopaciente = {$dados->coddadopaciente} ");
    }

    public function insertNew(DadosPacienteVO $dados)
    {

        $dados->mandatoryProp(array('codcadastro'));

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->coddadopaciente)) {
            $dados->coddadopaciente = $this->inserirDadosAMF($dados)->coddadopaciente;
            $this->lastOperation = QueryManager::$insert_op;
        }

        $dados->mandatoryProp(array('coddadopaciente', 'codcadastro'));
        $this->alterarDadosAMF($dados);

        return $dados->coddadopaciente;
    }

    public function excluir(DadosPacienteVO $dados)
    {
        $dados->mandatoryProp(array("coddadopaciente"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("dadospaciente")}
									WHERE coddadopaciente = {$dados->coddadopaciente} ");
        //return $obQuery->getObjetoDados();
    }

    // Seleciona os dados para a ficha do atleta
    public function listarDadosFichaPaciente(DadosPacienteVO $dados = null)
    {
        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = "SELECT da.*,
                        c.nome,
                        c.datacadastro,
                        c.observacoes,
                        c.datanascimento,
                        c.codlojacadastro AS codloja,
                        (SELECT telefone FROM {$this->getSchema('formascontatos')} WHERE codcadastro = c.codcadastro AND  telefone IS NOT NULL LIMIT 1) AS telefone,
                        (SELECT celular FROM {$this->getSchema('formascontatos')} WHERE codcadastro = c.codcadastro AND  celular IS NOT NULL LIMIT 1) AS celular,
                        (SELECT email FROM {$this->getSchema('formascontatos')} WHERE codcadastro = c.codcadastro AND  email IS NOT NULL LIMIT 1) AS email,
                        (SELECT emailnfe FROM {$this->getSchema('formascontatos')} WHERE codcadastro = c.codcadastro AND  emailnfe IS NOT NULL LIMIT 1) AS emailnfe,
                        {$this->getSchema('retornaCpfCnpj(c.tipopessoa,c.codcadastro)')} as cpf,
                        {$this->getSchema('retornaRgIe(c.tipopessoa,c.codcadastro)')}  as rg
                        FROM {$this->getSchema("dadospaciente")} da
                        LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = da.codcadastro

                        WHERE da.codcadastro = {$dados->codcadastro} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToReport(DadosPacienteVO $dados)
    {

        $this->sql = " SELECT
                c.nome AS nome,
                c.datanascimento AS datanascimento,
                ca.descricao AS categoria,
                ta.descricao AS turma,
                pa.descricao AS posicao,
				da.*
				FROM {$this->getSchema("dadospaciente")} da
                LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = da.codcadastro
				WHERE c.inativar=false ";

        // if (!empty($dados->coddeficienciapaciente)) {
        //     $this->sql .= " AND da.coddeficienciapaciente = {$dados->coddeficienciapaciente} ";
        // }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND c.codlojacadastro = {$dados->codloja} ";
        }

        $this->sql .= " ORDER BY nome ASC, categoria ASC, turma ASC, posicao ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
