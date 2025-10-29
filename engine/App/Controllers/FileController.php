<?php

use Slim\Http\Request;
use Slim\Http\Response;

class FileController extends Controller
{

    /* descadastra o email da lista de mailing */
    public function getFile(Request $request, Response $response)
    {

        try {

            $this->initApiValidations($request, $response);

            /**
             * Atribuindo valores ao aobjeto VO
             */

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**********************
             *  RESGATA PARAMETROS FILTROS
             *********************/
            $filesVO = new FilesVO();
            $filesVO->codfile = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfile");
            $filesVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
            $filesVO->codpublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpublicacao");
            $filesVO->link = $this->getObjectElementByProperty($this->json_parsed->filter_params, "filename");

            $arr_result_file = array();

            /**
             * Não consulta banco, apenas busca pelo nome do arquivo
             */
            if (!empty($filesVO->link)) {

                // Pasta para o susbdiretório dos arquivos
                // Para que cliente que utilizam tabelas genéricas e possuiem uma estrutura particular
                // dentro do repositório de arquivos
                $folder = $this->getObjectElementByProperty($this->json_parsed->filter_params, "folder");

                $link = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $filesVO->link;

                // capitura mime do arquivo
                $fileClass = new FileClass($link);

                $arr_result_file = array((object) array("mime_type" => $fileClass->getMime(), "nome" => $filesVO->link, "file_b64" => base64_encode(file_get_contents($link))));

            } else {

                /**********************
                 *  RESGATA PARAMETROS
                 *********************/
                $files = new Files();
                $files->listToServices($filesVO);

                if (getCounter($files->result) == 0) {
                    throw new SequenceException("Arquivo não localizado no banco.");
                }

                $link = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $files->result[0]->link;

                // capitura mime do arquivo
                $fileClass = new FileClass($link);

                $files->result[0]->mime_type = $fileClass->getMime();
                $files->result[0]->file_b64 = base64_encode(file_get_contents($link));

                $arr_result_file = $files->result;

            }

            if (!file_exists($link)) {
                throw new SequenceException(PHP_EOL . "Arquivo não localizado no diretório.");
            }

            $this->data = $this->paginations($arr_result_file);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {

            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);
    }

    public function getFileInJson(Request $request, Response $response, $args)
    {

        try {

            //    $this -> initApiValidations($request, $response);

            // É enecessário autenticação pelo fato de que pode ser um request externo
            if ($this->getVal($args, 'lg')) {
                $this->authStore($this->getVal($args, 'lg'), true);
            }

            /**
             * Atribuindo valores ao aobjeto VO
             */

            /**********************
             *  RESGATA PARAMETROS FILTROS
             *********************/
            $filesVO = new FilesVO();
            $filesVO->link = trim($this->getVal($args, 'link'));

            /**********************
             *  RESGATA PARAMETROS
             *********************/
            $files = new Files();
            $files->getFileByName($filesVO);

            if (getCounter($files->result) == 0) {
                throw new SequenceException("Arquivo não localizado no banco");
            }

            $link = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $files->result[0]->link;

            if (!file_exists($link)) {
                throw new SequenceException(PHP_EOL . "Arquivo não localizado no diretório");
            }

            // capitura mime do arquivo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $files->result[0]->mime_type = finfo_file($finfo, $link);
            finfo_close($finfo);

            if ($files->get('tipo') == "svg") {
                $files->set('mime_type', 'image/svg+xml');
            }

            $this->data = $files->result[0];

        } catch (SequenceException $e) {

            return $response->withJson($e->getMessage(), 400);

        }

        return $response->withJson($this->data, 200);
    }

    /* get file mimed on response request*/
    public function fileReady(Request $request, Response $response, $args)
    {

        try {

            //    $this -> initApiValidations($request, $response);

            // É enecessário autenticação pelo fato de que pode ser um request externo
            if ($this->getVal($args, 'lg')) {
                $this->authStore($this->getVal($args, 'lg'), true);
            }

            /**
             * Atribuindo valores ao aobjeto VO
             */

            /**********************
             *  RESGATA PARAMETROS FILTROS
             *********************/
            $filesVO = new FilesVO();
            $filesVO->codfile = (int) $this->getVal($args, 'id');

            /**********************
             *  RESGATA PARAMETROS
             *********************/
            $files = new Files();
            $files->listToServices($filesVO);

            if (getCounter($files->result) == 0) {
                throw new SequenceException("Arquivo não localizado no banco");
            }

            $link = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $files->result[0]->link;

            if (!file_exists($link)) {
                throw new SequenceException(PHP_EOL . "Arquivo não localizado no diretório");
            }

            // capitura mime do arquivo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $files->result[0]->mime_type = finfo_file($finfo, $link);
            finfo_close($finfo);

            if ($files->get('tipo') == "svg") {
                $files->set('mime_type', 'image/svg+xml');
            }

            $response->write(file_get_contents($link));
            return $response->withHeader('Content-Type', $files->get('mime_type'))
                ->withHeader('Content-Length', filesize($link))
                ->withHeader('Content-Description', 'File Transfer')
                ->withHeader('Content-Transfer-Encoding', 'binary')
                ->withHeader('Content-Disposition', 'attachment; filename="' . $files->getItemNew('nome') . '"')
                ->withHeader('Expires', '0')
                ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
                ->withHeader('Pragma', 'public');

            //
            // return $response->withHeader('Content-Type', 'application/force-download')
            // ->withHeader('Content-Type', 'application/octet-stream')
            // ->withHeader('Content-Type', 'application/download')
            // ->withHeader('Content-Description', 'File Transfer')
            // ->withHeader('Content-Transfer-Encoding', 'binary')
            // ->withHeader('Content-Disposition', 'attachment; filename="' . basename($file) . '"')
            // ->withHeader('Expires', '0')
            // ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            // ->withHeader('Pragma', 'public')
            // ->withBody($stream);

        } catch (SequenceException $e) {

            return $response->write($e->getMessage());

        }

    }

    /* get icon mimed on response request*/
    public function iconReady(Request $request, Response $response, $args)
    {

        try {

            // É enecessário autenticação pelo fato de que pode ser um request externo
            if ($this->getVal($args, 'lg')) {
                $this->authStore($this->getVal($args, 'lg'), true);
            }

            $icon = $this->getVal($args, 'icon');

            $link = DIRFILES . "icons" . DIRECTORY_SEPARATOR . $icon;

            if (!file_exists($link)) {
                throw new SequenceException(PHP_EOL . "Arquivo não localizado no diretório de icones");
            }

            // capitura mime do arquivo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $link);
            finfo_close($finfo);

            $response->write(file_get_contents($link));
            return $response->withHeader('Content-Type', $mime_type)
                ->withHeader('Content-Length', filesize($link))
                ->withHeader('Content-Description', 'File Transfer')
                ->withHeader('Content-Transfer-Encoding', 'binary')
            //->withHeader('Content-Disposition', 'attachment; filename="' . $icon)
                ->withHeader('Expires', '0')
                ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
                ->withHeader('Pragma', 'public');

        } catch (SequenceException $e) {

            return $response->write($e->getMessage());

        }

    }

    /**
     * Tratamento de upload de files
     */
    public function upload(Request $request, Response $response)
    {

        $this->initApiValidations($request, $response);

        $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        try {

            //********************************************
            //**** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
            //********************************************
            $obQuery = new QueryManager();
            //$obQuery = new QueryManager($servidorVO);
            $obQuery->strartTransaction(__METHOD__);

            /**
             * Tratamento de files das publicacoes
             */
            if (isset($_FILES['filesSite'])) {

                $obFilesVO = new FilesVO();
                $obFilesVO->codpublicacao = $this->getVal($this->body, 'codigo', true);

                $obImag = new Imagens('filesSite');

                if (!empty($obFilesVO->codpublicacao)) {

                    $obImag->carregaFiles('_fl_' . $obFilesVO->codpublicacao, DIRFILES, ConexaoPadrao::getSchema());

                    $obFilesVO->link = $obImag->getNovoNome();
                    $obFilesVO->nome = $obImag->getName();
                    $obFilesVO->tamanho = $obImag->getTamanho();
                    $obFilesVO->tipo = $obImag->getMime();

                    $obFiles = new Files();
                    $obFiles->inserirDadosAMF($obFilesVO);
                }
            }

            /**
             * Tratamento de files dos produtos
             */
            if (isset($_FILES['filesProdutos'])) {

                $obFilesVO = new FilesVO();
                $obFilesVO->codproduto = $this->getVal($this->body, 'codigo', true);

                $obImag = new Imagens('filesProdutos');

                if (!empty($obFilesVO->codproduto)) {

                    $obImag->carregaFiles('_fl_' . $obFilesVO->codproduto, DIRFILES, ConexaoPadrao::getSchema());

                    $obFilesVO->link = $obImag->getNovoNome();
                    $obFilesVO->nome = $obImag->getName();
                    $obFilesVO->tamanho = $obImag->getTamanho();
                    $obFilesVO->tipo = $obImag->getMime();

                    $obFiles = new Files();
                    $obFiles->inserirDadosAMF($obFilesVO);
                }
            }

            /**
             * Tratamento de files das notificações
             */
            if (isset($_FILES['filesNotificacoes'])) {

                $obFilesVO = new FilesVO();
                $obFilesVO->codnotificacao = $this->getVal($this->body, 'codigo', true);

                $obImag = new Imagens('filesNotificacoes');

                if (!empty($obFilesVO->codnotificacao)) {

                    $obImag->carregaFiles('_fl_' . $obFilesVO->codnotificacao, DIRFILES, ConexaoPadrao::getSchema());

                    $obFilesVO->link = $obImag->getNovoNome();
                    $obFilesVO->nome = $obImag->getName();
                    $obFilesVO->tamanho = $obImag->getTamanho();
                    $obFilesVO->tipo = $obImag->getMime();

                    $obFiles = new Files();
                    $obFiles->inserirDadosAMF($obFilesVO);
                }
            }

            /**
             * Tratamento de files das newsletters
             */
            if (isset($_FILES['filesNewsletters'])) {

                $obFilesVO = new FilesVO();
                $obFilesVO->codnewsletter = $this->getVal($this->body, 'codigo', true);

                $obImag = new Imagens('filesNewsletters');

                if (!empty($obFilesVO->codnewsletter)) {

                    $obImag->carregaFiles('_fl_' . $obFilesVO->codnewsletter, DIRFILES, ConexaoPadrao::getSchema());

                    $obFilesVO->link = $obImag->getNovoNome();
                    $obFilesVO->nome = $obImag->getName();
                    $obFilesVO->tamanho = $obImag->getTamanho();
                    $obFilesVO->tipo = $obImag->getMime();

                    $obFiles = new Files();
                    $obFiles->inserirDadosAMF($obFilesVO);
                }
            }

            if ($this->getVal($this->body, 'operation')) {

                $fileImportManager = new FileImportManager();

                $opt = $fileImportManager->getPost('operation');

                if (!is_null($opt)) {

                    switch ($opt) {

                        case 'cert':

                            $utilsNfe = new UtilsNfe();

                            // importa e cria os caminhos
                            $arrFiles = $fileImportManager->setTempCopy($utilsNfe->getPaths(UtilsNfe::$TYPE_PATH_CERT, $obQuery->getSchema()));

                            for ($i = 0; $i < getCounter($fileImportManager->new_name_files); $i++) {
                                $certificadosVO = new CertificadosVO();
                                $certificadosVO->codcertificado = $fileImportManager->getPost("codcertificado");
                                $certificadosVO->codloja = $fileImportManager->getPost("codloja");
                                $certificadosVO->pin = $fileImportManager->getPost("pin");
                                $certificadosVO->path = $fileImportManager->getDir();
                                //$certificadosVO -> certname = "e82d8114daac55df393fd85475ec744049786b80.pfx";

                                $certificadosVO->certname = $fileImportManager->new_name_files[$i];

                                $certificados = new Certificados();
                                $certificados->getExtractCertInServer($certificadosVO);

                            }

                            break;
                    }

                } else {
                    // metodo antigo de importacao de planilhasa
                    //throw new Exception($_POST['codtabela']);

                    $import = new ExcelImportClass($_FILES['xmlFile']['tmp_name'], $_POST['codtabela']);

                    $import->importTabelasGenericas($_POST['tabela']);
                }
            }

            //********************************************
            //**** CONFIRMA ALTERAÇÕES DOS DADOS NO BANCO
            //********************************************
            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (Exception $e) {
            echo $e->getMessage();
        }

    }

    /**
     * Tratamento de upload de files isolados base64 (tabelas genéricas)
     */
    public function setFilesBase64(Request $request, Response $response)
    {

        $file_size = '5M';

        try {

            $this->initApiValidations($request, $response);

            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            for ($i = 0; $i < getCounter($this->json_parsed->files); $i++) {

                $filesVO = new FilesVO();
                $filesVO->nome = trim($this->getObjectElementByProperty($this->json_parsed->files[$i], "nome"));
                $base64 = $this->getObjectElementByProperty($this->json_parsed->files[$i], "base64", true);

                /**
                 * tratamento para arquivos base64
                 * se não estiver vazio, pode ser base64
                 */

                // testa tamanho
                if (strlen($base64) > $this->return_bytes($file_size)) {
                    throw new SequenceException("A string base64 excede o tamanho de {$file_size} ");
                }

                $file = $this->saveBase64AsFile($base64);

                // verifica typo de arquivos
                // if ($this -> checkAllowedFileType($this -> explodeNoEmptyValue($modelCamposTabelasGenericas -> getItemNew('opcoes', $i)), $file -> getExtension()) == false) {
                //     throw new SequenceException("O arquivo enviado o mime type: {$file->getMime()}, que resulta em: {$file->getExtension()}, e este tipo não é permitido para o campo: " . $key);
                // }

                // verifica tamanho do arquivo
                if ($this->checkFileSize($file->getSize(), $file_size) == false) {
                    throw new SequenceException("O arquivo enviado deve ser menor que {$file_size} para o campo: " . $key);
                }

                // não informado nome, utilizará nome automático
                if (empty($filesVO->nome)) {
                    $filesVO->nome = $file->getName() . $file->getExtension();
                }

                $new_dir = (DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $filesVO->nome);

                if (!$file->copyFile($new_dir)) {
                    throw new SequenceException("Não foi possível copiar arquivo {$filesVO->nome} para o diretório do sistema.");
                }

                // limpa o conteúdo, para não retornar muitos dados base64
                $this->json_parsed->files[$i]->base64 = "";

            }

            $this->data = $this->paginations($this->json_parsed->files);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    public function file(Request $request, Response $response, $args)
    {
        try {
            $filesVO = new FilesVO();
            $filesVO->codfile = (int) $this->getVal($args, 'codfile');
            $files = new Files();
            $files->listToServices($filesVO);

            if (getCounter($files->result) == 0) {
                throw new SequenceException("Arquivo não localizado no banco");
            }

            $link = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $files->result[0]->link;

            /*if (!file_exists($link)) {
            throw new SequenceException(PHP_EOL . "Arquivo não localizado no diretório");
            }*/

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $files->result[0]->mime_type = finfo_file($finfo, $link);
            finfo_close($finfo);

            $response->write(file_get_contents($link));
            return $response->withHeader('Content-Type', $files->get('mime_type'))
                ->withHeader('Content-Length', $files->get('tamanho'))
                ->withHeader('Content-Description', 'File Transfer')
                ->withHeader('Content-Transfer-Encoding', 'binary')
                ->withHeader('Content-Disposition', 'attachment; filename="' . $files->getItemNew('nome'))
                ->withHeader('Expires', '0')
                ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
                ->withHeader('Pragma', 'public');

        } catch (SequenceException $e) {
            return $response->write($e->getMessage());

        }

    }

    public function fileView(Request $request, Response $response, $args)
    {
        try {
            $filesVO = new FilesVO();
            $filesVO->codfile = (int) $this->getVal($args, 'codfile');
            $files = new Files();
            $files->listToServices($filesVO);

            if (getCounter($files->result) == 0) {
                throw new SequenceException("Arquivo não localizado no banco");
            }

            $link = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $files->result[0]->link;

            $finfo = finfo_open(FILEINFO_MIME_TYPE);

            if ($files->result[0]->tipo == "pdf") {
                $files->result[0]->mime_type = "application/pdf";
            } else {
                $files->result[0]->mime_type = finfo_file($finfo, $link);
            }

            finfo_close($finfo);

            $response->write(file_get_contents($link));
            return $response->withHeader('Content-Type', $files->get('mime_type'))
                ->withHeader('Content-Length', $files->get('tamanho'))
                ->withHeader('Content-Disposition', 'inline; filename="' . $files->getItemNew('nome'))
                ->withHeader('Expires', '0')
                ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
                ->withHeader('Pragma', 'public')
                ->withHeader('access-control-allow-origin', '*');

        } catch (SequenceException $e) {
            return $response->write($e->getMessage());

        }

    }

}
