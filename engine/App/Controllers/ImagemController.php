<?php

use Slim\Http\Request;
use Slim\Http\Response;

class ImagemController extends Controller
{

    /* Retorna imagem em base64 em estrutura JSON */
    public function getImg(Request $request, Response $response)
    {

        try {

            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**********************
             *  RESGATA PARAMETROS FILTROS
             *********************/

            /**
             * Atribuindo valores ao aobjeto VO
             */
            $obFotoCadastrosVO = new FotosCadastrosVO();
            $obFotoCadastrosVO->codfotocadastro = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfotocadastro");
            $obFotoCadastrosVO->codproduto = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
            $obFotoCadastrosVO->codpublicacao = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpublicacao");
            $obFotoCadastrosVO->codnewsletter = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codnewsletter");
            $obFotoCadastrosVO->codnotificacao = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codnotificacao");

            /**********************
             *  RESGATA PARAMETROS TAMANHOS
             *********************/
            $tam = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tm");

            /**********************
             *  RESGATA PARAMETROS DIMENSSAO
             *********************/
            $dm = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dm");

            // Transação para os inserts do analyzer
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            /*******************************************
             *
             * ANALIZER
             *
             * ****************************************/

            $this->defaultAnalizer($this->json_parsed);

            /**********************
             *  RESGATA PARAMETROS
             *********************/
            $obFotosCadastros = new FotosCadastros();
            $obFotosCadastros->listarDadosAMF($obFotoCadastrosVO);

            if (getCounter($obFotosCadastros->result) == 0) {
                throw new SequenceException("Imagem nao localizada no banco");
            }

            $obFotoCadastrosVO->codfotocadastro = $obFotosCadastros->result[0]->codfotocadastro;

            if (strtolower($tam) == 'gd') {
                $link = DIRFOTOS . ConexaoPadrao::getSchema() . '/' . $obFotosCadastros->result[0]->fotogd;
            } elseif (strtolower($tam) == 'pq') {
                $link = DIRFOTOS . ConexaoPadrao::getSchema() . '/' . $obFotosCadastros->result[0]->fotopq;
            } else {
                throw new SequenceException(PHP_EOL . "Tamanho nao definido");
            }

            //echo "link: " . $link;

            if (!file_exists($link)) {
                throw new SequenceException(PHP_EOL . "Imagem nao localizada no diretorio:" . $link);
            }

            // trata o redimenssionamento de imagem se necessaario
            if ((int) $dm >= 1) {
                $obImag = new Imagens('imagem', $link);
                $obImag->carregaImagem($dm, $obFotoCadastrosVO->codpublicacao, 'temp', ConexaoPadrao::getSchema());

                $link = $obImag->getDirBaseColagem();

                $arrImg = getimagesize($link);

                // Verifica se é WebP e seta automaticamente o mimetype
                if (substr($link, -4) == "webp") {
                    $arrImg['mime'] = "image/webp";
                }

                if (!$arrImg) {
                    throw new SequenceException("Imagem nao localizada no diretorio get size");
                }

                $obFotosCadastros->result[0]->mime_type = $arrImg['mime'];
                $obFotosCadastros->result[0]->image_capa_b64 = base64_encode(file_get_contents($link));

                //print_r($obFotosCadastros -> result);

                $this->data = $this->paginations($obFotosCadastros->result);

                $this->data = $this->getDataResponseClient($this->data);

                // excluir imagem antigo

                if (file_exists($link)) {
                    @unlink($link);
                }
            } else {

                $arrImg = getimagesize($link);

                // Verifica se é WebP e seta automaticamente o mimetype
                if (substr($link, -4) == "webp") {
                    $arrImg['mime'] = "image/webp";
                }

                if (!$arrImg) {
                    throw new SequenceException("Imagem nao localizada no diretorio get size");
                }

                $obFotosCadastros->result[0]->mime_type = $arrImg['mime'];
                $obFotosCadastros->result[0]->image_capa_b64 = base64_encode(file_get_contents($link));

                $this->data = $this->paginations($obFotosCadastros->result);

                $this->data = $this->getDataResponseClient($this->data);

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (SequenceException $e) {

            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);
    }

    /* recupera imagem*/
    public function img(Request $request, Response $response, $args)
    {

        try {

            // É enecessário autenticação pelo fato de que pode ser um request externo
            if ($this->getVal($args, 'lg')) {
                $this->authStore($this->getVal($args, 'lg'), true);
            }

            $obFotoCadastrosVO = new FotosCadastrosVO();
            $obFotoCadastrosVO->codfotocadastro = (int) $this->getVal($args, 'id');

            /**********************
             *  RESGATA PARAMETROS TAMANHOS
             *********************/
            $tam = $this->getVal($args, 'tm');

            if (empty($tam)) {
                $tam = 'gd';
            }

            /**********************
             *  RESGATA PARAMETROS DIMENSSAO
             *********************/
            //$dm = $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "dm");
            $dm = $this->getVal($args, 'dm');

            /**********************
             *  RESGATA PARAMETROS
             *********************/
            $obFotosCadastros = new FotosCadastros();
            $obFotosCadastros->listarDadosAMF($obFotoCadastrosVO);

            if (getCounter($obFotosCadastros->result) == 0) {
                throw new SequenceException("Imagem nao localizada no banco");
            }

            $obFotoCadastrosVO->codfotocadastro = $obFotosCadastros->result[0]->codfotocadastro;

            if (strtolower($tam) == 'gd') {
                $link = DIRFOTOS . ConexaoPadrao::getSchema() . '/' . $obFotosCadastros->result[0]->fotogd;
            } elseif (strtolower($tam) == 'pq') {
                $link = DIRFOTOS . ConexaoPadrao::getSchema() . '/' . $obFotosCadastros->result[0]->fotopq;
            } else {
                throw new SequenceException(PHP_EOL . "Tamanho nao definido");
            }

            if (!file_exists($link)) {
                throw new SequenceException(PHP_EOL . "Imagem nao localizada no diretorio:" . $link);
            }

            // trata o redimenssionamento de imagem se necessaario
            if ((int) $dm >= 1) {

                $obImag = new Imagens('imagem', $link);
                $obImag->carregaImagem($dm, $obFotoCadastrosVO->codpublicacao, 'temp', ConexaoPadrao::getSchema());

                $link = $obImag->getDirBaseColagem();

                $arrImg = getimagesize($link);

                // Verifica se é WebP e seta automaticamente o mimetype
                if (substr($link, -4) == "webp") {
                    $arrImg['mime'] = "image/webp";
                }

                if (!$arrImg) {
                    throw new SequenceException("Imagem nao localizada no diretorio get size");
                }

                $obFotosCadastros->result[0]->mime_type = $arrImg['mime'];
                $obFotosCadastros->result[0]->image_capa_b64 = base64_encode(file_get_contents($link));

                //print_r($obFotosCadastros -> result);

                $this->data = $this->paginations($obFotosCadastros->result);

                $this->data = $this->getDataResponseClient($this->data);

                // excluir imagem antigo

                $response->write(file_get_contents($link));
                return $response->withHeader('Content-Type', $obFotosCadastros->result[0]->mime_type);

                if (file_exists($link)) {
                    @unlink($link);
                }

            } else {
                $arrImg = getimagesize($link);

                // Verifica se é WebP e seta automaticamente o mimetype
                if (substr($link, -4) == "webp") {
                    $arrImg['mime'] = "image/webp";
                }

                if (!$arrImg) {
                    throw new SequenceException("Imagem nao localizada no diretorio get size");
                }

                $obFotosCadastros->result[0]->mime_type = $arrImg['mime'];
                //$obFotosCadastros->result[0]->image_capa_b64 = base64_encode(file_get_contents($link));

                $this->data = $this->paginations($obFotosCadastros->result);

                $content = file_get_contents($link);

                $response->write($content);
                return $response->withHeader('Content-Type', $obFotosCadastros->result[0]->mime_type)
                    ->withHeader('Content-Length', strlen($content))
                    ->withHeader('Content-Description', $obFotosCadastros->get('nome'))
                //->withHeader('Content-Transfer-Encoding', 'binary')
                // ->withHeader('Content-Disposition', 'attachment; filename="' . $obFotosCadastros->get('fotogd') . '"')
                    ->withHeader('Expires', '0')
                    ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
                    ->withHeader('Pragma', 'public');

            }

        } catch (SequenceException $e) {

            echo $e->getMessage();

        }

        ///return $response -> withHeader('Content-Type', FILEINFO_MIME_TYPE);
    }

    /* Recupera imagem pelo nome apartir de acessos públicos*/
    public function imgFullPublic(Request $request, Response $response, $args)
    {
        return $this->imgfull($request, $response, $args);
    }

    /* recupera imagem pelo nome*/
    public function imgfull(Request $request, Response $response, $args)
    {

        try {

            // É enecessário autenticação pelo fato de que pode ser um request externo
            if ($this->getVal($args, 'lg')) {
                if ($this->getVal($args, 'lg')) {
                    $this->authStore($this->getVal($args, 'lg'), true);
                }
            }

            $obFotosCadastros = new FotosCadastros();

            $name = $this->getVal($args, 'name', true);

            /**********************
             *  RESGATA PARAMETROS DIMENSSAO
             *********************/
            //$dm = $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "dm");
            $dm = $this->getVal($args, 'dm');

            $link = DIRFOTOS . ConexaoPadrao::getSchema() . '/' . $name;

            if (!file_exists($link)) {
                throw new SequenceException(PHP_EOL . "Imagem nao localizada no diretorio:" . $link);
            }

            // trata o redimenssionamento de imagem se necessaario
            if ((int) $dm >= 1) {

                $obImag = new Imagens('imagem', $link);
                $obImag->carregaImagem($dm, $obFotoCadastrosVO->codpublicacao, 'temp', ConexaoPadrao::getSchema());

                $link = $obImag->getDirBaseColagem();

                $arrImg = getimagesize($link);

                // Verifica se é WebP e seta automaticamente o mimetype
                if (substr($link, -4) == "webp") {
                    $arrImg['mime'] = "image/webp";
                }

                if (!$arrImg) {
                    throw new SequenceException("Imagem nao localizada no diretorio get size");
                }

                $mime_type = $arrImg['mime'];
                $image_capa_b64 = base64_encode(file_get_contents($link));

                //print_r($obFotosCadastros -> result);

                //$this -> data = $this -> paginations($obFotosCadastros -> result);

                //$this -> data = $this -> getDataResponseClient($this -> data);

                // excluir imagem antigo

                $response->write(file_get_contents($link));
                return $response->withHeader('Content-Type', $mime_type);

                if (file_exists($link)) {
                    @unlink($link);
                }
            } else {

                $arrImg = getimagesize($link);

                // Verifica se é WebP e seta automaticamente o mimetype
                if (substr($link, -4) == "webp") {
                    $arrImg['mime'] = "image/webp";
                }

                if (!$arrImg) {
                    throw new SequenceException("Imagem nao localizada no diretorio get size");
                }

                $mime_type = $arrImg['mime'];
                $image_capa_b64 = base64_encode(file_get_contents($link));

                $response->write(file_get_contents($link));
                return $response->withHeader('Content-Type', $mime_type);

            }

        } catch (SequenceException $e) {

            echo $e->getMessage();

        }

        ///return $response -> withHeader('Content-Type', FILEINFO_MIME_TYPE);
    }

    /**
     * Tratamento de upload de imagens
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

            // Inicio o tratamento de imagens
            $paginasVO = new PaginasVO();
            $paginasVO->codpagina = $this->getVal($this->body, 'codigoPagina', true);

            $paginas = new Paginas();
            $paginas->listarDadosAMF($paginasVO);

            //$paginasVO -> alturafixagd = $paginas -> result[0] -> alturafixagd;
            $paginasVO->tipodimensaopq = $paginas->result[0]->tipodimensaopq;
            // tipo de tratamento de dimenssao de imagens pequenas
            $paginasVO->tipodimensaogd = $paginas->result[0]->tipodimensaogd;
            // tipo de tratamento de dimenssao de imagens grandes
            $paginasVO->dimensaofixapq = $paginas->result[0]->dimensaofixapq;
            // dimensao fixa para recortar a imagem grande
            $paginasVO->dimensaofixagd = $paginas->result[0]->dimensaofixagd;
            // dimensao fixa para recortar a imagem grande
            $paginasVO->alturafixapq = $paginas->result[0]->alturafixapq;
            $paginasVO->largurafixapq = $paginas->result[0]->largurafixapq;
            $paginasVO->alturafixagd = $paginas->result[0]->alturafixagd;
            $paginasVO->largurafixagd = $paginas->result[0]->largurafixagd;

            $paginasVO->qualidadeimg = (int) $paginas->result[0]->qualidadeimg;

            $paginasVO->qualidadeimg = ($paginasVO->qualidadeimg == 0 ? null : $paginasVO->qualidadeimg);

            $obFotoCadastrosVO = new FotosCadastrosVO();
            $obFotosCadastros = new FotosCadastros();

            /**
             * Tratamento das imagens de clientes
             */
            if (isset($_FILES['imagemCms'])) {

                $obFotoCadastrosVO->codcadastro = $this->getVal($this->body, 'codigo', true);

                $obImag = new Imagens('imagemCms');

                if (!empty($obFotoCadastrosVO->codcadastro)) {
                    $obImag->carregaImagem(300, '_gd_' . $obFotoCadastrosVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                    $obImag->carregaImagem(100, '_pq_' . $obFotoCadastrosVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                    $obFotoCadastrosVO->nome = $obImag->getName();

                    $obFotoCadastrosVO->title = $obImag->getTitle();

                    $obFotosCadastros->cadastraFoto($obFotoCadastrosVO);
                }
            }

            /**
             * Tratamento das imagens de publicacoes
             */
            if (isset($_FILES['imagensSite'])) {

                $obFotoCadastrosVO->codpublicacao = $this->getVal($this->body, 'codigo', true);

                if (!empty($obFotoCadastrosVO->codpublicacao)) {

                    $obImag = new Imagens('imagensSite', null, $paginasVO->qualidadeimg);

                    if ($paginasVO->tipodimensaopq == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaopq == 2) {
                        //se a imagem for cortada, entao primeiro redimensione a imagem para um tamanho aproximado, e entao corte.
                        $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaopq == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                    if ($paginasVO->tipodimensaogd == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaogd == 2) {
                        $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaogd == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                    $obFotoCadastrosVO->nome = $obImag->getName();

                    $obFotoCadastrosVO->title = $obImag->getTitle();

                    $obFotosCadastros->cadastraImgSites($obFotoCadastrosVO);
                }
            }

            /**
             * Tratamento das imagens de produtos
             */
            if (isset($_FILES['imagensProdutos'])) {

                $obFotoCadastrosVO->codproduto = $this->getVal($this->body, 'codigo', true);

                if (!empty($obFotoCadastrosVO->codproduto)) {

                    $obImag = new Imagens('imagensProdutos', null, $paginasVO->qualidadeimg);

                    if ($paginasVO->tipodimensaopq == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaopq == 2) {
                        //se a imagem for cortada, entao primeiro redimensione a imagem para um tamanho aproximado, e entao corte.
                        $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaopq == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                    if ($paginasVO->tipodimensaogd == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaogd == 2) {
                        $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaogd == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                    $obFotoCadastrosVO->nome = $obImag->getName();

                    $obFotoCadastrosVO->title = $obImag->getTitle();

                    $obFotosCadastros->cadastraImgProdutos($obFotoCadastrosVO);
                }
            }

            /**
             * Tratamento das imagens de newsletters
             */

            if (isset($_FILES['imagensNewsletters'])) {

                $obFotoCadastrosVO->codnewsletter = $this->getVal($this->body, 'codigo', true);

                if (!empty($obFotoCadastrosVO->codnewsletter)) {

                    $obImag = new Imagens('imagensNewsletters', null, $paginasVO->qualidadeimg);

                    if ($paginasVO->tipodimensaopq == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaopq == 2) {
                        //se a imagem for cortada, entao primeiro redimensione a imagem para um tamanho aproximado, e entao corte.
                        $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaopq == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                    if ($paginasVO->tipodimensaogd == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaogd == 2) {
                        $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaogd == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                    $obFotoCadastrosVO->nome = $obImag->getName();

                    $obFotoCadastrosVO->title = $obImag->getTitle();

                    $obFotosCadastros->cadastraImgNewsletters($obFotoCadastrosVO);
                }
            }

            /**
             * Tratamento das imagens de diretivas de conversao
             */

            if (isset($_FILES['imagensDiretivasConversoes'])) {

                $obFotoCadastrosVO->coddiretivaconversao = $this->getVal($this->body, 'codigo', true);

                if (!empty($obFotoCadastrosVO->coddiretivaconversao)) {

                    $obImag = new Imagens('imagensDiretivasConversoes', null, $paginasVO->qualidadeimg);

                    if ($paginasVO->tipodimensaopq == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->coddiretivaconversao, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaopq == 2) {
                        //se a imagem for cortada, entao primeiro redimensione a imagem para um tamanho aproximado, e entao corte.
                        $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->coddiretivaconversao, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->coddiretivaconversao, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaopq == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->coddiretivaconversao, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                    if ($paginasVO->tipodimensaogd == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->coddiretivaconversao, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaogd == 2) {
                        $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->coddiretivaconversao, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->coddiretivaconversao, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaogd == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->coddiretivaconversao, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                    $obFotoCadastrosVO->nome = $obImag->getName();

                    $obFotoCadastrosVO->title = $obImag->getTitle();

                    $obFotosCadastros->cadastraImgDiretivasConversoes($obFotoCadastrosVO);
                }
            }

            /**
             * Tratamento das imagens de notificacoes
             */
            if (isset($_FILES['imagensNotificacoes'])) {

                $obFotoCadastrosVO->codnotificacao = $this->getVal($this->body, 'codigo', true);

                if (!empty($obFotoCadastrosVO->codnotificacao)) {

                    $obImag = new Imagens('imagensNotificacoes', null, $paginasVO->qualidadeimg);

                    if ($paginasVO->tipodimensaopq == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaopq == 2) {
                        //se a imagem for cortada, entao primeiro redimensione a imagem para um tamanho aproximado, e entao corte.
                        $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaopq == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                    if ($paginasVO->tipodimensaogd == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaogd == 2) {
                        $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaogd == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                    $obFotoCadastrosVO->nome = $obImag->getName();

                    $obFotoCadastrosVO->title = $obImag->getTitle();

                    $obFotosCadastros->cadastraImgNotificacoes($obFotoCadastrosVO);
                }
            }

            /**
             * Tratamento das imagens de eventos
             */
            if (isset($_FILES['imagensEventos'])) {

                $obFotoCadastrosVO->codevento = $this->getVal($this->body, 'codigo', true);

                if (!empty($obFotoCadastrosVO->codevento)) {

                    $obImag = new Imagens('imagensEventos', null, $paginasVO->qualidadeimg);

                    if ($paginasVO->tipodimensaopq == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaopq == 2) {
                        //se a imagem for cortada, entao primeiro redimensione a imagem para um tamanho aproximado, e entao corte.
                        $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaopq == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                    if ($paginasVO->tipodimensaogd == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaogd == 2) {
                        $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaogd == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                    $obFotoCadastrosVO->nome = $obImag->getName();

                    $obFotoCadastrosVO->title = $obImag->getTitle();

                    $obFotosCadastros->cadastraImgEventos($obFotoCadastrosVO);
                }
            }
            /**
             * Tratamento das imagens de logo das lojas
             */
            if (isset($_FILES['imagensLogos'])) {

                $obFotoCadastrosVO->codloja = $this->getVal($this->body, 'codigo', true);

                if (!empty($obFotoCadastrosVO->codloja)) {

                    $obImag = new Imagens('imagensLogos', null, $paginasVO->qualidadeimg);

                    if ($paginasVO->tipodimensaopq == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaopq == 2) {
                        //se a imagem for cortada, entao primeiro redimensione a imagem para um tamanho aproximado, e entao corte.
                        $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaopq == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                    if ($paginasVO->tipodimensaogd == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                    } elseif ($paginasVO->tipodimensaogd == 2) {
                        $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                    } elseif ($paginasVO->tipodimensaogd == 3) {
                        $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                    $obFotoCadastrosVO->nome = $obImag->getName();

                    $obFotoCadastrosVO->title = $obImag->getTitle();

                    $obFotosCadastros->cadastraImgLogos($obFotoCadastrosVO);
                }
            }

            /**
             * Tratamento das imagens de teste do HMTL
             */

            if (isset($_FILES['imagensTeste'])) {

                $obFotoCadastrosVO->codproduto = $this->getVal($this->body, 'codigo', true);

                $obImag = new Imagens('imagensTeste');

                if (!empty($obFotoCadastrosVO->codproduto)) {

                    if ($paginasVO->tipodimensaogd == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    } else {
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                    if ($paginasVO->tipodimensaopq == 1) {
                        $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    } else {
                        $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    }

                    $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                    $obFotoCadastrosVO->nome = $obImag->getName();

                    $obFotoCadastrosVO->title = $obImag->getTitle();

                    $obFotosCadastros->cadastraImgProdutos($obFotoCadastrosVO);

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

    public function defineCapa(Request $request, Response $response, $args)
    {

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codfotocadastro = (int) $this->getVal($args, 'id');

        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->definirImagemCapa($fotosCadastrosVO);

    }

    public function delete(Request $request, Response $response, $args)
    {

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codfotocadastro = (int) $this->getVal($args, 'id');

        $fotosCadastros = new FotosCadastros();

        $fotosCadastrosVerify = $fotosCadastros->queryManager->getRowByKey("fotoscadastros", "codfotocadastro", $fotosCadastrosVO->codfotocadastro);

        if ($fotosCadastrosVerify->getItem("codpublicacao")) {

            $fotosCadastrosVO->codpublicacao = $fotosCadastrosVerify->getItem("codpublicacao");
        }

        if ($fotosCadastrosVerify->getItem("codproduto")) {

            $fotosCadastrosVO->codproduto = $fotosCadastrosVerify->getItem("codproduto");
        }

        $fotosCadastros->deletarDadosAMF($fotosCadastrosVO);

    }

    public function uploadFromRichText(Request $request, Response $response, $args)
    {
        try {

            $obImag = new Imagens('fileRichText');

            $obImag->carregaImagem(800, '_gd_', DIRFOTOS . "richtext/", ConexaoPadrao::getSchema());

            $nome = $obImag->getNovoNome();

            $dada = ["body" => ["imageUrl" => DOMAINPROTOCOL . DOMAIN . DOMAINPORT . DIRECTORY_SEPARATOR . DIRBASE . "backend/get-image/rich-text/" . $nome]];

            return $response->withJson($dada, 200);

        } catch (SequenceException $e) {
            return $response->write($e->getMessage());
        }

    }

    public function getToRichText(Request $request, Response $response, $args)
    {
        try {

            ///....
            $link = DIRFOTOS . "richtext/" . ConexaoPadrao::getSchema() . '/' . $this->getVal($args, 'name');

            $arrImg = getimagesize($link);

            if (!$arrImg) {
                throw new SequenceException("Imagem nao localizada no diretorio get size");
            }

            $content = file_get_contents($link);

            $response->write($content);
            return $response->withHeader('Content-Type', $arrImg['mime'])
                ->withHeader('Content-Length', strlen($content))
                ->withHeader('Content-Description', $this->getVal($args, 'name'))
            //->withHeader('Content-Transfer-Encoding', 'binary')
                ->withHeader('Content-Disposition', 'attachment; filename="' . $this->getVal($args, 'name') . '"')
                ->withHeader('Expires', '0')
                ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
                ->withHeader('Pragma', 'public');

        } catch (SequenceException $e) {
            return $response->write($e->getMessage());

        }

    }

}
