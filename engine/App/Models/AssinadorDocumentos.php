<?php

class AssinadorDocumentos extends ADAO
{

    public function listarDadosAMF(AssinadorDocumentosVO $dados = null)
    {

        $sql = " SELECT
                 * FROM {$this->getSchema("assinadordocumentos")}
                 WHERE 1=1 ";

        if (!empty($dados->id)) {
            $sql .= " AND id = '{$dados->id}' ";
        }

        $sql .= " ORDER BY horacriacao ASC, horacriacao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(AssinadorDocumentosVO $dados = null)
    {

        $dados->mandatoryProp(array("modulo", "codmodulo", "codfileoriginal", "descricao"));

        $this->setTable($this->getSchema("assinadordocumentos"));
        $this->setFieldAndValue("id", $this->compositeToken(), QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codfileoriginal", $dados->codfileoriginal, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datacriacao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setFieldAndValue("horacriacao", $this->getCurrentTime(), QueryManager::$tipo_time);
        $this->setFieldAndValue("modulo", $dados->modulo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codmodulo", $dados->codmodulo, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("codusuario", $dados->codusuario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setReturningFields(array("id"), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());

    }

    public function alterarDadosAMF(AssinadorDocumentosVO $dados)
    {

        $this->setTable($this->getSchema("assinadordocumentos"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codfileassinado", $dados->codfileassinado, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("protocolo", $dados->protocolo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("estrutura", $dados->estrutura, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataconfirmacao", $dados->dataconfirmacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaconfirmacao", $dados->horaconfirmacao, QueryManager::$tipo_time, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("id", $dados->id, QueryManager::$tipo_char);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(AssinadorDocumentosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new AssinadorDocumentosVO();
                $vo->id = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(AssinadorDocumentosVO $dados)
    {

        $dados->mandatoryProp(array("id"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('assinadordocumentos')}
								  WHERE id = '{$dados->id}' ");

    }

    /**
     * Load all records
     */
    public function getAll(AssinadorDocumentosVO $dados = null)
    {

        $sql = " SELECT * " . $this->getFilter($dados);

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

    public function toggleInativar(AssinadorDocumentosVO $dados)
    {
        $dados->mandatoryProp(["id", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("assinadordocumentos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("id", $dados->id, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(AssinadorDocumentosVO $dados = null)
    {

        $sql = " SELECT count(id) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(AssinadorDocumentosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('assinadordocumentos')}
	            WHERE 1=1 ";

        if (!empty($dados->id)) {
            $sql .= " AND id = '{$dados->id}' ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
            // $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        return $sql;

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(AssinadorDocumentosVO $dados)
    {

        $model = new AssinadorDocumentos();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->id)) {
            $dados->mandatoryProp(array("descricao"));
            $model->lastOperation = QueryManager::$insert_op;
            $dados->id = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

    public function listDocumentsToSign(AssinadorDocumentosVO $dados = null)
    {

        $sql = " SELECT
                 * FROM {$this->getSchema("assinadordocumentos")}
                 WHERE protocolo is null ";

        // if (!empty($dados->id)) {
        //     $sql .= " AND id = {$dados->id} ";
        // }

        $sql .= " ORDER BY datacriacao ASC ";

        $sql .= " LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getAuth()
    {

        $jsonAuth = $this->getValParameter("autenticacaoapiassinador");

        $objAuth = new stdClass();

        if (!empty($jsonAuth)) {

            $objAuth = $this->jsonDecodeTools($jsonAuth);

            if (!isset($objAuth->key) || empty($objAuth->key)) {
                throw new SequenceException("Sem Chave de autenticacao");
            }

            if (!isset($objAuth->token) || empty($objAuth->token)) {
                throw new SequenceException("Sem Tocken de autenticacao");
            }

            return $objAuth;
        }

        throw new SequenceException("Sem parametro de autenticacao");

    }

    public function enviarDocumentoAssinatura(AssinadorDocumentosVO $dados)
    {

        try {

            $dados->mandatoryProp(array("id"));

            $uuid_folder = "";
            $uuid_safe = "";
            $arr_sign = [];
            $msg_document = "Olá, assine o documento enviado pelo Sequence Web";

            $assinadordocumento = (new AssinadorDocumentos())->row("assinadordocumentos", "id", $dados->id);

            $file = (new Files())->row("files", "codfile", $assinadordocumento->get("codfileoriginal"));

            $link = (DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $file->get("link"));

            if (!file_exists($link)) {
                throw new SequenceException("Arquivo não localizado no diretório");
            }

            $objAuth = $this->getAuth();
            $autenticacao = new \AssinadoresApi\models\Autenticacao($objAuth->token, $objAuth->key, $objAuth->env);

            // Função do usuário
            $func = $this->getUserFunction("assdoc002");

            if (!empty($func)) {
                eval("{$func};");
            }

            $modelDocumento = new \AssinadoresApi\models\Documento();
            $modelDocumento->base64_binary_file = base64_encode(file_get_contents($link));
            //$modelDocumento->uuid_folder = "df768cd6-0808-44ee-b677-06fbc0d8d68b";
            $modelDocumento->uuid_folder = $uuid_folder;
            $modelDocumento->mime_type = "application/pdf";
            $modelDocumento->name = $file->get("descricao");

            $documentoReq = new \AssinadoresApi\libs\d4sign\Documento($autenticacao);
            //$resultDoc = $documentoReq->uploadbinary($modelDocumento, "1dddcee7-d13d-4fdc-9afe-03a49fcd8001");
            $resultDoc = $documentoReq->uploadbinary($modelDocumento, $uuid_safe);

            if ($resultDoc->message != "success") {
                throw new SequenceException($result->message);
            }

            $signatariosCollection = new \AssinadoresApi\collections\SignatariosCollection();

            //$signatario = new \AssinadoresApi\models\Signatario();
            // $signatario->email = "rodrigowerlin@gmail.com";
            // $signatario->act = 1;
            // $signatario->foreign = 0;
            // $signatario->certificadoicpbr = 0;
            // $signatario->assinatura_presencial = 0;
            // $signatario->docauth = 0;
            // $signatario->docauthandselfie = 0;
            // $signatario->embed_methodauth = "email";
            // $signatario->embed_smsnumber = "";
            // $signatario->upload_allow = 0;
            // $signatario->upload_obs = "Contrato Social e Conta de Luz";
            // //$signatario->whatsapp_number = "+5554993260043";
            // $signatario->auth_pix_nome = "Rodrigo";

            foreach ($arr_sign as $key => $sign) {
                $signatariosCollection->adicionar($sign);
            }

            $signatarioReq = new \AssinadoresApi\libs\d4sign\Signatarios($autenticacao);
            $signatarioReq->createlist($signatariosCollection, $resultDoc->uuid);

            $modelDocumento = new \AssinadoresApi\models\Documento();
            $modelDocumento->message = $msg_document;
            $modelDocumento->skip_email = 0;
            $modelDocumento->workflow = 0;

            $documentoReq = new \AssinadoresApi\libs\d4sign\Documento($autenticacao);
            $resultSent = $documentoReq->sendtosigner($modelDocumento, $resultDoc->uuid);

            $assinadorDocumentosVO = new AssinadorDocumentosVO();
            $assinadorDocumentosVO->id = $dados->id;
            $assinadorDocumentosVO->protocolo = $resultDoc->uuid;
            $assinadorDocumentosVO->mensagem = "Documento enviado para assinatura.";
            //$assinadorDocumentosVO->url = get_route("webhookAssinador", ["lg" => base64_encode($this->getCodEmpresa()), "api" => "d4sign"]);
            $assinadorDocumentosVO->url = API_BASE_URL . base64_encode($this->getCodEmpresa()) . "/webhooks/assinador/d4sign";

            $documentoReq = new \AssinadoresApi\libs\d4sign\Documento($autenticacao);
            $documentoReq->webhook($modelDocumento, $resultDoc->uuid, $assinadorDocumentosVO->url);

            $assinadorDocumentos = new AssinadorDocumentos();
            $assinadorDocumentos->insertNewBlock($assinadorDocumentosVO);

            return $assinadorDocumentosVO;

        } catch (\Exception $e) {
            throw new SequenceException($e->getMessage());
        }

    }

    public function registrarDocumentoAssinado(AssinadorDocumentosVO $dados)
    {

        $dados->mandatoryProp(array("protocolo"));

        $file_size = '5M';

        $assinadordocumento = (new AssinadorDocumentos())->row("assinadordocumentos", "protocolo", $dados->protocolo);

        $objAuth = $this->getAuth();
        $autenticacao = new \AssinadoresApi\models\Autenticacao($objAuth->token, $objAuth->key, $objAuth->env);

        $documentoReq = new \AssinadoresApi\libs\d4sign\Documento($autenticacao);
        $resultDown = $documentoReq->download(new \AssinadoresApi\models\Documento(), $dados->protocolo);

        if (empty($resultDown->url)) {
            throw new SequenceException("Não encontrado URL do arquivo");
        }

        // lê o arquivo e baixa para temp.
        $file = $this->saveFileFromUrl($resultDown->url);

        // verifica tamanho do arquivo
        if ($this->checkFileSize($file->getSize(), $file_size) == false) {
            throw new SequenceException("O arquivo enviado deve ser menor que {$file_size} para o campo: " . $key);
        }

        // Colocar o arquivo baixado na pasta de files
        $name = $file->getName() . "_ass_" . $dados->protocolo . "." . $file->getExtension();
        $new_dir = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR;

        if ($file->copyFile($new_dir . $name)) {

            $obFilesVO = new FilesVO();

            if ($assinadordocumento->get("modulo") == ADAO::MODULO_PEDIDO_VENDAS) {
                $obFilesVO->codpedidovenda = $assinadordocumento->get("codmodulo");
            }

            if ($assinadordocumento->get("modulo") == ADAO::MODULO_TICKETS_ATENDIMENTO) {
                $obFilesVO->codticketatendimento = $assinadordocumento->get("codmodulo");
            }

            $obFilesVO->nome = $resultDown->name . " - Assinado";
            $obFilesVO->tipo = $file->getExtension();
            $obFilesVO->tamanho = $file->getSize();
            $obFilesVO->link = $name;

            $obFiles = new Files();
            $obFilesDAO = $obFiles->inserirDadosAMF($obFilesVO);

            $assinadorDocumentosVO = new AssinadorDocumentosVO();
            $assinadorDocumentosVO->id = $assinadordocumento->get("id");
            $assinadorDocumentosVO->codfileassinado = $obFilesDAO->proximocodigo;
            $assinadorDocumentosVO->dataconfirmacao = $this->getCurrentDate();
            $assinadorDocumentosVO->horaconfirmacao = $this->getCurrentTime();
            $assinadorDocumentosVO->mensagem = "Documento Assinado";

            $assinadorDocumentos = new AssinadorDocumentos();
            $assinadorDocumentos->insertNewBlock($assinadorDocumentosVO);

            return $assinadorDocumentosVO;

        } else {
            throw new SequenceException("Arquivo não pode ser copiado.");
        }

    }

}
