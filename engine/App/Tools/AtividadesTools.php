<?php

trait AtividadesTools
{

    /**
     * Criar notificação somente para Web Push Notification
     */
    public function dropFormActivities(string $modulo, int $codmodulo)
    {

        $atividadesVO = new AtividadesVO();
        $atividadesVO->modulo = $modulo;
        $atividadesVO->codmodulo = $codmodulo;

        $atividades = new Atividades();
        $atividades->drop($atividadesVO);

    }

}
