<?php

class AdicionaisTitulos extends ADAO {

    public function listarDadosAMF(AdicionaisTitulosVO $dados = null) {

        $obQuery = new QueryManager();

        $this -> sql = " SELECT
						*,
						{$obQuery->getSchema('identacao_planocontas(codplanocontacredito)')} AS desccontacredito,
                        {$obQuery->getSchema('identacao_planocontas(codplanocontadebito)')} AS desccontadebito
						FROM 
						{$obQuery->getSchema('adicionaistitulos')}  
						WHERE reciclar = false ";

        if (!empty($dados -> codcontareceber)) {
            $this -> sql .= " AND codcontareceber = {$dados->codcontareceber} ";
            $this -> lock = false;
        }

        if (!empty($dados -> codcontapagar)) {
            $this -> sql .= " AND codcontapagar = {$dados->codcontapagar} ";
            $this -> lock = false;
        }

        if ($this -> lock) {
            $this -> sql .= " AND codadicionaltitulo = 0";
        }

        $this -> sql .= " ORDER BY codadicionaltitulo DESC ";

        $obQuery -> selectDados($this -> sql);

        return $obQuery -> getObjetoDados();
    }

    public function inserirDadosAMF(AdicionaisTitulosVO $dados = NULL) {
        $obQuery = new QueryManager();

        $obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codadicionaltitulo) AS proximocodigo 
												FROM {$obQuery->getSchema('adicionaistitulos')} a
												WHERE a.descricao is null 
												AND a.reciclar = true ");

        $obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('adicionaistitulos')}(
            									codadicionaltitulo, descricao)
    											VALUES (null,null) ");

        $obQuery -> setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codadicionaltitulo),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('adicionaistitulos')} ");

        return $obQuery -> getCodigoRegistro();
    }

    public function alterarDadosAMF(AdicionaisTitulosVO $dados) {

        $obQuery = new QueryManager();

        $obQuery -> setTable($obQuery -> getSchema("adicionaistitulos"));
        $obQuery -> setFieldAndValue("codplanocontadebito", $dados -> codplanocontadebito, QueryManager::$tipo_number);
        $obQuery -> setFieldAndValue("codplanocontacredito", $dados -> codplanocontacredito, QueryManager::$tipo_number);
        $obQuery -> setFieldAndValue("codcontareceber", $dados -> codcontareceber, QueryManager::$tipo_number);
        $obQuery -> setFieldAndValue("codcontapagar", $dados -> codcontapagar, QueryManager::$tipo_number);
        $obQuery -> setFieldAndValue("valor", $dados -> valor, QueryManager::$tipo_number);
        $obQuery -> setFieldAndValue("data", $dados -> data, QueryManager::$tipo_data);
        $obQuery -> setFieldAndValue("descricao", $dados -> descricao, QueryManager::$tipo_char);
        $obQuery -> setFieldAndValue("reciclar", 'false');

        $obQuery -> setFieldAndValueWhereCondition("codadicionaltitulo", $dados -> codadicionaltitulo, QueryManager::$tipo_number);

        $obQuery -> updateDados($obQuery -> getPreparedUpdateStatement());

        return $obQuery -> getObjetoDados();

    }

    public function deletarDadosAMF(AdicionaisTitulosVO $dados) {

        $obQuery = new QueryManager();
        $obQuery -> deleteDados("
									DELETE FROM {$obQuery->getSchema('adicionaistitulos')} 
									WHERE codadicionaltitulo = {$dados->codadicionaltitulo} 
									AND codcontareceber = {$dados->codcontareceber} ");
        return $obQuery -> getObjetoDados();
    }

}
