<?php

require_once 'CNovaApiLojistaV2.php';

use CNovaApiLojistaV2\client\Configuration;
use CNovaApiLojistaV2\client\ApiClient;
use CNovaApiLojistaV2\LoadsApi;
use CNovaApiLojistaV2\model\Product;
use CNovaApiLojistaV2\model\ProductLoadPrices;
use CNovaApiLojistaV2\model\ProductLoadStock;
use CNovaApiLojistaV2\model\Dimensions;
use CNovaApiLojistaV2\model\ProductAttribute;
use CNovaApiLojistaV2\CategoriesApi;

Configuration::$apiKey['client_id'] = 'eT0HH1ya6I7v';
Configuration::$apiKey['access_token'] = 'TKCrTYSy7GGf';

$api_client = new ApiClient('https://sandbox.cnova.com/api/v2');
$loads_api = new LoadsApi($api_client);

try {

    $get_products_response = $loads_api->getProducts(null, null, 0, 10);
    echo "<pre>";
    print_r($get_products_response, true);

} catch (ApiException $e) {

    $errors = deserializeErrors($e->getResponseBody(), $api_client);

    if ($errors != null) {
        foreach ($errors->errors as $error) {
            echo ($error->code . ' - ' . $error->message . "\n");
        }
    } else {
        echo ($e->getMessage());
    }

}