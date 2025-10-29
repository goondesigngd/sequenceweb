<?php

class RegrasFreteLojas extends ADAO
{

    public function listarDadosAMF(RegrasFreteLojasVO $dados = null)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->sql = "  SELECT rf.*,
                        (SELECT sigla FROM {$this->getSchema("estados")} WHERE codestado = rf.codestado) as estado,
                        (SELECT razao FROM {$this->getSchema("fornecedores")} WHERE codfornecedor = rf.codtransportadora) as transportadora
					    FROM {$this->getSchema("regrasfretelojas")} rf
					    WHERE rf.reciclar = false ";

        $this->sql .= " AND rf.codloja = {$dados->codloja} ";

        if (!empty($dados->codregrafreteloja)) {
            $this->sql .= " AND codregrafreteloja = {$dados->codregrafreteloja} ";
        }

        $this->sql .= " ORDER BY rf.codtransportadora, estado, rf.peso ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToServices(RegrasFreteLojasVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->sql = " SELECT
        COALESCE(rfl.cepinicial||rfl.cepfinal,'ZZZZZZZZZZZZZZZZZZZZZZ') AS cep,
        *,
        COALESCE(rfl.mensagem,'') AS mensagem,
        COALESCE(rfl.peso,0) AS peso
        FROM {$this->getSchema("regrasfretelojas")} rfl
        WHERE rfl.reciclar = false
        AND rfl.codloja = {$dados->codloja}
        AND rfl.codtransportadora IS NOT NULL ";

        if (!empty($dados->codregrafreteloja)) {
            $this->sql .= " AND rfl.codregrafreteloja = {$dados->codregrafreteloja} ";
        }

        if (!empty($dados->codestado)) {
            $this->sql .= " AND rfl.codestado = {$dados->codestado} ";
        }

        if (!empty($dados->peso)) {
            //$this->sql .= " AND rfl.peso >= {$dados->peso} ";
            $this->sql .= " AND (rfl.peso >= {$dados->peso} OR rfl.peso IS NULL) ";
        }

        // Lista as regras de frete que estiverem dentro da area do CEP
        // ou as regras que não contiverem CEP
        if (!empty($dados->cepinicial)) {
            $this->sql .= " AND (('{$dados->cepinicial}' BETWEEN rfl.cepinicial AND rfl.cepfinal ) OR ( rfl.cepinicial is null AND rfl.cepfinal is null ))";
        }

        /**
         * >>>>>>>>>>>>>>>>>>>>>>ATENÇÃO <<<<<<<<<<<<<<<<<<<<<<<<<<<<
         * A Ordenação implica diretamente no resultado do frete
         */
        $this->sql .= " ORDER BY cep, rfl.codtransportadora, rfl.codestado, rfl.peso ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listBySize(RegrasFreteLojasVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->sql = " SELECT
        COALESCE(rfl.cepinicial||rfl.cepfinal,'ZZZZZZZZZZZZZZZZZZZZZZ') AS cep,
        rfl.*,
        f.razao AS transportadora,
        COALESCE(rfl.mensagem,'') AS mensagem,
        COALESCE(rfl.peso,0) AS peso
        FROM {$this->getSchema("regrasfretelojas")} rfl
        LEFT JOIN {$this->getSchema("fornecedores")} f ON f.codfornecedor = rfl.codtransportadora
        WHERE rfl.reciclar = false
        AND rfl.codloja = {$dados->codloja} ";

        // AND rfl.codtransportadora IS NOT NULL

        if (!empty($dados->codestado)) {
            $this->sql .= " AND rfl.codestado = {$dados->codestado} ";
        }

        if (!empty($dados->peso)) {
            //$this->sql .= " AND rfl.peso >= {$dados->peso} ";
            $this->sql .= "AND rfl.peso = {$dados->peso} ";
        }

        // Lista as regras de frete que estiverem dentro da area do CEP
        // ou as regras que não contiverem CEP
        if (!empty($dados->cepinicial)) {
            $this->sql .= " AND (('{$dados->cepinicial}' BETWEEN rfl.cepinicial AND rfl.cepfinal ) OR ( rfl.cepinicial is null AND rfl.cepfinal is null ))";
        }

        /**
         * >>>>>>>>>>>>>>>>>>>>>>ATENÇÃO <<<<<<<<<<<<<<<<<<<<<<<<<<<<
         * A Ordenação implica diretamente no resultado do frete
         */
        $this->sql .= " ORDER BY cep, rfl.codtransportadora, rfl.codestado, rfl.peso ASC ";

        //dd($this->sql);

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToDownloadPlan(RegrasFreteLojasVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->sql = " SELECT
                    --rf.codregrafreteloja AS referencia,
                    rf.descricao,
                    rf.cepinicial,
                    rf.cepfinal,
                    rf.prazo,
                    rf.peso,
                    rf.valor,

                    (CASE rf.entregasabado
                            WHEN true THEN 'S'
                            ELSE 'N'
                    END) AS entregasabado,

                    rf.codtransportadora,
                    rf.valorminimo,
                    rf.ofertacondicionada,
                    rf.mensagem,
                    (SELECT sigla FROM {$this->getSchema("estados")} WHERE codestado = rf.codestado) as estado,

                    (CASE rf.inativar
                            WHEN true THEN 'S'
                            ELSE 'N'
                    END) AS inativar

					FROM {$this->getSchema("regrasfretelojas")} rf
					WHERE rf.reciclar = false ";

        $this->sql .= " AND rf.codloja = {$dados->codloja} ";

        $this->sql .= " ORDER BY rf.codregrafreteloja ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(RegrasFreteLojasVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codregrafreteloja) AS codregrafreteloja
												FROM {$obQuery->getSchema("regrasfretelojas")} p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setTable($obQuery->getSchema("regrasfretelojas"));
        $obQuery->setFieldAndValue("codloja", $dados->codloja);
        $obQuery->setFieldAndValue("descricao", null);
        $obQuery->setReturningFields(array("codregrafreteloja"), array("proximocodigo"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(RegrasFreteLojasVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);
        $dados->cepinicial = $this->cleanTexts($dados->cepinicial);
        $dados->cepfinal = $this->cleanTexts($dados->cepfinal);

        $obQuery->setTable($obQuery->getSchema("regrasfretelojas"));
        $obQuery->setFieldAndValue("codregrafreteloja", $dados->codregrafreteloja, QueryManager::$tipo_number, $this->emptyRec);
        // cod loja levado para o insert
        //$obQuery -> setFieldAndValue("codloja", $dados -> codloja, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("cepinicial", $dados->cepinicial, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("cepfinal", $dados->cepfinal, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("prazo", $dados->prazo, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valorminimo", $dados->valorminimo, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("ofertacondicionada", $dados->ofertacondicionada, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("peso", $dados->peso, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("opcaounica", $dados->opcaounica, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("ignorarprazoadicional", $dados->ignorarprazoadicional, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("codestado", $dados->codestado, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codtransportadora", $dados->codtransportadora, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codregrafreteloja", $dados->codregrafreteloja, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();

    }

    public function deletarDadosAMF(RegrasFreteLojasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $RegrasFreteLojasVO = new RegrasFreteLojasVO();
                $RegrasFreteLojasVO->codregrafreteloja = $dados->selects[$i];
                $RegrasFreteLojasVO->codloja = $dados->codloja;

                $this->deleteRow($RegrasFreteLojasVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function deleteRow(RegrasFreteLojasVO $dados)
    {

        $dados->mandatoryProp(array("codregrafreteloja", "codloja"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("regrasfretelojas")}
            					  WHERE codregrafreteloja = {$dados->codregrafreteloja}
            					  AND codloja = {$dados->codloja} ");

    }

    public function limparRegrasTransportadora(RegrasFreteLojasVO $dados)
    {

        //$dados->mandatoryProp(array("codtransportadora", "codloja"));
        $dados->mandatoryProp(array("codloja"));

        $obQuery = new QueryManager();

        $this->sql = " DELETE FROM {$obQuery->getSchema("regrasfretelojas")}
            			WHERE codloja = {$dados->codloja} ";

        $obQuery->deleteDados($this->sql);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(RegrasFreteLojasVO $dados)
    {
        if (empty($dados->codregrafreteloja)) {
            $dados->codregrafreteloja = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        if (empty($dados->opcaounica)) {
            $dados->opcaounica = 'f';
        }

        if (empty($dados->ignorarprazoadicional)) {
            $dados->ignorarprazoadicional = 'f';
        }

        $dados->mandatoryProp(array("codregrafreteloja", "descricao", "codloja"));

        $this->alterarDadosAMF($dados);

        return $dados->codregrafreteloja;

    }
    public function excluir(RegrasFreteLojasVO $dados) {
        $dados->mandatoryProp(["codregrafreteloja"]);
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("regrasfretelojas")} WHERE codregrafreteloja = {$dados->codregrafreteloja} ");
    }

    public function listarDadosToApi(RegrasFreteLojasVO $dados) {
        $dados->mandatoryProp(["codloja"]);

        $sql = "SELECT rf.codregrafreteloja AS id, 
                        (SELECT sigla FROM {$this->getSchema("estados")} WHERE codestado = rf.codestado) as estado, 
                        (SELECT razao FROM {$this->getSchema("fornecedores")} WHERE codfornecedor = rf.codtransportadora) as transportadora, 
                        rf.descricao, 
                        rf.cepinicial, 
                        rf.cepfinal,  
                        rf.prazo, 
                        rf.valor, 
                        rf.opcaounica, 
                        rf.entregasabado, 
                        rf.codtransportadora, 
                        rf.ignorarprazoadicional, 
                        rf.valorminimo, 
                        rf.ofertacondicionada, 
                        rf.codestado, 
                        rf.mensagem, 
                        rf.peso
                    FROM {$this->getSchema("regrasfretelojas")} rf 
                    WHERE rf.reciclar = false 
                    AND rf.inativar = false 
                    AND rf.codloja = {$dados->codloja} ";

        if (!empty($dados->codregrafreteloja)) {
            $sql .= " AND rf.codregrafreteloja = {$dados->codregrafreteloja} ";
        }

        if (!empty($dados->peso)) {
            $sql .= "AND peso = {$dados->peso} ";
        }

        $sql .= " ORDER BY rf.codregrafreteloja ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(RegrasFreteLojasVO $dados) {
        $dados->mandatoryProp(["codloja"]);

        $sql = "SELECT count(codregrafreteloja) FROM {$this->getSchema("regrasfretelojas")} WHERE reciclar = false AND inativar = false AND codloja = {$dados->codloja} ";

        if (!empty($dados->codregrafreteloja)) {
            $sql .= " AND codregrafreteloja = {$dados->codregrafreteloja} ";
        }

        if (!empty($dados->peso)) {
            $sql .= "AND peso = {$dados->peso} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

}
