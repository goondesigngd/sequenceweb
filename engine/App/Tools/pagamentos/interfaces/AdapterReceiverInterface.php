<?php

namespace Pagamentos\interfaces;

interface AdapterReceiverInterface {

    function fromParceladosUsa($data);
    function fromGlin($data);
    function fromPagarme($data);
    function fromCambioReal($data);

}
