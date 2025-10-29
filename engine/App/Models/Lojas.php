<?php

class Lojas extends ADAO
{

    public function listarDadosAMF(LojasVO $dados = null)
    {

        $this->sql = " SELECT l.codloja as id,
                        (SELECT descricao FROM {$this->getSchema("bairros")} WHERE codbairro = l.codbairro AND inativar = false) as bairro,
                        (SELECT descricao FROM {$this->getSchema("cidades")} WHERE codcidade = l.codcidade AND inativar = false) as cidade,
                        (SELECT sigla FROM {$this->getSchema("estados")} WHERE codestado = l.codestado AND inativar = false) as estado,
                        l.*
                        FROM {$this->getSchema("lojas")} l
                        WHERE l.reciclar = false ";

        if (!empty($dados->codloja)) {
            $this->sql .= " AND l.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codlojafoca)) {
            $this->sql .= " AND l.codlojafoca = {$dados->codlojafoca} ";
        }

        if (!empty($dados->razao)) {
            $this->sql .= " AND l.razao ILIKE '%{$dados->razao}%' ";
        }

        if (!empty($dados->fantasia)) {
            $this->sql .= " AND l.fantasia ILIKE '%{$dados->fantasia}%' ";
        }

        if (!empty($dados->cnpj)) {
            $this->sql .= " AND l.cnpj ILIKE '%{$dados->cnpj}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND l.inativar = true ";
            } else {
                $this->sql .= " AND l.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY l.codloja ASC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToServices(LojasVO $dados)
    {

        $sql = "
		SELECT l.*,
		(SELECT descricao FROM {$this->getSchema("bairros")} WHERE codbairro = l.codbairro AND inativar = false) as bairro,
		(SELECT descricao FROM {$this->getSchema("cidades")} WHERE codcidade = l.codcidade AND inativar = false) as cidade,
		(SELECT descricao FROM {$this->getSchema("estados")} WHERE codestado = l.codestado AND inativar = false) as estado,
		(SELECT sigla FROM {$this->getSchema("estados")} WHERE codestado = l.codestado AND inativar = false) as sigla,
		(SELECT descricao FROM {$this->getSchema("paises")} WHERE codpais = l.codpais AND inativar = false) as pais
		FROM {$this->getSchema("lojas")} l
		WHERE l.inativar = false AND l.reciclar = false
		AND l.codloja = {$dados->codloja} ";

        //$sql .= " ORDER BY l.codloja DESC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // funcao para sendmail - nao mexer
    public function listarDadosSendMail(LojasVO $dados = null)
    {

        $sql = " SELECT  l.*,
        (SELECT descricao FROM {$this->getSchema("bairros")} WHERE codbairro = l.codbairro AND inativar = false) as bairro,
        (SELECT descricao FROM {$this->getSchema("cidades")} WHERE codcidade = l.codcidade AND inativar = false) as cidade,
        (SELECT descricao FROM {$this->getSchema("estados")} WHERE codestado = l.codestado AND inativar = false) as estado,
        (SELECT sigla FROM {$this->getSchema("estados")} WHERE codestado = l.codestado AND inativar = false) as sigla
        FROM {$this->getSchema("lojas")} l
        WHERE l.reciclar = false
        AND l.codloja = {$dados->codloja} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(LojasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codloja) AS proximocodigo
												FROM {$obQuery->getSchema("lojas")} l
												WHERE l.razao is null
												AND l.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("lojas")}(
            									codloja, razao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codloja),0)) AS proximocodigo
												FROM {$obQuery->getSchema("lojas")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(LojasVO $dados)
    {

        $this->setTable($this->getSchema("lojas"));
        $this->setFieldAndValue("razao", $dados->razao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("fantasia", $dados->fantasia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("endereco", $dados->endereco, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("numero", $dados->numero, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("complemento", $dados->complemento, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cep", $dados->cep, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("email", $dados->email, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("fone", $dados->fone, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("celular", $dados->celular, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("fax", $dados->fax, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codpais", $dados->codpais, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codestado", $dados->codestado, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcidade", $dados->codcidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codbairro", $dados->codbairro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codregiao", $dados->codregiao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("fundacao", $dados->fundacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("cnpj", $dados->cnpj, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ie", $dados->ie, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inscmunicipal", $dados->inscmunicipal, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("prazoentrega", $dados->prazoentrega, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("prazomontagem", $dados->prazomontagem, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("iploja", $dados->iploja, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codfornecedorpadrao", $dados->codfornecedorpadrao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("ambientenfe", $dados->ambientenfe, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("diretorionfe", $dados->diretorionfe, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("title", $dados->title, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("keywordtitle", $dados->keywordtitle, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("colortheme", $dados->colortheme, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codetheme", $dados->codetheme, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("googleapikey", $dados->googleapikey, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("googletrackingid", $dados->googletrackingid, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("chatoption", $dados->chatoption, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tokenchat", $dados->tokenchat, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("facebookpixel", $dados->facebookpixel, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("latitudeaddress", $dados->latitudeaddress, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("longitudeaddress", $dados->longitudeaddress, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("textoanexocotacao", $dados->textoanexocotacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("extensoesanexocotacao", $dados->extensoesanexocotacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codpagina", $dados->codpagina, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("modalidadelojavirtual", $dados->modalidadelojavirtual, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipoclienteecommerce", $dados->tipoclienteecommerce, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("subject", $dados->subject, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("publickey", $dados->publickey, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("privatekey", $dados->privatekey, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("coderecaptcha", $dados->coderecaptcha, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("description", $dados->description, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("facebook", $dados->facebook, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("canalyoutube", $dados->canalyoutube, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("linkedin", $dados->linkedin, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("instagram", $dados->instagram, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("twitter", $dados->twitter, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("linkmaps", $dados->linkmaps, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("googlemais", $dados->googlemais, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("whatsapp", $dados->whatsapp, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValue("numerowhatsapp", $dados->numerowhatsapp, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("textowhatsapp", $dados->textowhatsapp, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValue("emailremetente", $dados->emailremetente, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("emailresposta", $dados->emailresposta, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("site", $dados->site, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("host", $dados->host, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("username", $dados->username, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("password", $dados->password, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("port", $dados->port, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("authentication", $dados->authentication, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("secure", $dados->secure, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("mecanismoemail", $dados->mecanismoemail, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cnae", $dados->cnae, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("crt", $dados->crt, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cst", $dados->cst, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cstipi", $dados->cstipi, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cstpis", $dados->cstpis, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cstcofins", $dados->cstcofins, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("celipi", $dados->celipi, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nfeparameters", $dados->nfeparameters, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("rotanewsletters", $dados->rotanewsletters, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("rotaimagens", $dados->rotaimagens, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("rotafiles", $dados->rotafiles, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("horarios", $dados->horarios, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("iframemap", $dados->iframemap, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("valminpedvend", $dados->valminpedvend, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("qtdminitenspedvend", $dados->qtdminitenspedvend, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("coddashboard", $dados->coddashboard, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("facebookdomainverification", $dados->facebookdomainverification, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("periodoarmazenagem", $dados->periodoarmazenagem, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("pesobaseembalagem", $dados->pesobaseembalagem, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("pessoacontato", $dados->pessoacontato, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("facebookverification", $dados->facebookverification, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("markup", $dados->markup, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codloja", $dados->codloja);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function setNewPublicKeys(LojasVO $dados)
    {

        // gera chave publicas e privadas para cadatro da loja
        $lojasVO = new LojasVO();
        $lojasVO->setProp("codloja", $dados->codloja);

        $loja = $this->queryManager->getRowByKey("lojas", "codloja", $lojasVO->codloja);

        $lojasVO->subject = $loja->getItem('email');

        if (empty($lojasVO->subject)) {
            throw new SequenceException("Favor, informe um e-mail ou um site para subject.");
        }

        $notificacoes = new Notificacoes();
        $arr = $notificacoes->getNewVapidKey();

        $lojasVO->publickey = $arr['publicKey'];
        $lojasVO->privatekey = $arr['privateKey'];

        $lojas = new Lojas();
        $lojas->emptyRec = false;

        $lojas->alterarDadosAMF($lojasVO);

    }

    public function getConfigJson(LojasVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $loja = $this->queryManager->getRowByKey("lojas", "codloja", $dados->codloja);

        $certificadosVO = new CertificadosVO();
        $certificadosVO->codloja = $loja->getItem("codloja");

        $certificados = new Certificados();
        $certificados->listarDadosAMF($certificadosVO);

        $estados = $this->queryManager->getRowByKey("estados", "codestado", $loja->getItem('codestado'));

        $utilsNfe = new UtilsNfe();

        $cert_path = $utilsNfe->getPaths(UtilsNfe::$TYPE_PATH_CERT, DIRFILES . $this->getSchema()) . DIRECTORY_SEPARATOR;

        $nfe_path = $utilsNfe->getPaths(UtilsNfe::$TYPE_PATH_NFE, DIRFILES . $this->getSchema());
        // . "/";
        $cte_path = $utilsNfe->getPaths(UtilsNfe::$TYPE_PATH_CTE, DIRFILES . $this->getSchema());
        // . "/";
        $cle_path = $utilsNfe->getPaths(UtilsNfe::$TYPE_PATH_CLE, DIRFILES . $this->getSchema());
        // . "/";
        $nfse_path = $utilsNfe->getPaths(UtilsNfe::$TYPE_PATH_NFSE, DIRFILES . $this->getSchema());
        // . "/";
        $mdfe_path = $utilsNfe->getPaths(UtilsNfe::$TYPE_PATH_MDFE, DIRFILES . $this->getSchema());
        // . "/";

        $pars_email = $this->utils->getValParamForceFalse("nfemailparameters");

        //$codpub = $this -> utils -> getValParamForceFalse("codpublicacaoimg");

        // check store brand
        $imgs_logo = $this->utils->getImagens(array('codloja' => $dados->codloja, 'tm' => 'gd'));

        if ($imgs_logo === false) {
            $imgs_logo = DIRFILES . 'logo-nfe.png';
        }

        $aDocFormat = array('format' => 'P', 'paper' => 'A4', 'southpaw' => true, 'pathLogoFile' => $imgs_logo, 'logoPosition' => 'L', 'font' => 'Ariel', 'printer' => '');

        //$aMailConf = array('mailAuth' => true, 'mailFrom' => 'nfe@suaempresa.com.br', 'mailSmtp' => 'smtp.suaempresa.com.br', 'mailUser' => 'nfe@suaempresa.com.br', 'mailPass' => 'senha', 'mailProtocol' => '', 'mailPort' => '587', 'mailFromMail' => 'nfe@suaempresa.com.br', 'mailFromName' => 'NFe', 'mailReplayToMail' => 'nfe@suaempresa.com.br', 'mailReplayToName' => 'NFe', 'mailImapHost' => 'imap.suaempresa.com.br', 'mailImapPort' => '143', 'mailImapSecurity' => 'tls', 'mailImapNocerts' => 'novalidate-cert', 'mailImapBox' => 'INBOX');

        $pars_email = $this->utils->getValParamForceFalse("nfemailparameters");

        // se o cliente nao tem configuraçao de email, usa o serviço padrao do sequence.
        if ($pars_email == false) {
            $pars_email = '{ "mailAuth": "1",
							"mailFrom": "delivery@goondthost.com",
							"mailSmtp": "mail.goondthost.com",
							"mailUser": "delivery@goondthost.com",
							"mailPass": "bR4Z1L1424",
							"mailProtocol": "ssl",
							"mailPort": "465",
							"mailFromMail": "delivery@goondthost.com",
							"mailFromName": "Nota Fiscal Eletronica",
							"mailReplayToMail": "",
							"mailReplayToName": "",
							"mailImapHost": null,
							"mailImapPort": null,
							"mailImapSecurity": null,
							"mailImapNocerts": null,
							"mailImapBox": null}';
        }

        $aMailConf = $this->utils->jsonDecodeTools($pars_email);

        $aProxyConf = array('proxyIp' => '', 'proxyPort' => '', 'proxyUser' => '', 'proxyPass' => '');

        //$aConfig = array('atualizacao' => date('Y-m-d h:i:s'), 'tpAmb' => '2', 'pathXmlUrlFileNFe' => 'nfe_ws3_mod55.xml', 'pathXmlUrlFileCTe' => 'cte_ws2.xml', 'pathXmlUrlFileMDFe' => 'mdfe_ws1.xml', 'pathXmlUrlFileCLe' => '', 'pathXmlUrlFileNFSe' => '', 'pathNFeFiles' => $nfe_path, 'pathCTeFiles' => $cte_path, 'pathMDFeFiles' => $mdfe_path, 'pathCLeFiles' => $cle_path, 'pathNFSeFiles' => $nfse_path, 'pathCertsFiles' => $cert_path, 'siteUrl' => str_replace('criaJsonConfig.php', '', 'http://' . $_SERVER["SERVER_NAME"] . $_SERVER["SCRIPT_NAME"]), 'schemesNFe' => 'PL_008f', 'schemesCTe' => 'PL_CTe_200', 'schemesMDFe' => 'PL_MDFe_100', 'schemesCLe' => '', 'schemesNFSe' => '', 'razaosocial' => $loja->getItem('razao'), 'siglaUF' => $estados->getItem('sigla', true), 'cnpj' => $this->utils->cleanTexts($loja->getItem('cnpj')), 'tokenIBPT' => '', 'tokenNFCe' => '', 'tokenNFCeId' => '', 'certPfxName' => $certificados->getItem(0, 'certname'), 'certPassword' => $certificados->getItem(0, 'pin'), 'certPhrase' => '', 'aDocFormat' => $aDocFormat, 'aMailConf' => $aMailConf, 'aProxyConf' => $aProxyConf);

        $aConfig = [
            "atualizacao" => date('Y-m-d h:i:s'),
            "tpAmb" => 2,
            "razaosocial" => $loja->getItem('razao'),
            "siglaUF" => $estados->getItem('sigla', true),
            "cnpj" => $this->utils->cleanTexts($loja->getItem('cnpj')),
            "schemes" => "PL_009_V4",
            "versao" => "4.00",
            "tokenIBPT" => "AAAAAAA",
            "CSC" => "GPB0JBWLUR6HWFTVEAS6RJ69GPCROFPBBB8G",
            "CSCid" => "000002",
            "aProxyConf" => [
                "proxyIp" => "",
                "proxyPort" => "",
                "proxyUser" => "",
                "proxyPass" => "",
            ],
        ];

        return json_encode($aConfig);

    }

    public function deletarDadosAMF(LojasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("lojas")} WHERE codloja = {$dados->codloja} ");
        return $obQuery->getObjetoDados();

    }

    //-----------------------------------------------------------------------------
    // funções auxiliares

    public function dadosLojaParaDocumentos(LojasVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->selectDados(" SELECT *
								FROM {$obQuery->getSchema("lojas")}
								WHERE reciclar = true
								codloja = {$dados->codloja} AND reciclar = false ");

        return $obQuery->getObjetoDados();
    }

    public function listToReport(LojasVO $dados)
    {

        $this->sql = "
		SELECT l.*,
		(SELECT descricao FROM {$this->getSchema("bairros")} WHERE codbairro = l.codbairro AND inativar = false) as bairro,
		(SELECT descricao FROM {$this->getSchema("cidades")} WHERE codcidade = l.codcidade AND inativar = false) as cidade,
		(SELECT descricao FROM {$this->getSchema("estados")} WHERE codestado = l.codestado AND inativar = false) as estado,
		(SELECT sigla FROM {$this->getSchema("estados")} WHERE codestado = l.codestado AND inativar = false) as sigla,
		(SELECT descricao FROM {$this->getSchema("paises")} WHERE codpais = l.codpais AND inativar = false) as pais
		FROM {$this->getSchema("lojas")} l
		WHERE l.inativar = false AND l.reciclar = false
		AND l.codloja = {$dados->codloja} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewStores(LojasVO $dados)
    {
        if (empty($dados->codloja)) {
            $dados->codloja = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("razao", "fantasia", "cnpj", "codloja"));

        $this->alterarDadosAMF($dados);

        return $dados->codloja;

    }
    public function excluir(LojasVO $dados)
    {
        $dados->mandatoryProp(array("codloja"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("lojas")}
									WHERE codloja = {$dados->codloja} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(LojasVO $dados)
    {
        $dados->mandatoryProp(["codloja", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("lojas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codloja", $dados->codloja, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(LojasVO $dados = null)
    {

        $this->sql = "SELECT count(codloja) FROM {$this->getSchema("lojas")} WHERE reciclar = false ";

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codlojafoca)) {
            $this->sql .= " AND codlojafoca = {$dados->codlojafoca} ";
        }

        if (!empty($dados->razao)) {
            $this->sql .= " AND razao ILIKE '%{$dados->razao}%' ";
        }

        if (!empty($dados->fantasia)) {
            $this->sql .= " AND fantasia ILIKE '%{$dados->fantasia}%' ";
        }

        if (!empty($dados->cnpj)) {
            $this->sql .= " AND cnpj ILIKE '%{$dados->cnpj}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosLojaPrincipal()
    {
        $this->sql = " SELECT * FROM {$this->getSchema("lojas")} WHERE codlojafoca IS NOT NULL ";
        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function listarDadosToApi(LojasVO $dados = null)
    {

        $sql = "  SELECT l.*,
                        (SELECT descricao FROM {$this->getSchema("bairros")} WHERE codbairro = l.codbairro AND inativar = false) as bairro,
                        (SELECT descricao FROM {$this->getSchema("cidades")} WHERE codcidade = l.codcidade AND inativar = false) as cidade,
                        (SELECT descricao FROM {$this->getSchema("estados")} WHERE codestado = l.codestado AND inativar = false) as estado,
                        (SELECT sigla FROM {$this->getSchema("estados")} WHERE codestado = l.codestado AND inativar = false) as sigla,
                        (SELECT descricao FROM {$this->getSchema("paises")} WHERE codpais = l.codpais AND inativar = false) as pais
                        FROM {$this->getSchema("lojas")} l
						WHERE 1=1 " . $this->sqlFilterToApi($dados);

        $sql .= " ORDER BY razao ASC";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(LojasVO $dados = null)
    {
        $sql = " SELECT count(codloja)
                    FROM {$this->getSchema("lojas")}
                    WHERE inativar=false " .
        $this->sqlFilterToApi($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function sqlFilterToApi(LojasVO $dados = null)
    {
        $sql = "";

        if (!empty($dados->codloja)) {
            $sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codlojafoca)) {
            $sql .= " AND codlojafoca = {$dados->codlojafoca} ";
        }

        if (!empty($dados->razao)) {
            $sql .= " AND razao ILIKE '%{$dados->razao}%' ";
        }

        if (!empty($dados->fantasia)) {
            $sql .= " AND fantasia ILIKE '%{$dados->fantasia}%' ";
        }

        if (!empty($dados->cnpj)) {
            $sql .= " AND cnpj ILIKE '%{$dados->cnpj}%' ";
        }

        $sql .= " AND inativar = false ";

        return $sql;

    }

}
