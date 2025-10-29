<?php

trait SignTools
{

    /**
     * Lança documento na fila de assinaturas
     */
    public function throwLine($codfile, $modulo, $codmodulo, $field)
    {

        $filesVO = new FilesVO();
        $filesVO->$field = $codmodulo;
        $filesVO->codfile = $codfile;

        $assinadordocumento = (new AssinadorDocumentos())->row("assinadordocumentos", "codfileoriginal", $codfile, false);

        if (!empty($assinadordocumento->get("id"))) {
            throw new SequenceException("Este documento já foi elegido para assinatura. remova-o no assinador para incluí-lo novamente.");
        }

        $file = (new Files())->row("files", "codfile", $filesVO->codfile);

        $assinadorDocumentosVO = new AssinadorDocumentosVO();
        $assinadorDocumentosVO->codfileoriginal = $filesVO->codfile;
        $assinadorDocumentosVO->codmodulo = $filesVO->$field;
        $assinadorDocumentosVO->modulo = $modulo;
        //$assinadorDocumentosVO->codusuario = 1;
        $assinadorDocumentosVO->descricao = $file->get("descricao") ?? $file->get("nome");

        $assinadorDocumentos = new AssinadorDocumentos();
        $assinadorDocumentos->inserirDadosAMF($assinadorDocumentosVO);

    }

}
