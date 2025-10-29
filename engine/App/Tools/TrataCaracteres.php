<?php

class TrataCaracteres
{

    public static function caracteresEspeciais($value)
    {

        return htmlentities(utf8_decode($value));

    }

    public static function caracteresEspeciaisNota($value)
    {

        return utf8_decode($value);

    }

    public static function EncodingUTF8($value)
    {

        return \ForceUTF8\Encoding::toUTF8($value);

    }

    /**
     * TODOS OS CADASTROS QUE POSSUEM CAMPOS DE DESCRI��O LIVRE PRECISA DESTE METODO PARA
     * MONITORAR OS VALORES INSERIDOS;
     * Enter description here ...
     * @param unknown_type $value
     */
    public static function caracteresParaBanco($value)
    {
        return (is_null($value) ? $value : self::EncodingUTF8(strip_tags($value)));
    }

    /**
     *  PERMITE ENTRADA DE HTML
     */
    public static function caracteresParaBancoHtml($value)
    {
        //return addslashes ( str_replace(array("'","\\"), "", $value));
        //return self::scapes($value);
        return (is_null($value) ? $value : self::EncodingUTF8($value));
    }

    public static function slashes($value)
    {
        return addslashes($value);
    }

    public static function scapes($value)
    {

        // Rodrigo 17/06/2019
        // Trim removido pois todo o espaços ao final dos textos
        // tambem faz parte do texto. o usuário pode querer que exista expaço ao término dos textos.
        // Rodrigo 02/07/2019
        // Adicionado novamente pois o flash player tras erro quando tempo muito espaço sobrando.
        $value = trim($value);

        return str_replace(array("'", "\n","\\"), array("''","\n", "\\"), $value);
    }

    public static function strip_scapes($value)
    {
        //return addslashes ( str_replace(array("'","\\"), "", $value));
        return str_replace(array("''", "\\\\"), array("'", "\\"), $value);
    }

    // OS CAMPOS INTEIROS N�O PODEM LAN�AR ZERO, POR CAUSA DAS CHAVES ESTRANGEIRAS;
    public static function controleValorZerado($value)
    {
        return $value == 0 ? 'null' : $value;
    }

    public static function trataBooleanos($value)
    {
        return $value == 'true' ? true : false;
    }

    public static function returnOnlyNumber($value)
    {

        $arr = str_split($value);
        $value = null;
        foreach ($arr as $char) {
            if (is_numeric($char)) {
                $value .= $char;
            }
        }
        return $value;
    }

}
