<?php

namespace Marketplaces\adapters;

use Marketplaces\collections\PedidoCompraCollection;
use Marketplaces\collections\PedidoCompraItemCollection;
use Marketplaces\interfaces\MarketplaceAdapterSendInterface;
use Marketplaces\models\Cliente;
use Marketplaces\models\Endereco;
use Marketplaces\models\PedidoCompra;
use Marketplaces\models\PedidoCompraItem;

class PedidoCompraAdapter implements MarketplaceAdapterSendInterface
{

    public function toB2W($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toMercadoLivre($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toViaVarejo($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toMerchant(array $products, $title, $link, $description)
    {
        throw new Exception("Método não implementado");
    }

    public function toPromob($data)
    {
      $products = [];
      foreach($data->getItens()->getlista() as $prod) {
        $product = new \stdClass();
        $product->Description = $prod->getNome();
        $product->Quantity = $prod->getQuantidade();
        $product->UnitPrice = $prod->getPreco();
        $product->GrossPrice = 1;
        $product->Sku = $prod->getSku();
        array_push($products, $product);
      }

      $addresses = [];
      $address = new \stdClass();
      $address->AddressType = "Delivery";
      $address->Address = $data->getEnderecoEntrega()->getEndereco();
      $address->Number = $data->getEnderecoEntrega()->getNumero();
      $address->Neighborhood = $data->getEnderecoEntrega()->getBairro();
      $address->ZipCode = str_replace(".", "", str_replace("-", "", $data->getEnderecoEntrega()->getCep()));
      $address->City = $data->getEnderecoEntrega()->getCidade();
      $address->CountryAbbreviation = $data->getEnderecoEntrega()->getPais();
      $address->StateAbbreviation = $data->getEnderecoEntrega()->getEstado();
      $address->IsDefault = true;
      array_push($addresses, $address);

      $finalAddresses = [];
      $finalAddress = new \stdClass();
      $finalAddress->AddressType = "Delivery";
      $finalAddress->Address = $data->getEnderecoCobranca()->getEndereco();
      $finalAddress->Number = $data->getEnderecoCobranca()->getNumero();
      $finalAddress->Neighborhood = $data->getEnderecoCobranca()->getBairro();
      $finalAddress->ZipCode = str_replace(".", "", str_replace("-", "", $data->getEnderecoCobranca()->getCep()));
      $finalAddress->City = $data->getEnderecoCobranca()->getCidade();
      $finalAddress->CountryAbbreviation = $data->getEnderecoCobranca()->getPais();
      $finalAddress->StateAbbreviation = $data->getEnderecoCobranca()->getEstado();
      $finalAddress->IsDefault = true;
      array_push($finalAddresses, $finalAddress);

      $transporterAddresses = [];
      $transporterAddress = new \stdClass();
      $transporterAddress->AddressType = "Delivery";
      $transporterAddress->Address = $data->getEnderecoTransportadora()->getEndereco();
      $transporterAddress->Number = $data->getEnderecoTransportadora()->getNumero();
      $transporterAddress->Neighborhood = $data->getEnderecoTransportadora()->getBairro();
      $transporterAddress->ZipCode = str_replace(".", "", str_replace("-", "", $data->getEnderecoTransportadora()->getCep()));
      $transporterAddress->City = $data->getEnderecoTransportadora()->getCidade();
      $transporterAddress->CountryAbbreviation = $data->getEnderecoTransportadora()->getPais();
      $transporterAddress->StateAbbreviation = $data->getEnderecoTransportadora()->getEstado();
      $transporterAddress->IsDefault = true;
      array_push($transporterAddresses, $transporterAddress);
      
      $customer = new \stdClass();
      $customer->Cnpj = $data->getCliente()->getNumeroDocumento();
      $customer->Type = "Juridical";
      $customer->Name = $data->getCliente()->getNome();
      $customer->Inscription = $data->getCliente()->getIe();
      $customer->Addresses = $addresses;
      
      $finalCustomer = new \stdClass();
      $finalCustomer->Cnpj = $data->getClienteFinal()->getNumeroDocumento();
      $finalCustomer->Type = $data->getClienteFinal()->getTipoDocumento();
      $finalCustomer->Name = $data->getClienteFinal()->getNome();
      $finalCustomer->Addresses = $finalAddresses;

      if($finalCustomer->Type == "Juridical") {
        $customer->Inscription = $data->getClienteFinal()->getIe();
      }
      
      $transporter = new \stdClass();
      $transporter->Cnpj = $data->getTransportadora()->getNumeroDocumento();
      $transporter->Type = "Juridical";
      $transporter->Name = $data->getTransportadora()->getNome();
      $transporter->Inscription = $data->getTransportadora()->getIe();
      $transporter->Addresses = $transporterAddresses;

      $pedidoCompra = new \stdClass();
      $pedidoCompra->Delivery = $data->getDataCriacao();
      $pedidoCompra->ShippingMode = "CIF";
      $pedidoCompra->Type = "Sale";
      $pedidoCompra->ShippingValue = $data->getTotal();
      $pedidoCompra->Products = $products;
      $pedidoCompra->Customer = $customer;
      $pedidoCompra->FinalCustomer = $finalCustomer;
      $pedidoCompra->Transporter = $transporter;

      return json_encode($pedidoCompra);
    }

  //     "itens": [
  //         {
  //             "sku": "555444",
  //             "quantidade": "1",
  //             "valorunitario": "888",
  //             "valortotal": "888",
  //             "valortotalcomdesconto": "888",
  //             "descricaoauxiliar": "555444",
  //             "descricaocomplementar": "Peso(KG): 0.22",
  //             "item": "1"
  //         }
  //     ]
  // }

    public function toSequenceApi($data, $codloja)
    {
      $itens = [];

      foreach($data->getItens()->getlista() as $i => $prod) {
        array_push($itens, [
          "sku" => $prod->getSku(),
          "quantidade" => $prod->getQuantidade(),
          "valorunitario" => $prod->getPreco(),
          "valortotal" => $prod->getQuantidade() * $prod->getPreco(),
          "valortotalcomdesconto" => $prod->getQuantidade() * $prod->getPreco(),
          "descricaoauxiliar" => $prod->getNome(),
          "descricaocomplementar" => $prod->getNome(),
          "item" => ($i + 1)
        ]);
      }

      return [
          "cadastro" => [
            "codloja" => $codloja,
            "tipopessoa" => $data->getClienteFinal()->getTipoDocumento(),
            "tipocadastro" => 3,
            "nome" => $data->getClienteFinal()->getNome(),
            "fantasia" => $data->getClienteFinal()->getNome(),
            "cpfcnpj" => $data->getClienteFinal()->getNumeroDocumento(),
            "rgie" => $data->getClienteFinal()->getIe(),
            "telefone" => $data->getClienteFinal()->getTelefone(),
            "email" => $data->getClienteFinal()->getEmail(),
            "endereco" => [
              "pais" => "Brasil",
              "tipoendereco" => 1,
              "cep" => $data->getEnderecoEntrega()->getCep(),
              "endereco" => $data->getEnderecoEntrega()->getEndereco(),
              "numero" => $data->getEnderecoEntrega()->getNumero(),
              "complemento" => $data->getEnderecoEntrega()->getComplemento(),
              "bairro" => $data->getEnderecoEntrega()->getBairro(),
              "uf" => $data->getEnderecoEntrega()->getEstado(),
              "cidade" => $data->getEnderecoEntrega()->getCidade()
            ]
          ],
          "codloja" => $codloja,
          "dataemissao" => date("Y-m-d", strtotime($data->getDataCriacao())),
          "horaemissao" => date("H:i:s", strtotime($data->getDataCriacao())),
          "valortotal" => $data->getTotal(),
          "valorfinal" => $data->getTotal(),
          "referencia" => $data->getId(),
          "idexterno" => $data->getId(),
          "itens" => $itens
      ];
    }

}
