<?php

//namespace App\Tools;

/**
 * Helpers utilizados nos recursos HTML e rotas do sistema
 */
class Helpers
{

    /**
     * Verifica o código da loja através da url
     * EX: http://exemplo.com.br/?cod_loja=1223
     * Vai retornar 1223
     * @param type $value
     * @param type $decrypt
     * @return string
     */

    public static function getVariableByGet($value, $decrypt = false)
    {

        return (new Utils())->getVariableByGet($value, $decrypt);

    }

    public static function getVal($arr_dt, $prop, $mandatory = false)
    {

        $arr_dt = (array) $arr_dt;

        return (new Utils())->getVal($arr_dt, $prop, $mandatory = false);

    }

    /**
     *
     * Verifica o IP armazenado no arquivo .ini
     *
     */
    public function getOrigemAddr($cod_loja)
    {
        $ip = $this->getDataInit($cod_loja)['ipacessoapi'];
        return $ip;
    }

    public static function asset($dir = "", $secundary = null)
    {
        if (empty($secundary)) {
            //return DIRHOME . DIRECTORY_SEPARATOR . DIRBASE . RESOURCES_FOLDER . "assets" . DIRECTORY_SEPARATOR . $dir;
            return self::getUriProtocol() . self::getHost() . DIRECTORY_SEPARATOR . DIRBASE . RESOURCES_FOLDER . "assets" . DIRECTORY_SEPARATOR . $dir;
        }

        return $secundary . DIRECTORY_SEPARATOR . RESOURCES_FOLDER . "assets" . DIRECTORY_SEPARATOR . $dir;

    }

    public static function url($dir = "")
    {
        return DIRHOME . DIRECTORY_SEPARATOR . DIRBASE . $dir;

    }

    public static function buildUrl($input)
    {

        //return Helpers::checkProtocol($input) . $input;
        return Helpers::checkProtocol($input);
    }

    /**
     * @return just protocol http:// or https:// if doesn't exists into string like firstly
     */

    public static function checkProtocol($input = null)
    {
        // it is haveing http, let's keep this way
        if (strpos($input, "http") === 0) {
            return $input;
        }

        $protocol = ($_SERVER['REQUEST_SCHEME'] ?? ($_SERVER['SCRIPT_URI'] ?? 'http://'));

        $protocol = explode(":", $protocol, 2)[0];

        return $protocol . "://" . $input;
    }

    public static function currentUrl()
    {

        return self::getUriProtocol() . self::getHost() . $_SERVER['REQUEST_URI'];
    }

    public static function getUriProtocol()
    {

        $protocol = $_SERVER['REQUEST_SCHEME'] ?? ($_SERVER['SCRIPT_URI'] ?? $_SERVER['DOMAINPROTOCOL']);

        $protocol = explode(":", $protocol, 2)[0];

        return $protocol . "://";
    }

    public static function getHost()
    {

        return $_SERVER['HTTP_HOST'];
    }

    public static function encoder($value)
    {

        return (new Utils())->setBase64Encode($value);

    }

    public static function encrypt($value)
    {

        return (new Utils())->getHash($value);

    }

    public static function getSessionLogin($value = "")
    {
        return (new Utils())->getSessionLogin($value);

    }

    // geral sessions
    public static function setSession($name, $value)
    {

        $session = new Session();
        $session->set($name, $value);

    }

    // geral sessions
    public static function getSession($name)
    {

        $session = new Session();
        return $session->get($name);

    }

    // geral sessions
    public static function setCookie($name)
    {
        return (new Session())->setCookie($name);
    }

    // geral sessions
    public static function getCookie($name)
    {
        return (new Session())->getCookie($name);
    }

    // geral sessions
    public static function killSession($name = null)
    {

        if (is_null($name)) {
            (new Session())->killAll();
        } else {
            (new Session())->kill($name);
        }

    }

    public static function getImg($value = "", $dm = null, $auth = null, $tm = "gd")
    {

        if (!empty($auth)) {
            return Helpers::url("api/v1.0/get-image/" . $auth . "/" . $value . ($dm == null ? "" : "/" . $dm) . "/" . $tm);
        } else {
            return Helpers::url("admin/image/" . $value . ($dm == null ? "" : "/" . $dm));
        }

    }

    public static function getUrlFile($id)
    {

        return Helpers::url("backend/get-file/" . $id);

    }

    /**
     * Busca a IMG diretamente no disco atráves do nome, sem envolvimento com a tabela de imagens
     */
    public static function getImgFull($name, $dm = null, $auth = null)
    {
        return Helpers::url("admin/image-full/" . $name . ($dm == null ? "" : "/" . $dm));
    }

    public static function getCurrentTime()
    {
        return (new Utils())->getCurrentTime();
    }

    public static function getCurrentDate($day = 0)
    {
        return (new Utils())->getCurrentDate($day);
    }

    public static function getDataFormat($data = "")
    {
        return (new Utils())->formataDatas($data);
    }

    public static function getCurrentPtDateInFull($value)
    {
        return (new Utils())->getCurrentPtDateInFull($value);
    }

    public static function getFormatedFromAmericandDate($americ_data, $format = null)
    {
        return (new Utils())->getFormatedFromAmericandDate($americ_data, $format);
    }

    public static function url_redirect($value = "")
    {
        return Helpers::url($value);
    }

    public static function getFromArray($array, $prop_name, $index = 0)
    {
        return (new Utils())->getPropFromArray($array, $index, $prop_name);
    }

    public static function storeEncoded()
    {
        return (new Utils())->setBase64Encode(self::getStore());

    }

    public static function getStore()
    {

        return ConexaoPadrao::getCodigoLojaUso();

    }

    public static function explodeToSelect($string, $delimiter = ",")
    {

        return (new Utils())->explodeNoEmptyValue($string, $delimiter = ",");

    }

    public static function getMessageSlim(array $array, $prop)
    {

        foreach ($array as $key => $value) {
            if ($prop === $key) {
                return $value[0];
            }
        }

    }

    public static function getCurrencyFormat($value, $ret_empty = false, $decimal = 2)
    {

        return (new Utils())->getCurrencyFormat($value, $ret_empty = false, $decimal = 2);

    }

    public static function getCurrencyPrefix()
    {
        return (new Utils())->getCurrencyPrefix();
    }

    public static function getCurrentPath()
    {
        return (new Utils())->getCurrentPath();
    }

    public static function getMonths()
    {
        return (new Utils())->getMonths();
    }

    /**
     * Busca o logo definido no cadastro da loja, ou trás o logo padrao do sistema
     */
    public static function getLogo($value = null, $filter = 'codloja', $size = 100)
    {
        $utils = new Utils();
        $imgs_logo = $utils->getIdImage(array($filter => $value));
        //dd($imgs_logo);
        if ($imgs_logo === false || is_null($value)) {
            $imgs_logo = asset('img/logo.png');
        } else {
            //$imgs_logo = get_img($imgs_logo, 100, $value);
            $imgs_logo = Helpers::getImg($imgs_logo, $size, Helpers::storeEncoded());
        }

        return $imgs_logo;

    }

    /**
     * Busca o logo definido no cadastro da loja, ou trás o logo padrao do sistema
     */
    public static function getImagemCapa($id, $filter = 'codloja', $size = 100)
    {
        $utils = new Utils();
        $img = $utils->getIdImage(array($filter => $id));

        if ($img) {
            $img = Helpers::getImg($img, $size, Helpers::storeEncoded());
        }

        return $img;

    }

    public static function jsonDecode($str_json)
    {

        return (new Utils())->jsonDecodeTools($str_json);

    }

    /**
     * Retorna o nome do sistema.
     * @return string
     */
    public static function getSystemName()
    {
        return 'Sequence Web Frameworks®';
        //return '';
    }

    /**
     * Obtém a rota nomeada
     *
     * @param  string  $route_name
     * @param  array   $array_parameters
     * @return string
     */
    public static function getRoute($route_name, $array_parameters = array(), $route_base = null)
    {
        global $app;

        if (empty($route_base)) {
            return Helpers::routeSupport($app->getContainer()->get('router')->pathFor($route_name, $array_parameters));
        } else {
            return $route_base . $app->getContainer()->get('router')->pathFor($route_name, $array_parameters);
        }
    }

    public static function routeSupport($route)
    {

        return self::getUriProtocol() . self::getHost() . $route;
        //return DIRHOME . $route;
    }

    public static function getManipuledDataFromDB($data, $option = '', $delemit = "/")
    {

        return (new Utils())->getManipuledDataFromDB($data, $option = '', $delemit = "/");
    }

    /**
     * Retorna a versão da query string
     * @return string
     */
    public static function queryStringVersion()
    {
        return '?' . QUERYSTRING_VERSION;
        //return '';
    }

    /**
     * Retorna a versão da query string
     * @return string
     */
    public static function whatsappLink($fone, $text = '')
    {
        return (new Utils())->whatsappLink($fone, $text);
    }

    public static function moneyToNumber($value)
    {
        return (new Utils())->convertNumberToDb($value);
    }

    public static function conditionalStringPart($text, $len)
    {
        return (new Utils())->getLimitedCardText($text, $len);
    }

    public static function textToArray($text = null)
    {
        return (new Utils())->textToArray($text);
    }

}
