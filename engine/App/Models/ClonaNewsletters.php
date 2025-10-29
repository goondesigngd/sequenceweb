<?php

class ClonaNewsletters extends ADAO
{

    public function listarDadosAMF(NewslettersVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $newslettersVO = new NewslettersVO();
        $newslettersVO->codnewsletter = $dados->codnewsletter;

        $newsletters = new Newsletters();
        $newsletters->listarDadosAMF($newslettersVO);

        for ($i = 0; $i < $newsletters->countResults; $i++) {

            //print_r($newsletters -> result);
            //exit();

            $newslettersVO->codloja = $newsletters->getItem($i, "codloja");
            $newslettersVO->codgrupoemail = $newsletters->getItem($i, "codgrupoemail");
            $newslettersVO->codpublicacao = $newsletters->getItem($i, "codpublicacao");
            $newslettersVO->codpagina = $newsletters->getItem($i, "codpagina");
            $newslettersVO->tipo = $newsletters->getItem($i, "tipo");
            $newslettersVO->datacriacao = $this->utils->setQuotationMarkToDb($this->utils->getCurrentDate());
            //$newslettersVO -> dataenvio = $this -> utils -> setQuotationMarkToDb($newsletters -> getItem($i, "dataenvio"));
            //$newslettersVO -> datatermino = $this -> utils -> setQuotationMarkToDb($newsletters -> getItem($i, "datatermino"));
            $newslettersVO->assunto = $newsletters->getItem($i, "assunto");
            $newslettersVO->emailremetente = $newsletters->getItem($i, "emailremetente");
            $newslettersVO->nomeremetente = $newsletters->getItem($i, "nomeremetente");
            $newslettersVO->texto = $newsletters->getItem($i, "texto");
            $newslettersVO->agenda = 'f';
            $newslettersVO->modeloenviado = $newsletters->getItem($i, "modeloenviado");
            //$newslettersVO -> reciclar = $newsletters -> getItem($i, "reciclar");
            $newslettersVO->inativar = $newsletters->getItem($i, "inativar");

            // copia das imagens por newletters
            $obFotoCadastrosVO = new FotosCadastrosVO();
            $obFotoCadastrosVO->codnewsletter = $newslettersVO->codnewsletter;

            $obFotosCadastros = new FotosCadastros();
            $obFotosCadastros->listToServices($obFotoCadastrosVO);

            // gera novo codigo
            $newsletters = new Newsletters();
            $newslettersVO->codnewsletter = $newsletters->inserirDadosAMF()->proximocodigo;

            $newsletters = new Newsletters();
            $newsletters->alterarDadosAMF($newslettersVO);

            /// clona os emails da news
            $obQuery = new QueryManager();
            $obQuery->executeSql("SELECT {$obQuery->getSchema('clonaemailsnewsletter(' . $dados->codnewsletter . ',' . $newslettersVO->codnewsletter . ')')} ");

            for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {

                $obFotoCadastrosVO = new FotosCadastrosVO();
                $obFotoCadastrosVO->codnewsletter = $newslettersVO->codnewsletter;

                $imagemGd = new Imagens("", $this->utils->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotogd')));
                $imagemGd->justCopyFiles("_gd_" . $newslettersVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                $obFotoCadastrosVO->fotogd = $imagemGd->getNovoNome();

                $imagemPq = new Imagens("", $this->utils->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotopq')));
                $imagemPq->justCopyFiles("_pq_" . $newslettersVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                $obFotoCadastrosVO->fotopq = $imagemPq->getNovoNome();

                $obFotoCadastrosVO->nome = $obFotosCadastros->getItem($ifot, 'nome');
                $obFotoCadastrosVO->title = $obFotosCadastros->getItem($ifot, 'title');

                $obFotosCadastros->cadastraImgNewsletters($obFotoCadastrosVO);

            }
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        /*

    $obQuery = new QueryManager();
    $obQuery->strartTransaction(__METHOD__);

    $obQuery = new QueryManager();

    $sqlFiltro = " SELECT {$obQuery->getSchema('clonanewsletter('.$dados->codnewsletter.')')} ";

    $obQuery = new QueryManager();
    $obQuery->commitTransaction(__METHOD__);

    $obQuery -> selectDados($sqlFiltro);

    return $obQuery -> getObjetoDados();

     */
    }

}
