<?php
// //////////////////////////////////////////////////
// SpedNfe - Classe de operacoes PHP
//
// Class para executar operacoes de notas fiscal
// eletrônicas.
//
// Copyright (C) Goon Design and Technology
//
// //////////////////////////////////////////////////

use NFePHP\Common\Certificate;
use NFePHP\DA\NFe\Danfe;
use Nfse\adapters\NfseAdapterIpm;
use Nfse\collections\ItensCollection;
use Nfse\collections\TitulosCollection;
use Nfse\models\ItemNfse;
use Nfse\models\Nfse;
use Nfse\models\TituloNfse;

/**
 * SpedNfe - transmissao,consulta e cancelamento de notas de âmbito federativo ou municipal
 *
 * @package SpedNfe
 * @author Rodrigo Werlin de Oliveira
 * @copyright 2016 - 2016 Rodrigo Werlin
 */
class SpedNfe extends ADAO
{

    const OPERACAO_FISCAL_NFE = "nfe";
    const OPERACAO_FISCAL_NFSE = "nfse";
    const OPERACAO_FISCAL_NFCE = "nfce";

    const AMBIENTE_HOMOLOGACAO = "2";
    const AMBIENTE_PRODUCAO = "1";

    public function listarDadosAMF(SpedNfeVO $dados)
    {

        $this->sql = "SELECT codspednfe AS id, * FROM {$this->getSchema('spednfe')} WHERE reciclar = false ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codspednfe = {$dados->id} ";
        }

        if (!empty($dados->codspednfe)) {
            $this->sql .= " AND codspednfe = {$dados->codspednfe} ";
        }

        if (!empty($dados->chavenfe)) {
            $this->sql .= " AND chavenfe = '{$dados->chavenfe}' ";
        }

        if (!empty($dados->operacaofiscal)) {
            $this->sql .= " AND operacaofiscal = '{$dados->operacaofiscal}' ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->numeronf)) {
            $this->sql .= " AND numeronf = '{$dados->numeronf}' ";
        }

        if (!empty($dados->serie)) {
            $this->sql .= " AND lower(serie) = lower('{$dados->serie}') ";
        }

        if (!empty($dados->codfaturamento)) {
            $this->sql .= " AND codfaturamento = {$dados->codfaturamento} ";
        }

        if (!empty($dados->ambiente)) {
            $this->sql .= " AND ambiente = {$dados->ambiente} ";
        }

        if (!empty($dados->datacriacaoinicial)) {
            $this->sql .= " AND datacriacao >= '{$dados->datacriacaoinicial}' ";
        }

        if (!empty($dados->datacriacaofinal)) {
            $this->sql .= " AND datacriacao <= '{$dados->datacriacaofinal}' ";
        }

        if (!empty($dados->dataautorizadoinicial)) {
            $this->sql .= " AND dataautorizado >= '{$dados->dataautorizadoinicial}' ";
        }

        if (!empty($dados->dataautorizadofinal)) {
            $this->sql .= " AND dataautorizado <= '{$dados->dataautorizadofinal}' ";
        }

        if (!empty($dados->dataretornoinicial)) {
            $this->sql .= " AND dataretorno >= '{$dados->dataretornoinicial}' ";
        }

        if (!empty($dados->dataretornofinal)) {
            $this->sql .= " AND dataretorno <= '{$dados->dataretornofinal}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY datacriacao DESC, horacriacao DESC ";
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

    /**
     * Metodo que retorna apenas as notas que por algum motivo ainda nao tiveram
     * retorno de autorizacao
     */
    public function getPendenteAutorizacao(SpedNfeVO $dados = null)
    {
        $this->sql = "SELECT * FROM {$this->getSchema('spednfe')} WHERE reciclar = false ";

        $this->sql .= " AND autorizatransmissao = true AND xmlautorizado is null ";

        $this->sql .= " ORDER BY codloja, serie, numeronf ASC";

        $this->sql .= " limit 1 ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    private function listByChave(SpedNfeVO $dados)
    {
        $sql = "SELECT * FROM {$this->getSchema('spednfe')} WHERE reciclar = false ";

        $sql .= " AND codloja = {$dados->codloja} ";

        $sql .= " AND operacaofiscal = '{$dados->operacaofiscal}' ";

        $sql .= " AND chavenfe = '{$dados->chavenfe}' ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getSimpleSped(SpedNfeVO $dados)
    {
        $sql = "SELECT * FROM {$this->getSchema('spednfe')} WHERE reciclar = false ";

        $sql .= " AND operacaofiscal = '{$dados->operacaofiscal}' ";

        $sql .= " AND chavenfe = '{$dados->chavenfe}' ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(SpedNfeVO $dados)
    {

        $dados->mandatoryProp(array("codloja", "operacaofiscal", "numeronf"));

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("spednfe"));
        $obQuery->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("operacaofiscal", $dados->operacaofiscal, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("numeronf", $dados->numeronf, QueryManager::$tipo_char);

        $obQuery->setReturningFields(array("codspednfe"), array("proximocodigo"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());

    }

    public function alterarDadosAMF(SpedNfeVO $dados)
    {
        $dados->mandatoryProp(array("codspednfe"));

        $this->setTable($this->getSchema("spednfe"));
        //$this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfaturamento", $dados->codfaturamento, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("numeronf", $dados->numeronf, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("serie", $dados->serie, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datacriacao", $dados->datacriacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horacriacao", $dados->horacriacao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("xmlremessa", $dados->xmlremessa, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("xmlassinado", $dados->xmlassinado, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("chavenfe", $dados->chavenfe, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("protocolo", $dados->protocolo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("emaildest", $dados->emaildest, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("autorizacao", $dados->autorizacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("xmlautorizado", $dados->xmlautorizado, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataautorizado", $dados->dataautorizado, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaautorizado", $dados->horaautorizado, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("modelo", $dados->modelo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ambiente", $dados->ambiente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("autorizatransmissao", $dados->autorizatransmissao, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("acessonf", $dados->acessonf, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codspednfe", $dados->codspednfe, QueryManager::$tipo_number);

        ///dd($this->getPreparedUpdateStatement());

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // ********************************************
    // **** INSERE NOVO REGISTRO NO SPEDNFE
    // **** CRIA NOVO XML E PREENCHE OS CAMPOS OBIGATÓRIOS
    // ********************************************
    public function insertNewSped(SpedNfeVO $dados)
    {
        if ($dados->codfaturamento == 0) {
            throw new SequenceException("Não foi informado o código de faturamento.");
        }

        if ($dados->codloja == 0) {
            throw new SequenceException("Não foi informado o código da loja.");
        }
        if (empty($dados->datacriacao)) {
            throw new SequenceException("Não foi informado a data de criacao.");
        }

        if (empty($dados->horacriacao)) {
            throw new SequenceException("Não foi informado a hora de criacao.");
        }

        if (empty($dados->numeronf)) {
            throw new SequenceException("Não foi informado o número da nota fiscal.");
        }

        if (empty($dados->serie)) {
            throw new SequenceException("Não foi informado a série da nota fiscal.");
        }

        if (empty($dados->operacaofiscal)) {
            throw new SequenceException("Não foi informado a operação fiscal para  gerar sped. ");
        }

        if (empty($dados->emaildest)) {
            throw new SequenceException("Necessário informar o e-mail do destinatário.");
        }

        if (empty($dados->ambiente)) {
            throw new SequenceException("Necessário informar o ambiente.");
        }

        if (!$this->validaMailPadrao($dados->emaildest)) {
            throw new SequenceException("E-mail {$dados->emaildest} inválido, deve ser corrigido.");
        }

        // gera novo ID
        $dados->codspednfe = $this->inserirDadosAMF($dados)->proximocodigo;

        if (empty($dados->codspednfe)) {
            throw new SequenceException("Não foi possível gerar o código do spednfe");
        }

        // criação do xml
        if ($dados->operacaofiscal == self::OPERACAO_FISCAL_NFE) {
            $sdtNfe = $this->buildXMLNFE($dados);
            $dados->chavenfe = $sdtNfe->chave;
            $dados->xmlremessa = $sdtNfe->xml;
        }

        // criação do xml
        if ($dados->operacaofiscal == self::OPERACAO_FISCAL_NFSE) {

            $dados->xmlremessa = TrataCaracteres::EncodingUTF8((new NfseAdapterIpm())->to($this->nfseObject($dados)));

            $dados->chavenfe = $dados->numeronf;
        }

        $this->alterarDadosAMF($dados);

        // Grava as mesmas informacoes do SPED na nota fiscal
        $faturamentosVO = new FaturamentosVO();
        $faturamentosVO->codfaturamento = $dados->codfaturamento;

        $faturamentos = new Faturamentos();
        $faturamentos->listarDadosAMF($faturamentosVO);

        if ($faturamentos->countResults == 1) {

            $faturamentosVO = new FaturamentosVO();
            $faturamentosVO->codfaturamento = $dados->codfaturamento;
            $faturamentosVO->chaveacessonfe = $dados->chavenfe;
            $faturamentosVO->ambientenfe = $dados->ambiente;

            $faturamentos->emptyRec = false;
            $faturamentos->alterarDadosAMF($faturamentosVO);

        } else {
            throw new SequenceException("Problema ao gravar dados do SPEDNFE no faturamento, verificar.");
        }

        return $dados;

    }

    // //////////////////////////////////////////////////
    //
    // Construi o XML para a NFE
    //
    // //////////////////////////////////////////////////
    public function buildXMLNFE(SpedNfeVO $dados): stdClass
    {
        $faturamentosVO = new FaturamentosVO();
        $faturamentosVO->codfaturamento = $dados->codfaturamento;
        $faturamentosVO->codloja = $dados->codloja;
        $faturamentosVO->numeronf = $dados->numeronf;
        $faturamentosVO->serie = $dados->serie;
        $faturamentosVO->modelo = $dados->modelo;

        $faturamentos = new Faturamentos();
        $faturamentos->getDadosFaturamentoNfe($faturamentosVO);

        $loja = $this->queryManager->getRowByKey("lojas", "codloja", $dados->codloja);

        /**
         * Buscar certificado
         */
        $certificadosVO = new CertificadosVO();
        $certificadosVO->codloja = $dados->codloja;

        $certificados = new Certificados();
        $certificados->getValidCertified($certificadosVO);

        if (getCounter($certificados->result) == 0) {
            throw new SequenceException("Certificado não localizado para transmissão.");
        }

        $pfx = file_get_contents($certificados->get("path") . DIRECTORY_SEPARATOR . $certificados->get("certname"));

        $nfeTools = new NFePHP\NFe\Tools(TrataCaracteres::strip_scapes($loja->getItem("nfeparameters", false)), Certificate::readPfx($pfx, $certificados->get("pin")));

        $obDataTemp = new stdClass();

        try {

            $nfe = new NFePHP\NFe\Make();

            // *****************************************
            // Dados da NFe - infNFe
            // *****************************************
            $stdInfNFe = new stdClass();
            $stdInfNFe->versao = '4.0'; //versão do layout (string)
            $stdInfNFe->Id = null; //'NFe35150271780456000160550010000000021800700082'; //se o Id de 44 digitos não for passado será gerado automaticamente
            $stdInfNFe->pk_nItem = null; //deixe essa variavel sempre como NULL

            $nfe->taginfNFe($stdInfNFe);

            // *****************************************
            // Dados da NFe - ide
            // *****************************************
            $stdIde = new stdClass();

            $stdIde->cUF = $this->getPropFromArray($arrFaturamento, 0, "codigouf_loja", true);

            // numero aleatório da NF
            $stdIde->cNF = $this->getPad($this->getNumericId($this->getPropFromArray($arrFaturamento, 0, "numeronf", true)), 8, "0");

            // numero da NFe
            $stdIde->nNF = (int) $this->getPropFromArray($arrFaturamento, 0, "numeronf", true);

            // 'Venda de Produto';
            $stdIde->natOp = $this->getPropFromArray($arrFaturamento, 0, "naturezaoperacao", true);

            // 0=Pagamento à vista; 1=Pagamento a prazo; 2=Outros
            $stdIde->mod = $this->getPropFromArray($arrFaturamento, 0, "modelo", true);

            // modelo da NFe 55 ou 65 essa última NFCe
            $stdIde->serie = $this->getPropFromArray($arrFaturamento, 0, "serie", true);

            // serie da NFe
            $stdIde->dhEmi = date("Y-m-d\TH:i:sP");
            // Formato: “AAAA-MM-DDThh:mm:ssTZD” (UTC - Universal Coordinated Time).
            $stdIde->dhSaiEnt = date("Y-m-d\TH:i:sP");
            // Não informar este campo para a NFC-e.
            $stdIde->tpNF = '1';

            // 0=Entrada; 1=Saída.
            $stdIde->idDest = '1';
            // $this -> utils -> getPropFromArray($arrFaturamento, 0, "", true);

            // 1=Operação interna; 2=Operação interestadual; 3=Operação com exterior.
            $stdIde->cMunFG = $this->getPropFromArray($arrFaturamento, 0, "codigouf_loja", true) . $this->getPropFromArray($arrFaturamento, 0, "ibge_loja", true);

            // '5200258';
            // Código do município de ocorrência do fato gerador do ICMS do transporte

            // $tpImp = '1';
            $stdIde->tpImp = $this->getValParamForceFalse("danfetipoimp", true);
            // 0=Sem geração de DANFE; 1=DANFE normal, Retrato; 2=DANFE normal, Paisagem;
            // 3=DANFE Simplificado; 4=DANFE NFC-e; 5=DANFE NFC-e em mensagem eletrônica
            // (o envio de mensagem eletrônica pode ser feita de forma simultânea com a impressão do DANFE;
            // usar o tpImp=5 quando esta for a única forma de disponibilização do DANFE).

            $stdIde->tpEmis = '1';
            // 1=Emissão normal (não em contingência);
            // 2=Contingência FS-IA, com impressão do DANFE em formulário de segurança;
            // 3=Contingência SCAN (Sistema de Contingência do Ambiente Nacional);
            // 4=Contingência DPEC (Declaração Prévia da Emissão em Contingência);
            // 5=Contingência FS-DA, com impressão do DANFE em formulário de segurança;
            // 6=Contingência SVC-AN (SEFAZ Virtual de Contingência do AN);
            // 7=Contingência SVC-RS (SEFAZ Virtual de Contingência do RS);
            // 9=Contingência off-line da NFC-e (as demais opções de contingência são válidas também para a NFC-e);
            // Nota: Para a NFC-e somente estão disponíveis e são válidas as opções de contingência 5 e 9.

            $stdIde->tpAmb = $this->getPropFromArray($arrFaturamento, 0, "ambientenfe", true);
            // 1=Produção; 2=Homologação

            $stdIde->finNFe = '1';
            // 1=NF-e normal; 2=NF-e complementar; 3=NF-e de ajuste; 4=Devolução/Retorno.

            $stdIde->indFinal = '0';
            // 0=Normal; 1=Consumidor final;

            $stdIde->indPres = '9';
            // 0=Não se aplica (por exemplo, Nota Fiscal complementar ou de ajuste);
            // 1=Operação presencial;
            // 2=Operação não presencial, pela Internet;
            // 3=Operação não presencial, Teleatendimento;
            // 4=NFC-e em operação com entrega a domicílio;
            // 9=Operação não presencial, outros.

            $stdIde->procEmi = '0';
            // 0=Emissão de NF-e com aplicativo do contribuinte;
            // 1=Emissão de NF-e avulsa pelo Fisco;
            // 2=Emissão de NF-e avulsa, pelo contribuinte com seu certificado digital, através do site do Fisco;
            // 3=Emissão NF-e pelo contribuinte com aplicativo fornecido pelo Fisco.

            $stdIde->verProc = '1.2';
            // versão do aplicativo emissor

            $stdIde->dhCont = '';
            // entrada em contingência AAAA-MM-DDThh:mm:ssTZD

            $stdIde->xJust = '';
            // Justificativa da entrada em contingência

            // tag IDE
            $nfe->tagide($stdIde);

            // *****************************************
            // Dados do emitente
            // *****************************************

            $std = new stdClass();

            $std->CNPJ = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "cnpj_loja", true));
            // $nfeTools -> aConfig['cnpj'];
            $std->CPF = "";
            // Utilizado para CPF na nota
            $std->xNome = $this->getPropFromArray($arrFaturamento, 0, "razao_loja", true);
            // $nfeTools -> aConfig['razaosocial'];
            $std->xFant = $this->getPropFromArray($arrFaturamento, 0, "fantasia_loja", true);
            // $nfeTools -> aConfig['nomefantasia'];
            $std->IE = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "ie_loja", true));
            // $nfeTools -> aConfig['ie'];
            $std->IEST = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "iest_loja"));
            // $nfeTools -> aConfig['iest'];
            $std->IM = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "inscmunicipal_loja"));
            // $nfeTools -> aConfig['im'];
            $std->CNAE = $this->getPad($this->getPropFromArray($arrFaturamento, 0, "cnae_loja", true), 7, "0");
            // $nfeTools -> aConfig['cnae'];
            $std->CRT = $this->getPropFromArray($arrFaturamento, 0, "crt_loja", true);
            // $nfeTools -> aConfig['regime'];
            $nfe->tagemit($std);

            /***************************************
             *** Endereço do emitente
             ***************************************/
            $std = new stdClass();

            // 'Av. Rio de Janeiro';
            $std->xLgr = $this->getPropFromArray($arrFaturamento, 0, "endereco_loja", true);

            // 's/n';
            $std->nro = $this->getPropFromArray($arrFaturamento, 0, "numero_loja");
            $std->nro = $this->getNoNumberAddress($std->nro);

            // 'Qd. 38 Lt. 4,5 e 34';
            $std->xCpl = $this->getPropFromArray($arrFaturamento, 0, "complemento_loja");

            // 'Jardim Pinheiros I';
            $std->xBairro = $this->getPropFromArray($arrFaturamento, 0, "bairro_loja", true);

            // '5200258';
            $std->cMun = $this->getPropFromArray($arrFaturamento, 0, "codigouf_loja", true) . $this->getPropFromArray($arrFaturamento, 0, "ibge_loja", true);

            // 'Águas Lindas de Goiás';
            $std->xMun = $this->getPropFromArray($arrFaturamento, 0, "cidade_loja", true);

            // 'GO';
            $std->UF = $this->getPropFromArray($arrFaturamento, 0, "siglauf_loja", true);

            // '72910000';
            $std->CEP = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "cep_loja", true));

            // '1058';
            $std->cPais = $this->getPropFromArray($arrFaturamento, 0, "bacen_loja", true);

            // 'Brasil';
            $std->xPais = $this->getPropFromArray($arrFaturamento, 0, "pais_loja", true);

            // '6239324097';
            $std->fone = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "fone_loja", true));

            $nfe->tagenderEmit($std);

            // *****************************************
            // *** Dados do Destinatário
            // *****************************************

            $std = new stdClass();

            $CPF = "";
            $CNPJ = "";
            if ($this->getPropFromArray($arrFaturamento, 0, "tipopessoa_cliente", true) == 1) {
                $CPF = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "cpf_cliente", true));
            } else {
                $CNPJ = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "cpf_cliente", true));
            }

            $std->idEstrangeiro = '';

            // 'Chinnon Santos - Tecnologia e Assessoria em Softwares';
            $std->xNome = $this->getPropFromArray($arrFaturamento, 0, "nome_cliente", true);

            $std->indIEDest = '1';

            $std->IE = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "ie_cliente", false));

            if (empty($std->IE)) {
                $std->IE = 'ISENTO';
            }

            $std->ISUF = '';
            $std->IM = $this->getPropFromArray($arrFaturamento, 0, "inscmunicipal_cliente", false);
            $std->email = $this->getPropFromArray($arrFaturamento, 0, "emailnfe_cliente", true);

            $nfe->tagdest($std);

            // *****************************************
            // *** Endereço do Destinatário
            // *****************************************

            $std = new stdClass();

            // 'Av. Vila Alpes';
            $std->xLgr = $this->getPropFromArray($arrFaturamento, 0, "endereco_cliente", true);

            // 's/n';
            $std->nro = $this->getPropFromArray($arrFaturamento, 0, "numero_cliente", false);

            // '';
            $std->xCpl = $this->getPropFromArray($arrFaturamento, 0, "complemento_cliente", false);

            // 'Vila Alpes';
            $std->xBairro = $this->getPropFromArray($arrFaturamento, 0, "bairro_cliente", true);

            // '5208707';
            $std->cMun = $this->getPropFromArray($arrFaturamento, 0, "codigouf_cliente", true) . $this->getPropFromArray($arrFaturamento, 0, "ibge_cidade_cliente", true);

            // 'Goiânia';
            $std->xMun = $this->getPropFromArray($arrFaturamento, 0, "desc_cidade_cliente", true);

            // 'GO';
            $std->UF = $this->getPropFromArray($arrFaturamento, 0, "siglauf_cliente", true);

            // '74310010';
            $std->CEP = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "cep_cliente", true));

            // '1058';
            $std->cPais = $this->getPropFromArray($arrFaturamento, 0, "bacen_cliente", true);

            // 'Brasil';
            $std->xPais = $this->getPropFromArray($arrFaturamento, 0, "pais_cliente", true);

            // '6292779404';
            $std->fone = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "telefone_cliente", false));

            $nfe->tagenderDest($std);

            // SEQUENCE BUSCA PRODUTOS DA NOTA
            $produtosFaturamentosVO = new ProdutosFaturamentosVO();
            $produtosFaturamentosVO->codfaturamento = $faturamentosVO->codfaturamento;

            $produtosFaturamentos = new ProdutosFaturamentos();
            $produtosFaturamentos->getItensToXMl($produtosFaturamentosVO);

            /**
             * Informações do produto na linha do produto
             */
            for ($i = 0; $i < getCounter($produtosFaturamentos->result); $i++) {

                $std = new stdClass();

                $std->item = (int) $produtosFaturamentos->getItem($i, 'item');
                $std->cProd = $produtosFaturamentos->getItem($i, 'referencia');
                $std->cEAN = $produtosFaturamentos->getItem($i, 'codigobarra');
                $std->xProd = $produtosFaturamentos->getItem($i, 'produto');
                $std->NCM = $produtosFaturamentos->getItem($i, 'ncm');

                //incluido no layout 4.00
                $std->cBenef = '';

                $std->EXTIPI = '';
                $std->CFOP = $this->getPad($produtosFaturamentos->getItem($i, 'cfop'), 4, "0");
                $std->uCom = $this->getUnidadeMedida($produtosFaturamentos->getItem($i, 'un'));
                $std->qCom = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, 'quantidade'), false, 4);
                $std->vUnCom = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, 'valorunitario'));
                $std->vProd = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, 'valortotal'));
                $std->cEANTrib = $produtosFaturamentos->getItem($i, 'codigobarra');
                $std->uTrib = $std->uCom;
                // $produtosFaturamentos -> getItem($i, 'un');
                $std->qTrib = $std->qCom;
                $std->vUnTrib = $std->vUnCom;
                // $this -> utils -> getStrNumberFormat($produtosFaturamentos -> getItem($i, 'valorunitario'));
                $std->vFrete = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, 'valorfrete'), true);
                $std->vSeg = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, 'valorseguro'), true);
                // $produtosFaturamentos -> getItem($i, 's');
                $std->vDesc = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, 'valordesconto'), true);
                $std->vOutro = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, 'valordespesa'), true);
                $std->indTot = 1;
                $std->xPed = $produtosFaturamentos->getItem($i, 'codpedidovenda');
                $std->nItemPed = '';
                $std->nFCI = '';

                $nfe->tagprod($std);
            }

            /**
             * Informações adicionais na linha do Produto
             */
            for ($i = 0; $i < getCounter($produtosFaturamentos->result); $i++) {

                $std = new stdClass();

                $std->item = $produtosFaturamentos->getItem($i, 'item');

                if ($produtosFaturamentos->getItem($i, 'produto') != $produtosFaturamentos->getItem($i, 'descricaoauxiliar')) {

                    $std->infAdProd = $produtosFaturamentos->getItem($i, 'descricaoauxiliar');

                }

                if (!empty($produtosFaturamentos->getItem($i, 'codigobarra'))) {
                    $std->infAdProd = "EAN " . $produtosFaturamentos->getItem($i, 'codigobarra');
                }

                //throw new SequenceException($produtosFaturamentos->getItem($i, 'codigobarra'));

                $nfe->taginfAdProd($std);

            }

            // Impostos
            //$vTotTrib = 0;
            for ($i = 0; $i < getCounter($produtosFaturamentos->result); $i++) {

                $std = new stdClass();
                $std->item = $produtosFaturamentos->getItem($i, 'item');
                $std->vTotTrib = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, 'valoricms') + $produtosFaturamentos->getItem($i, 'valoripi'));

                //$vTotTrib += $std->vTotTribItem;

                // 226.80 ICMS + 51.50 ICMSST + 50.40 IPI + 39.36 PIS + 81.84 CONFIS
                $nfe->tagimposto($std);
            }

            // ICMS - Imposto sobre Circulação de Mercadorias e Serviços
            for ($i = 0; $i < getCounter($produtosFaturamentos->result); $i++) {

                $std = new stdClass();

                $std->item = $produtosFaturamentos->getItem($i, 'item');
                $std->orig = $produtosFaturamentos->getItem($i, "origem");
                $std->modBC = $produtosFaturamentos->getItem($i, "modbc");
                $std->pRedBC = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, "predbc"));
                $std->vBC = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, "baseicms"));
                // = $qTrib * $vUnTrib
                $std->pICMS = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, "percicms"));
                // Alíquota do Estado de GO p/ 'NCM 2203.00.00 - Cervejas de Malte, inclusive Chope'
                $std->vICMS = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, "valoricms"));
                // = $vBC * ( $pICMS / 100 )

                // Optente do simples nacional
                if ($loja->get("crt") == 1) {

                    $std->CSOSN = $loja->get("crt") . $produtosFaturamentos->getItem($i, "cst");
                    $std->pCredSN = 2.00;
                    $std->vCredICMSSN = 20.00;
                    $std->modBCST = null;
                    $std->pMVAST = null;
                    $std->pRedBCST = null;
                    $std->vBCST = null;
                    $std->pICMSST = null;
                    $std->vICMSST = null;
                    $std->vBCFCPST = null; //incluso no layout 4.00
                    $std->pFCPST = null; //incluso no layout 4.00
                    $std->vFCPST = null; //incluso no layout 4.00
                    $std->vBCSTRet = null;
                    $std->pST = null;
                    $std->vICMSSTRet = null;
                    $std->vBCFCPSTRet = null; //incluso no layout 4.00
                    $std->pFCPSTRet = null; //incluso no layout 4.00
                    $std->vFCPSTRet = null; //incluso no layout 4.00
                    $std->vBC = null;
                    $std->pRedBC = null;
                    $std->pICMS = null;
                    $std->vICMS = null;
                    $std->pRedBCEfet = null;
                    $std->vBCEfet = null;
                    $std->pICMSEfet = null;
                    $std->vICMSEfet = null;
                    $std->vICMSSubstituto = null;

                    throw new SequenceException($std->CSOSN);

                    if (empty($std->CSOSN)) {
                        throw new SequenceException("Código de Situação da Operação do Simples Nacional (CSOSN) não informado para o produto " . $produtosFaturamentos->getItem($i, 'produto'));
                    }

                    $nfe->tagICMSSN($std);

                } else {

                    $std->CST = $produtosFaturamentos->getItem($i, "cst");

                    if (empty($std->CST)) {
                        $std->CST = $loja->get("cst");
                    }

                    $std->CST = $loja->get("crt") . $std->CST;

                    $std->vBC = null;
                    $std->pICMS = null;
                    $std->vICMS = null;
                    $std->pFCP = null;
                    $std->vFCP = null;
                    $std->vBCFCP = null;
                    $std->modBCST = null;
                    $std->pMVAST = null;
                    $std->pRedBCST = null;
                    $std->vBCST = null;
                    $std->pICMSST = null;
                    $std->vICMSST = null;
                    $std->vBCFCPST = null;
                    $std->pFCPST = null;
                    $std->vFCPST = null;
                    $std->vICMSDeson = null;
                    $std->motDesICMS = null;
                    $std->pRedBC = null;
                    $std->vICMSOp = null;
                    $std->pDif = null;
                    $std->vICMSDif = null;
                    $std->vBCSTRet = null;
                    $std->pST = null;
                    $std->vICMSSTRet = null;
                    $std->vBCFCPSTRet = null;
                    $std->pFCPSTRet = null;
                    $std->vFCPSTRet = null;
                    $std->pRedBCEfet = null;
                    $std->vBCEfet = null;
                    $std->pICMSEfet = null;
                    $std->vICMSEfet = null;
                    $std->vICMSSubstituto = null; //NT2018.005_1.10_Fevereiro de 2019

                    $nfe->tagICMS($std);

                }

            }

            $std->vST = $std->vICMSST;
            // Total de ICMS ST

            // ICMSPart - ICMS em Operações Interestaduais - CST 10
            // $resp = $nfe->tagICMSPart($nItem, $orig, $cst, $modBC, $vBC, $pRedBC, $pICMS, $vICMS, $modBCST, $pMVAST, $pRedBCST, $vBCST, $pICMSST, $vICMSST, $pBCOp, $ufST);

            // ICMSST - Tributação ICMS por Substituição Tributária (ST) - CST 40, 41, 50 e 51
            // $resp = $nfe->tagICMSST($nItem, $orig, $cst, $vBCSTRet, $vICMSSTRet, $vBCSTDest, $vICMSSTDest);

            // Se diferente do simples nacional
            if ($loja->get("crt") > 1) {

                // IPI - Imposto sobre Produto Industrializado
                for ($i = 0; $i < getCounter($produtosFaturamentos->result); $i++) {

                    $std = new stdClass();
                    // $nItem = ($i + 1);
                    $std->item = $produtosFaturamentos->getItem($i, 'item');
                    // produtos 1
                    $std->CST = $produtosFaturamentos->getItem($i, "cstipi");
                    //$std->IPINT = $produtosFaturamentos->getItem($i, "cstipi");
                    //throw new SequenceException($std->cst);
                    // 50 - Saída Tributada (Código da Situação Tributária)
                    $std->clEnq = '';
                    $std->clEnq = '';
                    $std->cnpjProd = '';
                    $std->cSelo = '';
                    $std->qSelo = '';
                    $std->cEnq = 999; //$produtosFaturamentos->getItem($i, "cenq");
                    $std->vBC = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, "vbcipi"));
                    $std->pIPI = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, "percipi"));
                    // Calculo por alíquota - 6% Alíquota GO.
                    $std->qUnid = '';
                    $std->vUnid = '';
                    $std->vIPI = $this->getStrNumberFormat($produtosFaturamentos->getItem($i, "valoripi"));
                    // = $vBC * ( $pIPI / 100 )
                    $nfe->tagIPI($std);
                }

            }

            // IPI - Imposto sobre Produto Industrializado
            // for ($i = 0; $i < getCounter($produtosFaturamentos->result); $i++) {

            //     $stdII = new stdClass();
            //     $stdII->item = 1; //item da NFe
            //     $stdII->vBC = 1000.00;
            //     $stdII->vDespAdu = 100.00;
            //     $stdII->vII = 220.00;
            //     $stdII->vIOF = null;

            //     $nfe->tagII($stdII);
            // }

            // Se diferente do simples nacional
            if ($loja->get("crt") > 1) {

                // PIS - Programa de Integração Social
                for ($i = 0; $i < getCounter($produtosFaturamentos->result); $i++) {

                    $std = new stdClass();
                    $std->item = $produtosFaturamentos->getItem($i, 'item');
                    $std->cst = $loja->get("cst"); //$produtosFaturamentos->getItem($i, "cstpis");
                    // Operação Tributável (base de cálculo = quantidade vendida x alíquota por unidade de produto)
                    $std->vBC = $this->getStrNumberFormat(0);
                    $std->pPIS = $this->getStrNumberFormat(0);
                    $std->vPIS = $this->getStrNumberFormat(0);
                    // $this -> utils -> getStrNumberFormat(0);
                    $std->qBCProd = '';
                    // = $this -> utils -> getStrNumberFormat(0);
                    $std->vAliqProd = '';
                    // $this -> utils -> getStrNumberFormat(0);
                    $nfe->tagPIS($std);
                }
            }

            // PISST
            // $resp = $nfe->tagPISST($nItem, $vBC, $pPIS, $qBCProd, $vAliqProd, $vPIS);

            // Se diferente do simples nacional
            if ($loja->get("crt") > 1) {

                // COFINS - Contribuição para o Financiamento da Seguridade Social
                for ($i = 0; $i < getCounter($produtosFaturamentos->result); $i++) {

                    $std = new stdClass();

                    $std->item = $produtosFaturamentos->getItem($i, 'item');

                    // produtos 1
                    $std->cst = $loja->get("cst"); //$produtosFaturamentos->getItem($i, "cstcofins");
                    // Operação Tributável (base de cálculo = quantidade vendida x alíquota por unidade de produto)
                    $std->vBC = $this->getStrNumberFormat(0);
                    $std->pCOFINS = $this->getStrNumberFormat(0);
                    $std->vCOFINS = $this->getStrNumberFormat(0);
                    $std->qBCProd = '';
                    $std->vAliqProd = '';
                    $nfe->tagCOFINS($std);
                }
            }

            $std = new stdClass();
            $std->item = 1; //item da NFe
            $std->vBC = 1000.00;
            $std->vAliq = 5.00;
            $std->vISSQN = 50.00;
            $std->cMunFG = $loja->getItem("inscmunicipal");
            $std->cListServ = '12.23';
            $std->vDeducao = null;
            $std->vOutro = null;
            $std->vDescIncond = null;
            $std->vDescCond = null;
            $std->vISSRet = null;
            $std->indISS = 2;
            $std->cServico = '123';
            $std->cMun = $std->IM = $this->getPropFromArray($arrFaturamento, 0, "inscmunicipal_cliente", false);
            $std->cPais = '1058';
            $std->nProcesso = null;
            $std->indIncentivo = 2;

            $nfe->tagISSQN($std);

            // ISSQNTot

            $stdISSQNTot = new stdClass();
            // $stdISSQNTot->vServ = $this->getStrNumberFormat(0);
            // $stdISSQNTot->vBC = $this->getStrNumberFormat(0);
            $stdISSQNTot->vISS = $this->getStrNumberFormat(0);
            // $stdISSQNTot->vPIS = $this->getStrNumberFormat(0);
            // $stdISSQNTot->vCOFINS = $this->getStrNumberFormat(0);
            // $stdISSQNTot->dCompet = "";
            // $stdISSQNTot->vDeducao = $this->getStrNumberFormat(0);
            // $stdISSQNTot->vOutro = $this->getStrNumberFormat(0);
            // $stdISSQNTot->vDescIncond = $this->getStrNumberFormat(0);
            // $stdISSQNTot->vDescCond = $this->getStrNumberFormat(0);
            // $stdISSQNTot->vISSRet = $this->getStrNumberFormat(0);
            // $stdISSQNTot->cRegTrib = "";
            // $nfe->tagISSQNTot($stdISSQNTot);

            // Inicialização de váriaveis não declaradas...

            // $stdICMSTot->vII = isset($stdICMSTot->vII) ? $stdICMSTot->vII : $this->getStrNumberFormat(0);
            // $stdICMSTot->vIPI = isset($stdICMSTot->vIPI) ? $stdICMSTot->vIPI : $this->getStrNumberFormat(0);
            // $stdICMSTot->vIOF = isset($stdICMSTot->vIOF) ? $stdICMSTot->vIOF : $this->getStrNumberFormat(0);
            // $stdICMSTot->vPIS = isset($stdICMSTot->vPIS) ? $stdICMSTot->vPIS : $this->getStrNumberFormat(0);
            // $stdICMSTot->vCOFINS = isset($stdICMSTot->vCOFINS) ? $stdICMSTot->vCOFINS : $this->getStrNumberFormat(0);
            // $stdICMSTot->vICMS = isset($stdICMSTot->vICMS) ? $stdICMSTot->vICMS : $this->getStrNumberFormat(0);
            // $stdICMSTot->vBCST = isset($stdICMSTot->vBCST) ? $stdICMSTot->vBCST : $this->getStrNumberFormat(0);
            // $stdICMSTot->vST = isset($stdICMSTot->vST) ? $stdICMSTot->vST : $this->getStrNumberFormat(0);
            // $stdICMSTot->vISS = isset($stdICMSTot->vISS) ? $stdICMSTot->vISS : $this->getStrNumberFormat(0);
            // total
            $stdICMSTot = new stdClass();
            $stdICMSTot->vBC = $this->getStrNumberFormat($this->getPropFromArray($arrFaturamento, 0, "valorbasecalculoicms"));
            $stdICMSTot->vICMS = $this->getStrNumberFormat($this->getPropFromArray($arrFaturamento, 0, "valoricms"));
            $stdICMSTot->vICMSDeson = $this->getStrNumberFormat(0);
            $stdICMSTot->vBCST = $this->getStrNumberFormat($this->getPropFromArray($arrFaturamento, 0, "valorbasecalculoicmssub"));
            $stdICMSTot->vST = $this->getStrNumberFormat($this->getPropFromArray($arrFaturamento, 0, "valoricmssub"));
            $stdICMSTot->vProd = $this->getStrNumberFormat($this->getPropFromArray($arrFaturamento, 0, "valortotalproduto"));
            $stdICMSTot->vFrete = $this->getStrNumberFormat($this->getPropFromArray($arrFaturamento, 0, "valorfrete"));
            $stdICMSTot->vSeg = $this->getStrNumberFormat($this->getPropFromArray($arrFaturamento, 0, "valorseguro"));
            $stdICMSTot->vDesc = $this->getStrNumberFormat($this->getPropFromArray($arrFaturamento, 0, "valordesconto"));
            $stdICMSTot->vII = $this->getStrNumberFormat(0);
            $stdICMSTot->vIPI = $this->getStrNumberFormat($this->getPropFromArray($arrFaturamento, 0, "valortotalipi"));
            $stdICMSTot->vPIS = $this->getStrNumberFormat(0);
            $stdICMSTot->vCOFINS = $this->getStrNumberFormat(0);
            $stdICMSTot->vOutro = $this->getStrNumberFormat($this->getPropFromArray($arrFaturamento, 0, "valordespesa"));
            $stdICMSTot->vNF = $this->getStrNumberFormat($this->getPropFromArray($arrFaturamento, 0, "valortotalnota"));
            // number_format($vProd - $vDesc - $vICMSDeson + $vST + $vFrete + $vSeg + $vOutro + $vII + $vIPI, 2, '.', '');
            $stdICMSTot->vTotTrib = "";
            // number_format($vICMS + $vST + $vII + $vIPI + $vPIS + $vCOFINS + $vIOF + $vISS, 2, '.', '');
            $nfe->tagICMSTot($std);

            // ********************************************
            // **** IMPRESSAO DE FRETE
            // ********************************************

            $std = new stdClass();
            // frete
            $std->modFrete = (int) $this->getPropFromArray($arrFaturamento, 0, "tipofrete");
            // 0=Por conta do emitente; 1=Por conta do destinatário/remetente; 2=Por conta de terceiros; 9=Sem Frete;
            $nfe->tagtransp($std);

            if ($std->modFrete != 9) {

                $std = new stdClass();
                // transportadora
                if ($this->getPropFromArray($arrFaturamento, 0, "tipopessoa_trans") == 1) {
                    $CNPJ = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "cnpjtransportadora"));
                } else {
                    $CPF = $this->cleanTexts($this->getPropFromArray($arrFaturamento, 0, "cnpjtransportadora"));
                }

                $std->xNome = $this->getPropFromArray($arrFaturamento, 0, "razaotrans");
                $std->IE = $this->getPropFromArray($arrFaturamento, 0, "ietransportadora");

                if (empty($IE)) {
                    $std->IE = 'ISENTO';
                }

                $std->xEnder = $this->getPropFromArray($arrFaturamento, 0, "enderecotransportadora");
                $std->xMun = $this->getPropFromArray($arrFaturamento, 0, "cidade_transp");
                $std->UF = $this->getPropFromArray($arrFaturamento, 0, "siglaest_transp");
                $nfe->tagtransporta($std);

                $std = new stdClass();
                $std->vServ = 240.00;
                $std->vBCRet = 240.00;
                $std->pICMSRet = 1.00;
                $std->vICMSRet = 2.40;
                $std->CFOP = '5353';
                $std->cMunFG = '3518800';

                $nfe->tagretTransp($std);

                /**
                 * Node para informação do veículo trator
                 */
                $std = new stdClass();
                // dados dos veiculos de transporte
                $std->placa = strtoupper($this->justTextNumber($this->getPropFromArray($arrFaturamento, 0, "placatransporte")));
                // $UF = 'SP';
                $std->UF = $this->getPropFromArray($arrFaturamento, 0, "siglaestplaca_tranp");
                // $RNTC = '12345678';
                $std->RNTC = '';
                $nfe->tagveicTransp($std);

                $std = new stdClass();
                $std->item = 1; //indicativo do numero do volume
                $std->qVol = 2;
                $std->esp = 'caixa';
                $std->marca = 'OLX';
                $std->nVol = '11111';
                $std->pesoL = 10.50;
                $std->pesoB = 11.00;

                $nfe->tagvol($std);

                /**
                 * Dados dos Volumes Transportados
                 */
                $std = new stdClass();
                $std->item = $this->getPropFromArray($arrFaturamento, 0, "volumemercadoria"); //indicativo do numero do volume
                $std->qVol = $this->getPropFromArray($arrFaturamento, 0, "volumemercadoria");
                // Quantidade de volumes transportados
                $std->esp = $this->getPropFromArray($arrFaturamento, 0, "especiemercadoria");
                // Espécie dos volumes transportados
                $std->marca = $this->getPropFromArray($arrFaturamento, 0, "marcamercadoria");
                // Marca dos volumes transportados
                $std->nVol = $this->getPropFromArray($arrFaturamento, 0, "numeromercadoria");
                // Numeração dos volume
                $std->pesoL = intval($this->getPropFromArray($arrFaturamento, 0, "pesoliquidomercadoria"));
                // Kg do tipo Int, mesmo que no manual diz que pode ter 3 digitos verificador...
                $std->pesoB = intval($this->getPropFromArray($arrFaturamento, 0, "pesobrutomercadoria"));
                // ...se colocar Float não vai passar na expressão regular do Schema. =\
                $nfe->tagvol($std);

                /**
                 * Lacres
                 */
                $std = new stdClass();
                $std->item = 1; //indicativo do numero do volume
                $std->nLacre = 'XXXXXXX';

                $nfe->taglacres($std);
            }
            // ********************************************
            // **** IMPRESSAO DE TITULO
            // ********************************************
            $arrTempTitulosNota = array();

            $contasReceberVO = new ContasReceberVO();
            $contasReceberVO->codloja = $faturamentosVO->codloja;
            $contasReceberVO->codfaturamento = $faturamentosVO->codfaturamento;
            // trazer somente oque foi gerado apartir do faturamento
            $contasReceberVO->origem = 3;

            $contasReceber = new ContasReceber();
            $contasReceber->listToDocuments($contasReceberVO);

            // ********************************************
            // **** DADOS DA FATURA
            // ********************************************
            $std = new stdClass();
            $std->nFat = $stdIde->cNF;
            $std->vOrig = $stdICMSTot->vNF;
            $std->vDesc = '';
            $std->vLiq = $stdICMSTot->vNF;
            $nfe->tagfat($std);

            // ********************************************
            // **** DADOS DA DUPLICATA
            // ********************************************
            for ($i = 0; $i < getCounter($contasReceber->result); $i++) {

                $stddup = new stdClass();
                $stddup->nDup = $contasReceber->getItem($i, "documento") . "-" . $contasReceber->getItem($i, "parcela");
                // Código da Duplicata
                $stddup->dVenc = $contasReceber->getItem($i, "vencimento");
                // Vencimento
                $stddup->vDup = $this->getStrNumberFormat($contasReceber->getItem($i, "valorconta"));
                // Valor
                $nfe->tagdup($stddup);

            }

            // Calculo de carga tributária similar ao IBPT - Lei 12.741/12
            $std = new stdClass();
            $std->federal = number_format($stdICMSTot->vII + $stdICMSTot->vIPI/*+ $stdICMSTot->vIOF*/ + $stdICMSTot->vPIS + $stdICMSTot->vCOFINS, 2, ',', '.');
            $std->estadual = number_format($stdICMSTot->vICMS + $stdICMSTot->vST, 2, ',', '.');
            $std->municipal = number_format($stdISSQNTot->vISS, 2, ',', '.');
            //$std->totalT = number_format($std->federal + $std->estadual + $std->municipal, 2, ',', '.');
            //$textoIBPT = "Valor Aprox. Tributos {$this->getCurrencyPrefix()} {$std->totalT} - {$std->federal} Federal, {$std->estadual} Estadual e {$std->municipal} Municipal.";

            $stdInfAdic = new stdClass();
            // Informações Adicionais
            // $infAdFisco = "SAIDA COM SUSPENSAO DO IPI CONFORME ART 29 DA LEI 10.637";
            $stdInfAdic->infAdFisco = $this->getPropFromArray($arrFaturamento, 0, "informfisco");
            // $infCpl = "Pedido Nº16 - {$textoIBPT} ";
            $stdInfAdic->infCpl = $this->getPropFromArray($arrFaturamento, 0, "dadosadicionais");

            $nfe->taginfAdic($stdInfAdic);

            try {

                $stdReturn = new stdClass();
                $stdReturn->xml = $nfe->getXML();
                $stdReturn->chave = $nfe->getChave();

                return $stdReturn;

            } catch (\Exception $e) {
                $arr_errors = $nfe->getErrors();
                throw new SequenceException($arr_errors[0]);
            }

        } catch (SequenceException $e) {
            throw new SequenceException($e->getMessage());
        } catch (\Exception $e) {
            throw new SequenceException($e->getMessage());
        }
    }

    // //////////////////////////////////////////////////
    //
    // Construi o XML para a NFE
    //
    // //////////////////////////////////////////////////
    public function nfseObject(SpedNfeVO $dados)
    {
        $faturamentosVO = new FaturamentosVO();
        $faturamentosVO->codfaturamento = $dados->codfaturamento;
        $faturamentosVO->codloja = $dados->codloja;
        $faturamentosVO->numeronf = $dados->numeronf;
        $faturamentosVO->serie = $dados->serie;
        $faturamentosVO->modelo = $dados->modelo;

        $faturamentos = new Faturamentos();
        $faturamentos->getDadosFaturamentoNfe($faturamentosVO);

        if (empty($faturamentos->get("codendereco"))) {
            throw new SequenceException("Necessário informar endereço do cliente no faturamento.");
        }

        // Checagem do codigo de regime tribultário da empresa
        if (empty($faturamentos->get("crt_loja"))) {
            throw new SequenceException("Código de regime tribultário da loja não informado. Verifique o cadastro da loja.");
        }

        $crt = "00";

        if ($faturamentos->get("crt_loja") == 1) {
            //$crt = "00";
        }

        // SEQUENCE BUSCA PRODUTOS DA NOTA
        $contasReceberVO = new ContasReceberVO();
        $contasReceberVO->codloja = $faturamentosVO->codloja;
        $contasReceberVO->codfaturamento = $faturamentosVO->codfaturamento;
        // trazer somente oque foi gerado apartir do faturamento
        $contasReceberVO->origem = 3;

        $contasReceber = new ContasReceber();
        $contasReceber->listToDocuments($contasReceberVO);

        // SEQUENCE BUSCA PRODUTOS DA NOTA
        $produtosFaturamentosVO = new ProdutosFaturamentosVO();
        $produtosFaturamentosVO->codfaturamento = $faturamentosVO->codfaturamento;

        $produtosFaturamentos = new ProdutosFaturamentos();
        $produtosFaturamentos->getItensToXMl($produtosFaturamentosVO);

        try {

            $nfse = new Nfse();

            // Bento
            //if ($this->getPropFromArray($faturamentos->result, 0, "codigomunicipio_loja", true) == "8541") {

            // Ambiente de teste inclui a tag teste com o valor 1, conforme manual
            if ($faturamentos->get("ambientenfe") == self::AMBIENTE_HOMOLOGACAO) {
                $nfse->setNfse_teste(1);
            }

            $nfse->setIdentificador($faturamentosVO->numeronf);
            $nfse->setNro_recibo_provisorio($faturamentosVO->numeronf);
            $nfse->setSerie_recibo_provisorio($faturamentosVO->serie);
            $nfse->setData_emissao_recibo_provisorio($this->getDate("d/m/Y"));
            $nfse->setHora_emissao_recibo_provisorio($this->getCurrentTime());

            //$nfse->setData_fato_gerador($this->getDate("d/m/Y"));
            $nfse->setValor_total($this->getCurrencyFormat($this->getPropFromArray($faturamentos->result, 0, "valortotalnota")));
            $nfse->setValor_desconto($this->getCurrencyFormat(0));
            $nfse->setValor_ir($this->getCurrencyFormat(0));
            $nfse->setValor_inss($this->getCurrencyFormat(0));
            $nfse->setValor_contribuicao_social($this->getCurrencyFormat(0));
            $nfse->setValor_rps($this->getCurrencyFormat(0));
            $nfse->setValor_pis($this->getCurrencyFormat(0));
            $nfse->setValor_cofins($this->getCurrencyFormat(0));
            $nfse->setObservacao($this->getPropFromArray($faturamentos->result, 0, "dadosadicionais"));
            $nfse->setCpfcnpj_prestador($this->cleanTexts($this->getPropFromArray($faturamentos->result, 0, "cnpj_loja", true)));
            $nfse->setCidade_prestador($this->getPropFromArray($faturamentos->result, 0, "codigomunicipio_loja", true));
            // $nfse->setEndereco_informado_tomador("N");

            if ($this->getBoolean($this->getPropFromArray($faturamentos->result, 0, "estrangeiro_cliente", true))) {
                $nfse->setTipo_tomador("E");
            } else {
                $nfse->setTipo_tomador($this->getPropFromArray($faturamentos->result, 0, "tipopessoa_cliente", true) == 1 ? "F" : "J");
            }

            //$nfse->setIdentificador_tomador("1234");
            //$nfse->setEstado_tomador("1");
            //$nfse->setPais_tomador("55");
            $nfse->setCpfcnpj_tomador($this->cleanTexts($this->getPropFromArray($faturamentos->result, 0, "cpf_cliente", true)));
            $nfse->setIe_tomador($this->cleanTexts($this->getPropFromArray($faturamentos->result, 0, "ie_cliente", false)));
            $nfse->setNome_razao_social_tomador($this->getPropFromArray($faturamentos->result, 0, "nome_cliente", true));
            $nfse->setSobrenome_nome_fantasia_tomador($this->getPropFromArray($faturamentos->result, 0, "nome_cliente", true));
            $nfse->setLogradouro_tomador($this->getPropFromArray($faturamentos->result, 0, "endereco_cliente", true));
            $nfse->setEmail_tomador($this->getPropFromArray($faturamentos->result, 0, "emailnfe_cliente", true));
            $nfse->setNumero_residencia_tomador($this->getPropFromArray($faturamentos->result, 0, "numero_cliente", true));
            $nfse->setComplemento_tomador($this->getPropFromArray($faturamentos->result, 0, "complemento_cliente", false));
            $nfse->setBairro_tomador($this->getPropFromArray($faturamentos->result, 0, "bairro_cliente", true));
            $nfse->setCep_tomador($this->cleanTexts($this->getPropFromArray($faturamentos->result, 0, "cep_cliente", true)));
            $nfse->setCidade_tomador($this->getPropFromArray($faturamentos->result, 0, "codigomunicipio_cliente", true));

            $nfse->setDdd_fone_comercial_tomador($this->getPart($this->cleanTexts($this->getPropFromArray($faturamentos->result, 0, "telefone_cliente")), 2));
            $nfse->setFone_comercial_tomador(trim($this->getPart($this->cleanTexts($this->getPropFromArray($faturamentos->result, 0, "telefone_cliente")), 9, 2)));

            $nfse->setDdd_fone_residencial_tomador();
            $nfse->setFone_residencial_tomador();
            $nfse->setDdd_fax_tomador();
            $nfse->setFone_fax_tomador();

            // Insere itens na nota
            $itensCollection = new ItensCollection();

            for ($i = 0; $i < getCounter($produtosFaturamentos->result); $i++) {

                //$itensCollection->adicionar(new ItemNfse(1, $this->getPropFromArray($faturamentos->result, 0, "codigouf_loja", true) . $this->getPropFromArray($faturamentos->result, 0, "ibge_loja", true), $this->getStrNumberFormat($produtosFaturamentos->getItem($i, 'codservicomunicipio')), $produtosFaturamentos->getItem($i, 'quantidade'), $this->getStrNumberFormat($produtosFaturamentos->getItem($i, 'valorunitario')), 1, "Serviços de encanamento de parede", 2, 1));

                if (empty($produtosFaturamentos->getItem($i, 'codservicomunicipio'))) {
                    throw new SequenceException("Código local de serviço no município não informado no iten: {$produtosFaturamentos->getItem($i, 'produto')}.");
                }

                if (empty($produtosFaturamentos->getItem($i, 'codpes'))) {
                    throw new SequenceException("Código de PES não informado nos itens do faturamento.");
                }

                // obtem alíquita issqn do produto
                $aliq_issqn = $produtosFaturamentos->getItem($i, 'aliqissqn');

                if (empty($aliq_issqn)) {

                    // Não havendo no produto, busca da PES
                    $pes = $this->row("pes", "codpes", $produtosFaturamentos->getItem($i, 'codpes'));
                    $aliq_issqn = $pes->get("aliqissqn");

                }

                if (empty($aliq_issqn)) {
                    throw new SequenceException("Alíquota de ISS não informada para a PES {$pes->get('finalidade')} ");
                }

                $desc_prod = $produtosFaturamentos->getItem($i, 'descricaoauxiliar');
                $desc_prod = (empty($desc_prod) ? $produtosFaturamentos->getItem($i, 'produto') : $desc_prod);

                $itensCollection->adicionar(new ItemNfse(
                    "S", //tributa_municipio_prestador
                    $nfse->getCidade_prestador(), //$nfse->getCidade_tomador(), //codigo_local_prestacao_servico
                    1, //unidade_codigo
                    1, // unidade_quantidade
                    $this->getCurrencyFormat($produtosFaturamentos->getItem($i, 'valortotalfinal')), //unidade_valor_unitario
                    $produtosFaturamentos->getItem($i, 'codservicomunicipio'), //codigo_item_lista_servico
                    $desc_prod, // descritivo
                    $this->getCurrencyFormat($aliq_issqn), // aliquota_item_lista_servico
                    $crt, // situacao_tributaria
                    $this->getCurrencyFormat($produtosFaturamentos->getItem($i, 'valortotalfinal')), // valor_tributavel
                    $this->getCurrencyFormat(0), //valor_deducao
                    $this->getCurrencyFormat(0) // valor_issrf
                )
                );

            }

            $nfse->setItens_Servico($itensCollection);

            // Insere titulo na nota
            $titulosCollection = new TitulosCollection();

            for ($i = 0; $i < getCounter($contasReceber->result); $i++) {
                $titulosCollection->adicionar(new TituloNfse("Titulo: " . $contasReceber->getItem($i, "documento") . "-" . $contasReceber->getItem($i, "parcela"), "   Valor: " . $this->getCurrencyFormat($contasReceber->getItem($i, "valorconta"))));
            }
            $nfse->setTitulos($titulosCollection);

            return $nfse;

            // }

        } catch (SequenceException $e) {
            throw new SequenceException($e->getMessage());
        } catch (\Exception $e) {
            throw new SequenceException($e->getMessage());
        }
    }

    // //////////////////////////////////////////////////
    //
    // IMPRIME DANFE
    //
    // //////////////////////////////////////////////////
    public function getXml(SpedNfeVO $dados)
    {

        $dados->mandatoryProp(array(
            "chavenfe",
            "operacaofiscal",
        ));

        $spedNfe = new SpedNfe();
        $spedNfe->getSimpleSped($dados);

        if (getCounter($spedNfe->result) == 0) {
            throw new SequenceException("Registro não localizado");
        }

        $xml = "";

        if (!empty($spedNfe->getItem(0, 'xmlremessa'))) {
            $xml = $spedNfe->getItem(0, 'xmlremessa');
        }

        if (!empty($spedNfe->getItem(0, 'xmlassinado'))) {
            $xml = $spedNfe->getItem(0, 'xmlassinado');
        }

        if (!empty($spedNfe->getItem(0, 'xmlautorizado'))) {
            $xml = $spedNfe->getItem(0, 'xmlautorizado');
        }

        /**
         * Procedimento NFE Federativa
         */
        if ($spedNfe->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFE) {

            try {
                $danfe = new Danfe($xml);
                $danfe->debugMode(false);
                $danfe->creditsIntegratorFooter(Helpers::getSystemName());
                $danfe->monta($logo);
                $pdf = $danfe->render();
                //o pdf porde ser exibido como view no browser
                //salvo em arquivo
                //ou setado para download forçado no browser
                //ou ainda gravado na base de dados
                header('Content-Type: application/pdf');
                echo $pdf;
            } catch (InvalidArgumentException $e) {
                echo "Ocorreu um erro durante o processamento :" . $e->getMessage();
            }
        }

        /**
         * Procedimento para NFS-e Municipal
         */
        if ($spedNfe->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFSE) {

            $loja = $this->row("lojas", "codloja", $spedNfe->get("codloja"));
            $cidade = $this->row("cidades", "codcidade", $loja->get("codcidade"));

            if (empty($cidade->get("codigomunicipio"))) {
                throw new SequenceException("Não foi informado código de município");
            }

            // Bento
            //if ($cidade->get("codigomunicipio") == "8541") {
            return $xml;
            //}

        }

    }

    // //////////////////////////////////////////////////
    //
    // ASSINA XML NF-E, NFS-E, ETC...
    //
    // //////////////////////////////////////////////////
    public function assinar(SpedNfeVO $dados)
    {

        $dados->mandatoryProp(array(
            "codloja",
            "chavenfe",
            "operacaofiscal",
        ));

        // get row of nfe key and your properties
        $spedNfeVO = new SpedNfeVO();
        $spedNfeVO->codloja = $dados->codloja;
        $spedNfeVO->chavenfe = $dados->chavenfe;
        $spedNfeVO->operacaofiscal = $dados->operacaofiscal;

        $spedNfe = new SpedNfe();
        $spedNfe->listByChave($spedNfeVO);

        if ($spedNfe->get("operacaofiscal") == self::OPERACAO_FISCAL_NFE) {
            $loja = $this->row("lojas", "codloja", $dados->codloja);
            $nfe = new NFePHP\NFe\ToolsNFe(TrataCaracteres::strip_scapes($loja->getItem("nfeparameters", false)));
            $spedNfeVO->xmlassinado = $nfe->assina($spedNfe->get("xmlremessa"));
        }

        if ($spedNfe->get("operacaofiscal") == self::OPERACAO_FISCAL_NFSE) {
            $spedNfeVO->xmlassinado = $spedNfe->get("xmlremessa");
        }

        $spedNfeVO->codspednfe = $spedNfe->get("codspednfe");

        //dd($spedNfeVO);

        $spedNfe = new SpedNfe();
        $spedNfe->emptyRec = false;
        $spedNfe->alterarDadosAMF($spedNfeVO);

        return [];
    }

    // //////////////////////////////////////////////////
    //
    // TRANSMITE NF-E, NFS-E, ETC...
    //
    // //////////////////////////////////////////////////
    public function transmitir(SpedNfeVO $dados)
    {

        // throw new SequenceException($dados->codloja);

        // ********************************************
        // **** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
        // ********************************************
        $dados->mandatoryProp(array(
            "codloja",
            "chavenfe",
            "operacaofiscal",
        ));

        $spedNfeVO = new SpedNfeVO();
        $spedNfeVO->codloja = $dados->codloja;
        $spedNfeVO->chavenfe = $dados->chavenfe;
        $spedNfeVO->operacaofiscal = $dados->operacaofiscal;

        $loja = $this->row("lojas", "codloja", $spedNfeVO->codloja);

        // get row of nfe key and your properties

        $transSpedNfe = new SpedNfe();
        $transSpedNfe->listByChave($spedNfeVO);

        // não permite transmissão sem o XML assinado
        if (empty($transSpedNfe->get("xmlassinado"))) {
            throw new SequenceException("Não há XML assinado para transmissão.");
        }

        // não permite retransmissão.
        if (!empty($transSpedNfe->get("xmlautorizado"))) {
            throw new SequenceException("Nota já possui registro de transmissão.");
        }

        /**
         * NFE (OPERAÇÃO DE RETENÇÃO DE IMPOSTOS NO AMBITO FEDERAL)
         */
        if ($transSpedNfe->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFE) {

            $nfe = new NFePHP\NFe\ToolsNFe(TrataCaracteres::strip_scapes($loja->getItem("nfeparameters", false)));

            $spedNfeVO->numeronf = $transSpedNfe->getItem(0, "numeronf");
            $spedNfeVO->serie = $transSpedNfe->getItem(0, "serie");
            $spedNfeVO->ambiente = $transSpedNfe->getItem(0, "ambiente");

            $nfe->setModelo($transSpedNfe->getItem(0, "modelo"));

            $aResposta = array();

            // Ambiente Windows
            $idLote = '';
            $indSinc = $spedNfeVO->metodo = '0';
            $flagZip = false;

            $retorno = $nfe->sefazEnviaLote($transSpedNfe->getItem(0, "xmlassinado"), $spedNfeVO->ambiente, $idLote, $aResposta, $indSinc, $flagZip);

            $this->resultValidate($spedNfeVO, $nfe, $aResposta);

        }

        /**
         * NFSE (OPERAÇÕES DE SERVIÇO COM RETENTEÇÃO DE IMPOSTO MUNICIPAL)
         */
        if ($transSpedNfe->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFSE) {

            $cidade = $this->row("cidades", "codcidade", $loja->get("codcidade"));

            if (empty($cidade->get("codigomunicipio"))) {
                throw new SequenceException("Não foi informado código de município");
            }

            /**
             * Buscar certificado
             */
            $certificadosVO = new CertificadosVO();
            $certificadosVO->codloja = $dados->codloja;

            $certificados = new Certificados();
            $certificados->getValidCertified($certificadosVO);

            if (getCounter($certificados->result) == 0) {
                throw new SequenceException("Certificado não localizado para transmissão.");
            }

            // Mensagens do SPED para NFS-E
            $mensagensSpedNfeVO = new MensagensSpedNfeVO();
            $mensagensSpedNfeVO->codspednfe = $transSpedNfe->get("codspednfe");
            $mensagensSpedNfeVO->codloja = $transSpedNfe->get("codloja");
            $mensagensSpedNfeVO->chavenfe = $transSpedNfe->get("chave");
            $mensagensSpedNfeVO->numeronf = $transSpedNfe->get("numeronf");
            $mensagensSpedNfeVO->serie = $transSpedNfe->get("serie");
            $mensagensSpedNfeVO->ambiente = $transSpedNfe->get("ambiente");
            $mensagensSpedNfeVO->operacaofiscal = $transSpedNfe->get("operacaofiscal");
            $mensagensSpedNfeVO->veraplic = "00000";
            $mensagensSpedNfeVO->recibo = "";

            /**
             * Bento
             */

            $nfse = new Nfse();
            $nfse->setCpfcnpj_prestador($this->cleanTexts($loja->get("cnpj")));
            $nfse->setCidade_prestador($cidade->get("codigomunicipio"));

            $adap = new \Nfse\adapters\NfseServiceIpm();
            $str_return = $adap->transmitir(array("login" => $nfse->getCpfcnpj_prestador(),
                "senha" => $certificados->get("pin"), "cidade" => $nfse->getCidade_prestador(),
                "xml" => $transSpedNfe->getItem(0, "xmlassinado")));

            //dd($str_return);

            // Guarda o retorno na SPED
            $saveSpedNfeVO = new SpedNfeVO();
            $saveSpedNfeVO->codspednfe = $transSpedNfe->get("codspednfe");
            $saveSpedNfeVO->autorizacao = $this->getContentByXmlTag($str_return['body'], "cod_verificador_autenticidade");
            $saveSpedNfeVO->acessonf = $this->getContentByXmlTag($str_return['body'], "link_nfse");
            $saveSpedNfeVO->xmlautorizado = $this->getCompressedText($transSpedNfe->get("xmlassinado"));
            $saveSpedNfeVO->dataautorizado = $this->getCurrentDate();
            $saveSpedNfeVO->horaautorizado = $this->getCurrentTime();

            $saveSpedNfe = new SpedNfe();
            $saveSpedNfe->emptyRec = false;
            $saveSpedNfe->alterarDadosAMF($saveSpedNfeVO);

            // Guarda mensagens
            $mensagensSpedNfeVO->metodo = MensagensSpedNfe::METODO_SINCRONO;
            $mensagensSpedNfeVO->xmlrecebido = TrataCaracteres::EncodingUTF8($this->getCompressedText($str_return['body']));
            $mensagensSpedNfeVO->motivo = $this->getContentByXmlTag($mensagensSpedNfeVO->xmlrecebido, "codigo");
            $mensagensSpedNfeVO->status = $str_return['httpCode'];
            $mensagensSpedNfeVO->datarecebido = $this->getCurrentDate();
            $mensagensSpedNfeVO->horarecebido = $this->getCurrentTime();

            $mensagensSpedNfe = new MensagensSpedNfe();
            $mensagensSpedNfeVO = $mensagensSpedNfe->insertNewMsgSped($mensagensSpedNfeVO);

        }

        return $spedNfeVO;
    }

    // //////////////////////////////////////////////////
    //
    // CONSULTA XML NF-E, NFS-E, ETC...
    //
    // //////////////////////////////////////////////////
    public function consultar(SpedNfeVO $dados)
    {

        // ********************************************
        // **** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
        // ********************************************
        $dados->mandatoryProp(array(
            "codloja",
            "chavenfe",
            "operacaofiscal",
        ));

        $spedNfeVO = new SpedNfeVO();
        $spedNfeVO->codloja = $dados->codloja;
        $spedNfeVO->chavenfe = $dados->chavenfe;
        $spedNfeVO->operacaofiscal = $dados->operacaofiscal;

        $consSpedNfe = new SpedNfe();
        $consSpedNfe->listByChave($spedNfeVO);

        // não permite transmissão sem o XML assinado
        if (empty($consSpedNfe->get("xmlassinado"))) {
            throw new SequenceException("Não há XML assinado para realizar consulta.");
        }

        $loja = $this->row("lojas", "codloja", $spedNfeVO->codloja);

        if ($consSpedNfe->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFE) {

            $nfe = new NFePHP\NFe\ToolsNFe(TrataCaracteres::strip_scapes($loja->getItem("nfeparameters", false)));

            $nfe->setModelo($consSpedNfe->getItem(0, "modelo"));

            $spedNfeVO->codspednfe = $consSpedNfe->getItem(0, "codspednfe");
            $spedNfeVO->numeronf = $consSpedNfe->getItem(0, "numeronf");
            $spedNfeVO->serie = $consSpedNfe->getItem(0, "serie");
            $spedNfeVO->ambiente = $consSpedNfe->getItem(0, "ambiente");

            // busca um numero de recibo
            $mensagensSpedNfeVO = new MensagensSpedNfeVO();
            $mensagensSpedNfeVO->chavenfe = $spedNfeVO->chavenfe;
            $mensagensSpedNfeVO->status = '103';

            // check se existe status 100 no sped
            $mensagensSpedNfe = new MensagensSpedNfe();
            if ($mensagensSpedNfe->checkStatusMessNfe($mensagensSpedNfeVO)) {
                // se existe numero de recibo, consulta recibo no sefaz
                $recibo = $mensagensSpedNfe->getItem(0, "recibo");

                $aResposta = array();

                $retorno = $nfe->sefazConsultaRecibo($recibo, $spedNfeVO->ambiente, $aResposta);

                $spedNfeVO->metodo = '0';
                // valida mensagens de retorno de lote processado
                $this->resultValidate($spedNfeVO, $nfe, $aResposta);
            }

            // DEPOIS DA CONSULTA DE LOTE, ENTAO CONSULTE A NOTA E TRAGA SEU XML AUTORIZADO
            $mensagensSpedNfeVO = new MensagensSpedNfeVO();
            $mensagensSpedNfeVO->chavenfe = $spedNfeVO->chavenfe;
            $mensagensSpedNfeVO->status = '100';
            $mensagensSpedNfe = new MensagensSpedNfe();

            // check se existe status 100 no sped
            if ($mensagensSpedNfe->checkStatusMessNfe($mensagensSpedNfeVO)) {

                // add protocolo
                $pathProtfile = $mensagensSpedNfe->getItem(0, "xmlrecebido");

                $pathNFefile = $consSpedNfe->getItem(0, "xmlassinado");

                // $saveFile = false;
                $retorno = $nfe->addProtocolo($pathNFefile, $pathProtfile);

                $altSpedNfeVO = new SpedNfeVO();
                $altSpedNfeVO->xmlautorizado = $retorno;
                $altSpedNfeVO->dataautorizado = $this->getCurrentDate();
                $altSpedNfeVO->horaautorizado = $this->getCurrentTime();
                $altSpedNfeVO->codspednfe = $spedNfeVO->codspednfe;

                $altSpedNfeVO->mandatoryProp(array(
                    'dataautorizado',
                    'horaautorizado',
                ));

                $consSpedNfe->emptyRec = false;
                $consSpedNfe->alterarDadosAMF($altSpedNfeVO);

                // grava dados em faturamento

                $faturamentosVO = new FaturamentosVO();
                $faturamentosVO->protocolonfe = $mensagensSpedNfe->getItem(0, "protocolo");
                $faturamentosVO->codigoretornonfe = $mensagensSpedNfe->getItem(0, "status");
                $faturamentosVO->digitoverificadornfe = $mensagensSpedNfe->getItem(0, "digval");
                $faturamentosVO->codfaturamento = $consSpedNfe->getItem(0, "codfaturamento");

                $faturamentosVO->mandatoryProp(array(
                    "codfaturamento",
                    "digitoverificadornfe",
                    "codigoretornonfe",
                    "protocolonfe",
                ));

                $faturamentos = new Faturamentos();
                $faturamentos->emptyRec = false;
                $faturamentos->alterarDadosAMF($faturamentosVO);
            }

        }

        /**
         * Procedimento de consulta municipal
         */

        if ($consSpedNfe->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFSE) {

            $cidade = $this->row("cidades", "codcidade", $loja->get("codcidade"));

            if (empty($cidade->get("codigomunicipio"))) {
                throw new SequenceException("Não foi informado código de município.");
            }

            /**
             * Buscar certificado
             */
            $certificadosVO = new CertificadosVO();
            $certificadosVO->codloja = $dados->codloja;

            $certificados = new Certificados();
            $certificados->getValidCertified($certificadosVO);

            if (getCounter($certificados->result) == 0) {
                throw new SequenceException("Certificado não localizado para transmissão.");
            }

            // Guarda o retorno na SPED
            $saveSpedNfeVO = new SpedNfeVO();

            // Mensagens do SPED para NFS-E
            $mensagensSpedNfeVO = new MensagensSpedNfeVO();
            $mensagensSpedNfeVO->codspednfe = $consSpedNfe->get("codspednfe");
            $mensagensSpedNfeVO->codloja = $consSpedNfe->get("codloja");
            $mensagensSpedNfeVO->chavenfe = $consSpedNfe->get("chave");
            $mensagensSpedNfeVO->numeronf = $consSpedNfe->get("numeronf");
            $mensagensSpedNfeVO->serie = $consSpedNfe->get("serie");
            $mensagensSpedNfeVO->ambiente = $consSpedNfe->get("ambiente");
            $mensagensSpedNfeVO->operacaofiscal = $consSpedNfe->get("operacaofiscal");
            $mensagensSpedNfeVO->veraplic = "00000";
            $mensagensSpedNfeVO->recibo = "";

            // Bento
            //if ($cidade->get("codigomunicipio") == "8541") {

            $nfse = new Nfse();
            $nfse->setCpfcnpj_prestador($this->cleanTexts($loja->get("cnpj")));
            $nfse->setCidade_prestador($cidade->get("codigomunicipio"));
            $nfse->setNro_recibo_provisorio($consSpedNfe->get("numeronf"));
            $nfse->setSerie_recibo_provisorio($consSpedNfe->get("serie"));

            $str_xml = (new NfseAdapterIpm())->to($nfse, NfseAdapterIpm::ACTION_CONSULTAR);

            $adap = new \Nfse\adapters\NfseServiceIpm();
            // GO596874
            $str_return = $adap->consultar(array("login" => $nfse->getCpfcnpj_prestador(), "senha" => $certificados->get("pin"), "cidade" => $nfse->getCidade_prestador(), "xml" => $str_xml));

            $saveSpedNfeVO->autorizacao = $this->getContentByXmlTag($str_return['body'], "cod_verificador_autenticidade");
            $saveSpedNfeVO->acessonf = $this->getContentByXmlTag($str_return['body'], "link_nfse");

            $saveSpedNfeVO->xmlautorizado = $this->getCompressedText($consSpedNfe->get("xmlassinado"));
            $saveSpedNfeVO->dataautorizado = $this->getCurrentDate();
            $saveSpedNfeVO->horaautorizado = $this->getCurrentTime();

            // Guarda mensagens
            // TrataCaracteres::EncodingUTF8(
            $mensagensSpedNfeVO->metodo = MensagensSpedNfe::METODO_SINCRONO;
            $mensagensSpedNfeVO->xmlrecebido = TrataCaracteres::EncodingUTF8($this->getCompressedText($str_return['body']));
            $mensagensSpedNfeVO->motivo = $this->getContentByXmlTag($mensagensSpedNfeVO->xmlrecebido, "situacao");
            $mensagensSpedNfeVO->status = $str_return['httpCode'];

            //}

            $mensagensSpedNfeVO->datarecebido = $this->getCurrentDate();
            $mensagensSpedNfeVO->horarecebido = $this->getCurrentTime();

            $mensagensSpedNfe = new MensagensSpedNfe();
            $mensagensSpedNfe->insertNewMsgSped($mensagensSpedNfeVO);

            $saveSpedNfeVO->codspednfe = $consSpedNfe->get("codspednfe");

            $saveSpedNfe = new SpedNfe();
            $saveSpedNfe->emptyRec = false;
            $saveSpedNfe->alterarDadosAMF($saveSpedNfeVO);

        }

        // ********************************************
        // **** CONFIRMA ALTERAÇÕES DOS DADOS NO BANCO
        // ********************************************
        // $obQuery = new QueryManager();
        // $obQuery -> commitTransaction(__METHOD__);

        return [];
    }
    public function sendMail(SpedNfeVO $dados)
    {

        // ********************************************
        // **** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
        // ********************************************
        $dados->mandatoryProp(array(
            "codloja",
            "chavenfe",
            "operacaofiscal",
        ));

        $spedNfeVO = new SpedNfeVO();
        $spedNfeVO->codloja = $dados->codloja;
        $spedNfeVO->chavenfe = $dados->chavenfe;
        $spedNfeVO->operacaofiscal = $dados->operacaofiscal;

        $consSpedNfe = new SpedNfe();
        $consSpedNfe->listByChave($spedNfeVO);

        if ($consSpedNfe->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFE) {

            $loja = $this->queryManager->getRowByKey("lojas", "codloja", $spedNfeVO->codloja);

            $nfe = new NFePHP\NFe\ToolsNFe(TrataCaracteres::strip_scapes($loja->getItem("nfeparameters", false)));

            $this->listByChave($spedNfeVO);

            $nfe->setModelo($this->getItemNew("modelo"));

            $spedNfeVO->xmlautorizado = $this->get("xmlautorizado");

            $spedNfeVO->ambiente = $this->get("ambiente");

            $filename = "{$spedNfeVO->chavenfe}-nfe-send.xml";

            $anomes = date('Ym');

            $path = $nfe->aConfig['pathNFeFiles'];

            // cria diretório
            $pathTemp = NFePHP\Common\Files\FilesFolders::getFilePath($spedNfeVO->ambiente, $path, 'temporarias' . DIRECTORY_SEPARATOR . 'sendxml');

            // salva o arquivo
            if (!NFePHP\Common\Files\FilesFolders::saveFile($pathTemp, $filename, $spedNfeVO->xmlautorizado)) {
                $msg = 'Falha na gravação no diretório. ' . $pathTemp;
                throw new Exception\RuntimeException($msg);
            }

            $filePath = $pathTemp . DIRECTORY_SEPARATOR . $filename;

            $aMailsTemp = explode(';', $this->getItemNew("emaildest"));
            foreach ($aMailsTemp as $key => $value) {
                if (!empty($value)) {
                    $aMails[] = $value;
                }
            }

            try {

                $nfe->enviaMail($filePath, $aMails, '', true, "");

                NFePHP\Common\Files\FilesFolders::removeFile($filePath);

                throw new SequenceException("DANFE enviada com sucesso!!!");
            } catch (NFePHP\Common\Exception\RuntimeException $e) {

                throw new SequenceException("Mail: " . $e->getMessage());
            }
        }

        // if ($consSpedNfe->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFSE) {

        //     $conteudo = "Para acessar a nota fiscal de serviço, acesse: " . $consSpedNfe->get("acessonf");

        //     $this->mailer($consSpedNfe->get("emaildest"), "Nota Fiscal Eletrônica de Serviço", $conteudo, $consSpedNfe->get("codloja"));

        // }
    }

    public function cancelar(SpedNfeVO $dados)
    {

        // ********************************************
        // **** METODO DE CANCELAMENTO DE NOTA FISCAL
        // ********************************************
        $dados->mandatoryProp(array(
            "codloja",
            "chavenfe",
            "operacaofiscal",
            "justificativa",
        ));

        $spedNfeVO = new SpedNfeVO();
        $spedNfeVO->codloja = $dados->codloja;
        $spedNfeVO->chavenfe = $dados->chavenfe;
        $spedNfeVO->operacaofiscal = $dados->operacaofiscal;

        $loja = $this->queryManager->getRowByKey("lojas", "codloja", $spedNfeVO->codloja);

        $spedNfe = new SpedNfe();
        $spedNfe->listByChave($spedNfeVO);

        if ($spedNfe->get("operacaofiscal") == self::OPERACAO_FISCAL_NFE) {

            $nfe = new NFePHP\NFe\ToolsNFe(TrataCaracteres::strip_scapes($loja->getItem("nfeparameters", false)));

            $nfe->setModelo($this->getItemNew("modelo"));

            $spedNfeVO->ambiente = $this->getItemNew("ambiente");
            $spedNfeVO->protocolo = $this->getItemNew("protocolo");

            // $xJust = 'Teste de cancelamento em ambiente de homologação';
            $xJust = $dados->justificativa;
            $aResposta = array();
            $retorno = $nfe->sefazCancela($spedNfeVO->chavenfe, $spedNfeVO->ambiente, $xJust, $spedNfeVO->protocolo, $aResposta);

            $this->resultValidate($dados, $nfe, $aResposta);
        }

        if ($spedNfe->get("operacaofiscal") == self::OPERACAO_FISCAL_NFSE) {

            $cidade = $this->row("cidades", "codcidade", $loja->get("codcidade"));

            if (empty($cidade->get("codigomunicipio"))) {
                throw new SequenceException("Não foi informado código de município.");
            }

            /**
             * Buscar certificado
             */
            $certificadosVO = new CertificadosVO();
            $certificadosVO->codloja = $dados->codloja;

            $certificados = new Certificados();
            $certificados->getValidCertified($certificadosVO);

            if (getCounter($certificados->result) == 0) {
                throw new SequenceException("Certificado não localizado para transmissão.");
            }

            // Guarda o retorno na SPED
            $saveSpedNfeVO = new SpedNfeVO();

            // Mensagens do SPED para NFS-E
            $mensagensSpedNfeVO = new MensagensSpedNfeVO();
            $mensagensSpedNfeVO->codspednfe = $spedNfe->get("codspednfe");
            $mensagensSpedNfeVO->codloja = $spedNfe->get("codloja");
            $mensagensSpedNfeVO->chavenfe = $spedNfe->get("chave");
            $mensagensSpedNfeVO->numeronf = $spedNfe->get("numeronf");
            $mensagensSpedNfeVO->serie = $spedNfe->get("serie");
            $mensagensSpedNfeVO->ambiente = $spedNfe->get("ambiente");
            $mensagensSpedNfeVO->operacaofiscal = $spedNfe->get("operacaofiscal");
            $mensagensSpedNfeVO->veraplic = "00000";
            $mensagensSpedNfeVO->recibo = "";

            // Bento
            //if ($cidade->get("codigomunicipio") == "8541") {

            $nfse = $this->nfseObject($dados);
            $nfse->setCpfcnpj_prestador($this->cleanTexts($loja->get("cnpj")));
            $nfse->setCidade_prestador($cidade->get("codigomunicipio"));

            // Ambiente de teste inclui a tag teste com o valor 1, conforme manual
            if ($spedNfe->get("ambiente") == self::AMBIENTE_HOMOLOGACAO) {
                $nfse->setNfse_teste(1);
            }

            $nfse->setNumero($spedNfe->get("numeronf"));
            $nfse->setSituacao("C");
            $nfse->setObservacao($dados->justificativa);

            $str_xml = (new NfseAdapterIpm())->to($nfse, NfseAdapterIpm::ACTION_CANCELAR);

            // GO596874
            $str_return = (new \Nfse\adapters\NfseServiceIpm())->cancelar(array("login" => $nfse->getCpfcnpj_prestador(), "senha" => $certificados->get("pin"), "cidade" => $nfse->getCidade_prestador(), "xml" => $str_xml));

            //$saveSpedNfeVO->autorizacao = $this->getContentByXmlTag($str_return['body'], "cod_verificador_autenticidade");
            //$saveSpedNfeVO->acessonf = $this->getContentByXmlTag($str_return['body'], "link_nfse");

            //$saveSpedNfeVO->xmlautorizado = $this->getCompressedText($spedNfe->get("xmlassinado"));
            //$saveSpedNfeVO->dataautorizado = $this->getCurrentDate();
            //$saveSpedNfeVO->horaautorizado = $this->getCurrentTime();

            // Guarda mensagens
            // TrataCaracteres::EncodingUTF8(
            $mensagensSpedNfeVO->metodo = MensagensSpedNfe::METODO_SINCRONO;
            $mensagensSpedNfeVO->xmlrecebido = TrataCaracteres::EncodingUTF8($this->getCompressedText($str_return['body']));
            $mensagensSpedNfeVO->motivo = $this->getContentByXmlTag($mensagensSpedNfeVO->xmlrecebido, "codigo");
            $mensagensSpedNfeVO->status = $str_return['httpCode'];

            //}

            $mensagensSpedNfeVO->datarecebido = $this->getCurrentDate();
            $mensagensSpedNfeVO->horarecebido = $this->getCurrentTime();

            $mensagensSpedNfe = new MensagensSpedNfe();
            $mensagensSpedNfe->insertNewMsgSped($mensagensSpedNfeVO);

            $saveSpedNfeVO->codspednfe = $spedNfe->get("codspednfe");

            $saveSpedNfe = new SpedNfe();
            $saveSpedNfe->emptyRec = false;
            $saveSpedNfe->alterarDadosAMF($saveSpedNfeVO);

        }

    }

    public function validar(SpedNfeVO $dados)
    {

        // ********************************************
        // **** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
        // ********************************************
        $dados->mandatoryProp(array(
            "codloja",
            "chavenfe",
            "operacaofiscal",
        ));

        $spedNfeVO = new SpedNfeVO();
        $spedNfeVO->codloja = $dados->codloja;
        $spedNfeVO->chavenfe = $dados->chavenfe;
        $spedNfeVO->operacaofiscal = $dados->operacaofiscal;

        $spedNfe = new SpedNfe();
        $spedNfe->listByChave($spedNfeVO);

        if ($spedNfe->get("operacaofiscal") == self::OPERACAO_FISCAL_NFE) {

            $loja = $this->row("lojas", "codloja", $this->getItemNew("codloja"));

            $nfe = new NFePHP\NFe\ToolsNFe(TrataCaracteres::strip_scapes($loja->getItem("nfeparameters", false)));

            $nfe->setModelo($this->getItemNew("modelo"));

            $spedNfeVO->ambiente = $spedNfe->get("ambiente");

            $xml = $spedNfe->get("xmlassinado");

            $str_errors = "";
            if (!$nfe->validarXml($xml) || sizeof($nfe->errors)) {
                $str_errors .= "Erros foram encontrados no XML, linha: ";
                foreach ($nfe->errors as $erro) {
                    if (is_array($erro)) {
                        foreach ($erro as $err) {
                            $str_errors .= "$err";
                        }
                    } else {
                        $str_errors .= "$erro";
                    }
                }

                throw new SequenceException($str_errors);
            }
        }
        // echo "NFe Valida !";
    }

    public function resultValidate(SpedNfeVO $dados, NFePHP\NFe\ToolsNFe $nfe, array $aResposta)
    {

        // aResposta['cDebug'] = $nfe -> soapDebug;
        $dados->mandatoryProp(array(
            "codspednfe",
            "codloja",
            "chavenfe",
            "numeronf",
            "serie",
            "metodo",
        ));

        $other_met = true;

        if (!empty($aResposta)) {

            if (isset($aResposta['prot']) && getCounter($aResposta['prot']) > 0 && isset($aResposta['prot'][0]['xMotivo'])) {

                for ($i = 0; $i < getCounter($aResposta['prot']); $i++) {

                    // guarda mensagens
                    $mensagensSpedNfeVO = new MensagensSpedNfeVO();
                    $mensagensSpedNfeVO->codspednfe = $dados->codspednfe;
                    $mensagensSpedNfeVO->codloja = $dados->codloja;
                    $mensagensSpedNfeVO->chavenfe = $dados->chavenfe;
                    $mensagensSpedNfeVO->numeronf = $dados->numeronf;
                    $mensagensSpedNfeVO->serie = $dados->serie;
                    $mensagensSpedNfeVO->metodo = $dados->metodo;

                    $mensagensSpedNfeVO->motivo = (string) $aResposta['prot'][$i]['xMotivo'];
                    // $mensagensSpedNfeVO -> xmlrecebido = (string)$nfe -> soapDebug;
                    $mensagensSpedNfeVO->xmlrecebido = (string) $nfe->retResultLastOp;
                    $mensagensSpedNfeVO->ambiente = $aResposta['tpAmb'];
                    $mensagensSpedNfeVO->veraplic = $aResposta['verAplic'];
                    $mensagensSpedNfeVO->digval = $aResposta['prot'][$i]['digVal'];
                    $mensagensSpedNfeVO->status = $aResposta['prot'][$i]['cStat'];
                    $mensagensSpedNfeVO->protocolo = $aResposta['prot'][$i]['nProt'];

                    $mensagensSpedNfeVO->datarecebido = $this->setQuotationMarkToDb($this->getDateFromString($aResposta['prot'][$i]['dhRecbto'], 'dt'));
                    $mensagensSpedNfeVO->horarecebido = $this->setQuotationMarkToDb($this->getDateFromString($aResposta['prot'][$i]['dhRecbto'], 'tm'));

                    $mensagensSpedNfe = new MensagensSpedNfe();
                    $mensagensSpedNfe->insertNewMsgSped($mensagensSpedNfeVO);

                    $other_met = false;
                }
            }

            if (isset($aResposta['aProt']) && getCounter($aResposta['aProt']) > 0) {

                // se aProt for um array simples
                if (isset($aResposta['aProt']['xMotivo'])) {

                    // guarda mensagens
                    $mensagensSpedNfeVO = new MensagensSpedNfeVO();
                    $mensagensSpedNfeVO->codspednfe = $dados->codspednfe;
                    $mensagensSpedNfeVO->codloja = $dados->codloja;
                    $mensagensSpedNfeVO->chavenfe = $dados->chavenfe;
                    $mensagensSpedNfeVO->numeronf = $dados->numeronf;
                    $mensagensSpedNfeVO->serie = $dados->serie;
                    $mensagensSpedNfeVO->metodo = $dados->metodo;

                    $mensagensSpedNfeVO->motivo = (string) $aResposta['aProt']['xMotivo'];
                    // $mensagensSpedNfeVO -> xmlrecebido = (string)$nfe -> soapDebug;
                    $mensagensSpedNfeVO->xmlrecebido = (string) $nfe->retResultLastOp;
                    $mensagensSpedNfeVO->ambiente = $aResposta['tpAmb'];
                    $mensagensSpedNfeVO->veraplic = $aResposta['verAplic'];
                    $mensagensSpedNfeVO->digval = $aResposta['aProt']['digVal'];
                    $mensagensSpedNfeVO->status = $aResposta['aProt']['cStat'];
                    $mensagensSpedNfeVO->protocolo = $aResposta['aProt']['nProt'];

                    $mensagensSpedNfeVO->datarecebido = $this->setQuotationMarkToDb($this->getDateFromString($aResposta['aProt']['dhRecbto'], 'dt'));
                    $mensagensSpedNfeVO->horarecebido = $this->setQuotationMarkToDb($this->getDateFromString($aResposta['aProt']['dhRecbto'], 'tm'));

                    $mensagensSpedNfe = new MensagensSpedNfe();
                    $mensagensSpedNfe->insertNewMsgSped($mensagensSpedNfeVO);

                    $other_met = false;
                }

                // se aProt for um array multidimensional
                if (isset($aResposta['aProt'][0])) {

                    for ($i = 0; $i < getCounter($aResposta['aProt']); $i++) {

                        // guarda mensagens
                        $mensagensSpedNfeVO = new MensagensSpedNfeVO();
                        $mensagensSpedNfeVO->codspednfe = $dados->codspednfe;
                        $mensagensSpedNfeVO->codloja = $dados->codloja;
                        $mensagensSpedNfeVO->chavenfe = $dados->chavenfe;
                        $mensagensSpedNfeVO->numeronf = $dados->numeronf;
                        $mensagensSpedNfeVO->serie = $dados->serie;
                        $mensagensSpedNfeVO->metodo = $dados->metodo;

                        $mensagensSpedNfeVO->motivo = (string) $aResposta['aProt'][$i]['xMotivo'];
                        // $mensagensSpedNfeVO -> xmlrecebido = (string)$nfe -> soapDebug;
                        $mensagensSpedNfeVO->xmlrecebido = (string) $nfe->retResultLastOp;
                        $mensagensSpedNfeVO->ambiente = $aResposta['tpAmb'];
                        $mensagensSpedNfeVO->veraplic = $aResposta['verAplic'];
                        // $mensagensSpedNfeVO -> digval = $aResposta['aProt']['digVal'];
                        // $mensagensSpedNfeVO -> status = $aResposta['aProt']['cStat'];
                        // $mensagensSpedNfeVO -> protocolo = $aResposta['aProt']['nProt'];

                        $mensagensSpedNfeVO->digval = $aResposta['aProt'][$i]['digVal'];
                        $mensagensSpedNfeVO->status = $aResposta['aProt'][$i]['cStat'];
                        $mensagensSpedNfeVO->protocolo = $aResposta['aProt'][$i]['nProt'];

                        $mensagensSpedNfeVO->datarecebido = $this->setQuotationMarkToDb($this->getDateFromString($aResposta['aProt'][$i]['dhRecbto'], 'dt'));
                        $mensagensSpedNfeVO->horarecebido = $this->setQuotationMarkToDb($this->getDateFromString($aResposta['aProt'][$i]['dhRecbto'], 'tm'));

                        $mensagensSpedNfe = new MensagensSpedNfe();
                        $mensagensSpedNfe->insertNewMsgSped($mensagensSpedNfeVO);

                        $other_met = false;
                    }
                }
            }

            if ($other_met) {

                // se nao for nehumas desta condicoes
                // guarda mensagens
                $mensagensSpedNfeVO = new MensagensSpedNfeVO();
                $mensagensSpedNfeVO->codspednfe = $dados->codspednfe;
                // $spedNfe -> getItem(0, "codspednfe");
                $mensagensSpedNfeVO->codloja = $dados->codloja;
                $mensagensSpedNfeVO->chavenfe = $dados->chavenfe;
                $mensagensSpedNfeVO->numeronf = $dados->numeronf;
                $mensagensSpedNfeVO->serie = $dados->serie;
                $mensagensSpedNfeVO->metodo = $dados->metodo;

                $mensagensSpedNfeVO->motivo = (string) $aResposta['xMotivo'];
                // $mensagensSpedNfeVO -> xmlrecebido = (string)$nfe -> soapDebug;
                $mensagensSpedNfeVO->xmlrecebido = (string) $nfe->retResultLastOp;
                $mensagensSpedNfeVO->ambiente = $aResposta['tpAmb'];
                $mensagensSpedNfeVO->veraplic = $aResposta['verAplic'];
                $mensagensSpedNfeVO->recibo = (string) isset($aResposta['nRec']) ? $aResposta['nRec'] : '';

                $mensagensSpedNfeVO->status = $aResposta['cStat'];
                $mensagensSpedNfeVO->datarecebido = $this->setQuotationMarkToDb($this->getDateFromString($aResposta['dhRecbto'], 'dt'));
                $mensagensSpedNfeVO->horarecebido = $this->setQuotationMarkToDb($this->getDateFromString($aResposta['dhRecbto'], 'tm'));

                $mensagensSpedNfe = new MensagensSpedNfe();
                $mensagensSpedNfe->insertNewMsgSped($mensagensSpedNfeVO);
            }
        }
    }

    // remove registro do sped, mediante algumas condicoes
    public function deletaSped(SpedNfeVO $dados)
    {
        if (empty($dados->numeronf)) {
            throw new SequenceException("Nao informado NF");
        }

        if (empty($dados->serie)) {
            throw new SequenceException("Nao informado Serie");
        }

        if (empty($dados->codloja)) {
            throw new SequenceException("nao informado Loja");
        }

        $spedNfe = new SpedNfe();
        $spedNfe->listarDadosAMF($dados);

        //dd($spedNfe->result);

        if ($spedNfe->countResults > 0) {

            if (!empty($spedNfe->getItem(0, "xmlretorno"))) {
                throw new SequenceException("Não e possível excluir a nota, pois já houve retorno de XML.");
            }

            $obQuery = new QueryManager();
            $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('spednfe')}
                                    WHERE numeronf = '{$dados->numeronf}'
                                    AND serie = '{$dados->serie}'
                                    AND codloja = {$dados->codloja}
                                    --AND operacaofiscal = '{$dados->operacaofiscal}'
                                    ");
        }
    }

    public function toggleInativar(SpedNfeVO $dados)
    {
        $dados->mandatoryProp(["codspednfe", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("spednfe"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codspednfe", $dados->codspednfe, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(SpedNfeVO $dados = null)
    {
        $this->sql = "SELECT count(codspednfe) FROM {$this->getSchema("spednfe")} WHERE reciclar = false ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codspednfe = {$dados->id} ";
        }

        if (!empty($dados->codspednfe)) {
            $this->sql .= " AND codspednfe = {$dados->codspednfe} ";
        }

        if (!empty($dados->chavenfe)) {
            $this->sql .= " AND chavenfe = '{$dados->chavenfe}' ";
        }

        if (!empty($dados->operacaofiscal)) {
            $this->sql .= " AND operacaofiscal = '{$dados->operacaofiscal}' ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->numeronf)) {
            $this->sql .= " AND numeronf = '{$dados->numeronf}' ";
        }

        if (!empty($dados->serie)) {
            $this->sql .= " AND lower(serie) = lower('{$dados->serie}') ";
        }

        if (!empty($dados->codfaturamento)) {
            $this->sql .= " AND codfaturamento = {$dados->codfaturamento} ";
        }

        if (!empty($dados->ambiente)) {
            $this->sql .= " AND ambiente = {$dados->ambiente} ";
        }

        if (!empty($dados->datacriacaoinicial)) {
            $this->sql .= " AND datacriacao >= '{$dados->datacriacaoinicial}' ";
        }

        if (!empty($dados->datacriacaofinal)) {
            $this->sql .= " AND datacriacao <= '{$dados->datacriacaofinal}' ";
        }

        if (!empty($dados->dataautorizadoinicial)) {
            $this->sql .= " AND dataautorizado >= '{$dados->dataautorizadoinicial}' ";
        }

        if (!empty($dados->dataautorizadofinal)) {
            $this->sql .= " AND dataautorizado <= '{$dados->dataautorizadofinal}' ";
        }

        if (!empty($dados->dataretornoinicial)) {
            $this->sql .= " AND dataretorno >= '{$dados->dataretornoinicial}' ";
        }

        if (!empty($dados->dataretornofinal)) {
            $this->sql .= " AND dataretorno <= '{$dados->dataretornofinal}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
}
