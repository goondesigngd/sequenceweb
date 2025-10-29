<?php

class Caixas extends ADAO
{

    public function listarDadosAMF(CaixasVO $dados = null)
    {

        $obQuery = new QueryManager();

        $sqlFiltro = " SELECT * FROM {$obQuery->getSchema("caixas")}
								WHERE reciclar = false ";

        if (!empty($dados->codusuario)) {
            $sqlFiltro .= " AND codusuario = {$dados->codusuario} ";
        }

        if (!empty($dados->situacao)) {
            $sqlFiltro .= " AND situacao = {$dados->situacao} ";
        }

        $sqlFiltro .= " ORDER BY datafechamento DESC ";

        $obQuery->selectDados($sqlFiltro);

        return $obQuery->getObjetoDados();
    }

    public function inserirDadosAMF(CaixasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcaixa) AS proximocodigo
												FROM {$obQuery->getSchema("caixas")} p
												WHERE p.codusuario = {$dados->codusuario}
												AND p.codloja = {$dados->codloja}
												AND p.situacao = 1
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("caixas")}(
            									codcaixa, codusuario, codloja,reciclar)
    											VALUES (null,{$dados->codusuario}, {$dados->codloja}, false) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codcaixa),0)) AS proximocodigo
												FROM {$obQuery->getSchema("caixas")}
												WHERE codusuario = {$dados->codusuario}
												AND codloja = {$dados->codloja}
												AND reciclar = false");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(CaixasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("caixas"));
        // verifica se a situacao e fechado
        // e preeche os campos
        if ($dados->situacao == 2) {
            $utils = new Utils();
            $dados->datafechamento = $utils->setQuotationMarkToDb($utils->getCurrentDate());
            $dados->horafechamento = $utils->getCurrentTime();
            $obQuery->setFieldAndValue("datafechamento", $dados->datafechamento, QueryManager::$tipo_data);
            $obQuery->setFieldAndValue("horafechamento", $dados->horafechamento, QueryManager::$tipo_char);
            $obQuery->setFieldAndValue("situacao", $dados->situacao, QueryManager::$tipo_number);
        } else {
            $obQuery->setFieldAndValue("codusuario", $dados->codusuario, QueryManager::$tipo_number);
            $obQuery->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number);
            $obQuery->setFieldAndValue("dataabertura", $dados->dataabertura, QueryManager::$tipo_data);
            $obQuery->setFieldAndValue("horaabertura", $dados->horaabertura, QueryManager::$tipo_char);
            //$obQuery -> setFieldAndValue("datafechamento", $dados -> datafechamento, QueryManager::$tipo_data);
            //$obQuery -> setFieldAndValue("horafechamento", $dados -> horafechamento, QueryManager::$tipo_char);
            $obQuery->setFieldAndValue("situacao", $dados->situacao, QueryManager::$tipo_number);
            $obQuery->setFieldAndValue("reciclar", 'false');
        }

        $obQuery->setFieldAndValueWhereCondition("codcaixa", $dados->codcaixa);
        $obQuery->setFieldAndValueWhereCondition("codloja", $dados->codloja);
        $obQuery->setFieldAndValueWhereCondition("codusuario", $dados->codusuario);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(CaixasVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("caixas")}
									WHERE codcaixa = {$dados->codcaixa}
									");

        return $obQuery->getObjetoDados();

    }

}
