<?php

namespace Marketplaces\adapters;

use Marketplaces\collections\PedidoCollection;
use Marketplaces\collections\PedidoItemCollection;
use Marketplaces\interfaces\MarketplaceAdapterReceiverInterface;
use Marketplaces\models\Cliente;
use Marketplaces\models\Endereco;
use Marketplaces\models\Pedido;
use Marketplaces\models\PedidoItem;

class PedidoAdapter implements MarketplaceAdapterReceiverInterface
{

    public function fromB2W($data)
    {
        //Desconto
        $collection = new PedidoCollection();
        $arr = json_decode($data);

        foreach ($arr->orders as $order) {
            $itens = new PedidoItemCollection();
            $entrega = new Endereco($order->shipping_address->street, $order->shipping_address->number, $order->shipping_address->complement, $order->shipping_address->neighborhood, $order->shipping_address->city, $order->shipping_address->region, $order->shipping_address->country, $order->shipping_address->postcode, $order->shipping_address->reference);
            $cobranca = new Endereco($order->billing_address->street, $order->billing_address->number, $order->billing_address->complement, $order->billing_address->neighborhood, $order->billing_address->city, $order->billing_address->region, $order->billing_address->country, $order->billing_address->postcode, $order->billing_address->reference);

            $cliente = new Cliente(null, $order->customer->name, "CPF", $order->customer->vat_number, $order->customer->phones[0], $order->customer->email);

            foreach ($order->items as $item) {
                $itens->adicionar(new PedidoItem($item->product_id, $item->name, $item->qty, $item->special_price));
            }

            $collection->adicionar(new Pedido($order->id ?? null, $order->status->code, $order->placed_at, $itens, $order->total_ordered, $cliente, $entrega, $cobranca, $order->shipping_cost, 0));
        }

        return $collection;
    }

    public function fromMercadoLivre($data)
    {
        $collection = new PedidoCollection();

        foreach ($data["body"]->results as $order) {
            $collection->adicionar($this->adaptMercadoLivreOrder($order));
        }

        return $collection;
    }

    public function fromMercadoLivreSingleOrder($data)
    {
        $collection = new PedidoCollection();
        $collection->adicionar($this->adaptMercadoLivreOrder($data["body"]));

        return $collection;
    }

    private function adaptMercadoLivreOrder($order)
    {
        $itens = new PedidoItemCollection();

        if (isset($order->buyer->first_name)) {
            $cliente = new Cliente($order->buyer->id, $order->buyer->first_name . " " . $order->buyer->last_name, $order->buyer->billing_info->doc_type, $order->buyer->billing_info->doc_number, $order->buyer->phone->area_code . $order->buyer->phone->number, $order->buyer->email);
        } else {
            $cliente = new Cliente($order->buyer->id, $order->buyer->nickname, "CPF", "", "", "");
        }
        $endereco = new Endereco($order->shipping->receiver_address->address_line, null, null, null, $order->shipping->receiver_address->city->name, $order->shipping->receiver_address->state->name, $order->shipping->receiver_address->country->name, $order->shipping->receiver_address->zip_code, null);

        foreach ($order->order_items as $item) {
            $itens->adicionar(new PedidoItem($item->item->id, $item->item->title, $item->quantity, $item->unit_price));
        }

        return new Pedido($order->id, $order->status, $order->date_created, $itens, $order->total_amount, $cliente, $endereco, $endereco, $order->shipping->cost, 0);
    }

    public function fromViaVarejo($data)
    {
        //Quantidade do Item
        $itens = new PedidoItemCollection();
        $entrega = new Endereco($data->shipping->address, $data->shipping->number, $data->shipping->complement, $data->shipping->quarter, $data->shipping->city, $data->shipping->state, $data->shipping->countryId, $data->shipping->zipCode, $data->shipping->reference);
        $cobranca = new Endereco($data->billing->address, $data->billing->number, $data->billing->complement, $data->billing->quarter, $data->billing->city, $data->billing->state, $data->billing->countryId, $data->billing->zipcode, $data->billing->reference);

        switch ($data->customer->type) {
            case "PF":
                $tipoDoc = "CPF";
                break;
            case "PJ":
                $tipoDoc = "CNPJ";
                break;
            default:
                $tipoDoc = "";
                break;
        }

        $cliente = new Cliente(null, $data->customer->name, $tipoDoc, $data->customer->documentNumber, $data->customer->phones[0]->number, $data->customer->email);

        foreach ($data->items as $item) {
            $itens->adicionar(new PedidoItem($item->id, $item->name, 1, $item->salePrice));
        }

        return new Pedido($data->id, $data->status, $data->purchasedAt, $itens, $data->totalAmount, $cliente, $entrega, $cobranca, $data->freight->actualAmount, $data->totalDiscountAmount);
    }

    public function fromMerchant($order)
    {
        throw new Exception("Método não implementado");
    }

    public function fromTiny($order)
    {
        $cliente = new Cliente($order->retorno->pedido->cliente->codigo, $order->retorno->pedido->cliente->nome, ($order->retorno->pedido->cliente->tipo_pessoa == "F" ? "CPF" : "CNPJ"), $order->retorno->pedido->cliente->cpf_cnpj, $order->retorno->pedido->cliente->fone, $order->retorno->pedido->cliente->email);
        $endereco = new Endereco($order->retorno->pedido->cliente->endereco, $order->retorno->pedido->cliente->numero, $order->retorno->pedido->cliente->complemento, $order->retorno->pedido->cliente->bairro, $order->retorno->pedido->cliente->cidade, $order->retorno->pedido->cliente->uf, "Brasil", $order->retorno->pedido->cliente->cep, null);

        $itens = new PedidoItemCollection();

        foreach ($order->retorno->pedido->itens as $item) {
            $pedidoItem = new PedidoItem($item->item->id_produto, $item->item->descricao, $item->item->quantidade, $item->item->valor_unitario);
            $pedidoItem->sku = $item->item->codigo;
            $itens->adicionar($pedidoItem);
        }

        $pedido = new Pedido($order->retorno->pedido->id, $order->retorno->pedido->situacao, $order->retorno->pedido->data_pedido, $itens, $order->retorno->pedido->total_pedido, $cliente, $endereco, $endereco, $order->retorno->pedido->valor_frete, $order->retorno->pedido->valor_desconto);
        $pedido->numero = $order->retorno->pedido->numero;
        return $pedido;
    }

    public function toSequenceApi($data, $codloja)
    {
        $itens = [];

        foreach ($data->getItens()->getlista() as $i => $prod) {
            array_push($itens, [
                "sku" => $prod->getSku(),
                "quantidade" => $prod->getQuantidade(),
                "valorunitario" => $prod->getPreco(),
                "valortotal" => $prod->getQuantidade() * $prod->getPreco(),
                "valortotalcomdesconto" => $prod->getQuantidade() * $prod->getPreco(),
                "descricaoauxiliar" => $prod->getNome(),
                "descricaocomplementar" => $prod->getNome(),
                "item" => ($i + 1),
            ]);
        }

        return [
            "cadastro" => [
                "codloja" => $codloja,
                "tipopessoa" => $data->getCliente()->getTipoDocumento(),
                "tipocadastro" => 3,
                "nome" => $data->getCliente()->getNome(),
                "fantasia" => $data->getCliente()->getNome(),
                "cpfcnpj" => $data->getCliente()->getNumeroDocumento(),
                "rgie" => $data->getCliente()->getIe(),
                "telefone" => $data->getCliente()->getTelefone(),
                "email" => $data->getCliente()->getEmail(),
                "endereco" => [
                    "pais" => "Brasil",
                    "tipoendereco" => 1,
                    "cep" => $data->getEnderecoEntrega()->getCep(),
                    "endereco" => $data->getEnderecoEntrega()->getEndereco(),
                    "numero" => $data->getEnderecoEntrega()->getNumero(),
                    "complemento" => $data->getEnderecoEntrega()->getComplemento(),
                    "bairro" => $data->getEnderecoEntrega()->getBairro(),
                    "uf" => $data->getEnderecoEntrega()->getEstado(),
                    "cidade" => $data->getEnderecoEntrega()->getCidade(),
                ],
            ],
            "codloja" => $codloja,
            "emissao" => $data->getDataCriacao(),
            "valortotal" => $data->getTotal(),
            "valorfinal" => $data->getTotal(),
            "referencia" => $data->getId(),
            //"idexterno" => $data->getId(),
            "observacoes" => $data->getObservacao(),
            "itens" => $itens,
        ];
    }
    //
    // TINY - Api integration
    //
    public function toTiny($data)
    {

        $tipo_pessoa = [1 => "F", 2 => "J", 3 => "E"];
        $unidade = [1 => "un ", 2 => "mt ", 3 => "kg ", "4" => "lt "];

        $itens = $item = [];
        foreach ($data->getItens()->getlista() as $i => $prod) {

            array_push($itens,
                [
                    "item" => [
                        "codigo" => $prod->getId(),
                        // "sku"=> $prod->getSku(),
                        "quantidade" => $prod->getQuantidade(),
                        "valor_unitario" => $prod->getPreco(),
                        "unidade" => $unidade[$prod->getUnidade()] ?? "",
                        "descricao" => $prod->getNome(),
                        "informacao_adicional" => $prod->getInformacao(),
                    ],
                ]
            );
        }

        $pedido = [
            "pedido" => [
                "data_pedido" => date('d/m/Y', strtotime($data->getDataCriacao())),
                "cliente" => [
                    "tipo_pessoa" => $tipo_pessoa[$data->getCliente()->getTipoDocumento()],
                    "nome" => $data->getCliente()->getNome(),
                    "nome_fantasia" => $data->getCliente()->getNome(),
                    "cpf_cnpj" => $data->getCliente()->getNumeroDocumento(),
                    "ie" => $data->getCliente()->getIe(),
                    "fone" => $data->getCliente()->getTelefone(),
                    "email" => $data->getCliente()->getEmail(),
                    "endereco" => $data->getEnderecoEntrega()->getEndereco(),
                    "numero" => $data->getEnderecoEntrega()->getNumero(),
                    "complemento" => $data->getEnderecoEntrega()->getComplemento(),
                    "bairro" => $data->getEnderecoEntrega()->getBairro(),
                    "uf" => $data->getEnderecoEntrega()->getEstado(),
                    "cidade" => $data->getEnderecoEntrega()->getCidade(),
                    "cep" => $data->getEnderecoEntrega()->getCep(),
                    "pais" => "BRASIL",
                ],
                "itens" => $itens,
                //"valor_frete" => $data->getFrete(),
                "obs" => $data->getObservacao(),
                //"valor_desconto" => $data->getDesconto(),
            ],
        ];

        return json_encode($pedido);
        //
        // Os valores de frete e desconto são totalizados no Pedido Tiny
        // em PedidoVendas é feito o cálculo do valor unitário - considerados impostos, fretes, despesas
        //
    }

    public function toBlingV3(Pedido $data)
    {

        $tipo_pessoa = [1 => "F", 2 => "J", 3 => "E"];

        $itens = [];
        foreach ($data->getItens()->getlista() as $i => $prod) {

            array_push($itens,
                [
                    "codigo" => $prod->getSku(),
                    "unidade" => "UN",
                    "quantidade" => $prod->getQuantidade(),
                    "desconto" => 0,
                    "valor" => $prod->getPreco(),
                    "aliquotaIPI" => 0,
                    "descricao" => $prod->getNome(),
                    "descricaoDetalhada" => "",
                    "produto" => [
                        "id" => $prod->getId(),
                    ],
                ]);
        }

        $order = [
            "numero" => $data->getId(),
            //"numeroLoja" => "Loja_123",
            "data" => $data->getDataCriacao(),
            "dataSaida" => $data->getDataCriacao(),
            "dataPrevista" => $data->getDataCriacao(),
            "contato" => [
                "id" => $data->getCliente()->getId(),
                "tipoPessoa" => $tipo_pessoa[$data->getCliente()->getTipoDocumento()],
                "numeroDocumento" => $data->getCliente()->getNumeroDocumento(),
            ],
            // "loja" => [
            //     "id" => 12345678,
            // ],
            //"numeroPedidoCompra" => "123",
            //"outrasDespesas" => 2,
            "observacoes" => $data->getObservacao(),
            //"observacoesInternas" => "Observações internas do pedido.",
            // "desconto" => [
            //     "valor" => 15.45,
            //     "unidade" => "REAL",
            // ],
            // "categoria" => [
            //     "id" => 12345678,
            // ],
            // "tributacao" => [
            //     "totalICMS" => 5.55,
            //     "totalIPI" => 5.55,
            // ],
            "itens" => $itens,

            // "parcelas" => [
            //     [
            //         "id" => 12345678,
            //         "dataVencimento" => "2023-01-12",
            //         "valor" => 123.45,
            //         "observacoes" => "Observação da parcela",
            //         "formaPagamento" => [
            //             "id" => 12345678,
            //         ],
            //     ],
            // ],
            // "transporte" => [
            //     "fretePorConta" => 0,
            //     "frete" => 20,
            //     "quantidadeVolumes" => 1,
            //     "pesoBruto" => 0.5,
            //     "prazoEntrega" => 10,
            //     "contato" => [
            //         "id" => 12345678,
            //         "nome" => "Transportador",
            //     ],
            //     "etiqueta" => [
            //         "nome" => "Transportador",
            //         "endereco" => "Olavo Bilac",
            //         "numero" => "914",
            //         "complemento" => "Sala 101",
            //         "municipio" => "Bento Gonçalves",
            //         "uf" => "RS",
            //         "cep" => "95702-000",
            //         "bairro" => "Imigrante",
            //         "nomePais" => "BRASIL",
            //     ],
            //     "volumes" => [
            //         [
            //             "id" => 12345678,
            //             "servico" => "ALIAS_123",
            //             "codigoRastreamento" => "COD123BR",
            //         ],
            //     ],
            // ],
            // "vendedor" => [
            //     "id" => 12345678,
            // ],
            // "intermediador" => [
            //     "cnpj" => "13921649000197",
            //     "nomeUsuario" => "usuario",
            // ],
            // "taxas" => [
            //     "taxaComissao" => 1,
            //     "custoFrete" => 9.99,
            //     "valorBase" => 129.9,
            // ],
        ];

        return json_encode($order);

    }

    //
    // PROMOB - Api integration
    // https://api-hub.promob.com/swagger/index.html
    //
    public function toPromob($data)
    {

        $itens = $item = [];

        $type = [1 => "Physical", 2 => "Juridical"];
        $unidade = [1 => "PC", 2 => "M", 5 => "M2", 6 => "M3"];

        foreach ($data->getItens()->getlista() as $i => $prod) {

            array_push($itens,
                [
                    "sku" => $prod->getSku(),
                    "description" => $prod->getNome(),
                    "ean" => $prod->getEan(),
                    "unitMesure" => $unidade[$prod->getUnidade()] ?? "",
                    "quantity" => $prod->getQuantidade(),
                    "discounts" => [
                        $prod->getPercDesconto(),
                    ],
                    //"increasePercentage" => 0,
                    //"unitPrice" => (empty($data->getDesconto()) > 0 ? $prod->getPreco() : 0),
                    "unitPrice" => $prod->getPreco(),
                    "grossPrice" => $prod->getPreco(),
                ]
            );
        }

        $transporter = null;
        if (!is_null($data->getTransportadora()) && !empty($data->getTransportadora()->getNome())) {

            $transporter = [
                "type" => $type[$data->getTransportadora()->getTipoPessoa()],
                "name" => $data->getTransportadora()->getNome(),
                "emails" => [
                    $data->getTransportadora()->getEmail(),
                ],
                "phones" => [
                    $data->getTransportadora()->getFone(),
                ],
                "addresses" => [
                    [
                        "addressType" => "Delivery",
                        "address" => @$data->getTransportadora()->getEndereco()->getEndereco(),
                        "neighborhood" => @$data->getTransportadora()->getEndereco()->getBairro(),
                        "zipCode" => @$data->getTransportadora()->getEndereco()->getCep(),
                        "ibgeCode" => @$data->getTransportadora()->getEndereco()->getIbge(),
                        "number" => @$data->getTransportadora()->getEndereco()->getNumero(),
                        "complement" => @$data->getTransportadora()->getEndereco()->getComplemento(),
                        "referencePoint" => @$data->getTransportadora()->getEndereco()->getComplemento(),
                        "receiver" => @$data->getCliente()->getNome(),
                        "city" => @$data->getTransportadora()->getEndereco()->getCidade(),
                        "countryAbbreviation" => @$data->getTransportadora()->getEndereco()->getPais(),
                        "stateAbbreviation" => @$data->getTransportadora()->getEndereco()->getEstado(),
                        "phones" => [
                            @$data->getTransportadora()->getFone(),
                        ],
                        "isDefault" => true,
                        "inscription" => $data->getTransportadora()->getIe(),
                    ],
                ],

            ];
        }

        $responsibleCustomer = null;

        if (!is_null($data->getResponsavel()) && !empty($data->getResponsavel()->getNome())) {

            $responsibleCustomer = [
                "type" => $type[$data->getResponsavel()->getTipoPessoa()],
                "name" => $data->getResponsavel()->getNome(),
                "emails" => [
                    $data->getResponsavel()->getEmail(),
                ],
                "phones" => [
                    $data->getResponsavel()->getTelefone(),
                ],
                "addresses" => [
                    [
                        "addressType" => "Delivery",
                        "address" => $data->getResponsavel()->getEndereco()->getEndereco(),
                        "neighborhood" => $data->getResponsavel()->getEndereco()->getBairro(),
                        "zipCode" => $data->getResponsavel()->getEndereco()->getCep(),
                        "number" => $data->getResponsavel()->getEndereco()->getNumero(),
                        "complement" => $data->getResponsavel()->getEndereco()->getComplemento(),
                        "receiver" => $data->getResponsavel()->getNome(),
                        "city" => $data->getResponsavel()->getEndereco()->getCidade(),
                        "countryAbbreviation" => "BR",
                        "stateAbbreviation" => $data->getResponsavel()->getEndereco()->getEstado(),
                        "phones" => [
                            $data->getResponsavel()->getTelefone(),
                        ],
                        "isDefault" => true,
                        "inscription" => $data->getResponsavel()->getIe(),
                    ],
                ],
                "rg" => $data->getResponsavel()->getIe(),
                "cnpj" => $data->getResponsavel()->getNumeroDocumento(),
                "inscription" => $data->getResponsavel()->getIe(),
            ];
        }

        $pedido = [
            "type" => "Sale",
            "purchaseOrder" => $data->getOrdemCompra(),
            "observations" => [$data->getObservacao()],
            "messages" => [],
            "terms" => [
                0,
            ],
            // "payments" => [
            //     [
            //         "date" => "",
            //         "value" => 0,
            //         "method" => "string",
            //         "installments" => 0,
            //         "marketplacePaymentID" => "",
            //     ],
            // ],
            "discounts" => [
                $data->getPercDesconto(),
            ],
            "representativeOrder" => "",
            "increasePercentage" => 0,
            //"delivery" => "",
            "shippingMode" => "CIF",
            "shippingValue" => $data->getFrete(),
            "sellerShippingValue" => 0,
            "products" => $itens,
            "representative" => [
                "type" => $type[$data->getCliente()->getTipoDocumento()],
                "name" => $data->getCliente()->getNome(),
                "emails" => [
                    $data->getCliente()->getEmail(),
                ],
                "phones" => [
                    $data->getCliente()->getTelefone(),
                ],
                "addresses" => [
                    [
                        "addressType" => "Delivery",
                        "address" => $data->getEnderecoEntrega()->getEndereco(),
                        "neighborhood" => $data->getEnderecoEntrega()->getBairro(),
                        "zipCode" => $data->getEnderecoEntrega()->getCep(),
                        "number" => $data->getEnderecoEntrega()->getNumero(),
                        "complement" => $data->getEnderecoEntrega()->getComplemento(),
                        "receiver" => $data->getCliente()->getNome(),
                        "city" => $data->getEnderecoEntrega()->getCidade(),
                        "countryAbbreviation" => "BR",
                        "stateAbbreviation" => $data->getEnderecoEntrega()->getEstado(),
                        "phones" => [
                            $data->getCliente()->getTelefone(),
                        ],
                        "isDefault" => true,
                        "inscription" => $data->getCliente()->getIe(),
                    ],
                ],
                "rg" => $data->getCliente()->getIe(),
                "cnpj" => $data->getCliente()->getNumeroDocumento(),
                "inscription" => $data->getCliente()->getIe(),
            ],

            "customer" => [
                "type" => $type[$data->getCliente()->getTipoDocumento()],
                "name" => $data->getCliente()->getNome(),
                "emails" => [
                    $data->getCliente()->getEmail(),
                ],
                "phones" => [
                    $data->getCliente()->getTelefone(),
                ],
                "addresses" => [
                    [
                        "addressType" => "Delivery",
                        "address" => $data->getEnderecoEntrega()->getEndereco(),
                        "neighborhood" => $data->getEnderecoEntrega()->getBairro(),
                        "zipCode" => $data->getEnderecoEntrega()->getCep(),
                        "number" => $data->getEnderecoEntrega()->getNumero(),
                        "complement" => $data->getEnderecoEntrega()->getComplemento(),
                        "receiver" => $data->getCliente()->getNome(),
                        "city" => $data->getEnderecoEntrega()->getCidade(),
                        "countryAbbreviation" => "BR",
                        "stateAbbreviation" => $data->getEnderecoEntrega()->getEstado(),
                        "phones" => [
                            $data->getCliente()->getTelefone(),
                        ],
                        "isDefault" => true,
                        "inscription" => $data->getCliente()->getIe(),
                    ],
                ],
                "rg" => $data->getCliente()->getIe(),
                "cnpj" => $data->getCliente()->getNumeroDocumento(),
                "inscription" => $data->getCliente()->getIe(),
            ],
            "responsibleCustomer" => $responsibleCustomer,
            "transporter" => $transporter,
            "fulfillment" => true,
            "gatewayFee" => 0,
            "interestValue" => 0,
            "valuePaidByCustomer" => 0,
        ];

        return json_encode($pedido);
    }
}
