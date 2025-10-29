<?php

class Files extends ADAO
{

    public function listarDadosAMF(FilesVO $dados = null)
    {

        $sql = "SELECT * FROM {$this->getSchema("files")} f WHERE 1=1 ";

        if ($dados->codfile) {
            $sql .= " AND f.codfile = {$dados->codfile} ";
        }

        if ($dados->codpublicacao) {
            $sql .= " AND f.codpublicacao = {$dados->codpublicacao} ";
        }

        if ($dados->codpedidovenda) {
            $sql .= " AND f.codpedidovenda = {$dados->codpedidovenda} ";
        }

        if ($dados->codnotificacao) {
            $sql .= " AND f.codnotificacao = {$dados->codnotificacao} ";
        }

        if (!empty($dados->codarquivoged)) {
            $sql .= " AND codarquivoged = {$dados->codarquivoged} ";
        }

        if ($dados->codnewsletter) {
            $sql .= " AND f.codnewsletter = {$dados->codnewsletter} ";
        }

        if ($dados->codproduto) {
            $sql .= " AND f.codproduto = {$dados->codproduto} ";
        }

        if ($dados->codprodutopedidovenda) {
            $sql .= " AND f.codprodutopedidovenda = {$dados->codprodutopedidovenda} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(FilesVO $dados)
    {
        // TODO Auto-generated method stub

        $sql = " SELECT * FROM {$this->getSchema("files")} f WHERE 1=1 ";

        $lock = true;

        if (!empty($dados->codfile)) {
            $sql .= " AND codfile = {$dados->codfile} ";
            $lock = false;
        }

        if (!empty($dados->codpublicacao)) {
            $sql .= " AND codpublicacao = {$dados->codpublicacao} ";
            $lock = false;
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
            $lock = false;
        }

        if (!empty($dados->codnotificacao)) {
            $sql .= " AND codnotificacao = {$dados->codnotificacao} ";
            $lock = false;
        }

        if (!empty($dados->codnewsletter)) {
            $sql .= " AND codnewsletter = {$dados->codnewsletter} ";
            $lock = false;
        }

        if (!empty($dados->codmovimentoepi)) {
            $sql .= " AND codmovimentoepi = {$dados->codmovimentoepi} ";
            $lock = false;
        }

        if (!empty($dados->codorcamentovenda)) {
            $sql .= " AND codorcamentovenda = {$dados->codorcamentovenda} ";
            $lock = false;
        }

        if (!empty($dados->codpedidovenda)) {
            $sql .= " AND codpedidovenda = {$dados->codpedidovenda} ";
            $lock = false;
        }

        if (!empty($dados->codticketatendimento)) {
            $sql .= " AND codticketatendimento = {$dados->codticketatendimento} ";
            $lock = false;
        }

        if (!empty($dados->codarquivoged)) {
            $sql .= " AND codarquivoged = {$dados->codarquivoged} ";
            $lock = false;
        }

        if (!empty($dados->codcheckinmercadoria)) {
            $sql .= " AND codcheckinmercadoria = {$dados->codcheckinmercadoria} ";
            $lock = false;
        }

        if (!empty($dados->codgatewaypagamento)) {
            $sql .= " AND codgatewaypagamento = {$dados->codgatewaypagamento} ";
            $lock = false;
        }

        if (!empty($dados->codavaliacaoindividual)) {
            $sql .= " AND codavaliacaoindividual = {$dados->codavaliacaoindividual} ";
            $lock = false;
        }

        if (!empty($dados->codavaliacaocoletiva)) {
            $sql .= " AND codavaliacaocoletiva = {$dados->codavaliacaocoletiva} ";
            $lock = false;
        }

        if (!empty($dados->codatendimentoclinico)) {
            $sql .= " AND codatendimentoclinico = {$dados->codatendimentoclinico} ";
            $lock = false;
        }

        if (!empty($dados->codprodutoprojeto)) {
            $sql .= " AND codprodutoprojeto = {$dados->codprodutoprojeto} ";
            $lock = false;
        }

        if (!empty($dados->codprodutopedidovenda)) {
            $sql .= " AND codprodutopedidovenda = {$dados->codprodutopedidovenda} ";
            $lock = false;
        }

        if ($lock) {
            $sql .= " AND f.codfile = 0 ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY codfile ASC ";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        //echo $sql;
        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getFileByName(FilesVO $dados)
    {

        $sql = "SELECT * FROM {$this->getSchema("files")} f WHERE 1=1 ";

        $locked = true;

        if (!empty($dados->link)) {
            $sql .= " AND f.link = '{$dados->link}' ";
            $locked = false;
        }

        if ($locked) {
            $sql .= " AND f.codfile = 0 ";
        }

        //echo $sql;
        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getFileByNameNearly(FilesVO $dados)
    {

        $sql = "SELECT * FROM {$this->getSchema("files")} f WHERE 1=1 ";

        $locked = true;

        if (!empty($dados->nome)) {
            $sql .= " AND f.nome ILIKE '%{$dados->nome}%' ";
            $locked = false;
        }

        if (!empty($dados->codpedidovenda)) {
            $sql .= " AND f.codpedidovenda = {$dados->codpedidovenda} ";
            $lock = false;
        }

        if (!empty($dados->codticketatendimento)) {
            $sql .= " AND f.codticketatendimento = {$dados->codticketatendimento} ";
            $lock = false;
        }

        if ($locked) {
            $sql .= " AND f.codfile = 0 ";
        }

        //echo $sql;
        parent::select($sql);

        return parent::getObjetoDados();
    }

    //cadastra imagem da webcam;
    public function inserirDadosAMF(FilesVO $dados)
    {

        $dados->mandatoryProp(array('nome', 'tamanho', 'link', 'tipo'));

        if (empty($dados->descricao)) {
            $dados->descricao = $dados->nome;
        }

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("files"));
        $obQuery->setFieldAndValue("codpublicacao", $dados->codpublicacao, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codnotificacao", $dados->codnotificacao, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codnewsletter", $dados->codnewsletter, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codmovimentoepi", $dados->codmovimentoepi, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codorcamentovenda", $dados->codorcamentovenda, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codpedidovenda", $dados->codpedidovenda, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codavaliacaoindividual", $dados->codavaliacaoindividual, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codticketatendimento", $dados->codticketatendimento, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codarquivoged", $dados->codarquivoged, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codcheckinmercadoria", $dados->codcheckinmercadoria, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codgatewaypagamento", $dados->codgatewaypagamento, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codavaliacaocoletiva", $dados->codavaliacaocoletiva, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codatendimentoclinico", $dados->codatendimentoclinico, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codprodutoprojeto", $dados->codprodutoprojeto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codprodutopedidovenda", $dados->codprodutopedidovenda, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("tipo", $dados->tipo, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("link", $dados->link, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("tamanho", $dados->tamanho, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("datacriacao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $obQuery->setFieldAndValue("horacriacao", $this->getCurrentTime(), QueryManager::$tipo_time);

        $obQuery->setReturningFields(array("codfile"), array("proximocodigo"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());

    }

    public function getFileToDelete(FilesVO $dados = null)
    {

        $dados->mandatoryProp(array('codfile'));

        $obQuery = new QueryManager();

        $sql = "SELECT * FROM {$obQuery->getSchema("files")} f WHERE ";

        //if (!empty($dados -> codfotocadastro)) {
        $sql .= " codfile = {$dados->codfile} ";
        //}

        // if (!empty($dados->codpublicacao)) {
        //     $sql .= " AND codpublicacao = {$dados->codpublicacao} ";
        // }

        // if (!empty($dados->codproduto)) {
        //     $sql .= " AND codproduto = {$dados->codproduto} ";
        // }

        // if (!empty($dados->codpedidvenda)) {
        //     $sql .= " AND codpedidvenda = {$dados->codpedidvenda} ";
        // }

        $obQuery->selectDados($sql);

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(FilesVO $dados)
    {

        $dados->mandatoryProp(array('codfile'));

        $obQuery = new QueryManager();

        $arrImg = $this->getFileToDelete($dados);

        if (getCounter($arrImg) > 0) {
            $this->deletaArquivoFisico($arrImg[0]->link);
        }

        $sql = " DELETE FROM {$obQuery->getSchema("files")} WHERE codfile = {$dados->codfile} ";

        $obQuery->deleteDados($sql);

        return $obQuery->getObjetoDados();
    }

    public function excluirFilesPorGrupo(FilesVO $dados)
    {

        $obQuery = new QueryManager();

        // lista registro para pegar os diretorio para excluir as imagens fisicamente
        $arrFiles = $this->getFilesToDeleteByGroup($dados);

        for ($i = 0; $i < getCounter($arrFiles); $i++) {
            $this->deletaArquivoFisico($arrFiles[$i]->link);
        }

        $sql = " DELETE FROM {$obQuery->getSchema("files")} WHERE  ";

        if (!empty($dados->codcadastro)) {
            $sql .= " codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codpublicacao)) {
            $sql .= " codpublicacao = {$dados->codpublicacao} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->coddiretivaconversao)) {
            $sql .= " coddiretivaconversao = {$dados->coddiretivaconversao} ";
        }

        if (!empty($dados->codnotificacao)) {
            $sql .= " codnotificacao = {$dados->codnotificacao} ";
        }

        if (!empty($dados->codevento)) {
            $sql .= " codevento = {$dados->codevento} ";
        }

        if (!empty($dados->codprodutopedidovenda)) {
            $sql .= " codprodutopedidovenda = {$dados->codprodutopedidovenda} ";
        }

        $obQuery->deleteDados($sql);

    }

    public function getFilesToDeleteByGroup(FilesVO $dados)
    {

        $obQuery = new QueryManager();

        $sql = "SELECT * FROM {$obQuery->getSchema("files")} f WHERE ";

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

        $obQuery->selectDados($sql);

        return $obQuery->getObjetoDados();
    }

    public function deletaArquivoFisico($path)
    {
        $value = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $path;
        @unlink($value);
    }

    public function copiaArquivoFisico($path)
    {
        $path_from = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $path;

        $arrPath = explode(".", $path);
        $extension = $arrPath[1];

        $new_name = (uniqid() . "." . $extension);
        $path_to = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $new_name;

        if (!copy($path_from, $path_to)) {
            throw new SequenceException("Falha ao copiar arquivo {$path_from}. ");
        }

        return $new_name;
    }

    public function listToApi(FilesVO $dados)
    {
        $sql = " SELECT f.codfile AS id,
                    f.*
                FROM {$this->getSchema("files")} f WHERE 1=1 ";

        $lock = true;

        if (!empty($dados->codfile)) {
            $sql .= " AND codfile = {$dados->codfile} ";
            $lock = false;
        }

        if (!empty($dados->codpublicacao)) {
            $sql .= " AND codpublicacao = {$dados->codpublicacao} ";
            $lock = false;
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
            $lock = false;
        }

        if (!empty($dados->codnotificacao)) {
            $sql .= " AND codnotificacao = {$dados->codnotificacao} ";
            $lock = false;
        }

        if (!empty($dados->codnewsletter)) {
            $sql .= " AND codnewsletter = {$dados->codnewsletter} ";
            $lock = false;
        }

        if (!empty($dados->codmovimentoepi)) {
            $sql .= " AND codmovimentoepi = {$dados->codmovimentoepi} ";
            $lock = false;
        }

        if (!empty($dados->codorcamentovenda)) {
            $sql .= " AND codorcamentovenda = {$dados->codorcamentovenda} ";
            $lock = false;
        }

        if (!empty($dados->codpedidovenda)) {
            $sql .= " AND codpedidovenda = {$dados->codpedidovenda} ";
            $lock = false;
        }

        if (!empty($dados->codticketatendimento)) {
            $sql .= " AND codticketatendimento = {$dados->codticketatendimento} ";
            $lock = false;
        }

        if (!empty($dados->codarquivoged)) {
            $sql .= " AND codarquivoged = {$dados->codarquivoged} ";
            $lock = false;
        }

        if (!empty($dados->codcheckinmercadoria)) {
            $sql .= " AND codcheckinmercadoria = {$dados->codcheckinmercadoria} ";
            $lock = false;
        }

        if (!empty($dados->codgatewaypagamento)) {
            $sql .= " AND codgatewaypagamento = {$dados->codgatewaypagamento} ";
            $lock = false;
        }

        if (!empty($dados->codavaliacaoindividual)) {
            $sql .= " AND codavaliacaoindividual = {$dados->codavaliacaoindividual} ";
            $lock = false;
        }

        if (!empty($dados->codavaliacaocoletiva)) {
            $sql .= " AND codavaliacaocoletiva = {$dados->codavaliacaocoletiva} ";
            $lock = false;
        }

        if ($lock) {
            $sql .= " AND f.codfile = 0 ";
        }

        $sql .= " ORDER BY codfile ASC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        //echo $sql;
        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function alterarDadosAMF(FilesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("files"));
        $obQuery->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValueWhereCondition("codfile", $dados->codfile, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

    }

    public function transfer(FilesVO $dados)
    {

        $dados->mandatoryProp(array("codfile", "genericfield", "genericid"));

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("files"));
        $obQuery->setFieldAndValue($dados->genericfield, $dados->genericid, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValueWhereCondition("codfile", $dados->codfile, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

    }

    public function alterarDescricao(FilesVO $dados)
    {

        $dados->mandatoryProp(array("codfile", "descricao"));

        $files = $this->queryManager->getRowByKey("files", "codfile", $dados->codfile);

        // if ($fotosCadastros->getItem("codpublicacao")) {
        //     $dados->codpublicacao = $fotosCadastros->getItem("codpublicacao");
        // }

        // if ($fotosCadastros->getItem("codproduto")) {
        //     $dados->codproduto = $fotosCadastros->getItem("codproduto");
        // }

        // if ($fotosCadastros->getItem("codloja")) {
        //     $dados->codloja = $fotosCadastros->getItem("codloja");
        // }

        // if ($fotosCadastros->getItem("codnotificacao")) {
        //     $dados->codnotificacao = $fotosCadastros->getItem("codnotificacao");
        // }

        // if ($fotosCadastros->getItem("coddiretivaconversao")) {
        //     $dados->coddiretivaconversao = $fotosCadastros->getItem("coddiretivaconversao");
        // }

        // if ($fotosCadastros->getItem("codlead")) {
        //     $dados->codlead = $fotosCadastros->getItem("codlead");
        // }

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

    }

}
