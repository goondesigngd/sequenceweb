<?php

class FotosCadastros extends ADAO
{

    public function listarDadosAMF(FotosCadastrosVO $dados)
    {

        $lock = true;

        $sql = " SELECT * FROM {$this->getSchema("fotoscadastros")} f WHERE 1=1 ";

        if (!empty($dados->codfotocadastro)) {
            $sql .= " AND f.codfotocadastro = {$dados->codfotocadastro} ";
            $lock = false;
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND f.codcadastro = {$dados->codcadastro} ";
            $lock = false;
        }

        if (!empty($dados->codpublicacao)) {
            $sql .= " AND f.codpublicacao = {$dados->codpublicacao} ";
            $lock = false;
        }

        if (!empty($dados->codevento)) {
            $sql .= " AND f.codevento = {$dados->codevento} ";
            $lock = false;
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND f.codloja = {$dados->codloja} ";
            $lock = false;
        }

        if (!empty($dados->codnotificacao)) {
            $sql .= " AND codnotificacao = {$dados->codnotificacao} ";
            $lock = false;
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND f.codproduto = {$dados->codproduto} ";
            $lock = false;
        }

        if (!empty($dados->codnewsletter)) {
            $sql .= " AND f.codnewsletter = {$dados->codnewsletter} ";
            $lock = false;
        }

        if (!empty($dados->codcheckinmercadoria)) {
            $sql .= " AND f.codcheckinmercadoria = {$dados->codcheckinmercadoria} ";
            $lock = false;
        }

        if (!empty($dados->codlead)) {
            $sql .= " AND f.codlead = {$dados->codlead} ";
            $lock = false;
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND f.codfornecedor = {$dados->codfornecedor} ";
            $lock = false;
        }

        if (!empty($dados->coddiretivaconversao)) {
            $sql .= " AND f.coddiretivaconversao = {$dados->coddiretivaconversao} ";
            $lock = false;
        }

        if (!empty($dados->fotocapa)) {
            $sql .= " AND f.fotocapa = {$dados->fotocapa} ";
            $lock = false;
        }

        // se nao tiver filtro, trava!
        if ($lock) {
            $sql .= " AND f.codfotocadastro = 0 ";
        }

        $sql .= " ORDER BY coalesce(f.fotocapa,0) DESC, f.codfotocadastro ASC ";
        //throw new SequenceException($sql);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(FotosCadastrosVO $dados)
    {

        $lock = true;

        $sql = " SELECT * FROM {$this->getSchema("fotoscadastros")} WHERE 1=1 ";

        if (!empty($dados->codfotocadastro)) {
            $sql .= " AND codfotocadastro = {$dados->codfotocadastro} ";
            $lock = false;
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND codcadastro = {$dados->codcadastro} ";
            $lock = false;
        }

        if (!empty($dados->codpublicacao)) {
            $sql .= " AND codpublicacao = {$dados->codpublicacao} ";
            $lock = false;
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND codloja = {$dados->codloja} ";
            $lock = false;
        }

        if (!empty($dados->codevento)) {
            $sql .= " AND codevento = {$dados->codevento} ";
            $lock = false;
        }

        if (!empty($dados->coddiretivaconversao)) {
            $sql .= " AND coddiretivaconversao = {$dados->coddiretivaconversao} ";
            $lock = false;
        }

        if (!empty($dados->codnotificacao)) {
            $sql .= " AND codnotificacao = {$dados->codnotificacao} ";
            $lock = false;
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
            $lock = false;
        }

        if (!empty($dados->codnewsletter)) {
            $sql .= " AND codnewsletter = {$dados->codnewsletter} ";
            $lock = false;
        }

        if (!empty($dados->codcheckinmercadoria)) {
            $sql .= " AND codcheckinmercadoria = {$dados->codcheckinmercadoria} ";
            $lock = false;
        }

        if (!empty($dados->codlead)) {
            $sql .= " AND codlead = {$dados->codlead} ";
            $lock = false;
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND codfornecedor = {$dados->codfornecedor} ";
            $lock = false;
        }

        if (!empty($dados->codusuario)) {
            $sql .= " AND codusuario = {$dados->codusuario} ";
            $lock = false;
        }

        if (!empty($dados->fotocapa)) {
            $sql .= " AND fotocapa = {$dados->fotocapa} ";
            $lock = false;
        }

        // se nao tiver filtro, trava!
        if ($lock) {
            $sql .= " AND codfotocadastro = 0 ";
        }

        if (!empty($dados->ordem)) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY ordem ASC, coalesce(fotocapa,0) DESC, codfotocadastro ASC ";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getImgToDeleteByGroup(FotosCadastrosVO $dados)
    {

        $obQuery = new QueryManager();

        $sql = "SELECT * FROM {$obQuery->getSchema("fotoscadastros")} f WHERE ";

        if (!empty($dados->codcadastro)) {
            $sql .= " codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codpublicacao)) {
            $sql .= " codpublicacao = {$dados->codpublicacao} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codnotificacao)) {
            $sql .= " codnotificacao = {$dados->codnotificacao} ";
        }

        if (!empty($dados->codusuario)) {
            $sql .= " codusuario = {$dados->codusuario} ";
        }

        $obQuery->selectDados($sql);

        return $obQuery->getObjetoDados();
    }

    public function getImgToDelete(FotosCadastrosVO $dados)
    {

        $obQuery = new QueryManager();

        $sql = "SELECT *FROM {$obQuery->getSchema("fotoscadastros")} f WHERE ";

        if (!empty($dados->codfotocadastro)) {
            $sql .= " codfotocadastro = {$dados->codfotocadastro} ";
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codpublicacao)) {
            $sql .= " AND codpublicacao = {$dados->codpublicacao} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
        }
        //$sql .= " LIMIT 1 ";

        $obQuery->selectDados($sql);

        return $obQuery->getObjetoDados();
    }

    public function getImgCodByPath(FotosCadastrosVO $dados)
    {

        $obQuery = new QueryManager();

        $sql = "SELECT * FROM {$obQuery->getSchema("fotoscadastros")} f WHERE 1=1 ";

        if ($dados->codfotocadastro) {
            $sql .= " AND (f.fotogd = {$dados->fotogd} or f.fotopq = {$dados->fotopq} )";
        }

        $obQuery->selectDados($sql);

        return $obQuery->getObjetoDados();
    }

    public function getImgByName(FotosCadastrosVO $dados)
    {

        $obQuery = new QueryManager();

        $sql = " SELECT * FROM {$obQuery->getSchema("fotoscadastros")} f WHERE 1=1 ";
        $locked = true;

        if (($dados->fotogd != null) || ($dados->fotopq != null)) {
            $sql .= " AND (f.fotogd = '{$dados->fotogd}' or f.fotopq = '{$dados->fotopq}' )";
            $locked = false;
        }

        if ($locked) {
            $sql .= " AND f.codfotocadastro = 0 ";
        }

        $obQuery->selectDados($sql);

        return $obQuery->getObjetoDados();
    }

    // cadastra imagem selecionado;
    public function cadastraFoto(FotosCadastrosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->selectDados("SELECT *FROM {$obQuery->getSchema("fotoscadastros")} f
								WHERE f.codcadastro = {$dados->codcadastro}
								LIMIT 1");

        $array = array();
        $array = $obQuery->getObjetoDados();

        // se houver uma imagem para este cliente, entao apague depois informe o diretorio da outra;
        if (!empty($array[0]->codcadastro)) {
            $dados->codfotocadastro = $array[0]->codfotocadastro;
            $obImagem = new Imagens();
            $obImagem->deleteImgFileGeral('fotos/' . $array[0]->fotopq);
            $obImagem->deleteImgFileGeral('fotos/' . $array[0]->fotogd);
            $this->alterarDadosAMF($dados);
        } else {
            $obQuery->insertDados("
				INSERT INTO {$obQuery->getSchema("fotoscadastros")}(
				codcadastro,
				fotogd,
				fotopq,
				nome,
				title,
				)VALUES(
				{$dados->codcadastro},
				'{$dados->fotogd}',
				'{$dados->fotopq}',
				'{$dados->nome}',
				'{$dados->title}')
				");
        }
    }

    // cadastra imagem selecionado;
    public function cadastraImgSites(FotosCadastrosVO $dados)
    {

        // verifica e seta foto capa
        $obQueryImg = new QueryManager();

        $sql = " SELECT * FROM {$obQueryImg->getSchema("fotoscadastros")}
                 WHERE codpublicacao = {$dados->codpublicacao}
                 AND fotocapa = 1 ";

        $obQueryImg->selectDados($sql);

        $dados->fotocapa = 0;
        if (!$obQueryImg->getObjetoDados()) {
            $dados->fotocapa = 1;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("codpublicacao", $dados->codpublicacao, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

    }

    // cadastra imagem selecionado;
    public function cadastraImgProdutos(FotosCadastrosVO $dados)
    {

        // verifica e seta foto capa
        $obQueryImg = new QueryManager();

        $sql = " SELECT * FROM {$obQueryImg->getSchema("fotoscadastros")}
				 WHERE codproduto = {$dados->codproduto}
				 AND fotocapa = 1 ";

        $obQueryImg->selectDados($sql);

        $dados->fotocapa = 0;
        if (!$obQueryImg->getObjetoDados()) {
            $dados->fotocapa = 1;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);
        //$obQuery -> setFieldAndValue("importado", $dados -> importado, QueryManager::$tipo_number);
        //$obQuery -> setFieldAndValue("fotocapa", $dados -> fotocapa, QueryManager::$tipo_number);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

        //

    }

    public function cadastraImgAvatar(FotosCadastrosVO $dados)
    {

        $this->excluirFotosPorGrupo($dados);

        $dados->fotocapa = 1;

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("codusuario", $dados->codusuario, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);
        //$obQuery -> setFieldAndValue("importado", $dados -> importado, QueryManager::$tipo_number);
        //$obQuery -> setFieldAndValue("fotocapa", $dados -> fotocapa, QueryManager::$tipo_number);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

        //

    }

    // cadastra imagem selecionado;
    public function cadastraImgNewsletters(FotosCadastrosVO $dados)
    {

        // verifica e seta foto capa
        $obQueryImg = new QueryManager();

        //throw new Exception("Error Processing Request", 1);

        $sql = " SELECT * FROM {$obQueryImg->getSchema("fotoscadastros")}
				 WHERE codnewsletter = {$dados->codnewsletter}
				 AND fotocapa = 1 ";

        $obQueryImg->selectDados($sql);

        $dados->fotocapa = 0;
        if (!$obQueryImg->getObjetoDados()) {
            $dados->fotocapa = 1;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("codnewsletter", $dados->codnewsletter, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

    }

    // cadastra imagem selecionado;
    public function cadastraImgDiretivasConversoes(FotosCadastrosVO $dados)
    {

        // verifica e seta foto capa
        $obQueryImg = new QueryManager();

        //throw new Exception("Error Processing Request", 1);

        $sql = " SELECT * FROM {$obQueryImg->getSchema("fotoscadastros")}
				 WHERE coddiretivaconversao = {$dados->coddiretivaconversao}
				 AND fotocapa = 1 ";

        $obQueryImg->selectDados($sql);

        $dados->fotocapa = 0;
        if (!$obQueryImg->getObjetoDados()) {
            $dados->fotocapa = 1;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("coddiretivaconversao", $dados->coddiretivaconversao, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

    }

    // cadastra imagem selecionado;
    public function cadastraImgNotificacoes(FotosCadastrosVO $dados)
    {

        // verifica e seta foto capa
        $obQueryImg = new QueryManager();

        $sql = " SELECT * FROM {$obQueryImg->getSchema("fotoscadastros")}
				 WHERE codnotificacao = {$dados->codnotificacao}
				 AND fotocapa = 1 ";

        $obQueryImg->selectDados($sql);

        $dados->fotocapa = 0;
        if (!$obQueryImg->getObjetoDados()) {
            $dados->fotocapa = 1;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("codnotificacao", $dados->codnotificacao, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

    }

    // cadastra imagem selecionado;
    public function cadastraImgEventos(FotosCadastrosVO $dados)
    {

        // verifica e seta foto capa
        $obQueryImg = new QueryManager();

        $sql = " SELECT * FROM {$obQueryImg->getSchema("fotoscadastros")}
		 WHERE codevento = {$dados->codevento}
		 AND fotocapa = 1 ";

        $obQueryImg->selectDados($sql);

        $dados->fotocapa = 0;
        if (!$obQueryImg->getObjetoDados()) {
            $dados->fotocapa = 1;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("codevento", $dados->codevento, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

    }

    // cadastra imagem selecionado;
    public function cadastraImgLogos(FotosCadastrosVO $dados)
    {

        // verifica e seta foto capa
        $obQueryImg = new QueryManager();

        $sql = " SELECT * FROM {$obQueryImg->getSchema("fotoscadastros")}
		 WHERE codloja = {$dados->codloja}
		 AND fotocapa = 1 ";

        $obQueryImg->selectDados($sql);

        $dados->fotocapa = 0;
        if (!$obQueryImg->getObjetoDados()) {
            $dados->fotocapa = 1;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

    }

    //cadastra imagem da webcam;
    public function inserirDadosAMF(FotosCadastrosVO $dados)
    {

        $obImagem = new Imagens();
        $obImagem->geraImagemEncoding(300, $dados->imagemcamera, '_gd');
        $dados->fotogd = $obImagem->getNovoNome();

        $obImagem->geraImagemEncoding(100, $dados->imagemcamera, '_pq');
        $dados->fotopq = $obImagem->getNovoNome();

        $obQuery = new QueryManager();

        $obQuery->selectDados("SELECT *FROM {$obQuery->getSchema("fotoscadastros")} f
								WHERE f.codcadastro = {$dados->codcadastro}
								LIMIT 1 ");

        $array = array();
        $array = $obQuery->getObjetoDados();

        if (isset($array[0]->codcadastro)) {
            $dados->codfotocadastro = $array[0]->codfotocadastro;
            $obImagem->deleteImgFile($array[0]->fotopq);
            $obImagem->deleteImgFile($array[0]->fotogd);
            $this->alterarDadosAMF($dados);
        } else {
            $obQuery->insertDados("
				INSERT INTO {$obQuery->getSchema("fotoscadastros")}(
				codcadastro,
				fotogd,
				fotopq
				)VALUES (
				{$dados->codcadastro},
				'{$dados->fotogd}',
				'{$dados->fotopq}')
				");
        }

    }

    public function alterarDadosAMF(FotosCadastrosVO $dados)
    {

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("ordem", $dados->ordem, QueryManager::$tipo_number, $this->emptyRec);

        if ($dados->fotocapa == 1) {

            $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);

            if (!empty($dados->title)) {
                $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char, $this->emptyRec);
            }

        } else {

            if (!empty($dados->title)) {

                $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char, $this->emptyRec);

            } else {

                $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char, $this->emptyRec);
                $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char, $this->emptyRec);
                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);

            }

        }

        $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        // se for capa
        if ($dados->fotocapa == 1) {

            if ($dados->codpublicacao > 0) {

                $obQuery = new QueryManager();
                $dados->fotocapa = 'null';
                $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);
                $obQuery->setFieldAndValueWhereCondition("codpublicacao", $dados->codpublicacao, QueryManager::$tipo_number);
                $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number, "!=");
                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());
            }

            if ($dados->codproduto > 0) {

                $obQuery = new QueryManager();
                $dados->fotocapa = 'null';
                $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);
                $obQuery->setFieldAndValueWhereCondition("codproduto", $dados->codproduto, QueryManager::$tipo_number);
                $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number, "!=");
                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());
            }

            if ($dados->codloja > 0) {

                $obQuery = new QueryManager();
                $dados->fotocapa = 'null';
                $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);
                $obQuery->setFieldAndValueWhereCondition("codloja", $dados->codloja, QueryManager::$tipo_number);
                $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number, "!=");
                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

            }
            // /throw new Exception($dados -> codnewsletter);

            if ($dados->codnewsletter > 0) {

                $obQuery = new QueryManager();
                $dados->fotocapa = 'null';
                $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);
                $obQuery->setFieldAndValueWhereCondition("codnewsletter", $dados->codnewsletter, QueryManager::$tipo_number);
                $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number, "!=");
                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());
            }

            if ($dados->codcheckinmercadoria > 0) {

                $obQuery = new QueryManager();
                $dados->fotocapa = 'null';
                $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);
                $obQuery->setFieldAndValueWhereCondition("codcheckinmercadoria", $dados->codcheckinmercadoria, QueryManager::$tipo_number);
                $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number, "!=");
                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());
            }

            if ($dados->codlead > 0) {

                $obQuery = new QueryManager();
                $dados->fotocapa = 'null';
                $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);
                $obQuery->setFieldAndValueWhereCondition("codlead", $dados->codlead, QueryManager::$tipo_number);
                $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number, "!=");
                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());
            }

            if ($dados->codfornecedor > 0) {

                $obQuery = new QueryManager();
                $dados->fotocapa = 'null';
                $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);
                $obQuery->setFieldAndValueWhereCondition("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number);
                $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number, "!=");
                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());
            }

            if ($dados->coddiretivaconversao > 0) {

                $obQuery = new QueryManager();
                $dados->fotocapa = 'null';
                $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);
                $obQuery->setFieldAndValueWhereCondition("coddiretivaconversao", $dados->coddiretivaconversao, QueryManager::$tipo_number);
                $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number, "!=");
                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

            }

            if ($dados->codnotificacao > 0) {

                $obQuery = new QueryManager();
                $dados->fotocapa = 'null';
                $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);
                $obQuery->setFieldAndValueWhereCondition("codnotificacao", $dados->codnotificacao, QueryManager::$tipo_number);
                $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number, "!=");
                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());
            }

            if ($dados->codcadastro > 0) {

                $obQuery = new QueryManager();
                $dados->fotocapa = 'null';
                $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number, $this->emptyRec);
                $obQuery->setFieldAndValueWhereCondition("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);
                $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number, "!=");
                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());
            }
        }

    }

    public function excluirFotosPorGrupo(FotosCadastrosVO $dados)
    {

        // lista registro para pegar os diretorio para excluir as imagens fisicamente
        $arrImg = $this->getImgToDeleteByGroup($dados);

        for ($i = 0; $i < getCounter($arrImg); $i++) {

            $obItem = $arrImg[$i];

            $this->deletaArquivoFisico($obItem->fotopq);
            $this->deletaArquivoFisico($obItem->fotogd);

            (new QueryManager())->deleteDados(" DELETE FROM {$this->getSchema("fotoscadastros")} WHERE codfotocadastro = {$obItem->codfotocadastro} ");

        }

        // if (!empty($dados->codcadastro)) {
        //     $sql .= " codcadastro = {$dados->codcadastro} ";
        // }

        // if (!empty($dados->codpublicacao)) {
        //     $sql .= " codpublicacao = {$dados->codpublicacao} ";
        // }

        // if (!empty($dados->codproduto)) {
        //     $sql .= " codproduto = {$dados->codproduto} ";
        // }

        // if (!empty($dados->coddiretivaconversao)) {
        //     $sql .= " coddiretivaconversao = {$dados->coddiretivaconversao} ";
        // }

        // if (!empty($dados->codevento)) {
        //     $sql .= " codevento = {$dados->codevento} ";
        // }

        // if (!empty($dados->codlead)) {
        //     $sql .= " codlead = {$dados->codlead} ";
        // }

        // if (!empty($dados->codnotificacao)) {
        //     $sql .= " codnotificacao = {$dados->codnotificacao} ";
        // }

        // $obQuery->deleteDados($sql);

    }

    public function deletarDadosAMF(FotosCadastrosVO $dados)
    {

        $obQuery = new QueryManager();

        // lista registro para pegar os diretorio para excluir as imagens fisicamente
        $arrImg = $this->getImgToDelete($dados);

        if (getCounter($arrImg) > 0) {
            $this->deletaArquivoFisico($arrImg[0]->fotopq);
            $this->deletaArquivoFisico($arrImg[0]->fotogd);
        }

        $sql = " DELETE FROM {$obQuery->getSchema("fotoscadastros")} WHERE codfotocadastro = {$dados->codfotocadastro} ";

        // if (!empty($dados->codcadastro)) {
        //     $sql .= " AND codcadastro = {$dados->codcadastro} ";
        // }

        // if (!empty($dados->codpublicacao)) {
        //     $sql .= " AND codpublicacao = {$dados->codpublicacao} ";
        // }

        // if (!empty($dados->codproduto)) {
        //     $sql .= " AND codproduto = {$dados->codproduto} ";
        // }

        // if (!empty($dados->codloja)) {
        //     $sql .= " AND codloja = {$dados->codloja} ";
        // }

        $obQuery->deleteDados($sql);

        $this->setLastImgLikeFront($dados);

        //return $obQuery->getObjetoDados();
    }

    public function definirImagemCapa(FotosCadastrosVO $dados)
    {

        $dados->mandatoryProp(array("codfotocadastro"));
        $dados->fotocapa = 1;

        $fotosCadastros = $this->queryManager->getRowByKey("fotoscadastros", "codfotocadastro", $dados->codfotocadastro);

        if ($fotosCadastros->getItem("codcadastro")) {
            $dados->codcadastro = $fotosCadastros->getItem("codcadastro");
        }

        if ($fotosCadastros->getItem("codpublicacao")) {
            $dados->codpublicacao = $fotosCadastros->getItem("codpublicacao");
        }

        if ($fotosCadastros->getItem("codproduto")) {
            $dados->codproduto = $fotosCadastros->getItem("codproduto");
        }

        if ($fotosCadastros->getItem("codloja")) {
            $dados->codloja = $fotosCadastros->getItem("codloja");
        }

        if ($fotosCadastros->getItem("codnotificacao")) {
            $dados->codnotificacao = $fotosCadastros->getItem("codnotificacao");
        }

        if ($fotosCadastros->getItem("coddiretivaconversao")) {
            $dados->coddiretivaconversao = $fotosCadastros->getItem("coddiretivaconversao");
        }

        if ($fotosCadastros->getItem("codcheckinmercadoria")) {
            $dados->codcheckinmercadoria = $fotosCadastros->getItem("codcheckinmercadoria");
        }

        if ($fotosCadastros->getItem("codlead")) {
            $dados->codlead = $fotosCadastros->getItem("codlead");
        }

        if ($fotosCadastros->getItem("codfornecedor")) {
            $dados->codfornecedor = $fotosCadastros->getItem("codfornecedor");
        }

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

    }

    public function alterarDescricao(FotosCadastrosVO $dados)
    {

        $dados->mandatoryProp(array("codfotocadastro", "title"));

        $fotosCadastros = $this->queryManager->getRowByKey("fotoscadastros", "codfotocadastro", $dados->codfotocadastro);

        if ($fotosCadastros->getItem("codpublicacao")) {
            $dados->codpublicacao = $fotosCadastros->getItem("codpublicacao");
        }

        if ($fotosCadastros->getItem("codproduto")) {
            $dados->codproduto = $fotosCadastros->getItem("codproduto");
        }

        if ($fotosCadastros->getItem("codloja")) {
            $dados->codloja = $fotosCadastros->getItem("codloja");
        }

        if ($fotosCadastros->getItem("codnotificacao")) {
            $dados->codnotificacao = $fotosCadastros->getItem("codnotificacao");
        }

        if ($fotosCadastros->getItem("coddiretivaconversao")) {
            $dados->coddiretivaconversao = $fotosCadastros->getItem("coddiretivaconversao");
        }

        if ($fotosCadastros->getItem("codlead")) {
            $dados->codlead = $fotosCadastros->getItem("codlead");
        }

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

    }

    /*
     *  VERIFICAS SE EXISTE ALGUMA IMAGEM COMO CAPA
     *  NÃO HAVENDO NENHUM IMAGEM COMO CAPA, VERIFICA SE
     *  EXISTE AO MENOS UMA IMAGEM AINDA, HAVENDO, SETA A ULTIMA
     *  CADASTRADA COMO CAPA
     */
    public function setLastImgLikeFront(FotosCadastrosVO $dados)
    {

        // ZERA A VARIAVEL PARA PEGAR TODOS
        // OS REGISTROS DA PUBLICAÇÃO
        $dados->codfotocadastro = 0;

        $arrFt = array();
        $arrFt = $this->listarDadosAMF($dados);

        $obQuery = new QueryManager();
        if (getCounter($arrFt) > 0) {

            // busca alguma com fotocapa = 1;
            $sql = " SELECT * FROM {$obQuery->getSchema("fotoscadastros")} WHERE 1=1 ";

            if (!empty($dados->codcadastro)) {
                $sql .= " AND codcadastro = {$dados->codcadastro} ";
            }

            if (!empty($dados->codpublicacao)) {
                $sql .= " AND codpublicacao = {$dados->codpublicacao} ";
            }

            if (!empty($dados->codproduto)) {
                $sql .= " AND codproduto = {$dados->codproduto} ";
            }

            if (!empty($dados->codlead)) {
                $sql .= " AND codlead = {$dados->codlead} ";
            }

            if (!empty($dados->codloja)) {
                $sql .= " AND codloja = {$dados->codloja} ";
            }

            $sql .= " AND fotocapa = 1 ";
            $sql .= " ORDER BY codfotocadastro DESC ";

            $arrFtTemp = array();
            $arrFtTemp = $obQuery->selectDados($sql);

            // se não houver nenhuma como capa,
            // entao pegue a primeira da lista para
            // definir como capa
            if (getCounter($arrFtTemp) == 0) {

                $obQuery = new QueryManager();

                $dados->codfotocadastro = $arrFt[0]->codfotocadastro;
                $dados->fotocapa = 1;

                $obQuery->setTable($obQuery->getSchema("fotoscadastros"));

                $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);

                if (!empty($dados->codcadastro)) {
                    $obQuery->setFieldAndValueWhereCondition("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);
                }

                if (!empty($dados->codpublicacao)) {
                    $obQuery->setFieldAndValueWhereCondition("codpublicacao", $dados->codpublicacao, QueryManager::$tipo_number);
                }

                if (!empty($dados->codproduto)) {
                    $obQuery->setFieldAndValueWhereCondition("codproduto", $dados->codproduto, QueryManager::$tipo_number);
                }

                if (!empty($dados->codlead)) {
                    $obQuery->setFieldAndValueWhereCondition("codlead", $dados->codlead, QueryManager::$tipo_number);
                }

                if (!empty($dados->codloja)) {
                    $obQuery->setFieldAndValueWhereCondition("codloja", $dados->codloja, QueryManager::$tipo_number);
                }

                $obQuery->setFieldAndValueWhereCondition("codfotocadastro", $dados->codfotocadastro, QueryManager::$tipo_number, "=");

                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

            }
        }

    }

    public function deletaArquivoFisico($path)
    {
        $value = DIRFOTOS . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $path;
        @unlink($value);
    }

    public function listToReport(FotosCadastrosVO $dados)
    {
        $sql = " SELECT * FROM {$this->getSchema("fotoscadastros")} WHERE 1=1 ";

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
        }

        $sql .= " ORDER BY coalesce(fotocapa,0) DESC, codfotocadastro ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // cadastra imagem selecionado;
    public function cadastraImgCadastros(FotosCadastrosVO $dados)
    {

        // verifica e seta foto capa
        $obQueryImg = new QueryManager();

        $sql = " SELECT * FROM {$obQueryImg->getSchema("fotoscadastros")}
				 WHERE codcadastro = {$dados->codcadastro}
				 AND fotocapa = 1 ";

        $obQueryImg->selectDados($sql);

        $dados->fotocapa = 0;
        if (!$obQueryImg->getObjetoDados()) {
            $dados->fotocapa = 1;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);
        //$obQuery -> setFieldAndValue("importado", $dados -> importado, QueryManager::$tipo_number);
        //$obQuery -> setFieldAndValue("fotocapa", $dados -> fotocapa, QueryManager::$tipo_number);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

        //

    }

    // cadastra imagem check-in
    public function cadastraImgCheckin(FotosCadastrosVO $dados)
    {
        $obQueryImg = new QueryManager();

        $sql = " SELECT * FROM {$obQueryImg->getSchema("fotoscadastros")} WHERE codcheckinmercadoria = {$dados->codcheckinmercadoria} AND fotocapa = 1 ";

        $obQueryImg->selectDados($sql);

        $dados->fotocapa = 0;
        if (!$obQueryImg->getObjetoDados()) {
            $dados->fotocapa = 1;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("codcheckinmercadoria", $dados->codcheckinmercadoria, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

        //

    }
    // cadastra imagem check-in
    public function cadastraImgLead(FotosCadastrosVO $dados)
    {
        $obQueryImg = new QueryManager();

        $sql = " SELECT * FROM {$obQueryImg->getSchema("fotoscadastros")} WHERE codlead = {$dados->codlead} AND fotocapa = 1 ";

        $obQueryImg->selectDados($sql);

        $dados->fotocapa = 0;
        if (!$obQueryImg->getObjetoDados()) {
            $dados->fotocapa = 1;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("codlead", $dados->codlead, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

        //

    }

    // cadastra imagem check-in
    public function cadastraImgFornecedor(FotosCadastrosVO $dados)
    {
        $obQueryImg = new QueryManager();

        $sql = " SELECT * FROM {$obQueryImg->getSchema("fotoscadastros")} WHERE codfornecedor = {$dados->codfornecedor} AND fotocapa = 1 ";

        $obQueryImg->selectDados($sql);

        $dados->fotocapa = 0;
        if (!$obQueryImg->getObjetoDados()) {
            $dados->fotocapa = 1;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("fotoscadastros"));
        $obQuery->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("fotogd", $dados->fotogd, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotopq", $dados->fotopq, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("fotocapa", $dados->fotocapa, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char);

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

        //

    }

    public function orderItem(FotosCadastrosVO $dados)
    {
        $dados->mandatoryProp(["codfotocadastro", "ordem"]);
        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);
    }

}
