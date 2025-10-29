<?php

/**
 * List icons from respository sequenceweb
 * backend to show on FRONT-AND
 */
class Icones extends ADAO
{

    public function getDir()
    {
        return DIRFILES . "icons" . DIRECTORY_SEPARATOR;
    }

    public function listarDadosAMF(IconesVO $dados = null)
    {
        $this->setResult($this->getIcons($dados));
        return $this->result;
    }

    public function getIcons(IconesVO $dados = null)
    {

        $arr_files = array();
        if ($handle = opendir($this->getDir())) {

            while (false !== ($entry = readdir($handle))) {

                if ($entry != "." && $entry != "..") {

                    // use filter
                    if (!empty($dados->name)) {

                        // se não houver algum conteúdo relevante, salte para
                        // o proximo laço sem continuar
                        if (strpos($entry, $dados->name) === false) {
                            continue;
                        }

                    }

                    $arr_file = explode(".", $entry);

                    if (isset($arr_file[0])) {

                        //$extenssion = $arr_file[getCounter($arr_file) - 1];

                        $arr_files[] = (object) array("name" => "icon-" . $arr_file[0], "file" => $entry);

                    }

                }
            }

            closedir($handle);

        }

        function compareByName($a, $b)
        {
            return strcmp($a->name, $b->name);
        }

        usort($arr_files, "compareByName");

        return $arr_files;

    }

}
