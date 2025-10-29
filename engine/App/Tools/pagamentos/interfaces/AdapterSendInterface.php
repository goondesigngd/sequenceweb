<?php

namespace Pagamentos\interfaces;

interface AdapterSendInterface {

    function toParceladosUsa($data);
    function toGlin($data);
    function toPagarme($data);
    function toCambioReal($data);

}
