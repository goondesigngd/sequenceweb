<?php

namespace Marketplaces\interfaces;

interface MarketplaceAdapterReceiverInterface
{

    function fromMercadoLivre($data);
    function fromB2W($data);
    function fromViaVarejo($data);
    function fromMerchant($data);
    function fromTiny($data);

}
