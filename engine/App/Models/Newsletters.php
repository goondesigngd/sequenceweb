<?php

class Newsletters extends ADAO
{

    /**
     * TIPO DE CONTEUDO
     */
    const TIPO_TEXTO = 1;
    const TIPO_HTML = 2;

    /**
     * Prioridades
     * 1 = Alto
     * 3 = Norml
     * 4 = Baixo
     */

    const PRIORIDADE_ALTA = 1;
    const PRIORIDADE_NORMAL = 2;
    const PRIORIDADE_BAIXA = 3;

    public function listarDadosAMF(NewslettersVO $dados = null)
    {

        $sql = " SELECT
				codnewsletter as id,
                *,
                (SELECT razao FROM {$this->getSchema("lojas")} WHERE codloja = n.codloja ) AS loja
				FROM {$this->getSchema("newsletters")}  n
				WHERE n.reciclar = false ";

        if (!empty($dados->codnewsletter)) {
            $sql .= " AND n.codnewsletter = {$dados->codnewsletter}";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND n.codloja = {$dados->codloja}";
        }

        if (!empty($dados->assunto)) {
            $sql .= " AND n.assunto ilike '%{$dados->assunto}%'";
        }

        if (!empty($dados->emailremetente)) {
            $sql .= " AND n.emailremetente ilike '%{$dados->emailremetente}%'";
        }

        if (!empty($dados->nomeremetente)) {
            $sql .= " AND n.nomeremetente ilike '%{$dados->nomeremetente}%'";
        }

        if (!empty($dados->dataagendainicial)) {
            $sql .= " AND n.dataagenda >= {$dados->dataagendainicial}";
        }

        if (!empty($dados->dataagendafinal)) {
            $sql .= " AND n.dataagenda <= {$dados->dataagendafinal}";
        }

        if (!empty($dados->datacriacaoinicio)) {
            $sql .= " AND n.datacriacao >= {$dados->datacriacaoinicio}";
        }

        if (!empty($dados->datacriacaofinal)) {
            $sql .= " AND n.datacriacao <= {$dados->datacriacaofinal}";
        }

        if (!empty($dados->dataenvioinicio)) {
            $sql .= " AND n.dataenvio >= {$dados->dataenvioinicio}";
        }

        if (!empty($dados->dataenviofinal)) {
            $sql .= " AND n.dataenvio <= {$dados->dataenviofinal}";
        }
        if (!empty($dados->assunto)) {
            $sql .= " AND n.assunto ilike '%{$dados->assunto}%'";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND n.inativar = true ";
            } else {
                $sql .= " AND n.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY n.codnewsletter DESC";
        }

        // comentado temporáriamente para nao sobrecarregar o processamento
        // por conta das estatisticas de cada news
        //if (!empty($dados->limite)) {
        // $sql .= " LIMIT {$dados->limite}";
        //}

        $sql .= " LIMIT 10 ";

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // carrega dados que vão atualizar própria news
    public function atualizarDados(NewslettersVO $dados)
    {

        $dados->mandatoryProp(array("codnewsletter"));

        $sql = " UPDATE {$this->getSchema("newsletters")}
                SET
                totalemails=(SELECT count(codemailnewsletter) FROM {$this->getSchema("emailsnewsletters")} en WHERE en.codnewsletter = {$dados->codnewsletter} ),
                totalvisto=(SELECT count(codemailnewsletter) FROM {$this->getSchema("emailsnewsletters")} en WHERE en.codnewsletter = {$dados->codnewsletter} AND confirmacao=true),
                totalenviado=(SELECT count(codemailnewsletter) FROM {$this->getSchema("emailsnewsletters")} en WHERE en.codnewsletter = {$dados->codnewsletter} AND en.status=3),
                totalpendente=(SELECT count(codemailnewsletter) FROM {$this->getSchema("emailsnewsletters")} en WHERE en.codnewsletter = {$dados->codnewsletter} AND confirmacao=false),
                totalacessolink=(SELECT count(codemailnewsletter) FROM {$this->getSchema("emailsnewsletters")} en WHERE en.codnewsletter = {$dados->codnewsletter} AND dataacessolink IS NOT NULL),

                totaldescadastrado=(SELECT count(codemailnewsletter) FROM {$this->getSchema("emailsnewsletters")} en
                                    INNER JOIN {$this->getSchema("emails")} e ON e.codemail = en.codemail
                                    WHERE en.codnewsletter = {$dados->codnewsletter} AND e.descadastro = true)

                    WHERE codnewsletter = {$dados->codnewsletter} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista dados
     */
    public function listToServices(NewslettersVO $dados)
    {

        $sql = " SELECT
				*
				FROM {$this->getSchema("newsletters")}  n
				WHERE n.reciclar = false
				AND datatermino IS NULL
                AND inativar = false
                AND agenda = true ";

        if (!empty($dados->codnewsletter)) {
            $sql .= " AND n.codnewsletter = {$dados->codnewsletter} ";
        }

        //$sql .= " ORDER BY n.codnewsletter DESC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listarNewslettersProgramadas(NewslettersVO $dados)
    {

        $sql = " SELECT
				*
				FROM {$this->getSchema("newsletters")}  n
				WHERE n.reciclar = false
				AND n.inativar = false
                AND n.datatermino IS NULL
				AND n.agenda = true
                AND CAST(n.dataagenda+n.horaagenda AS TIMESTAMP) <= CAST('{$dados->dataagenda} {$dados->horaagenda}' AS TIMESTAMP)
                AND CAST(n.datacriacao AS TIMESTAMP) >= CAST('{$dados->datacriacao}' AS TIMESTAMP) ";

        $sql .= " ORDER BY n.codnewsletter DESC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(NewslettersVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codnewsletter) AS proximocodigo
												FROM {$obQuery->getSchema("newsletters")}  p
												WHERE p.assunto is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("newsletters")}  (
            									codnewsletter, assunto)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codnewsletter),0)) AS proximocodigo
												FROM {$obQuery->getSchema("newsletters")}   ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(NewslettersVO $dados)
    {

        $dados->mandatoryProp(array("codnewsletter"));

        // obtem a descricao do email
        if (!$this->validaMailPadrao($dados->emailremetente)) {
            throw new SequenceException("Favor, informe um e-mail de remetente válido diferente de: " . $dados->emailremetente);
        }

//         $dados->assunto = TrataCaracteres::caracteresParaBanco($dados->assunto);
        //         $dados->emailremetente = TrataCaracteres::caracteresParaBanco($dados->emailremetente);
        //         $dados->nomeremetente = TrataCaracteres::caracteresParaBanco($dados->nomeremetente);
        //         $dados->linkimagem = TrataCaracteres::caracteresParaBanco($dados->linkimagem);
        //         dd($dados, $dados->assunto);

        // para resolver o problema do angular-editor
        if (!empty($dados->texto)) {
            $dados->texto = str_replace(array("unsafe:"), "", $dados->texto);
        }
        //$dados->texto = TrataCaracteres::caracteresParaBancoHtml($dados->texto);

        if ($dados->tipo == Newsletters::TIPO_TEXTO) {
            //$dados->texto = TrataCaracteres::caracteresParaBanco($dados->texto);
        }

        //********************************************
        //**** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
        //********************************************
        // $obQuery = new QueryManager();
        // $obQuery->strartTransaction(__METHOD__);

        $this->setTable($this->getSchema("newsletters"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupoemail", $dados->codgrupoemail, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpublicacao", $dados->codpublicacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("coddiretivaconversao", $dados->coddiretivaconversao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpagina", $dados->codpagina, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("prioridade", $dados->prioridade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipo", $dados->tipo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datacriacao", $dados->datacriacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("dataenvio", $dados->dataenvio, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("datatermino", $dados->datatermino, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("assunto", $dados->assunto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("emailremetente", $dados->emailremetente, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("emailresposta", $dados->emailresposta, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nomeremetente", $dados->nomeremetente, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("linkimagem", $dados->linkimagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("texto", $dados->texto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("modeloenviado", $dados->modeloenviado, QueryManager::$tipo_char, $this->emptyRec);

        if ($dados->agenda) {
            $this->setFieldAndValue("agenda", $dados->agenda, QueryManager::$tipo_char, $this->emptyRec);
            $this->setFieldAndValue("dataagenda", $dados->dataagenda, QueryManager::$tipo_data, $this->emptyRec);
            $this->setFieldAndValue("horaagenda", $dados->horaagenda, QueryManager::$tipo_time, $this->emptyRec);
        }

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codnewsletter", $dados->codnewsletter);

        $this->update($this->getPreparedUpdateStatement());

        //** insert dos emails da newsletter
        $emailsNewslettersVO = new EmailsNewslettersVO();
        $emailsNewslettersVO->codnewsletter = $dados->codnewsletter;
        $emailsNewslettersVO->emails = $dados->emails;

        $emailsNewsletters = new EmailsNewsletters();
        $emailsNewsletters->inserirDadosAMF($emailsNewslettersVO);

        $this->atualizarDados($dados);

        //return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(NewslettersVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $newslettersVO = new NewslettersVO();
                $newslettersVO->codnewsletter = $dados->selects[$i];
                $this->excluir($newslettersVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(NewslettersVO $dados)
    {

        $dados->mandatoryProp(array("codnewsletter"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema("newsletters")} WHERE codnewsletter = {$dados->codnewsletter}");
    }

    // Convert to newsletters
    // Possivelmente esta funcao irá para o MODEL newsletter
    public function newsletterGenerate(NewslettersVO $newslettersVO, array $arr_emailVO = null)
    {

        $newslettersVO->mandatoryProp(array("codloja", "codpagina"));

        //*********************************************
        //LISTA LOJAS
        //*********************************************
        $lojasVO = new LojasVO();
        $lojasVO->codloja = $newslettersVO->codloja;

        $lojas = new Lojas();
        $lojas->listarDadosAMF($lojasVO);

        //*********************************************
        //LISTA DE PÁGINAS
        //*********************************************
        $paginasVO = new PaginasVO();
        $paginasVO->codpagina = $newslettersVO->codpagina;

        $paginas = new Paginas();
        //$paginas->listarDadosAMF($paginasVO);
        $paginas->getPaginaByCod($paginasVO);

        $newslettersVO->texto = TrataCaracteres::caracteresParaBancoHtml(trim($paginas->get("modelo")));

        //*********************************************
        // LISTA PUBLICAÇÕES
        //*********************************************
        $publicacoesVO = new PublicacoesVO();
        $publicacoesVO->codloja = $newslettersVO->codloja;
        $publicacoesVO->codpagina = $paginasVO->codpagina;
        $publicacoesVO->addOrder('codpublicacao', 'ASC');
        $publicacoesVO->limite = $paginas->get("registrosporpagina");

        $publicacoes = new Publicacoes();
        $publicacoes->getPublishesToApi($publicacoesVO);

        if (getCounter($publicacoes->result) == 0) {
            throw new SequenceException("Não foi encontrado publicações vinculada a página ({$paginas->get('codpagina')} - {$paginas->get('descricao')}) para gerar uma newsletter.");
        }

        $newslettersVO->codpublicacao = $publicacoes->get("codpublicacao");
        $newslettersVO->assunto = $publicacoes->get("titulo");

        // textos
        $newslettersVO->texto = str_replace(array("[publicacao:titulo]"), $publicacoes->get("titulo"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[publicacao:subtitulo]"), nl2br($this->getDinamicText($publicacoes->get("subtitulo"))), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[publicacao:texto]"), nl2br($this->getDinamicText($publicacoes->get("texto"))), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[publicacao:titulolink]"), $publicacoes->get("titulolink"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[publicacao:link]"), $publicacoes->get("link"), $newslettersVO->texto);

        // Não havendo assunto, bloqueia
        $newslettersVO->mandatoryProp(array("assunto", "texto"));

        //*********************************************
        //INSERE NOVA NEWSLETTER E GERA PRÓXIMO CÓDIGO
        //*********************************************

        $newslettersVO->codnewsletter = (new Newsletters())->inserirDadosAMF()->proximocodigo;

        if (empty($newslettersVO->codnewsletter)) {
            throw new SequenceException("Próximo codigo não pode ser gerado - " . __LINE__);
        }

        //*********************************************
        // COPIAR OS DADOS E ALTERA O REGISTRO DO NOVO INSERT
        //*********************************************

        $newslettersVO->codloja = $lojas->get("codloja");
        $newslettersVO->nomeremetente = $lojas->get("fantasia");
        $newslettersVO->emailremetente = $lojas->get("emailremetente");
        $newslettersVO->emailresposta = (empty($lojas->get("emailresposta")) ? $lojas->get("emailremetente") : $lojas->get("emailresposta"));
        $newslettersVO->datacriacao = $this->setQuotationMarkToDb($this->getCurrentDate());
        $newslettersVO->tipo = Newsletters::TIPO_HTML;
        $newslettersVO->codpagina = $paginasVO->codpagina;
        //$newslettersVO->assunto = \ForceUTF8\Encoding::toUTF8($newslettersVO->assunto);
        

        $newslettersVO->texto = $this->buildMailBody($newslettersVO);

        // substituição de variáveis
        $newslettersVO->texto = str_replace(array("[loja:site]"), $lojas->get("site"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[loja:razao]"), $lojas->get("razao"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[loja:fantasia]"), $lojas->get("fantasia"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[loja:email]"), $lojas->get("email"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[loja:fone]"), $lojas->get("fone"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[loja:celular]"), $lojas->get("celular"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[loja:fax]"), $lojas->get("fax"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[loja:endereco]"), $lojas->get("endereco"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[loja:numero]"), $lojas->get("numero"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[loja:cep]"), $lojas->get("cep"), $newslettersVO->texto);
        $newslettersVO->texto = str_replace(array("[loja:cep]"), $lojas->get("cep"), $newslettersVO->texto);

        //*********************************************
        // HAVENDO RELAÇÃO DE EMAILS, INSERIR TODOS
        //*********************************************

        $emailsNewslettersVO = new EmailsNewslettersVO();
        $emailsNewslettersVO->codnewsletter = $newslettersVO->codnewsletter;

        $emailsNewslettersVO->emails = array();

        //*********************************************
        // SE $arr_emailVO NULL BUSCA OS EMAIL DO GRUPO
        //*********************************************
        $arr_valid_unique = array();

        if (is_null($arr_emailVO)) {
            //*********************************************
            // LISTA EMAILS
            // HAVENDO DEFINIÇÃO DE GRUPOA NA PAGINA DA PUBLICAÇÃO,
            // ENTÃO SELECIONA OS GRUPOS
            //*********************************************
            if ($newslettersVO->codgrupoemail > 0) {

                $emailsVO = new EmailsVO();
                $emailsVO->codgrupoemail = $newslettersVO->codgrupoemail;

                if (0 == (int) $emailsVO->codgrupoemail) {
                    throw new SequenceException("Necessário informar o código do grupo de emails - " . __LINE__);
                }

                $emails = new Emails();
                $emails->listarDadosAMF($emailsVO);

                for ($i = 0; $i < getCounter($emails->result); $i++) {

                    // não permite redundancia de email
                    if (!isset($arr_valid_unique[$arr_emailVO[$i]->codemail])) {

                        $emailsNewslettersVO->emails[] = $emails->result[$i]->codemail;

                        $arr_valid_unique[$arr_emailVO[$i]->codemail] = true;
                    }
                }
            }

        } else {

            for ($i = 0; $i < getCounter($arr_emailVO); $i++) {
                // não permite redundancia de email
                if (!isset($arr_valid_unique[$arr_emailVO[$i]->codemail])) {

                    $emailsNewslettersVO->emails[] = $arr_emailVO[$i]->codemail;

                    $arr_valid_unique[$arr_emailVO[$i]->codemail] = true;
                }
            }
        }

        $emailsNewsletters = new EmailsNewsletters();
        $emailsNewsletters->inserirDadosAMF($emailsNewslettersVO);

        $newsletters = new Newsletters();
        $newsletters->emptyRec = false;
        $newsletters->alterarDadosAMF($newslettersVO);

        // return para ser utilizado com disparo immediato
        // em casos onde a hospedagem apresenta restrições de schedulers
        return $newslettersVO;

    }

    // constructo mail body
    public function buildMailBody(NewslettersVO $newslettersVO)
    {

        //*********************************************
        // LOCALIZAÇAO DA STRING DE LOOP
        //*********************************************
        $loopStartWord = "[publicacao:start-loop]";
        $loopEndWord = "[publicacao:end-loop]";

        $posStartLoop = strpos($newslettersVO->texto, $loopStartWord);
        $posEndLoop = strpos($newslettersVO->texto, $loopEndWord);

        $loopStartString = "";
        $loopEndString = "";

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

        $newLoopString = $loopString;

        // guarda codigo da publicacao na newsletter quando for apenas uma

        // replaces de textos
        $newLoopString = str_replace(array("[publicacao:titulo]"), $newslettersVO->assunto, $newLoopString);
        //$newLoopString = str_replace(array("[publicacao:subtitulo]"), $dados -> publications[$i] -> subtitulo, $newLoopString);
        //$newLoopString = str_replace(array("[publicacao:texto]"), nl2br($this -> getDinamicText($newslettersVO -> assunto)), $newLoopString);
        //$newLoopString = str_replace(array("[publicacao:titulolink]"), $dados -> publications[$i] -> titulolink, $newLoopString);
        //$newLoopString = str_replace(array("[publicacao:link]"), $dados -> publications[$i] -> link, $newLoopString);

        $loopStartString .= $newLoopString;

        // copia das imagens por publicacao
        // sera copiado todas as imagens de cada publicacao
        // e sera levado para newletters tendo a capa setado com na publicacao
        if (!empty($newslettersVO->coddiretivaconversao) || !empty($newslettersVO->codpublicacao)) {

            // verifica primeiramente se existe imagens em publicaçõe
            $obFotoCadastrosVO = new FotosCadastrosVO();
            $obFotoCadastrosVO->codpublicacao = $newslettersVO->codpublicacao;

            $obFotosCadastros = new FotosCadastros();
            $obFotosCadastros->listToServices($obFotoCadastrosVO);

            if ($obFotosCadastros->getCount() == 0) {

                // não havendo imagens em publicações, fará a busca em diretivas
                $obFotoCadastrosVO = new FotosCadastrosVO();
                $obFotoCadastrosVO->coddiretivaconversao = $newslettersVO->coddiretivaconversao;

                $obFotosCadastros = new FotosCadastros();
                $obFotosCadastros->listToServices($obFotoCadastrosVO);
            }

            // if (0 == (int) $newslettersVO->coddiretivaconversao && 0 == (int) $newslettersVO->codpublicacao) {
            //     throw new SequenceException("Nao foi informado codigo de diretiva ou publicacao para conversao da newsletter " . $newslettersVO->assunto);
            // }

            $obFotosCadastros = new FotosCadastros();
            $obFotosCadastros->listToServices($obFotoCadastrosVO);

            for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {

                $obFotoNewsVO = new FotosCadastrosVO();
                $obFotoNewsVO->codnewsletter = $newslettersVO->codnewsletter;

                $imagemGd = new Imagens("", $this->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotogd')));
                $imagemGd->justCopyFiles("_gd_" . $newslettersVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                $obFotoNewsVO->fotogd = $imagemGd->getNovoNome();

                $imagemPq = new Imagens("", $this->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotopq')));
                $imagemPq->justCopyFiles("_pq_" . $newslettersVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                $obFotoNewsVO->fotopq = $imagemPq->getNovoNome();

                $obFotoNewsVO->nome = $obFotosCadastros->getItem($ifot, 'nome');
                $obFotoNewsVO->title = $obFotosCadastros->getItem($ifot, 'title');

                $obFotosCadastros->cadastraImgNewsletters($obFotoNewsVO);

            }

        }

        $newslettersVO->texto = $loopStartString . $loopEndString;
        //$newslettersVO->texto = \ForceUTF8\Encoding::toUTF8($newslettersVO->texto);
        $newslettersVO->texto = $this->getCompressedText($newslettersVO->texto);

        return $newslettersVO->texto;

    }

    /**
     * Cria uma newsletters a partir da modelo utilizando tabela de
     * produtos e publicações
     */
    public function newslettersMultiOrigins(NewslettersVO $newslettersVO, array $arr_publicacoes = null, array $arr_produtos = null)
    {

        $newslettersVO->mandatoryProp(array("codpagina", "codloja"));

        //*********************************************
        //INICIA A TRANSAÇÃO
        //*********************************************
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        //*********************************************
        //LISTA LOJAS
        //*********************************************
        $lojaVO = new LojasVO();
        $lojaVO->codloja = $newslettersVO->codloja;

        $lojas = new Lojas();
        $lojas->listarDadosAMF($lojaVO);

        //*********************************************
        //LISTA PÁGINA
        //*********************************************
        $paginasVO = new PaginasVO();
        $paginasVO->codpagina = $newslettersVO->codpagina;

        $paginas = new Paginas();
        $paginas->getPaginaByCod($paginasVO);

        //*********************************************
        //INSERE NOVA NEWSLETTER E GERA PRÓXIMO CODIGO
        //*********************************************
        $newsletters = new Newsletters();
        $newslettersVO->codnewsletter = (new Newsletters())->inserirDadosAMF()->proximocodigo;

        if (empty($newslettersVO->codnewsletter)) {
            throw new SequenceException("Próximo código não foi gerado - " . __LINE__);
        }

        //*********************************************
        // COPIAR OS DADOS E ALTERA O REGISTRO DO NOVO INSERT
        //*********************************************
        $newslettersVO->codloja = $lojas->get("codloja");
        $newslettersVO->emailremetente = $lojas->get("email");
        $newslettersVO->nomeremetente = $lojas->get("fantasia");
        $newslettersVO->emailresposta = (empty($lojas->get("emailresposta")) ? $lojas->get("email") : $lojas->get("emailresposta"));
        $newslettersVO->datacriacao = $this->setQuotationMarkToDb($this->getCurrentDate());
        $newslettersVO->tipo = Newsletters::TIPO_HTML;
        $newslettersVO->codpagina = $paginasVO->codpagina;
        $newslettersVO->texto = TrataCaracteres::caracteresParaBancoHtml(trim($paginas->get("modelo")));

        if (empty($arr_publicacoes) || is_null($arr_publicacoes)) {

            //*********************************************
            // LISTA PUBLICAÇÕES
            //*********************************************
            $publicacoesVO = new PublicacoesVO();
            $publicacoesVO->codloja = $newslettersVO->codloja;
            $publicacoesVO->codpagina = $paginasVO->codpagina;
            $publicacoesVO->addOrder('codpublicacao', 'ASC');
            $publicacoesVO->limite = $paginas->get("registrosporpagina");

            $publicacoes = new Publicacoes();
            $publicacoes->getPublishesToApi($publicacoesVO);

            $arr_publicacoes = $publicacoes->result;

        }

        if (getCounter($arr_publicacoes) == 0) {
            throw new SequenceException("Não houve publicações para conversão.");
        }

        // Embaralha ordem
        shuffle($arr_publicacoes);

        if (empty($arr_produtos) || is_null($arr_produtos)) {

            //*********************************************
            // Lista produtos
            //*********************************************
            $produtosVO = new ProdutosVO();
            $produtosVO->codloja = $newslettersVO->codloja;
            $produtosVO->produtoimg = 1;
            $produtosVO->limite = 10;

            $produtos = new Produtos();
            $produtos->getProductsToApi($produtosVO);

            $arr_produtos = $produtos->result;
        }

        // Embaralha ordem
        shuffle($arr_produtos);

        //*********************************************
        // LOCALIZAÇAO DA STRING DE LOOP
        //*********************************************

        $session_ini_publicacoes = "[publicacao:start-loop]";
        $session_ini_produtos = "[produto:start-loop]";

        $publicacao_index = 0;
        $produto_index = 0;

        $arr_key_words_sessions[] = array('key_start' => $session_ini_publicacoes, 'key_end' => "[publicacao:end-loop]");
        $arr_key_words_sessions[] = array('key_start' => $session_ini_produtos, 'key_end' => "[produto:end-loop]");

        $count_img = 0;

        $there_is_key = true;

        while ($there_is_key == true) {

            $there_is_key = false;

            foreach ($arr_key_words_sessions as $key => $obj_value) {

                $obj_value = (object) $obj_value;

                // encontra possicoes iniciais
                $position_initial_block = strpos($newslettersVO->texto, $obj_value->key_start);
                $position_final_block = strpos($newslettersVO->texto, $obj_value->key_end);

                $initial_piece = "";
                $final_piece = "";
                $core_piece = "";

                // Checa existencia de chaves no modelo
                if ($position_initial_block && $position_final_block) {

                    // ativa novo loop
                    $there_is_key = true;

                    // recorta a parte inicial do modelo
                    $initial_piece = substr($newslettersVO->texto, 0, $position_initial_block);

                    // recorta a parte do loop do modelo
                    $core_lenth = ($position_final_block - ($position_initial_block + strlen($obj_value->key_start)));

                    $core_piece = substr($newslettersVO->texto, $position_initial_block + strlen($obj_value->key_start), $core_lenth);

                    // recorta a parte final do modelo
                    $final_piece = substr($newslettersVO->texto, $position_final_block + strlen($obj_value->key_end));

                    // Session para filtro de publicacoes
                    if ($obj_value->key_start == $session_ini_publicacoes) {

                        for ($i = 0; $i < getCounter($arr_publicacoes); $i++) {

                            // Utiliza a primeira publicacão como publicação mestre
                            $newslettersVO->assunto = $arr_publicacoes[0]->titulo;
                            $newslettersVO->codpublicacao = $arr_publicacoes[0]->codpublicacao;

                            // Encerra o laço, caso o index seja superior
                            // a quantidade de registros retornados
                            if ($publicacao_index > getCounter($arr_publicacoes)) {
                                break;
                            }

                            $piece_to_replace = $core_piece;

                            if (0 == (int) $newslettersVO->codpublicacao) {
                                throw new SequenceException("Nao foi informado codigo de publicacao para a newsletter " . __LINE__);
                            }

                            // check links
                            if (empty($arr_publicacoes[$publicacao_index]->link)) {
                                $arr_publicacoes[$publicacao_index]->link = $lojas->get("site");
                            }

                            $arr_publicacoes[$publicacao_index]->link = Helpers::buildUrl($arr_publicacoes[$publicacao_index]->link);

                            // Replaces de textos
                            $piece_to_replace = str_replace(array("[publicacao:titulo]"), $arr_publicacoes[$publicacao_index]->titulo, $piece_to_replace);
                            $piece_to_replace = str_replace(array("[publicacao:subtitulo]"), $arr_publicacoes[$publicacao_index]->subtitulo, $piece_to_replace);
                            $piece_to_replace = str_replace(array("[publicacao:texto]"), nl2br($this->getDinamicText($arr_publicacoes[$publicacao_index]->texto)), $piece_to_replace);
                            $piece_to_replace = str_replace(array("[publicacao:titulolink]"), $arr_publicacoes[$publicacao_index]->titulolink, $piece_to_replace);
                            $piece_to_replace = str_replace(array("[publicacao:link]"), $arr_publicacoes[$publicacao_index]->link, $piece_to_replace);

                            // Cópia das imagens de publicações
                            $obFotoCadastrosVO = new FotosCadastrosVO();
                            $obFotoCadastrosVO->codpublicacao = $arr_publicacoes[$publicacao_index]->codpublicacao;

                            $obFotosCadastros = new FotosCadastros();
                            $obFotosCadastros->listToServices($obFotoCadastrosVO);

                            for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {

                                $count_img++;

                                $piece_to_replace = str_replace(array("[publicacao:img]"), "[news:img" . $count_img . "]", $piece_to_replace);
                                $piece_to_replace = str_replace(array("[publicacao:linkimg]"), "[news:linkimg" . $count_img . "]", $piece_to_replace);

                                $fotoNewsVO = new FotosCadastrosVO();
                                $fotoNewsVO->codnewsletter = $newslettersVO->codnewsletter;

                                $imagemGd = new Imagens("", $this->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotogd')));
                                $imagemGd->justCopyFiles("_gd_" . $newslettersVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                                $fotoNewsVO->fotogd = $imagemGd->getNovoNome();

                                $imagemPq = new Imagens("", $this->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotopq')));
                                $imagemPq->justCopyFiles("_pq_" . $newslettersVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                                $fotoNewsVO->fotopq = $imagemPq->getNovoNome();

                                $fotoNewsVO->nome = $obFotosCadastros->getItem($ifot, 'nome');
                                $fotoNewsVO->title = $obFotosCadastros->getItem($ifot, 'title');

                                $fotosNews = new FotosCadastros();
                                $fotosNews->cadastraImgNewsletters($fotoNewsVO);

                                break;

                            }

                            $publicacao_index++;

                            // Checa se na sessão de loop existe limite de registro por sessao
                            $max_loops = (int) $this->extractParamKey($piece_to_replace);

                            $piece_to_replace = $this->cleanParamKey($piece_to_replace, "[ini-max-loop]" . $max_loops . "[end-max-loop]");

                            $initial_piece .= $piece_to_replace;

                            if ($max_loops > 0) {

                                if (($i + 1) < $max_loops) {
                                    continue;
                                }
                            }

                            break;

                        }
                    }

                    // Session para filtro de produtos
                    if ($obj_value->key_start == $session_ini_produtos) {

                        for ($i = 0; $i < getCounter($arr_produtos); $i++) {

                            // Encerra o laço, caso o index seja superior
                            // a quantidade de registros retornados
                            if ($produto_index > getCounter($arr_produtos)) {
                                break;
                            }

                            if (empty($newslettersVO->assunto)) {
                                $newslettersVO->assunto = $arr_produtos[0]->descricao;
                            }

                            $piece_to_replace = $core_piece;

                            // check links
                            if (empty($arr_produtos[$produto_index]->link)) {
                                $arr_produtos[$produto_index]->link = $lojas->get("site");
                            }

                            $arr_produtos[$produto_index]->link = Helpers::buildUrl($arr_produtos[$produto_index]->link);

                            // Se não houver observação, utiliza a descrição.
                            if (empty($arr_produtos[$produto_index]->observacao)) {
                                $arr_produtos[$produto_index]->observacao = $arr_produtos[$produto_index]->descricao;
                            }

                            // Replaces de textos de produtos
                            $piece_to_replace = str_replace(array("[produto:codigo]"), $arr_produtos[$produto_index]->codproduto, $piece_to_replace);
                            $piece_to_replace = str_replace(array("[produto:referencia]"), $arr_produtos[$produto_index]->referencia, $piece_to_replace);
                            $piece_to_replace = str_replace(array("[produto:maxparcelas]"), $arr_produtos[$produto_index]->maxparcelas, $piece_to_replace);
                            $piece_to_replace = str_replace(array("[produto:descricao]"), $arr_produtos[$produto_index]->descricao, $piece_to_replace);
                            $piece_to_replace = str_replace(array("[produto:observacao]"), nl2br($this->getDinamicText($arr_produtos[$produto_index]->observacao)), $piece_to_replace);
                            $piece_to_replace = str_replace(array("[produto:fichatecnica]"), nl2br($this->getDinamicText($arr_produtos[$produto_index]->fichatecnica)), $piece_to_replace);
                            $piece_to_replace = str_replace(array("[produto:link]"), $arr_produtos[$produto_index]->link, $piece_to_replace);
                            //$piece_to_replace = str_replace(array("[produto:venda]"), $arr_produtos[$produto_index] -> venda, $piece_to_replace);
                            $piece_to_replace = str_replace(array("[produto:vendaformatado]"), $this->getCurrencyFormat($arr_produtos[$produto_index]->venda), $piece_to_replace);

                            $piece_to_replace = str_replace(array("[produto:vendasemdecimal]"), $this->getPartOfString($this->getCurrencyFormat($arr_produtos[$produto_index]->venda)), $piece_to_replace);
                            $piece_to_replace = str_replace(array("[produto:vendasapenasdecimal]"), $this->getPartOfString($this->getCurrencyFormat($arr_produtos[$produto_index]->venda), 1), $piece_to_replace);

                            if ($arr_produtos[$produto_index]->tipo == Produtos::TIPO_PADRAO) {
                                $piece_to_replace = str_replace(array("[produto:infopreco]"), "por apenas", $piece_to_replace);
                            }

                            if ($arr_produtos[$produto_index]->tipo == Produtos::TIPO_COMPOSTO) {
                                $piece_to_replace = str_replace(array("[produto:infopreco]"), "a partir de", $piece_to_replace);
                            }

                            // Cópia das imagens de produtos
                            $obFotoCadastrosVO = new FotosCadastrosVO();
                            $obFotoCadastrosVO->codproduto = $arr_produtos[$produto_index]->codproduto;

                            $fotosProdutos = new FotosCadastros();
                            $fotosProdutos->listToServices($obFotoCadastrosVO);

                            for ($ifot = 0; $ifot < $fotosProdutos->countResults; $ifot++) {

                                $count_img++;

                                $piece_to_replace = str_replace(array("[produto:img]"), "[news:img" . $count_img . "]", $piece_to_replace);
                                $piece_to_replace = str_replace(array("[produto:linkimg]"), "[news:linkimg" . $count_img . "]", $piece_to_replace);

                                // tratamento para imagens pequenas
                                $piece_to_replace = str_replace(array("[produto:linkimgpq]"), "[news:linkimgpq" . $count_img . "]", $piece_to_replace);

                                $obFotoNewsVO = new FotosCadastrosVO();
                                $obFotoNewsVO->codnewsletter = $newslettersVO->codnewsletter;

                                $imagemGd = new Imagens("", $this->getDefaultFotosPath(ConexaoPadrao::getSchema(), $fotosProdutos->getItem($ifot, 'fotogd')));
                                $imagemGd->justCopyFiles("_gd_" . $newslettersVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                                $obFotoNewsVO->fotogd = $imagemGd->getNovoNome();

                                $imagemPq = new Imagens("", $this->getDefaultFotosPath(ConexaoPadrao::getSchema(), $fotosProdutos->getItem($ifot, 'fotopq')));
                                $imagemPq->justCopyFiles("_pq_" . $newslettersVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                                $obFotoNewsVO->fotopq = $imagemPq->getNovoNome();

                                $obFotoNewsVO->nome = $fotosProdutos->getItem($ifot, 'nome');
                                $obFotoNewsVO->title = $fotosProdutos->getItem($ifot, 'title');

                                $fotosNews = new FotosCadastros();
                                $fotosNews->cadastraImgNewsletters($obFotoNewsVO);

                                break;

                            }

                            $produto_index++;

                            // Checa se na sessão de loop existe limite de registro por sessao
                            $max_loops = (int) $this->extractParamKey($piece_to_replace);

                            $piece_to_replace = $this->cleanParamKey($piece_to_replace, "[ini-max-loop]" . $max_loops . "[end-max-loop]");

                            $initial_piece .= $piece_to_replace;

                            if ($max_loops > 0) {

                                if (($i + 1) < $max_loops) {
                                    continue;
                                }
                            }

                            break;

                        }
                    }

                    $newslettersVO->texto = $initial_piece . $final_piece;

                    // Replaces de textos de lojas
                    $newslettersVO->texto = str_replace(array("[loja:site]"), $lojas->get("site"), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[loja:razao]"), $lojas->get("razao"), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[loja:fantasia]"), $lojas->get("fantasia"), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[loja:email]"), $lojas->get("email"), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[loja:fone]"), $lojas->get("fone"), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[loja:celular]"), $lojas->get("celular"), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[loja:fax]"), $lojas->get("fax"), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[loja:endereco]"), $lojas->get("endereco"), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[loja:numero]"), $lojas->get("numero"), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[loja:cep]"), $lojas->get("cep"), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[loja:cep]"), $lojas->get("cep"), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[loja:validade-promocoes]"), $this->convertDataToBrasilian($this->getCurrentDate("+10")), $newslettersVO->texto);
                    $newslettersVO->texto = str_replace(array("[newsletters:emailresposta]"), $newslettersVO->emailresposta, $newslettersVO->texto);

                }

            }

        }

        //$newslettersVO->texto = \ForceUTF8\Encoding::toUTF8($newslettersVO->texto);
        $newslettersVO->texto = $this->getCompressedText($newslettersVO->texto);

        //*********************************************
        // LISTA EMAILS
        // HAVENDO DEFINIÇÃO DE GRUPOA NA PAGINA DA PUBLICAÇÃO,
        // ENTÃO SELECIONA OS GRUPOS
        //*********************************************
        if (((int) $paginas->get("codgrupoemail")) > 0) {

            $emailsVO = new EmailsVO();
            $emailsVO->codgrupoemail = $paginas->get("codgrupoemail");
            $emailsVO->descadastro = true;

            if (0 == (int) $emailsVO->codgrupoemail) {
                throw new SequenceException("Necessário informar o codigo do grupo de emails - " . __LINE__);
            }

            $emails = new Emails();
            $emails->appropriateMails($emailsVO);

            $emailsNewslettersVO = new EmailsNewslettersVO();
            $emailsNewslettersVO->codnewsletter = $newslettersVO->codnewsletter;

            $emailsNewslettersVO->emails = array();

            for ($i = 0; $i < getCounter($emails->result); $i++) {

                $emailsNewslettersVO->emails[] = $emails->result[$i]->codemail;
            }

            $emailsNewsletters = new EmailsNewsletters();
            $emailsNewsletters->inserirDadosAMF($emailsNewslettersVO);

            $newslettersVO->codgrupoemail = $paginas->get("codgrupoemail");

        }

        $newsletters->emptyRec = false;
        $newsletters->alterarDadosAMF($newslettersVO);

        //*********************************************
        //FINALIZA A TRANSAÇÃO
        //*********************************************
        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        //*********************************************
        //RETORNA O NOVO REGISTRO CRIADO
        //*********************************************
        // $newslettersVO = new NewslettersVO();
        // $newslettersVO->codnewsletter = $obNextNews->proximocodigo;
        // return $newsletters->listarDadosAMF($newslettersVO);
        return $newslettersVO;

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
                $util = new Utils();
                $par = $util->getValParameter("addnewsfinaltext");
                if ($par != false && strlen($par) > 0) {
                    $text .= $par;
                }

            }

        }

        return $text;
    }

    // captura o valor de dentro do texto
    // .... [ini-max-loop]2[end-max-loop]....
    public function extractParamKey($text, $param_ini = "[ini-max-loop]", $param_end = "[end-max-loop]")
    {

        $position_initial = strpos($text, $param_ini);
        $position_final = strpos($text, $param_end);

        $value_size = ($position_final - ($position_initial + strlen($param_ini)));

        $value = substr($text, $position_initial + strlen($param_ini), $value_size);

        return $value;
    }

    // captura o valor de dentro do texto
    // .... [ini-max-loop]2[end-max-loop]....
    public function cleanParamKey($text, $param_key)
    {
        return str_replace(array($param_key), "", $text);
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewBlock(NewslettersVO $dados)
    {
        if (empty($dados->codnewsletter)) {
            $dados->codnewsletter = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codloja", "assunto", "codnewsletter"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function toggleInativar(NewslettersVO $dados)
    {
        $dados->mandatoryProp(["codnewsletter", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("newsletters"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codnewsletter", $dados->codnewsletter, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(NewslettersVO $dados = null)
    {

        $sql = "SELECT count(codnewsletter) FROM {$this->getSchema("newsletters")} n WHERE reciclar = false ";

        if (!empty($dados->codnewsletter)) {
            $sql .= " AND n.codnewsletter = {$dados->codnewsletter} ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND n.inativar = true ";
            } else {
                $sql .= " AND n.inativar = false ";
            }
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

}
