<?php

namespace Nfse\adapters;

class NfseService
{

    private $endpoint;

    /**
     * Codigo do município da receita federal
     * https://www.tomweb.receita.fazenda.gov.br/TomWeb/municipio/listarMunicipio.jsf
     */
    private $codmunicipio;

    /**
     * @version 1.1.0
     * Biblioteca Nfse
     */
    const VERSION = "1.1.0";

    /**
     * Configuration for CURL
     */
    public static $CURL_OPTS = array(
        CURLOPT_USERAGENT => "SEQUENCE WEB - ERP",
        //CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_RETURNTRANSFER => 1,
        CURLOPT_TIMEOUT => 60,
    );

    /**
     * Execute a GET Request
     *
     * @param string $path
     * @param array $params
     * @param boolean $assoc
     * @return mixed
     */
    public function get($path, $params = null, $assoc = false)
    {
        $exec = $this->execute($path, null, $params, $assoc);

        return $exec;
    }

    /**
     * Execute a POST Request
     *
     * @param string $body
     * @param array $params
     * @return mixed
     */
    public function post($path, $body = null, $params = array(), $content = "application/x-www-form-urlencoded")
    {
        // /$body = json_encode($body);
        $opts = array(
            CURLOPT_HTTPHEADER => array('Content-Type: ' . $content),
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
        );

        $exec = $this->execute($path, $opts, $params);

        return $exec;
    }

    /**
     * Execute a PUT Request
     *
     * @param string $path
     * @param string $body
     * @param array $params
     * @return mixed
     */
    public function put($path, $body = null, $params = array())
    {
        $body = json_encode($body);
        $opts = array(
            CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
            CURLOPT_CUSTOMREQUEST => "PUT",
            CURLOPT_POSTFIELDS => $body,
        );

        $exec = $this->execute($path, $opts, $params);

        return $exec;
    }

    /**
     * Execute a DELETE Request
     *
     * @param string $path
     * @param array $params
     * @return mixed
     */
    public function delete($path, $params)
    {
        $opts = array(
            CURLOPT_CUSTOMREQUEST => "DELETE",
        );

        $exec = $this->execute($path, $opts, $params);

        return $exec;
    }

    /**
     * Execute a OPTION Request
     *
     * @param string $path
     * @param array $params
     * @return mixed
     */
    public function options($path, $params = null)
    {
        $opts = array(
            CURLOPT_CUSTOMREQUEST => "OPTIONS",
        );

        $exec = $this->execute($path, $opts, $params);

        return $exec;
    }

    // /**
    //  * Executes a POST Request to authorize the application and take
    //  * an AccessToken.
    //  *
    //  * @param string $code
    //  * @param string $redirect_uri
    //  *
    //  */
    // public function authorize($code, $redirect_uri)
    // {

    //     if ($redirect_uri) {
    //         $this->redirect_uri = $redirect_uri;
    //     }

    //     $body = array(
    //         "grant_type" => "authorization_code",
    //         "client_id" => $this->client_id,
    //         "client_secret" => $this->client_secret,
    //         "code" => $code,
    //         "redirect_uri" => $this->redirect_uri,
    //     );

    //     $opts = array(
    //         CURLOPT_POST => true,
    //         CURLOPT_POSTFIELDS => $body,
    //     );

    //     $request = $this->execute(self::$OAUTH_URL, $opts);

    //     if ($request["httpCode"] == 200) {
    //         $this->access_token = $request["body"]->access_token;

    //         if ($request["body"]->refresh_token) {
    //             $this->refresh_token = $request["body"]->refresh_token;
    //         }

    //         return $request;

    //     } else {
    //         return $request;
    //     }
    // }

    /**
     * Execute all requests and returns the json body and headers
     *
     * @param string $path
     * @param array $opts
     * @param array $params
     * @param boolean $assoc
     * @return mixed
     */
    public function execute($path, $opts = array(), $params = array(), $assoc = false)
    {
        $uri = $this->make_path($path, $params);

        $ch = curl_init($uri);
        curl_setopt_array($ch, self::$CURL_OPTS);

        if (!empty($opts)) {
            curl_setopt_array($ch, $opts);
        }

        //if json
        //$return["body"] = json_decode(curl_exec($ch), $assoc);

        //if xml string
        $return["body"] = curl_exec($ch);
        $return["httpCode"] = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        return $return;
    }

    /**
     * Check and construct an real URL to make request
     *
     * @param string $path
     * @param array $params
     * @return string
     */
    public function make_path($path, $params = array())
    {
        if (!preg_match("/^http/", $path)) {
            if (!preg_match("/^\//", $path)) {
                $path = '/' . $path;
            }
            //  $uri = self::$API_ROOT_URL . $path;
        } else {
            $uri = $path;
        }

        if (!empty($params)) {
            $paramsJoined = array();

            foreach ($params as $param => $value) {
                $paramsJoined[] = "$param=$value";
            }
            $params = '?' . implode('&', $paramsJoined);
            $uri = $uri . $params;
        }
        //dd($uri);
        return $uri;
    }

    /**
     * Consulta noto no servidor da prefeitura
     */
    public function consultar(array $dados)
    {

    }

    /**
     * transmite nota para servidor da prefeitura
     */
    public function transmitir(array $dados)
    {

    }

    /**
     * cancela nota para servidor da prefeitura
     */

    public function cancelar(array $dados)
    {

    }

}
