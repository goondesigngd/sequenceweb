<?php

namespace FretesApi\adapters;

use FretesApi\interfaces\FretesApiAdapterSendInterface;
use FretesApi\models\Shipping;

class ShippingAdapter implements FretesApiAdapterSendInterface
{

    public function toFrenet(Shipping $data)
    {

        $arr_data = array();
        $arr_data['SellerCEP'] = $data->getCeporigem();
        $arr_data['RecipientCEP'] = $data->getCepdestino();
        $arr_data['ShipmentInvoiceValue'] = $data->getValortotalpedido();
        $arr_data['RecipientCountry'] = $data->getPaisdestino();
        $arr_data['ShippingServiceCode'] = $data->getCodigoservico();
        $arr_data['Coupom'] = $data->getCupom();
        $arr_data['ShippingItemArray'] = array();

        $arr_itens = $data->getItens()->getLista();

        foreach ($arr_itens as $item) {

            $arr_item = array();

            $arr_item['Weight'] = $item->getPeso();
            $arr_item['Length'] = $item->getComprimento();
            $arr_item['Height'] = $item->getAltura();
            $arr_item['Width'] = $item->getLargura();
            $arr_item['Diameter'] = $item->getDiametro();
            $arr_item['SKU'] = $item->getSKU();
            $arr_item['Category'] = $item->getCategoria();
            $arr_item['Quantity'] = $item->getQuantidade();
            $arr_item['Fragil'] = $item->getFragil();

            array_push($arr_data['ShippingItemArray'], $arr_item);
        }

        return json_encode($arr_data);

    }


    public function toFlixlog(Shipping $data)
    {

        $arr_data = array();
        $arr_data['from'] = $data->getCeporigem();
        $arr_data['to'] = $data->getCepdestino();
        $arr_data['show_all'] = true;
        $arr_data['parcels'] = array();

        $arr_itens = $data->getItens()->getLista();

        foreach ($arr_itens as $item) {

            $arr_item = array();
            $arr_item['width'] = $item->getLargura();
            $arr_item['length'] = $item->getComprimento();
            $arr_item['height'] = $item->getAltura();
            $arr_item['weight'] = $item->getPeso();
            $arr_item['cargo_value'] = $item->getPreco();
            $arr_item['quantity'] = $item->getQuantidade();
            $arr_item['reference'] = $item->getSKU();

            array_push($arr_data['parcels'], $arr_item);
        }

        return json_encode($arr_data);

    }


    public function toMelhorEnvio(Shipping $data)
    {

    }

}
