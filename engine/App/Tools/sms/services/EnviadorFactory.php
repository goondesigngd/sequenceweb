<?php
namespace App\Tools\sms\services;

use App\Tools\sms\models\Plataforma;

final class EnviadorFactory {

    public static function create($autenticacao, $plataforma = null) {
        switch($plataforma) {
            case Plataforma::$TOTALVOICE: 
                return new EnviadorTotalVoice($autenticacao);
            default:
                return new EnviadorTotalVoice($autenticacao);
        }
    }

}