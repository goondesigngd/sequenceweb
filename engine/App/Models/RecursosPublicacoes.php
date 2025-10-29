<?php

class RecursosPublicacoes extends ADAO
{

    public function inserirDadosAMF(RecursosPublicacoesVO $dados)
    {

        if ($dados->tipo == 1) {

            //********************************************
            //**** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
            //********************************************
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            if (empty($dados->codpublicacao)) {
                throw new Exception("Nao foi encontrado codigo de publicacao");
            }

            if ($dados->quantidade == 0) {
                throw new Exception("Nao foi encontrado quantidade");
            }

            $count = 1;

            while ($count <= $dados->quantidade) {

                $publicacoesVO = new PublicacoesVO();
                $publicacoesVO->codpublicacao = $dados->codpublicacao;

                $publicacoes = new Publicacoes();
                $publicacoes->listarDadosAMF($publicacoesVO);

                // neste for, somente havera um loop mesmo
                for ($i = 0; $i < $publicacoes->countResults; $i++) {

                    $publicacoesVO = $this->prepareVO($publicacoes->result[0], new PublicacoesVO);

                    // $publicacoesVO->codpagina = $publicacoes->getItem($i, "codpagina");
                    // $publicacoesVO->titulo = $publicacoes->getItem($i, "titulo");
                    // $publicacoesVO->subtitulo = $publicacoes->getItem($i, "subtitulo");
                    // $publicacoesVO->texto = $publicacoes->getItem($i, "texto");
                    // $publicacoesVO->link = $publicacoes->getItem($i, "link");
                    // $publicacoesVO->titulolink = $publicacoes->getItem($i, "titulolink");
                    // $publicacoesVO->codcategoriapublicacao = $publicacoes->getItem($i, "codcategoriapublicacao");
                    // $publicacoesVO->datapublicacao = $this->utils->setQuotationMarkToDb($publicacoes->getItem($i, "datapublicacao"));
                    // $publicacoesVO->dataretirada = $this->utils->setQuotationMarkToDb($publicacoes->getItem($i, "dataretirada"));
                    // $publicacoesVO->horaretirada = $this->utils->setQuotationMarkToDb($publicacoes->getItem($i, "horaretirada"));
                    // $publicacoesVO->palavraschave = $publicacoes->getItem($i, "palavraschave");
                    // $publicacoesVO->codevento = $publicacoes->getItem($i, "codevento");
                    // $publicacoesVO->codloja = $publicacoes->getItem($i, "codloja");
                    // $publicacoesVO->siglaidioma = $publicacoes->getItem($i, "siglaidioma");
                    // $publicacoesVO->complemento1 = $publicacoes->getItem($i, "complemento1");
                    // $publicacoesVO->complemento2 = $publicacoes->getItem($i, "complemento2");
                    // $publicacoesVO->defineyoutubecapa = $publicacoes->getItem($i, "defineyoutubecapa");
                    // $publicacoesVO->embedyoutube = $publicacoes->getItem($i, "embedyoutube");
                    // $publicacoesVO->inativar = $publicacoes->getItem($i, "inativar");

                    // copia das imagens por publicacao
                    $obFotoCadastrosVO = new FotosCadastrosVO();
                    $obFotoCadastrosVO->codpublicacao = $publicacoesVO->codpublicacao;

                    $obFotosCadastros = new FotosCadastros();
                    $obFotosCadastros->listToServices($obFotoCadastrosVO);

                    // copia dos arquivos por publicacao
                    $obFilesVO = new FilesVO();
                    $obFilesVO->codpublicacao = $publicacoesVO->codpublicacao;

                    $obFiles = new Files();
                    $obFiles->listToServices($obFilesVO);

                    // gera novo codigo
                    $publicacoes = new Publicacoes();
                    $publicacoesVO->codpublicacao = $publicacoes->inserirDadosAMF()->proximocodigo;
                    $publicacoesVO->slug = ($publicacoesVO->slug . "-" . $publicacoesVO->codpublicacao);

                    $publicacoes = new Publicacoes();
                    $publicacoes->emptyRec = false;
                    $publicacoes->alterarDadosAMF($publicacoesVO);

                    for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {

                        $obFotoCadastrosVO = new FotosCadastrosVO();
                        $obFotoCadastrosVO->codpublicacao = $publicacoesVO->codpublicacao;

                        $imagemGd = new Imagens("", $this->utils->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotogd')));
                        $imagemGd->justCopyFiles("_gd_" . $publicacoesVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obFotoCadastrosVO->fotogd = $imagemGd->getNovoNome();

                        $imagemPq = new Imagens("", $this->utils->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotopq')));
                        $imagemPq->justCopyFiles("_pq_" . $publicacoesVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obFotoCadastrosVO->fotopq = $imagemPq->getNovoNome();

                        $obFotosCadastros->cadastraImgSites($obFotoCadastrosVO);
                        // break;

                    }

                    for ($ifil = 0; $ifil < $obFiles->countResults; $ifil++) {
                        $obFilesVO = new FilesVO();
                        $obFilesVO->codpublicacao = $publicacoesVO->codpublicacao;
                        $obFilesVO->tipo = $obFiles->result[$ifil]->tipo;
                        $obFilesVO->nome = $obFiles->result[$ifil]->nome;
                        $obFilesVO->tamanho = $obFiles->result[$ifil]->tamanho;
                        $obFilesVO->link = $obFiles->copiaArquivoFisico($obFiles->result[$ifil]->link);

                        $obFiles = new Files();
                        $obFiles->inserirDadosAMF($obFilesVO);
                    }

                    break;

                }

                $count++;
            }

            //********************************************
            //**** CONFIRMA ALTERAÇÕES DOS DADOS NO BANCO
            //********************************************
            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        }

    }

}
