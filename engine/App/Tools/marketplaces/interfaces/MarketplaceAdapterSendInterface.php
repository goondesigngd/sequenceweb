<?php

namespace Marketplaces\interfaces;

interface MarketplaceAdapterSendInterface
{

    function toMercadoLivre($data);
    function toB2W($data);
    function toViaVarejo($data);
    function toMerchant(array $data, $title, $link, $description);
    function toPromob($data);

}
