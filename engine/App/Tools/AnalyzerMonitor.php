<?php

/**
 * Analizar de acessos da API
 */

trait AnalyzerMonitor
{

    /**
     * tratamento de informaçoes para analize de acessos
     * todas as requisiçoes precisar enviar o parametro analizer;
     */
    public function defaultAnalizerSeek($source, $row_result)
    {

        /* coleta dados de seek, busca por palavras chave*/
        $analizerSeeksVO = new AnalizerSeeksVO();
        $analizerSeeksVO->seek = $this->getObjectElementByProperty($this->json_parsed->filter_params, "seek");

        if (!empty($analizerSeeksVO->seek)) {

            $analizerSeeksVO->ip = $this->getObjectElementByProperty($this->json_parsed->analizer, "ip");
            $analizerSeeksVO->rowresult = $row_result;
            $analizerSeeksVO->source = $source;

            $analizerSeeks = new AnalizerSeeks();
            $analizerSeeks->insertNewAnalizer($analizerSeeksVO);

        }

    }

    /**
     * tratamento de informaçoes para analize de acessos
     * todas as requisiçoes precisar enviar o parametro analizer;
     */
    public function defaultAnalizer()
    {

        //***** ANALIZER ACCESS
        if (!isset($this->json_parsed->analizer)) {
            throw new SequenceException("sorry, but analizer has been sent empty");
        }

        /**********************
         *  RESGATA PARAMETROS MONITORAMENTO DE ACESSOS
         *********************/
        $mon = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->analizer, "monitored"), true, false);

        if ($mon) {

            /**********************
             *  INICIA MONITORAMENTO DE LINKS
             *********************/

            $analizerLinksVO = new AnalizerLinksVO();
            $analizerLinksVO->ip = $this->getObjectElementByProperty($this->json_parsed->analizer, "ip");
            $analizerLinksVO->linkfrom = $this->getObjectElementByProperty($this->json_parsed->analizer, "linkfrom");
            $analizerLinksVO->linkto = $this->getObjectElementByProperty($this->json_parsed->analizer, "linkto");
            $analizerLinksVO->source = $this->getObjectElementByProperty($this->json_parsed->analizer, "source");

            // set id of publishies and products
            $analizerLinksVO->codpublicacao = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpublicacao");

            $analizerLinksVO->codproduto = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");

            $analizerLinks = new AnalizerLinks();
            $analizerLinks->insertNewAnalizer($analizerLinksVO);

            /**********************
             *  INICIA MONITORAMENTO DE IMAGENS E FILES
             *********************/
            $analizerFilesVO = new AnalizerFilesVO();
            $analizerFilesVO->codfotocadastro = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfotocadastro");

            if ($analizerFilesVO->codfotocadastro > 0) {
                $analizerFilesVO->ip = $analizerLinksVO->ip;
                //$analizerFilesVO -> codfotocadastro = $analizerFilesVO -> codfotocadastro;

                $analizerFiles = new AnalizerFiles();
                $analizerFiles->insertNewAnalizer($analizerFilesVO);
            }

        }

    }

}
