<?php

/**
 * Conversor de publicaçoes em newsletters ou notificaçoes
 */

class ConversorPublicacoes extends ADAO
{

    public function listarDadosAMF(ConversorPublicacoesVO $dados)
    {
        return $this->convert($dados);
    }

    public function convert(ConversorPublicacoesVO $dados)
    {

        $dados->mandatoryProp(array("tipoconversao", "codpagina"));

        $arrReturn = array();

        try {

            //*********************************************
            //INICIA A TRANSAÇÃO
            //*********************************************
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            /**
             * Conversão de publicações para newsletters
             */
            if ($dados->tipoconversao == 1) {

                // Utiliza loja da primeira publicação encontrada
                $dados->publications[0]->codloja = $this->row('publicacoes', 'codpublicacao', $dados->publications[0]->codpublicacao)->get('codloja');

                //*********************************************
                //LISTA LOJAS
                //*********************************************
                $lojasVO = new LojasVO();
                $lojasVO->codloja = $dados->publications[0]->codloja;

                //dd($dados);

                $lojas = new Lojas();
                $lojas->listarDadosAMF($lojasVO);

                //*********************************************
                //LISTA PÁGINA
                //*********************************************
                $paginasVO = new PaginasVO();
                $paginasVO->codpagina = $dados->codpagina;

                if (0 == (int) $paginasVO->codpagina) {
                    throw new SequenceException("Necessário informar o código da página - " . __LINE__);
                }

                $paginas = new Paginas();
                $paginas->getPaginaByCod($paginasVO);

                $paginasVO->codgrupoemail = $paginas->get("codgrupoemail");
                $paginasVO->modelo = trim($paginas->get("modelo"));

                //*********************************************
                //INSERE NOVA NEWSLETTER E GERA PRÓXIMO CODIGO
                //*********************************************
                $newslettersVO = new NewslettersVO();

                $newsletters = new Newsletters();
                $newslettersVO->codnewsletter = $newsletters->inserirDadosAMF()->proximocodigo;

                if (0 == (int) $newslettersVO->codnewsletter) {
                    throw new SequenceException("Próximo codigo não foi gerado - " . __LINE__);
                }

                //*********************************************
                // COPIAR OS DADOS E ALTERA O REGISTRO DO NOVO INSERT
                //*********************************************
                $newslettersVO->codloja = $lojas->get("codloja");
                $newslettersVO->emailremetente = $lojas->get("email");
                $newslettersVO->nomeremetente = $lojas->get("fantasia");
                $newslettersVO->emailresposta = (empty($lojas->get("emailresposta")) ? $lojas->get("email") : $lojas->get("emailresposta"));
                $newslettersVO->datacriacao = $this->utils->setQuotationMarkToDb($this->utils->getCurrentDate());
                $newslettersVO->tipo = Newsletters::TIPO_HTML;
                $newslettersVO->codpagina = $paginasVO->codpagina;
                $newslettersVO->texto = trim($paginasVO->modelo);

                //*********************************************
                // LOCALIZAÇAO DA STRING DE LOOP
                //*********************************************
                $loopStartWord = "[publicacao:start-loop]";
                $loopEndWord = "[publicacao:end-loop]";

                $posStartLoop = strpos($newslettersVO->texto, $loopStartWord);
                $posEndLoop = strpos($newslettersVO->texto, $loopEndWord);

                $loopStartString = "";
                $loopEndString = "";

                $loopString = "";

                if ($posStartLoop && $posEndLoop) {

                    // recorta a parte inicial do modelo
                    $loopStartString = substr($newslettersVO->texto, 0, $posStartLoop);

                    // recorta a parte do loop do modelo
                    $lenth = ($posEndLoop - ($posStartLoop + strlen($loopStartWord)));
                    $loopString = substr($newslettersVO->texto, $posStartLoop + strlen($loopStartWord), $lenth);

                    // recorta a parte final do modelo
                    $loopEndString = substr($newslettersVO->texto, $posEndLoop + strlen($loopEndWord));

                } else {

                    $loopString = $newslettersVO->texto;

                }

                //*********************************************
                //LISTA PUBLICAÇÕES SELECIONADAS NO CONVERSOR
                // loop no array de publicacoes selecionadas
                //*********************************************
                for ($i = 0; $i < getCounter($dados->publications); $i++) {

                    $piece_to_replace = $loopString;

                    // guarda codigo da publicacao na newsletter quando for apenas uma
                    $newslettersVO->codpublicacao = $dados->publications[$i]->codpublicacao;
                    $newslettersVO->assunto = \ForceUTF8\Encoding::toUTF8($dados->publications[$i]->titulo);

                    $pub = $this->row('publicacoes', 'codpublicacao', $dados->publications[$i]->codpublicacao);
                    $dados->publications[$i]->slug = $pub->get("slug");
                    $dados->publications[$i]->idioma = $pub->get("siglaidioma");

                    //$publicacoes = new Publicacoes();
                    //$publicacoes -> getPublicacaoPaginas($dados);

                    if (0 == (int) $newslettersVO->codpublicacao) {
                        throw new SequenceException("Nao foi informado codigo de publicacao para a newsletter " . __LINE__);
                    }

                    // replaces de textos
                    $piece_to_replace = str_replace(array("[publicacao:titulo]"), $dados->publications[$i]->titulo, $piece_to_replace);
                    $piece_to_replace = str_replace(array("[publicacao:subtitulo]"), $dados->publications[$i]->subtitulo, $piece_to_replace);
                    $piece_to_replace = str_replace(array("[publicacao:texto]"), ($this->getDinamicText($dados->publications[$i]->texto)), $piece_to_replace);
                    $piece_to_replace = str_replace(array("[publicacao:titulolink]"), $dados->publications[$i]->titulolink, $piece_to_replace);
                    $piece_to_replace = str_replace(array("[publicacao:link]"), $dados->publications[$i]->link, $piece_to_replace);
                    $piece_to_replace = str_replace(array("[publicacao:slug]"), $dados->publications[$i]->slug, $piece_to_replace);
                    $piece_to_replace = str_replace(array("[publicacao:idioma]"), $dados->publications[$i]->idioma, $piece_to_replace);
                    $piece_to_replace = str_replace(array("[publicacao:img]"), "[news:img" . ($i + 1) . "]", $piece_to_replace);
                    $piece_to_replace = str_replace(array("[publicacao:linkimg]"), "[news:linkimg" . ($i + 1) . "]", $piece_to_replace);

                    $loopStartString .= $piece_to_replace;

                    // copia das imagens por publicacao
                    // sera copiado todas as imagens de cada publicacao
                    // e sera levado para newletters tendo a capa setado com na publicacao

                    $obFotoCadastrosVO = new FotosCadastrosVO();
                    $obFotoCadastrosVO->codpublicacao = $newslettersVO->codpublicacao;

                    $obFotosCadastros = new FotosCadastros();
                    $obFotosCadastros->listToServices($obFotoCadastrosVO);

                    for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {

                        $obFotoCadastrosVO = new FotosCadastrosVO();
                        $obFotoCadastrosVO->codnewsletter = $newslettersVO->codnewsletter;

                        if (file_exists($this->utils->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotogd'))) &&
                            file_exists($this->utils->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotopq')))) {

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

                }

                $newslettersVO->texto = $loopStartString . $loopEndString;
                $newslettersVO->texto = \ForceUTF8\Encoding::toUTF8($newslettersVO->texto);
                $newslettersVO->texto = $this->utils->getCompressedText($newslettersVO->texto);

                //*********************************************
                // LISTA EMAILS
                // HAVENDO DEFINIÇÃO DE GRUPOA NA PAGINA DA PUBLICAÇÃO,
                // ENTÃO SELECIONA OS GRUPOS
                //*********************************************
                if (((int) $paginasVO->codgrupoemail) > 0) {

                    $emailsVO = new EmailsVO();
                    $emailsVO->codgrupoemail = $paginasVO->codgrupoemail;

                    if (0 == (int) $emailsVO->codgrupoemail) {
                        throw new SequenceException("Necessário informar o codigo do grupo de emails - " . __LINE__);
                    }

                    $emailsNewslettersVO = new EmailsNewslettersVO();
                    $emailsNewslettersVO->codnewsletter = $newslettersVO->codnewsletter;
                    $emailsNewslettersVO->emails = array();

                    $emails = new Emails();
                    $emails->appropriateMails($emailsVO);

                    for ($i = 0; $i < getCounter($emails->result); $i++) {
                        //$emailsNewslettersVO->emails[] = $emails->result[$i]->codemail;
                        $emailsNewslettersVO->emails[] = $emails->result[$i];
                    }

                    $emailsNewsletters = new EmailsNewsletters();
                    $emailsNewsletters->inserirDadosAMF($emailsNewslettersVO);

                    $newslettersVO->codgrupoemail = $paginasVO->codgrupoemail;

                }

                $newsletters->emptyRec = false;
                $newsletters->alterarDadosAMF($newslettersVO);

                //throw new SequenceException($newslettersVO -> codnewsletter);

                //*********************************************
                //RETORNA O NOVO REGISTRO CRIADO
                //*********************************************
                $listNewslettersVO = new NewslettersVO();
                $listNewslettersVO->codnewsletter = $newslettersVO->codnewsletter;
                $arrReturn = $newsletters->listarDadosAMF($listNewslettersVO);
            }

            /**
             * Conversão de publicações para notificacoes em webpush
             */

            if ($dados->tipoconversao == 2) {

                //*********************************************
                //LISTA LOJAS
                //*********************************************
                $lojas = new Lojas();
                $lojas->listarDadosAMF(new LojasVO());

                //*********************************************
                //LISTA PÁGINA
                //*********************************************
                $paginasVO = new PaginasVO();
                $paginasVO->codpagina = $dados->codpagina;

                if (0 == (int) $paginasVO->codpagina) {
                    throw new SequenceException("Necessário informar o código da página - " . __LINE__);
                }

                $paginas = new Paginas();
                $paginas->getPaginaByCod($paginasVO);

                $notificacoesVO = new NotificacoesVO();

                //*********************************************
                //LISTA PUBLICAÇÕES SELECIONADAS NO CONVERSOR
                // loop no array de publicacoes selecionadas
                //*********************************************
                for ($i = 0; $i < getCounter($dados->publications); $i++) {

                    //*********************************************
                    //INSERE NOVA NOTIFICAÇAO E GERA PRÓXIMO CODIGO
                    //*********************************************
                    $notificacoesVO = new NotificacoesVO();

                    $notificacoes = new Notificacoes();
                    $notificacoesVO->codnotificacao = $notificacoes->inserirDadosAMF()->proximocodigo;

                    if ($notificacoesVO->codnotificacao == 0) {
                        throw new SequenceException("Próximo código x gerado - " . __LINE__);
                    }

                    //*********************************************
                    // COPIAR OS DADOS E ALTERA O REGISTRO DO NOVO INSERT
                    //*********************************************
                    $notificacoesVO->codloja = (int) $lojas->result[0]->codloja;
                    $notificacoesVO->titulo = strip_tags($dados->publications[$i]->titulo);
                    $notificacoesVO->codpagina = (int) $paginasVO->codpagina;
                    $notificacoesVO->mensagem = strip_tags($dados->publications[$i]->texto);
                    $notificacoesVO->url = $dados->publications[$i]->link;
                    $notificacoesVO->destino = Notificacoes::DESTINO_AMBOS;

                    /* se nao hovuer link na pub, pega o endereco do site da loja*/
                    if (empty($notificacoesVO->url)) {
                        $notificacoesVO->url = $this->forceHttpLink($lojas->get("site"));
                    }

                    //*********************************************
                    // COPIAR DAS IMAGENS
                    //*********************************************
                    $obFotoCadastrosVO = new FotosCadastrosVO();
                    $obFotoCadastrosVO->codpublicacao = $dados->publications[$i]->codpublicacao;

                    $obFotoCadastrosVO->mandatoryProp(array("codpublicacao"));

                    $obFotosCadastros = new FotosCadastros();
                    $obFotosCadastros->listToServices($obFotoCadastrosVO);

                    for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {

                        $obFotoCadastrosVO = new FotosCadastrosVO();
                        $obFotoCadastrosVO->codnotificacao = $notificacoesVO->codnotificacao;

                        /* copy img grand*/
                        $imagemGd = new Imagens("", $this->utils->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotogd')));
                        $imagemGd->justCopyFiles("_gd_" . $notificacoesVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obFotoCadastrosVO->fotogd = $imagemGd->getNovoNome();

                        /* copy img pqna*/
                        $imagemPq = new Imagens("", $this->utils->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotopq')));
                        $imagemPq->justCopyFiles("_pq_" . $notificacoesVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obFotoCadastrosVO->fotopq = $imagemPq->getNovoNome();

                        $obFotoCadastrosVO->nome = $obFotosCadastros->getItem($ifot, 'nome');
                        $obFotoCadastrosVO->title = $obFotosCadastros->getItem($ifot, 'title');

                        $obFotosCadastros->cadastraImgNotificacoes($obFotoCadastrosVO);

                    }

                    $notificacoes->forceFieldsEmpty(false);
                    $notificacoes->alterarDadosAMF($notificacoesVO);

                }

                //*********************************************
                //RETORNA O NOVO REGISTRO CRIADO
                //*********************************************
                $tempNotificacoesVO = new NotificacoesVO();
                $tempNotificacoesVO->codnotificacao = $notificacoesVO->codnotificacao;
                $arrReturn = $notificacoes->listarDadosAMF($tempNotificacoesVO);
            }

            /**
             * Conversão para newsletters de publicações e produtos
             * pode vir da diretiva de conversao
             */
            if ($dados->tipoconversao == 3) {

                $newslettersVO = new NewslettersVO();
                $newslettersVO->codloja = $dados->codloja;
                $newslettersVO->codpagina = $dados->codpagina;

                $newsletters = new Newsletters();
                $newsletters->newslettersMultiOrigins($newslettersVO);

            }

            //*********************************************
            //FINALIZA A TRANSAÇÃO
            //*********************************************
            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $arrReturn;

        } catch (SequenceException $e) {
            throw new SequenceException($e->getMessage());
        }
    }

    // recorte o texto, deixa com uma quantidade especifica de caracteres
    public function getDinamicText($text)
    {

        if (!empty($text)) {
            $util = new Utils();
            $par = $util->getValParameter("maxcharsnewstext");
            if ($par != false && 0 < (int) $par) {
                $text = substr($text, 0, $par);

                /* acrecenta texto ao final do texto*/
                //$util = new Utils();
                $par = $util->getValParameter("addnewsfinaltext");
                if ($par != false && strlen($par) > 0) {
                    $text .= $par;
                }

            }

            if (!$this->checkIsHTML($text)) {
                $text = nl2br($text);
            }

        }

        return $text;
    }

}
