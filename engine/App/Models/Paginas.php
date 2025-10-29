<?php

class Paginas extends ADAO
{

    public function listarDadosAMF(PaginasVO $dados = null)
    {

        $sql = " SELECT
				 p.codpagina as id,
                 p.*,
				 (select count(*) FROM {$this->getSchema('publicacoes')}
				 where codpagina = p.codpagina AND inativar = false) as qtdpub
				 FROM  {$this->getSchema('paginas')} p
				 WHERE reciclar = false ";

        /**
         * Se o usuário não tiver nenhuma restrição de páginas, trará todos os registros.
         * Se o usuário tiver alguma restrição trárá apenas aquelas que possui
         */

        if (!empty($dados->codusuario)) {

            $paginasUsuariosVO = new PaginasUsuariosVO();
            $paginasUsuariosVO->codusuario = $dados->codusuario;

            $paginasUsuarios = new PaginasUsuarios();
            $paginasUsuarios->listarDadosAMF($paginasUsuariosVO);

            //throw new Exception($paginasUsuarios -> countResults);

            if ($paginasUsuarios->countResults > 0) {

                $sql .= " AND codpagina in (select codpagina from {$this->getSchema("paginasusuarios")} pu where pu.codusuario = {$dados->codusuario}) ";

            }

        }

        if (!empty($dados->inativar)) {

            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = 't' ";
            }

            if (!$this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = 'f' ";
            }
        }

        if (!empty($dados->codpagina)) {
            $sql .= " AND codpagina = {$dados->codpagina} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getPaginaByCod(PaginasVO $dados)
    {

        $sql = " SELECT
                 p.*,
                 (select count(*) FROM  {$this->getSchema('publicacoes')}
                 where codpagina = p.codpagina ) as qtdpub
                 FROM  {$this->getSchema('paginas')} p
                 WHERE reciclar = false ";

        $sql .= " AND codpagina = {$dados->codpagina} ";

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(PaginasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codpagina) AS proximocodigo
												FROM " . $obQuery->getSchema('paginas') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('paginas') . "(
            									codpagina, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codpagina),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('paginas'));

        return $obQuery->getCodigoRegistro();
    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(PaginasVO $dados)
    {

        $paginas = new Paginas();

        $paginas->lastOperation = QueryManager::$update_op;

        if (empty($dados->codpagina)) {

            $paginas->lastOperation = QueryManager::$insert_op;
            $dados->codpagina = $paginas->inserirDadosAMF($dados)->proximocodigo;

        }

        //$paginas->forceFieldsEmpty(false);
        $paginas->alterarDadosAMF($dados);

    }

    /**
     * Check if exist the same ID
     */
    public function checkExist(PaginasVO $dados)
    {

        $dados->mandatoryProp(array("codpagina"));

        $sql = " SELECT * FROM {$this->getSchema('paginas')}
								WHERE codpagina != {$dados->codpagina}
								AND pagename = '{$dados->pagename}'
								AND reciclar = false ";

        parent::select($sql);

        return getCounter($this->result) > 0;

    }

    public function alterarDadosAMF(PaginasVO $dados)
    {

        //** VERIFICA SE JÁ EXISTE UMA RELACAO PRA O PEDIDO COM A MESMA SEQUENCIA
        if ($this->checkExist($dados)) {
            //throw new SequenceException("Já existe um registro com este pagename");
        }

        $obQuery = new QueryManager();

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));
        $dados->modelo = TrataCaracteres::caracteresParaBancoHtml($dados->modelo);

        $obQuery->setTable($obQuery->getSchema("paginas"));
        $obQuery->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("tipodimensaopq", $dados->tipodimensaopq, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("tipodimensaogd", $dados->tipodimensaogd, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("dimensaofixapq", $dados->dimensaofixapq, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("dimensaofixagd", $dados->dimensaofixagd, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("alturafixapq", $dados->alturafixapq, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("largurafixapq", $dados->largurafixapq, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("alturafixagd", $dados->alturafixagd, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("largurafixagd", $dados->largurafixagd, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("questionalink", $dados->questionalink, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("questionasubtitulo", $dados->questionasubtitulo, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("questionatexto", $dados->questionatexto, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("questionaevento", $dados->questionaevento, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("questionaimg", $dados->questionaimg, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("questionafile", $dados->questionafile, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("questionadtretirada", $dados->questionadtretirada, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("questionacategoria", $dados->questionacategoria, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("questionanewsletter", $dados->questionanewsletter, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("codgrupoemail", $dados->codgrupoemail, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("modelo", $dados->modelo, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("permitewysywyg", $dados->permitewysywyg, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("permitepalavraschave", $dados->permitepalavraschave, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("permiteyoutube", $dados->permiteyoutube, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("permitetags", $dados->permitetags, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("permiteidiomas", $dados->permiteidiomas, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("finpublicacao", $dados->finpublicacao, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("permitemodulo", $dados->permitemodulo, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("qualidadeimg", $dados->qualidadeimg, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("registrosporpagina", $dados->registrosporpagina, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("pagename", $dados->pagename, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("aliastitulo", $dados->aliastitulo, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("aliassubtitulo", $dados->aliassubtitulo, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("aliastexto", $dados->aliastexto, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("aliascategoria", $dados->aliascategoria, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("aliascomplemento3", $dados->aliascomplemento3, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("permitecomplemento3", $dados->permitecomplemento3, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("permitecadastro", $dados->permitecadastro, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("atualizadatapublicacao", $dados->atualizadatapublicacao, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("msgpublicacao", $dados->msgpublicacao, QueryManager::$tipo_char, $this->emptyRec);

        $obQuery->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codpagina", $dados->codpagina, QueryManager::$tipo_number);

        //dd($obQuery->getPreparedUpdateStatement());

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

//        return $obQuery->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(PaginasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $paginasVO = new PaginasVO();
                $paginasVO->codpagina = $dados->selects[$i];
                $this->excluir($paginasVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(PaginasVO $dados)
    {

        $dados->mandatoryProp(array("codpagina"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('paginas')}
								  WHERE codpagina = {$dados->codpagina} ");

        //return $obQuery->getObjetoDados();
    }

    /**
     * Load all records
     */
    public function getAll(PaginasVO $dados = null)
    {

        $sql = " SELECT
        codpagina as id,
        p.*,
        (select count(*) FROM  {$this->getSchema('publicacoes')}
        where codpagina = p.codpagina ) as qtdpub " . $this->getFilter($dados);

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

    public function toggleInativar(PaginasVO $dados) {
        $dados->mandatoryProp(["codpagina", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("paginas"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpagina", $dados->codpagina, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(PaginasVO $dados = null)
    {

        $sql = " SELECT count(p.codpagina) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(PaginasVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('paginas')} p
	            WHERE reciclar = false ";

        if (!empty($dados->id)) {
            $sql .= " AND codpagina = {$dados->id} ";
        }

        if (!empty($dados->codpagina)) {
            $sql .= " AND codpagina = {$dados->codpagina} ";
        }

        if (!empty($dados->codgrupoemail)) {
            $sql .= " AND codgrupoemail = {$dados->codgrupoemail} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->pagename)) {
            $sql .= " AND pagename ILIKE '%{$dados->pagename}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND p.inativar = true ";
            } else {
                $sql .= " AND p.inativar = false ";
            }
        }

        return $sql;

    }

}
