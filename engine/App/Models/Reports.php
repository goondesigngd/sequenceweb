<?php

class Reports extends ADAO
{

    public function listFluxoCaixaToReport(ReportsVO $dados)
    {
        $sql = "SELECT * FROM " . $this->getSchema('fluxo_caixa') . " WHERE 1=1";

        if (!is_null($dados->codloja)) {
            $sql .= " AND codloja = {$dados->codloja}";
        }

        if (!is_null($dados->tipoconta)) {
            $sql .= " AND tipoconta = {$dados->tipoconta}";
        }

        if (!is_null($dados->emissaoinicial)) {
            $sql .= " AND emissao >= '{$dados->emissaoinicial}' ";
        }

        if (!is_null($dados->emissaofinal)) {
            $sql .= " AND emissao <= '{$dados->emissaofinal}' ";
        }

        if (!is_null($dados->vencimentoinicial)) {
            $sql .= " AND vencimento >= '{$dados->vencimentoinicial}' ";
        }

        if (!is_null($dados->vencimentofinal)) {
            $sql .= " AND vencimento <= '{$dados->vencimentofinal}' ";
        }

        $sql .= " ORDER BY vencimento ASC ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function saldoAnterior(ReportsVO $dados)
    {

        $dados->mandatoryProp(array("vencimentoinicial", "codloja"));

        $sql = " SELECT
					SUM(COALESCE(entradas,0))-SUM(COALESCE(saidas,0)) AS saldo
					FROM {$this->getSchema('fluxo_caixa')}
					WHERE 1=1 ";

        if (!is_null($dados->codloja)) {
            $sql .= " AND codloja = {$dados->codloja}";
        }
        if (!is_null($dados->vencimentoinicial)) {
            $sql .= " AND vencimento < '{$dados->vencimentoinicial}' ";
        }

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listDreToReport(ReportsVO $dados)
    {
        $sql = " SELECT
                 MAX(codigocontabil) AS codigocontabil,
                 MAX(descricao) AS conta,
                 SUM(valorconta) AS valorconta
                 FROM {$this->getSchema('dre_competencia')} ";

        if (!empty($dados->emissaoinicial)) {
            $sql .= " AND emissao >= {$dados->emissaoinicial} ";
        }

        if (!empty($dados->emissaofinal)) {
            $sql .= " AND emissao <= {$dados->emissaofinal} ";
        }

        $sql .= "GROUP BY codplanoconta ";
        $sql .= " ORDER BY valorconta DESC ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listDreHorizontalToReport(ReportsVO $dados)
    {

        $dados->mandatoryProp(array("mesinicial", "anoinicial"));

        $sql = " SELECT
                 MAX(codigocontabil) AS codigocontabil,
                 MAX(descricao) AS conta,
                 SUM(valorconta) AS valorconta,
                 MAX(vencimento) AS vencimento,
                 MAX(valorsaldo) AS valorsaldo
                 FROM {$this->getSchema('dre_competencia')}
                 WHERE 1=1 ";

        $sql .= " AND CAST(EXTRACT(MONTH FROM vencimento ) AS INTEGER) = {$dados->mesinicial} ";
        $sql .= " AND CAST(EXTRACT(YEAR FROM vencimento ) AS INTEGER) = {$dados->anoinicial} ";

        if (!empty($dados->posicaoconta)) {
            $sql .= " AND posicao = {$dados->posicaoconta} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND codloja = {$dados->codloja} ";
        }

        $sql .= "GROUP BY codplanoconta ";
        $sql .= " ORDER BY codigocontabil ASC ";

//dd($sql);

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listToReportHorizontal(ReportsVO $dados)
    {
        $mes = $dados->mesinicial;
        $ano = $dados->anoinicial;

        $sql = "SELECT * FROM " . $this->getSchema('fluxo_caixa');

        if (!is_null($dados->codloja)) {
            $sql .= "(" . $mes . ", " . $ano . ", " . $dados->codloja . ");";
        } else {
            $sql .= "(" . $mes . ", " . $ano . ", null);";
        }

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listToReportHorizontalFornec(ReportsVO $dados)
    {
        $mes = $dados->mesinicial;
        $ano = $dados->anoinicial;

        $sql = "SELECT * FROM " . $this->getSchema('fluxo_caixa_horizontal_forncli');

        if (!is_null($dados->codloja)) {
            $sql .= "(" . $mes . ", " . $ano . ", " . $dados->codloja . ");";
        } else {
            $sql .= "(" . $mes . ", " . $ano . ", null);";
        }

        parent::select($sql);
        return parent::getObjetoDados();
    }

}
