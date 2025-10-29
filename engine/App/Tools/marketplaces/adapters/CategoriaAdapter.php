<?php

namespace Marketplaces\adapters;

use Marketplaces\collections\CategoriaCollection;
use Marketplaces\interfaces\MarketplaceAdapterReceiverInterface;
use Marketplaces\interfaces\MarketplaceAdapterSendInterface;
use Marketplaces\models\Categoria;

class CategoriaAdapter implements MarketplaceAdapterReceiverInterface, MarketplaceAdapterSendInterface
{

    public function fromB2W($data)
    {
        $collection = new CategoriaCollection();
        $arr = json_decode($data);

        foreach ($arr as $item) {
            $collection->adicionar(new Categoria($item->code, $item->name));
        }

        return $collection;
    }

    public function fromMercadoLivre($data)
    {
        $collection = new CategoriaCollection();

        if (isset($data["body"]->children_categories)) {

            foreach ($data["body"]->children_categories as $children) {

                $collection->adicionar(new Categoria($children->id, $children->name, $data["body"]->id));

            }
        } else {

            foreach ($data["body"] as $item) {
                $collection->adicionar(new Categoria($item->id, $item->name));
            }
        }

        return $collection;
    }

    public function fromViaVarejo($data)
    {
        $collection = new CategoriaCollection();

        foreach ($data["categories"] as $item) {
            $collection->adicionar(new Categoria($item->id, $item->name));
        }

        return $collection;
    }

    public function toB2W($data)
    {
        $categoria = new \stdClass();
        $categoria->code = $data->codgrupo2;
        $categoria->name = $data->desc1 . " > " . $data->descricao;

        $json = new \stdClass();
        $json->category = $categoria;

        return json_encode($json);
    }

    public function toMercadoLivre($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toViaVarejo($data)
    {
        throw new Exception("Método não implementado");
    }


    public function fromMerchant($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toMerchant(array $data, $title, $link, $description)
    {
        throw new Exception("Método não implementado");
    }


    public function fromTiny($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toPromob($data)
    {
        throw new Exception("Método não implementado");
    }


}
