<?php

namespace Nfse\adapters;

class NfseServiceIpm extends NfseService
{

    // protected static $ROOT_URL = "http://demonstracao.nfs-e.net/datacenter/include/nfw/importa_nfw/nfw_import_upload.php?eletron=1";
    // protected static $ROOT_URL = "http://demonstracao.nfs-e.net/datacenter/include/nfw/importa_nfw/nfw_import_upload.php";

    protected static $ROOT_URL = "http://sync.nfs-e.net/datacenter/include/nfw/importa_nfw/nfw_import_upload.php?eletron=1";

    public function __construct()
    {

    }

    /**
     * Consulta noto no servidor da prefeitura
     */
    public function consultar(array $dados)
    {

        /**
         * Cria nome temporário para o arquivo.
         */
        $name = sha1(time() * mt_rand(0, 500)) . "-nfse.xml";

        file_put_contents($name, $dados['xml']);
        $str_xml = $this->makeCurlFile($name);

        $return = $this->post(self::$ROOT_URL, array("login" => $dados['login'], "senha" => $dados['senha'], "cidade" => $dados['cidade'], "f1" => $str_xml), null, "multipart/form-data");

        unlink($name);

        return $return;

    }

    private function makeCurlFile($file)
    {
        $mime = mime_content_type($file);
        $info = pathinfo($file);
        $name = $info['basename'];
        $output = new \CURLFile($file, $mime, $name);
        return $output;
    }

    /**
     * transmite xml para servidor da prefeitura
     */
    public function transmitir(array $dados)
    {

        /**
         * Cria nome temporário para o arquivo.
         */
        $name = sha1(time() * mt_rand(0, 500)) . "-nfse.xml";

        file_put_contents($name, $dados['xml']);
        $str_xml = $this->makeCurlFile($name);

        //throw new \Exception(self::$ROOT_URL);

        $return = $this->post(self::$ROOT_URL, array("login" => $dados['login'], "senha" => $dados['senha'], "cidade" => $dados['cidade'], "f1" => $str_xml), null, "multipart/form-data");

        unlink($name);

        return $return;
    }

    /**
     * cancela nota para servidor da prefeitura
     */

    public function cancelar(array $dados)
    {

        /**
         * Cria nome temporário para o arquivo.
         */
        $name = sha1(time() * mt_rand(0, 500)) . "-nfse.xml";

        file_put_contents($name, $dados['xml']);
        $str_xml = $this->makeCurlFile($name);

        //throw new \Exception(self::$ROOT_URL);

        $return = $this->post(self::$ROOT_URL, array("login" => $dados['login'], "senha" => $dados['senha'], "cidade" => $dados['cidade'], "f1" => $str_xml), null, "multipart/form-data");

        unlink($name);

        return $return;

    }

}
