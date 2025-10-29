<?php

class MovimentosEpi extends ADAO
{

    public function listarDadosAMF(MovimentosEpiVO $dados = null)
    {
        $this->sql = " SELECT m.codmovimentoepi as id,
                        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = m.codcliente ) AS cliente,
                        (SELECT f.nome FROM {$this->getSchema("funcionarios")} f WHERE f.codfuncionario = m.codfuncionario ) AS funcionario,
                        m.*
                        FROM {$this->getSchema('movimentosepi')} m WHERE 1=1 ";

        if (!empty($dados->codmovimentoepi)) {
            $this->sql .= " AND m.codmovimentoepi = {$dados->codmovimentoepi} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND m.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfuncionario)) {
            $this->sql .= " AND m.codfuncionario = {$dados->codfuncionario} ";
        }

        if (!empty($dados->tipomovimento)) {
            $this->sql .= " AND m.tipomovimento = {$dados->tipomovimento} ";
        }

        if (!empty($dados->datamovimentoinicial)) {
            $this->sql .= " AND m.datamovimento >= '{$dados->datamovimentoinicial}' ";
        }

        if (!empty($dados->datamovimentofinal)) {
            $this->sql .= " AND m.datamovimento <= '{$dados->datamovimentofinal}' ";
        }

        if (!empty($dados->datareciboinicial)) {
            $this->sql .= " AND m.datarecibo >= '{$dados->datareciboinicial}' ";
        }

        if (!empty($dados->datarecibofinal)) {
            $this->sql .= " AND m.datarecibo <= '{$dados->datarecibofinal}' ";
        }

        if (!empty($dados->datacomprovanteinicial)) {
            $this->sql .= " AND m.datacomprovante >= '{$dados->datacomprovanteinicial}' ";
        }

        if (!empty($dados->datacomprovantefinal)) {
            $this->sql .= " AND m.datacomprovante <= '{$dados->datacomprovantefinal}' ";
        }

        if (!empty($dados->dataentregainicial)) {
            $this->sql .= " AND m.dataentrega >= '{$dados->dataentregainicial}' ";
        }

        if (!empty($dados->dataentregafinal)) {
            $this->sql .= " AND m.dataentrega <= '{$dados->dataentregafinal}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY m.datamovimento, cliente, funcionario ASC";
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

    public function listToApi(MovimentosEpiVO $dados = null)
    {

        $sql = " SELECT m.codmovimentoepi as id,
                        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = m.codcliente ) AS cliente,
                        (SELECT f.nome FROM {$this->getSchema("funcionarios")} f WHERE f.codfuncionario = m.codfuncionario ) AS funcionario,
                        m.* ";

        $sql .= $this->getFiltersToCountRegisters($dados);

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY m.datamovimento, cliente, funcionario ASC ";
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

    public function getCountRegistersToApi(MovimentosEpiVO $dados = null)
    {

        $sql = " SELECT COUNT(codmovimentoepi) AS countreg ";

        $sql .= $this->getFiltersToCountRegisters($dados);

        parent::select($sql);

        $arr = parent::getObjetoDados();

        $this->countResults = (isset($arr[0]) ? $arr[0]->countreg : null);

        return $arr;

    }

    private function getFiltersToCountRegisters(MovimentosEpiVO $dados = null)
    {

        $sql .= " FROM {$this->getSchema('movimentosepi')} m WHERE 1=1 ";

        if (!empty($dados->codmovimentoepi)) {
            $sql .= " AND m.codmovimentoepi = {$dados->codmovimentoepi} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND m.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfuncionario)) {
            $sql .= " AND m.codfuncionario = {$dados->codfuncionario} ";
        }

        if (!empty($dados->tipomovimento)) {
            $sql .= " AND m.tipomovimento = {$dados->tipomovimento} ";
        }

        if (!empty($dados->datamovimentoinicial)) {
            $sql .= " AND m.datamovimento >= '{$dados->datamovimentoinicial}' ";
        }

        if (!empty($dados->datamovimentofinal)) {
            $sql .= " AND m.datamovimento <= '{$dados->datamovimentofinal}' ";
        }

        if (!empty($dados->datareciboinicial)) {
            $sql .= " AND m.datarecibo >= '{$dados->datareciboinicial}' ";
        }

        if (!empty($dados->datarecibofinal)) {
            $sql .= " AND m.datarecibo <= '{$dados->datarecibofinal}' ";
        }

        if (!empty($dados->datacomprovanteinicial)) {
            $sql .= " AND m.datacomprovante >= '{$dados->datacomprovanteinicial}' ";
        }

        if (!empty($dados->datacomprovantefinal)) {
            $sql .= " AND m.datacomprovante <= '{$dados->datacomprovantefinal}' ";
        }

        if (!empty($dados->dataentregainicial)) {
            $sql .= " AND m.dataentrega >= '{$dados->dataentregainicial}' ";
        }

        if (!empty($dados->dataentregafinal)) {
            $sql .= " AND m.dataentrega <= '{$dados->dataentregafinal}' ";
        }

        return $sql;

    }

    public function inserirDadosAMF(MovimentosEpiVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codmovimentoepi) AS proximocodigo FROM {$obQuery->getSchema('movimentosepi')} i WHERE i.datamovimento is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('movimentosepi')}(codmovimentoepi, datamovimento) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codmovimentoepi),0)) AS proximocodigo FROM {$obQuery->getSchema('movimentosepi')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(MovimentosEpiVO $dados)
    {
        $this->setTable($this->getSchema("movimentosepi"));

        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfuncionario", $dados->codfuncionario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipomovimento", $dados->tipomovimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datamovimento", $dados->datamovimento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horamovimento", $dados->horamovimento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("datarecibo", $dados->datarecibo, QueryManager::$tipo_data, false);
        $this->setFieldAndValue("horarecibo", $dados->horarecibo, QueryManager::$tipo_data, false);
        $this->setFieldAndValue("datacomprovante", $dados->datacomprovante, QueryManager::$tipo_data, false);
        $this->setFieldAndValue("horacomprovante", $dados->horacomprovante, QueryManager::$tipo_data, false);
        $this->setFieldAndValue("dataentrega", $dados->dataentrega, QueryManager::$tipo_data, false);
        $this->setFieldAndValue("horaentrega", $dados->horaentrega, QueryManager::$tipo_data, false);

        $this->setFieldAndValueWhereCondition("codmovimentoepi", $dados->codmovimentoepi, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function getListToDashboard(MovimentosEpiVO $dados = null)
    {
        $dataatual = date("Y-m-d");
        $dataanterior = date("Y-m-d", strtotime("-30 days"));
        $sql = " SELECT * FROM {$this->getSchema('movimentosepi')} WHERE datamovimento >= '{$dataanterior}' AND datamovimento <= '{$dataatual}' ";

        if ($dados->codcliente) {
            $sql .= " AND codcliente = {$dados->codcliente} ";
        }

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function getListMotivosToDashboard(MovimentosEpiVO $dados = null)
    {
        $auxSQL = " SELECT count(pme.codprodutomovimentoepi)
                        FROM {$this->getSchema("produtosmovimentoepi")} pme
                        LEFT JOIN {$this->getSchema("movimentosepi")} me ON me.codmovimentoepi = pme.codmovimentoepi
                        WHERE m.codmotivomovimentoepi = pme.codmotivomovimentoepi ";

        if ($dados->codcliente) {
            $auxSQL .= " AND me.codcliente = {$dados->codcliente} ";
        }

        $sql = " SELECT
                    ({$auxSQL}) AS qtditens,
                    m.descricao AS descricao
                    FROM {$this->getSchema('motivosmovimentoepi')} m
                    ORDER BY qtditens DESC, descricao ASC LIMIT 5 ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function getListToDashboardGraph(MovimentosEpiVO $dados = null)
    {
        $data = date("Y-m-01", strtotime("-6 months"));

        $sql = " SELECT extract(month from datamovimento) AS mes,
                        count(*) AS qtditens
                        FROM {$this->getSchema('movimentosepi')}
                        WHERE datamovimento >= '{$data}' ";

        if ($dados->codcliente) {
            $sql .= " AND codcliente = {$dados->codcliente} ";
        }

        $sql .= " GROUP BY mes ORDER BY mes ";
        parent::select($sql);
        return parent::getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(MovimentosEpiVO $dados)
    {

        if (empty($dados->codmovimentoepi)) {
            $dados->codmovimentoepi = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codcliente", "codloja", "datamovimento", "tipomovimento"));

        $this->alterarDadosAMF($dados);

        return $dados->codmovimentoepi;

    }

    public function excluir(MovimentosEpiVO $dados)
    {
        $dados->mandatoryProp(array("codmovimentoepi"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("movimentosepi")} WHERE codmovimentoepi = {$dados->codmovimentoepi} AND dataentrega IS NULL ");
    }

    public function toggleInativar(MovimentosEpiVO $dados) {
        $dados->mandatoryProp(["codmovimentoepi", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("movimentosepi"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codmovimentoepi", $dados->codmovimentoepi, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(MovimentosEpiVO $dados = null)
    {
        $this->sql = "SELECT count(codmovimentoepi) FROM {$this->getSchema("movimentosepi")} WHERE 1=1 ";

        if (!empty($dados->codmovimentoepi)) {
            $this->sql .= " AND codmovimentoepi = {$dados->codmovimentoepi} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfuncionario)) {
            $this->sql .= " AND codfuncionario = {$dados->codfuncionario} ";
        }

        if (!empty($dados->tipomovimento)) {
            $this->sql .= " AND tipomovimento = {$dados->tipomovimento} ";
        }

        if (!empty($dados->datamovimentoinicial)) {
            $this->sql .= " AND datamovimento >= '{$dados->datamovimentoinicial}' ";
        }

        if (!empty($dados->datamovimentofinal)) {
            $this->sql .= " AND datamovimento <= '{$dados->datamovimentofinal}' ";
        }

        if (!empty($dados->datareciboinicial)) {
            $this->sql .= " AND datarecibo >= '{$dados->datareciboinicial}' ";
        }

        if (!empty($dados->datarecibofinal)) {
            $this->sql .= " AND datarecibo <= '{$dados->datarecibofinal}' ";
        }

        if (!empty($dados->datacomprovanteinicial)) {
            $this->sql .= " AND datacomprovante >= '{$dados->datacomprovanteinicial}' ";
        }

        if (!empty($dados->datacomprovantefinal)) {
            $this->sql .= " AND datacomprovante <= '{$dados->datacomprovantefinal}' ";
        }

        if (!empty($dados->dataentregainicial)) {
            $this->sql .= " AND dataentrega >= '{$dados->dataentregainicial}' ";
        }

        if (!empty($dados->dataentregafinal)) {
            $this->sql .= " AND dataentrega <= '{$dados->dataentregafinal}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // Relatório EPIs Entregues
    public function listToReport(MovimentosEpiVO $dados)
    {

        $this->sql = " SELECT
                me.codmovimentoepi AS id,
                c.nome AS cliente,
				f.nome AS funcionario,
				me.*
				FROM {$this->getSchema("movimentosepi")} me
				LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = me.codcliente
				LEFT JOIN {$this->getSchema("funcionarios")} f ON f.codfuncionario = me.codfuncionario
				WHERE me.dataentrega IS NOT NULL ";

        if (!empty($dados->codloja)) {
            $this->sql .= " AND me.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codfuncionario)) {
            $this->sql .= " AND me.codfuncionario = {$dados->codfuncionario} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND me.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->datamovimentoinicial)) {
            $this->sql .= " AND me.datamovimento >= '{$dados->datamovimentoinicial}' ";
        }

        if (!empty($dados->datamovimentofinal)) {
            $this->sql .= " AND me.datamovimento <= '{$dados->datamovimentofinal}' ";
        }

        $this->sql .= " ORDER BY datamovimento DESC, cliente ASC, funcionario ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listFilesToReport(MovimentosEpiVO $dados)
    {

        $this->sql = " SELECT f.*,
                        c.nome AS cliente,
                        fu.nome AS funcionario
                        FROM {$this->getSchema("files")} f
                        LEFT JOIN {$this->getSchema("movimentosepi")} me ON me.codmovimentoepi = f.codmovimentoepi
                        LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = me.codcliente
                        LEFT JOIN {$this->getSchema("funcionarios")} fu ON fu.codfuncionario = me.codfuncionario
                        WHERE me.dataentrega IS NOT NULL AND (
                            f.tipo = 'jpeg'  OR f.tipo = 'jpg'  OR f.tipo = 'png'
                        )";

        if (!empty($dados->codloja)) {
            $this->sql .= " AND me.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codfuncionario)) {
            $this->sql .= " AND me.codfuncionario = {$dados->codfuncionario} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND me.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->tipomovimento)) {
            $this->sql .= " AND me.tipomovimento = {$dados->tipomovimento} ";
        }

        if (!empty($dados->datamovimentoinicial)) {
            $this->sql .= " AND me.datamovimento >= '{$dados->datamovimentoinicial}' ";
        }

        if (!empty($dados->datamovimentofinal)) {
            $this->sql .= " AND me.datamovimento <= '{$dados->datamovimentofinal}' ";
        }

        if (!empty($dados->datareciboinicial)) {
            $this->sql .= " AND me.datarecibo >= '{$dados->datareciboinicial}' ";
        }

        if (!empty($dados->datarecibofinal)) {
            $this->sql .= " AND me.datarecibo <= '{$dados->datarecibofinal}' ";
        }

        if (!empty($dados->datacomprovanteinicial)) {
            $this->sql .= " AND me.datacomprovante >= '{$dados->datacomprovanteinicial}' ";
        }

        if (!empty($dados->datacomprovantefinal)) {
            $this->sql .= " AND me.datacomprovante <= '{$dados->datacomprovantefinal}' ";
        }

        if (!empty($dados->dataentregainicial)) {
            $this->sql .= " AND me.dataentrega >= '{$dados->dataentregainicial}' ";
        }

        if (!empty($dados->dataentregafinal)) {
            $this->sql .= " AND me.dataentrega <= '{$dados->dataentregafinal}' ";
        }

        $this->sql .= " ORDER BY me.datamovimento DESC, cliente ASC, funcionario ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToReportExpiracao(MovimentosEpiVO $dados)
    {

        $this->sql = " SELECT pme.* AS id,
				p.descricao AS produto,
                me.dataentrega AS datamovimentacao,
				f.nome AS funcionario,
				c.nome AS empresa,
				me.codcliente AS codcliente,
				pme.*
				FROM {$this->getSchema("produtosmovimentoepi")} pme
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pme.codproduto
				LEFT JOIN {$this->getSchema("motivosmovimentoepi")} mm ON mm.codmotivomovimentoepi = pme.codmotivomovimentoepi
				LEFT JOIN {$this->getSchema("movimentosepi")} me ON me.codmovimentoepi = pme.codmovimentoepi
				LEFT JOIN {$this->getSchema("funcionarios")} f ON f.codfuncionario = me.codfuncionario
				LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = me.codcliente
				WHERE 1=1 ";

        if (empty($dados->datalimiteutilizacaoinicial)) {
            $this->sql .= " AND pme.datalimiteutilizacao >= '{$this->getDate("Y-m-d")}' ";
        } else {
            $this->sql .= " AND pme.datalimiteutilizacao >= '{$dados->datalimiteutilizacaoinicial}' ";
        }

        if (empty($dados->datalimiteutilizacaofinal)) {
            $data = $this->getDate("Y-m-d", strtotime("+" . $this->getValParamForceFalse("prazonotificacaoepisexpiracao") . " days"));
            $this->sql .= " AND pme.datalimiteutilizacao <= '{$data}'  ";
        } else {
            $this->sql .= " AND pme.datalimiteutilizacao <= '{$dados->datalimiteutilizacaofinal}'  ";
        }

        $this->sql .= " AND me.dataentrega IS NOT NULL ";

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND me.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfuncionario)) {
            $this->sql .= " AND me.codfuncionario = {$dados->codfuncionario} ";
        }

        $this->sql .= " ORDER BY funcionario, produto, datalimiteutilizacao DESC ";

        //dd($this->sql);

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function countPendentes(MovimentosEpiVO $dados = null)
    {

        $sql = " SELECT COUNT(codmovimentoepi) AS countreg ";

        $sql .= $this->getFiltersToCountRegistersPendentes($dados);

        parent::select($sql);

        $arr = parent::getObjetoDados();

        $this->countResults = (isset($arr[0]) ? $arr[0]->countreg : null);

        return $arr;
    }

    public function listarPendentes(MovimentosEpiVO $dados = null)
    {

        $sql = " SELECT m.codmovimentoepi as id,
                (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = m.codcliente ) AS cliente,
                (SELECT f.nome FROM {$this->getSchema("funcionarios")} f WHERE f.codfuncionario = m.codfuncionario ) AS funcionario,
                 m.* ";

        $sql .= $this->getFiltersToCountRegistersPendentes($dados);

        $sql .= " ORDER BY m.codmovimentoepi DESC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getFiltersToCountRegistersPendentes(MovimentosEpiVO $dados = null)
    {

        $sql .= " FROM {$this->getSchema('movimentosepi')} m
                    WHERE m.dataentrega IS NULL
                    AND m.codfuncionario IS NOT NULL ";

        if (!empty($dados->codcliente)) {
            $sql .= " AND m.codcliente = {$dados->codcliente} ";
        }

        return $sql;

    }

    public function countFinalizados(MovimentosEpiVO $dados = null)
    {

        $sql = " SELECT COUNT(codmovimentoepi) AS countreg ";

        $sql .= $this->getFiltersToCountRegistersFinalizados($dados);

        parent::select($sql);

        $arr = parent::getObjetoDados();

        $this->countResults = (isset($arr[0]) ? $arr[0]->countreg : null);

        return $arr;
    }

    public function listarFinalizados(MovimentosEpiVO $dados = null)
    {

        $sql = " SELECT m.codmovimentoepi as id,
                (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = m.codcliente ) AS cliente,
                (SELECT f.nome FROM {$this->getSchema("funcionarios")} f WHERE f.codfuncionario = m.codfuncionario ) AS funcionario,
                m.*  ";

        $sql .= $this->getFiltersToCountRegistersFinalizados($dados);

        $sql .= " ORDER BY m.datamovimento DESC, m.codmovimentoepi DESC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getFiltersToCountRegistersFinalizados(MovimentosEpiVO $dados = null)
    {

        $sql = " FROM {$this->getSchema('movimentosepi')} m
                    WHERE m.dataentrega IS NOT NULL
                    AND m.codfuncionario IS NOT NULL ";

        if (!empty($dados->codcliente)) {
            $sql .= " AND m.codcliente = {$dados->codcliente} ";
        }

        return $sql;

    }

}
