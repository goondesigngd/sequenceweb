<?php

namespace Marketplaces\adapters;

use LukeSnowden\GoogleShoppingFeed\Containers\GoogleShopping;
use Marketplaces\interfaces\MarketplaceAdapterSendInterface;

class ProdutoAdapter implements MarketplaceAdapterSendInterface
{

    public function toB2W($data)
    {
        $images = array();
        $attributes = array();

        foreach ($data->getImagens()->getLista() as $imagem) {
            array_push($images, $imagem->getUrl());
        }

        foreach ($data->getAtributos()->getLista() as $atributo) {
            $attr = new \stdClass();
            $attr->key = $atributo->getNome();
            $attr->value = $atributo->getValor();
            array_push($attributes, $attr);
        }

        $sku = new \stdClass();
        $sku->attributeValues = $attributes;

        $produto = new \stdClass();
        $produto->sku = $data->getSku();
        $produto->name = $data->getNome();
        $produto->description = $data->getDescricao();
        $produto->status = "enabled";
        $produto->qty = $data->getEstoque();
        $produto->price = $data->getPreco();
        $produto->promotional_price = $data->getPreco();
        $produto->height = $data->getAltura();
        $produto->width = $data->getLargura();
        $produto->length = $data->getComprimento();
        $produto->ean = $data->getEan();
        $produto->brand = $data->getMarca();
        $produto->images = $images;
        $produto->specifications = $attributes;

        $json = new \stdClass();
        $json->product = $produto;

        return json_encode($json);
    }

    public function toMercadoLivre($data)
    {
        $images = array();
        $attributes = array();
        $description = array();

        if (!empty($data->getEan())) {
            $ean = new \stdClass();
            $ean->id = "EAN";
            $ean->value_name = $data->getEan();
            array_push($attributes, $ean);
        }

        if (!empty($data->getComprimento())) {
            $dimensoes = new \stdClass();
            $dimensoes->id = "DIMENSIONS";
            $dimensoes->value_name = $data->getComprimento() . "X" . $data->getLargura() . "X" . $data->getAltura();
            array_push($attributes, $dimensoes);
        }

        if (!empty($data->getMarca())) {
            $marca = new \stdClass();
            $marca->id = "BRAND";
            $marca->value_name = $data->getMarca();
            array_push($attributes, $marca);
        }

        if (!empty($data->getModelo())) {
            $modelo = new \stdClass();
            $modelo->id = "MODEL";
            $modelo->value_name = $data->getModelo();
            array_push($attributes, $modelo);
        }

        if (!empty($data->getPeso())) {
            $peso = new \stdClass();
            $peso->id = "WEIGHT";
            $peso->value_id = null;
            $peso->value_name = $data->getPeso() . " kg";
            array_push($attributes, $peso);
        }

        if (!empty($data->getMarca())) {
            $franquia = new \stdClass();
            $franquia->id = "FRANCHISE";
            $franquia->value_id = null;
            $franquia->value_name = $data->getMarca();
            array_push($attributes, $franquia);
        }

        if (!empty($data->getModelo())) {
            $personagem = new \stdClass();
            $personagem->id = "CHARACTER";
            $personagem->value_id = null;
            $personagem->value_name = $data->getModelo();
            //array_push($attributes, $personagem);
        }

        // $altura = new \stdClass();
        // $altura->id = "PACKAGE_HEIGHT";
        // $altura->value_id = null;
        // $altura->value_name = "Altura da embalagem";
        // $altura->value_type = "number_unit";
        // $altura->value_max_length = $data->getAltura();
        // array_push($attributes, $altura);

        // $largura = new \stdClass();
        // $largura->id = "PACKAGE_WIDTH";
        // $largura->value_id = null;
        // $largura->value_name = "Largura da embalagem";
        // $largura->value_type = "number_unit";
        // $largura->value_max_length = $data->getLargura();
        // array_push($attributes, $largura);

        if (!empty($data->getDescricao())) {
            $text = new \stdClass();
            $text->plain_text = $data->getDescricao();
        }

        if (!empty($data->getImagens())) {
            foreach ($data->getImagens()->getLista() as $imagem) {
                array_push($images, array("source" => $imagem->getUrl()));
            }
        }

        if (!empty($data->getAtributos())) {
            foreach ($data->getAtributos()->getLista() as $atributo) {
                $attr = new \stdClass();
                $attr->id = $atributo->getNome();
                $attr->value_name = $atributo->getValor();
                array_push($attributes, $attr);
            }
        }

        $arr = array();

        // havendo ID do anuncio
        if (empty($data->getId())) {
            $arr["currency_id"] = "BRL";
            $arr["condition"] = "new";
            $arr["listing_type_id"] = "bronze";
            $arr["description"] = $text;
        }

        if (!empty($data->getNome())) {
            $arr["title"] = $data->getNome();
        }

        if (!empty($data->getPreco())) {
            $arr["price"] = $data->getPreco();
        }

        if (!empty($data->getCategoria())) {
            $arr["category_id"] = $data->getCategoria()->getId();
        }

        if (!empty($attributes)) {
            $arr["attributes"] = $attributes;
        }

        if (!empty($data->getEstoque())) {
            $arr["available_quantity"] = $data->getEstoque();
        }

        if (!empty($data->getVideoId())) {
            $arr["video_id"] = $data->getVideoId();
        }

        if (getCounter($images) > 0) {
            $arr["pictures"] = $images;
        }

        return $arr;
    }

    public function toViaVarejo($data)
    {
        $images = array();
        $attributes = array();

        foreach ($data->getImagens()->getLista() as $imagem) {
            array_push($images, $imagem->getUrl());
        }

        foreach ($data->getAtributos()->getLista() as $atributo) {
            $attr = new \CNovaApiLojistaV2\model\ProductAttribute();
            $attr->name = $atributo->getNome();
            $attr->value = $atributo->getValor();
            array_push($attributes, $attr);
        }

        $preco = new \CNovaApiLojistaV2\model\ProductLoadPrices();
        $preco->default = floatval($data->getPreco());
        $preco->offer = floatval($data->getPreco());

        $estoque = new \CNovaApiLojistaV2\model\ProductLoadStock();
        $estoque->quantity = intval($data->getEstoque());
        $estoque->cross_docking_time = 0;

        $dimensoes = new \CNovaApiLojistaV2\model\Dimensions();
        $dimensoes->height = floatval($data->getAltura());
        $dimensoes->width = floatval($data->getLargura());
        $dimensoes->length = floatval($data->getComprimento());
        $dimensoes->weight = 10;

        $produto = new \CNovaApiLojistaV2\model\Product();
        $produto->sku_id = 'CEL_LGG4';
        $produto->sku_seller_id = 'CEL_LGG4';
        $produto->product_seller_id = 'CEL';
        $produto->title = $data->getNome();
        $produto->description = $data->getDescricao();
        $produto->brand = $data->getMarca();

        if (!is_null($data->getEan())) {
            $produto->gtin = array($data->getEan());
        }

        $produto->categories = array($data->getCategoria()->getNome());
        $produto->images = $images;
        $produto->price = $preco;
        $produto->stock = $estoque;
        $produto->dimensions = $dimensoes;
        $produto->attributes = $attributes;

        return array($produto);
    }

    public function toMerchant(array $products, $title, $link, $description)
    {
        /**
         * Examples
         * https://support.google.com/merchants/answer/160567?hl=pt-BR&ref_topic=3163841
         */
        GoogleShopping::title($title);
        GoogleShopping::link($link);
        GoogleShopping::description($description);
        GoogleShopping::setIso4217CountryCode('BRL');

        foreach ($products as $product) {

            $item = GoogleShopping::createItem();
            $item->id($product->getId());
            $item->title($product->getNome());
            $item->description($product->getDescricao());
            $item->price($product->getPreco());
            $item->mpn($product->getCodFabricante());
            $item->sale_price($product->getPreco());
            $item->link($product->getUrl());
            $item->brand($product->getMarca());
            $item->product_type($product->getCategoria()->getNome());
            $item->gtin($product->getEan());
            $item->availability(($product->getEstoque() > 0 || $product->getStatus() == 1) ? "in_stock" : "out_of_stock");
            $item->condition("new");

            foreach ($product->getImagens()->getLista() as $key => $imagem) {
                if ($key == 0) {
                    $item->image_link($imagem->getUrl());
                } else {
                    $item->additional_image_link($imagem->getUrl());
                }
            }

            /** create a variant */
            //$variant = $item->variant();
            //$variant->size($variant::LARGE);
            //$variant->color('Red');

            /**
             * One thing to note, if creating variants, delete the initial object after you've done,
             * Google no longer needs it!
             *
             * $item->delete();
             *
             */

        }

        // boolean value indicates output to browser
        return GoogleShopping::asRss(false);

    }

    private function validateProduct($data)
    {
        if (empty($data->getId())) {
            throw new Exception("O campo ID é obrigatório");
        }

        if (empty($data->getNome())) {
            throw new Exception("O campo Nome é obrigatório");
        }

        if (empty($data->getDescricao())) {
            throw new Exception("O campo Descrição é obrigatório");
        }

        if (empty($data->getCategoria()->getNome())) {
            throw new Exception("O campo Categoria é obrigatório");
        }

        if (empty($data->getPreco())) {
            throw new Exception("O campo Preço é obrigatório");
        }

    }

    public function toPromob($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toTiny($data)
    {
        return [
            "idProduto" => $data->getId(),
            "quantidade" => $data->getEstoque(),
            "observacoes" => $data->getInformacao(),
        ];
    }

    public function toBling($data)
    {
        return "<produto><estoque>" . $data->getEstoque() . "</estoque></produto>";

        //<observacao>Teste Sequence Web</observacao>
    }

    public function toBlingV3(\Marketplaces\models\Produto $data)
    {

        $prod = [
            "id" => $data->getId(),
            "nome" => $data->getNome(),
            "codigo" => $data->getSku(),
            "preco" => $data->getPreco(),
            "descricaoCurta" => $data->getDescricao(),
            "tipo" => "P",
            "formato" => "S",
        ];

        //dd($prod);

        return json_encode($prod);

    }

    public function toSequenceApi($data, $codloja)
    {
        return [
            "codloja" => $codloja,
            "descricao" => $data->getNome(),
            "referencia" => $data->getId(),
            "custo" => $data->getPreco(),
            "venda" => $data->getPreco(),
            "un" => 1,
            "tipo" => 1,
            "observacao" => $data->getDescricao(),
            "ean" => $data->getEan(),
            "sku" => $data->getSku(),
            "controlaestq" => true,
            "saldoestoque" => $data->getEstoque(),
            "saldoestoquevirtual" => $data->getEstoque(),
            "grupos" => $data->getGrupos(),
            "categoriaproduto" => $data->getCategoriaProduto(),
            "marca" => $data->getMarca(),
            "inativar" => $data->getStatus(),
        ];
    }

}
