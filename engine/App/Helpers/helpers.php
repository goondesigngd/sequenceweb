<?php
/**
 * GOON DESIGN E TECNOLOGIA LTDA
 * Funcoes de Helpers
 */

if (!function_exists('asset')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function asset($dir = "", $secundary = null)
    {
        return Helpers::asset($dir, $secundary);
    }

}

if (!function_exists('json_decode')) {

    function json_decode($str_json)
    {
        return Helpers::jsonDecode($str_json);
    }

}

if (!function_exists('view')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function view($view, array $params = [], $local = null)
    {

        if (is_null($local)) {
            $local = DIRRESOURCES . "views";
        }

        $blade = new \duncan3dc\Laravel\BladeInstance($local, CACHE_FOLDER . "views");
        return $blade->render($view, $params);
    }

}

if (!function_exists('url')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function url($dir = "")
    {
        return Helpers::url($dir);
    }

}

if (!function_exists('build_url')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function build_url($input = "")
    {
        return Helpers::buildUrl($input);
    }

}

if (!function_exists('current_url')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function current_url()
    {
        return Helpers::currentUrl();
    }

}

if (!function_exists('checkbox')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function checkbox($value = "")
    {
        return (($value == "t" || $value == "true" || $value == "1") ? "checked" : "");
    }

}

if (!function_exists('selected')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function selected($value1, $value2)
    {
        return (($value1 == $value2) ? "selected" : "");
    }

}

if (!function_exists('encoder')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function encoder($value)
    {
        return Helpers::encoder($value);
    }

}

if (!function_exists('encrypt')) {
    /**
     * Generate a encrypt funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function encrypt($value)
    {
        return Helpers::encrypt($value);
    }

}

if (!function_exists('get_from_array')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_from_array($array, $prop_name, $index = 0)
    {
        return Helpers::getFromArray($array, $prop_name, $index);
    }

}

if (!function_exists('store_encoded')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function store_encoded()
    {
        return Helpers::storeEncoded();
    }

}

if (!function_exists('url_redirect')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function url_redirect($value = "")
    {
        return Helpers::url_redirect($value);
    }

}

if (!function_exists('query_string_version')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function query_string_version()
    {
        return Helpers::queryStringVersion();
    }

}

if (!function_exists('csrf_field')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function csrf_field()
    {
        $slimGuard = new \Slim\Csrf\Guard;
        $slimGuard->validateStorage();

        // Generate new tokens
        $csrfNameKey = $slimGuard->getTokenNameKey();
        $csrfValueKey = $slimGuard->getTokenValueKey();

        $keyPair = $slimGuard->generateToken();
        //print_r($keyPair = $slimGuard -> generateToken());

        $field = "<input type=\"hidden\" name=\"{$csrfNameKey}\" value=\"{$keyPair[$csrfNameKey]}\" />";
        $field .= "<input type=\"hidden\" name=\"{$csrfValueKey}\" value=\"{$keyPair[$csrfValueKey]}\" />";
        return $field;
    }

}

if (!function_exists('get_session_login')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_session_login($value = "")
    {
        return Helpers::getSessionLogin($value);
    }

}

if (!function_exists('get_data_format')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_data_format($value = "")
    {
        return Helpers::getDataFormat($value);
    }
}

if (!function_exists('get_current_time')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_current_time()
    {
        return Helpers::getCurrentTime();
    }
}

if (!function_exists('get_current_date')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_current_date($day = 0)
    {
        return Helpers::getCurrentDate($day);
    }
}

if (!function_exists('get_formated_from_american_data')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_formated_from_american_data($data, $format = null)
    {
        return Helpers::getFormatedFromAmericandDate($data, $format);
    }

}

if (!function_exists('get_current_pt_date_in_full')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_current_pt_date_in_full($day = 0)
    {
        return Helpers::getCurrentPtDateInFull($day);
    }

}

if (!function_exists('get_logo')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_logo($value, $filter = 'codloja', $size = 100)
    {

        return Helpers::getLogo($value, $filter, $size);

    }

}

if (!function_exists('get_img')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_img($value = "", $dm = null, $auth = null)
    {
        return Helpers::getImg($value, $dm, $auth);
    }

}

/**
 * Busca IMG diretamente no disco
 */
if (!function_exists('get_img_full')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_img_full($name, $dm = null, $auth = null)
    {
        return Helpers::getImgFull($name, $dm, $auth);
    }

}

if (!function_exists('inative_row')) {
    /**
     * Verifica se o registro esta inativo
     *
     * @param  string  $dir
     * @return string class css to tachad text
     */

    function inative_row($array, $index = 0, $css_class = "inative_row", $prop_name = "inativar")
    {

        if (get_boolean(Helpers::getFromArray($array, $prop_name, $index))) {

            return $css_class;
        }
        return "";

    }

}

if (!function_exists('get_boolean')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_boolean($value = "")
    {
        return ($value === "t");
    }

}

if (!function_exists('explode_to_select')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function explode_to_select($string, $delimiter = ",")
    {

        return Helpers::explodeToSelect($string, $delimiter = ",");
    }

}

if (!function_exists('get_message_slim')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_message_slim(array $array, $prop)
    {
        // /dd($array);
        return Helpers::getMessageSlim($array, $prop);
    }

}

if (!function_exists('get_mandatory')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_mandatory($value)
    {

        return get_boolean($value) ? "required" : "";
    }

}

if (!function_exists('get_throw_tr')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_throw_tr(array $arrSeek, stdClass $arrData)
    {

        $str = "";

        for ($i = 0; $i < getCounter($arrSeek); $i++) {

            //$str .= "throwFromModalList('{$arrSeek[$i]['fieldto']}', '{$arrData->$arrSeek[$i]['field']}');";

        }

        return $str;

    }

}

if (!function_exists('get_currency_format')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_currency_format($value, $ret_empty = false, $decimal = 2)
    {

        return Helpers::getCurrencyFormat($value, $ret_empty, $decimal);
    }

}

if (!function_exists('get_currency_prefix')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_currency_prefix()
    {

        return Helpers::getCurrencyPrefix();
    }

}
// retorna o nome do campo index das tabelas genericas
if (!function_exists('get_tbg_index_name')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_tbg_index_name()
    {

        return COMP_TAB_GEN . ID_NAME_TAB_GEN;
    }

}

if (!function_exists('get_formated_value_generic_fields')) {

    /**
     * Funcao que formata os campos genericos
     * da tabela generica para exibicao.
     *
     * @param  string  $value =  string
     * @param  string  $formatacao = int
     * @param  string  $tipo = int
     * @return string  string fromatada
     *
     * tenho que terminar
     */

    function get_formated_value_generic_fields($object, $field, $formatacao, $tipo)
    {

        /**
         * 1=texto default
         * 2=CPF
         * 3=CNPJ
         * 4=Email
         * 5=Data
         * 6=Estados brasileiros
         * 7=Arquivos (UPLOAD)
         * 8=Telefone
         * 9=Valor (Real)
         * 10=Valor (Dollar)
         * 11=Hora (99:99:99)
         */
        switch ($formatacao) {
            case 5:
                break;

            case 1:
                break;

            case 1:
                break;

            case 1:
                break;

            case 1:
                break;
        }

    }

}

if (!function_exists('hint_control_fields')) {
    /**
     * Controle de hints para formuláarios de inscricoes
     *
     * @param  string  $text
     * @param  string  $type
     * @param  string  $length
     * @return string or ""
     */

    function hint_control_fields($text, $type = 'short', $length = 100)
    {
        // /dd($array);
        if ($type == 'short') {
            if (strlen($text) <= $length) {
                return $text;
            }
        }

        if ($type == 'long') {
            if (strlen($text) > $length) {
                return $text;
            }
        }

        return "";
    }

}

if (!function_exists('info_sytem')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function info_sytem()
    {

        return Helpers::getSystemName();
    }

}

if (!function_exists('modalidade_configuracao')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function modalidade_configuracao()
    {

        return array(
            ConexaoFoca::MOD_CONFIG_WEBSITE => 'Web Site',
            ConexaoFoca::MOD_CONFIG_ECOMMERCE => 'E-commerce',
            ConexaoFoca::MOD_CONFIG_GERAL => 'Geral',
            ConexaoFoca::MOD_CONFIG_DROPSHIPPING => 'Dropshipping',
            ConexaoFoca::MOD_CONFIG_ATLETAS => 'Gestao de Atletas',
            ConexaoFoca::MOD_CONFIG_ENCOMENDAS => 'Gestão de Encomendas',
        );
    }
}

if (!function_exists('estados_brasileiros')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function estados_brasileiros()
    {

        return array(
            'AC' => 'Acre',
            'AL' => 'Alagoas',
            'AP' => 'Amapá',
            'AM' => 'Amazonas',
            'BA' => 'Bahia',
            'CE' => 'Ceará',
            'DF' => 'Distrito Federal',
            'ES' => 'Espírito Santo',
            'GO' => 'Goiás',
            'MA' => 'Maranhão',
            'MT' => 'Mato Grosso',
            'MS' => 'Mato Grosso do Sul',
            'MG' => 'Minas Gerais',
            'PA' => 'Pará',
            'PB' => 'Paraíba',
            'PR' => 'Paraná',
            'PE' => 'Pernambuco',
            'PI' => 'Piauí',
            'RJ' => 'Rio de Janeiro',
            'RN' => 'Rio Grande do Norte',
            'RS' => 'Rio Grande do Sul',
            'RO' => 'Rondônia',
            'RR' => 'Roraima',
            'SC' => 'Santa Catarina',
            'SP' => 'São Paulo',
            'SE' => 'Sergipe',
            'TO' => 'Tocantins');

    }

}

if (!function_exists('get_route')) {
    /**
     * Obtém a rota nomeada
     *
     * @param  string  $route_name
     * @param  array   $array_parameters
     * @return string
     */

    function get_route($route_name, $array_parameters = array())
    {
        return Helpers::getRoute($route_name, $array_parameters);
    }

}

if (!function_exists('get_month')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_months()
    {

        return Helpers::getMonths();
    }

}

if (!function_exists('get_origem_pedido_vendas')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_origem_pedido_vendas($id)
    {

        return (new PedidoVendas())->origens[$id];

    }

}

if (!function_exists('get_whatsapp_link')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function get_whatsapp_link($phone, $text = '')
    {

        return Helpers::whatsappLink($phone, $text);

    }

}

if (!function_exists('money_to_number')) {

    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function money_to_number($value)
    {
        return Helpers::moneyToNumber($value);

    }

}

if (!function_exists('go_to')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function go_to($url)
    {
        return header('Location:' . $url);
    }

}

if (!function_exists('conditional_string_part')) {

    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function conditional_string_part($text, $len)
    {
        return Helpers::conditionalStringPart($text, $len);
    }

}

if (!function_exists('getVal')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function getVal($arr_dt, $prop, $mandatory = false)
    {
        return Helpers::getVal($arr_dt, $prop, $mandatory);
    }

}

if (!function_exists('getCounter')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function getCounter($value)
    {
        if (is_array($value)) {
            return count($value);
        }

        return 0;
    }

}

if (!function_exists('textToArray')) {
    /**
     * Generate a assets funcions.
     *
     * @param  string  $dir
     * @return string
     */

    function textToArray($text = null)
    {
        return Helpers::textToArray($text);
    }

}
