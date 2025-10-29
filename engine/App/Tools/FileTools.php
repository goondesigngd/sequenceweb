<?php

/**
 * Trait que disponibilza todas as funções necessárias para classes modais
 *
 */

//namespace App\ModalTools;

trait FileTools
{

    public function newFileToModule(string $path, string $id_name, string $id_value, string $file_name)
    {

        $obImag = new Imagens("", $path);
        $obImag->justCopyFiles('_fl_' . $id_value, DIRFILES, ConexaoPadrao::getSchema());

        $filesVO = new FilesVO();
        $filesVO->$id_name = $id_value;
        $filesVO->nome = $file_name;
        $filesVO->link = $obImag->getNovoNome();
        $filesVO->tamanho = $obImag->getTamanho();
        $filesVO->tipo = $obImag->getMime();

        (new Files())->inserirDadosAMF($filesVO);

    }

    public function imgToFile($path)
    {
        $path_from = DIRFOTOS . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $path;

        $arrPath = explode(".", $path);
        $extension = $arrPath[1];

        $new_name = (uniqid() . "." . $extension);
        $path_to = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $new_name;

        if (!copy($path_from, $path_to)) {
            throw new SequenceException("Falha ao copiar arquivo {$path_from}. ");
        }

        return $new_name;
    }

}
