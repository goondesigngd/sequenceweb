<?php

//namespace App\Controllers;

//use App\Tools\Tools;
use App\Tools\WebSupport;
use Slim\Http\Request;
use Slim\Http\Response;

/**
 * Classe basse para todos os cotrollers da API
 *
 */

class Controller
{

    /**
     * integrando o uso de trait
     */
    use Tools, WebSupport, AnalyzerMonitor, QueryTools, NotificationsTools, NewslettersTools, SignTools;

    //use ModalTools; pode pode usar, conflito

    public $request;

    public $response;

    public $flash;

    // header body
    public $body;

    public $queryManager;

    private $lg;

    public $arrMsgSuccess = array();

    protected $total_rows = 30;

    /**
     * Variável usada para ser convertida em json
     * e dar retorno ao cliente
     */
    public $json_parsed;
    public $data = array();

    public $validator;

    //protected $container;

    // constructor receives container instance
    public function __construct( /*$container*/)
    {

        $this->flash = new \Slim\Flash\Messages();

        Utils::setStartTime();
        //$this -> container = $container;
        $this->setMetaDefault();

        $this->arrMsgSuccess = array('success' => true, 'msg' => "Registro incluso com sucesso.");

        $this->validator = new Validator();

    }

    /*
    public function __invoke($request, $response, $args) {
    // your code
    // to access items in the container... $this->container->get('');
    return $response;
    }
     */

    /**
     * Abre conexao mediante autorizacao de loja
     */

    /**
     * Metodo utilizado nas apis para identificar grupo de lojas
     * @param $lg codigo da log (do foca)
     * @param $encrypted se true, irá decodificar a string
     */
    public function authStore($lg, $encrypted = false)
    {

        if ($encrypted) {
            $lg = $this->getBase64Decode($lg);
        }

        if (empty($lg)) {
            throw new SequenceException("Authentication data not found (lg)");
        }

        $this->lg = $lg;

        $obGeraSession = new GeraTxtSession();
        $servidorVO = $obGeraSession->getSessionServidor($this->lg);

        $this->queryManager = new QueryManager($servidorVO);

    }

    /**
     * Trata o formado com que os dados estao chegando no request
     * Se for por POST analise a variavei dt=
     * se for por RAW DATA entao use getParsedBody do SLIM
     */
    public function parseJson()
    {

        // Verifica se a requisição é GET (do Angular) ou POST (Flex e APIs)
        if ($this->request->isGet()) {
            // Se for GET (Angular), obtém os parâmetros da query - getQueryParams()
            $this->body = $this->request->getQueryParams();
        } else {
            // Se for POST (Flex e APIs), obtém os parâmetros do corpo - getParsedBody()
            $this->body = $this->request->getParsedBody();
        }

        if ($this->request->getContentType() == "application/json") {

            $this->json_parsed = json_decode(json_encode($this->body), false);

        } else {

            // example: application/x-www-form-urlencoded
            $dt = $this->getObjectElementByProperty($this->body, "dt");

            if (empty($dt)) {
                // throw new SequenceException("Não foi definido Content-type:application/json ou a variável 'dt' não foi enviada como POST ");
                $this->body["filter_params"] = $this->body;
                $dt = $this->jsonEncodeTools($this->body);
            }

            $this->json_parsed = (object) $this->jsonDecodeTools($dt);
        }

    }

    /**
     * Definiçao doque todas as solicitaçoes precisam ter
     * para lancar ou resgatar as informacoes do sistema
     */
    public function initApiValidations(Request $request, Response $response, $show_except = true)
    {
        $this->request = $request;
        $this->response = $response;

        $this->parseJson();

        //dd($this->json_parsed->filter_params);

        if (isset($this->json_parsed->filter_params) && is_null($this->json_parsed->filter_params) && $show_except) {
            throw new SequenceException("sorry, but filter_params has been sent empty");
        }

    }

    /**
     * Definiçao doque todas as solicitaçoes precisam ter
     * para lancar ou resgatar as informacoes do sistema
     */
    public function initControllers(Request $request, Response $response = null)
    {

        $this->request = $request;
        $this->response = $response;

        $this->parseJson();

    }

    /**
     * Prepara o cabeçalho para impressão dos PDFs de relatórios
     */
    public function printReport(Response $response, $file, $file_name = 'report')
    {

        $response->write($file);

        return $response->withHeader('Content-Type', 'application/pdf')
            ->withHeader('Content-Disposition', 'filename=' . $file_name . '.pdf');

        //return $response->withHeader('Content-Type', $mime_type)
        //->withHeader('Content-Length', filesize($link))
        //->withHeader('Content-Description', 'File Transfer')
        //->withHeader('Content-Transfer-Encoding', 'binary')
        //->withHeader('Expires', '0')
        //->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
        //->withHeader('Pragma', 'public');

    }

    /**
     * Get lg session
     */
    public function getLg()
    {

        return $this->lg;

    }

    // subistitui o createVO
    public function setVO($request, $vo, $ordenationFields = [], $limit = null)
    {

        $this->initControllers($request);

        $vo = $this->prepareVO($this->body, $vo);

        $vo->limite = $this->total_rows;
        $vo->offset = 0;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), $ordenationFields)) {

            $vo->ordem = [];
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));

        } else {

            if (empty($vo->ordem)) {
                $vo->addOrder("id", $request->getParam("typeorder"));
            }

        }

        return $vo;
    }

    public function setVOForCount($request, $vo)
    {
        $this->initControllers($request);
        return $this->prepareVO($this->body, $vo);
    }

    // API Pagination Methods
    public function setVOToApi($request, $vo, $currentPage = null, $ordenationFields = [])
    {

        $this->initControllers($request);

        $vo = $this->prepareVO($this->body, $vo);

        $vo->limite = $this->total_rows;
        $vo->offset = 0;

        if (!is_null($currentPage)) {
            $vo->offset = ($currentPage - 1) * $vo->limite;
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), $ordenationFields)) {
            $vo->ordem = [];
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {

            if (empty($vo->ordem)) {
                $vo->addOrder("id", $request->getParam("typeorder"));
            }

        }

        return $vo;
    }

    public function setVOForCountToApi($request, $vo)
    {
        $this->initControllers($request);
        return $this->prepareVO($this->body, $vo);
    }

}
