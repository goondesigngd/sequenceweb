<?php

namespace FretesApi\interfaces;

interface FretesApiAdapterReceiverInterface
{

    function fromMelhorEnvio($data);
    function fromFrenet($data);

}
