<?php

namespace FretesApi\interfaces;

use FretesApi\models\Shipping;

interface FretesApiAdapterSendInterface
{

    function toMelhorEnvio(Shipping $data);
    function toFrenet(Shipping $data);
    function toFlixlog(Shipping $data);

}
