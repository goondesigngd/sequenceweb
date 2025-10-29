<?php

class UtilsNfe
{

    public static $TYPE_PATH_CERT = "certs";
    public static $TYPE_PATH_NFE = "nfe";
    public static $TYPE_PATH_CTE = "cte";
    public static $TYPE_PATH_CLE = "cle";
    public static $TYPE_PATH_NFSE = "nfse";
    public static $TYPE_PATH_MDFE = "mdfe";

    public function getPaths($type, $dir_schema)
    {

        $dir = DIRFILES . $dir_schema . DIRECTORY_SEPARATOR . $type;

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return $dir;

    }

}
