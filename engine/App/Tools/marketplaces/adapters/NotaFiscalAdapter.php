<?php

namespace Marketplaces\adapters;

use Marketplaces\collections\NotaFiscalCollection;
use Marketplaces\collections\NotaFiscalItemCollection;
use Marketplaces\interfaces\MarketplaceAdapterReceiverInterface;
use Marketplaces\models\Cliente;
use Marketplaces\models\Endereco;
use Marketplaces\models\NotaFiscal;
use Marketplaces\models\NotaFiscalItem;
use Marketplaces\models\NotaFiscalTotal;
use Marketplaces\models\Transportadora;

class NotaFiscalAdapter implements MarketplaceAdapterReceiverInterface
{

    public function fromB2W($data) {
        throw new Exception("Método não implementado");
    }

    public function fromMercadoLivre($data) {
        throw new Exception("Método não implementado");
    }

    public function fromViaVarejo($data) {
        throw new Exception("Método não implementado");
    }
    
    public function fromMerchant($data) {
        throw new Exception("Método não implementado");
    }
    
    public function fromTiny($data) {
        $cliente = new Cliente(0, $data->retorno->nota_fiscal->cliente->nome, ($data->retorno->nota_fiscal->cliente->tipo_pessoa == "F" ? "CPF" : "CNPJ"), $data->retorno->nota_fiscal->cliente->cpf_cnpj, $data->retorno->nota_fiscal->cliente->fone, $data->retorno->nota_fiscal->cliente->email);
        $endereco = new Endereco($data->retorno->nota_fiscal->endereco_entrega->endereco, $data->retorno->nota_fiscal->endereco_entrega->numero, $data->retorno->nota_fiscal->endereco_entrega->complemento, $data->retorno->nota_fiscal->endereco_entrega->bairro, $data->retorno->nota_fiscal->endereco_entrega->cidade, $data->retorno->nota_fiscal->endereco_entrega->uf, "Brasil", $data->retorno->nota_fiscal->endereco_entrega->cep, null);
        $frete = new Transportadora(0, $data->retorno->nota_fiscal->transportador->nome, "CNPJ", $data->retorno->nota_fiscal->transportador->cpf_cnpj);
        $totais = new NotaFiscalTotal($data->retorno->nota_fiscal->valor_produtos, $data->retorno->nota_fiscal->valor_frete, $data->retorno->nota_fiscal->valor_seguro, $data->retorno->nota_fiscal->valor_outras, $data->retorno->nota_fiscal->base_icms, $data->retorno->nota_fiscal->valor_icms, $data->retorno->nota_fiscal->base_icms_st, $data->retorno->nota_fiscal->valor_icms_st, $data->retorno->nota_fiscal->valor_ipi, $data->retorno->nota_fiscal->valor_issqn, $data->retorno->nota_fiscal->valor_nota, $data->retorno->nota_fiscal->valor_desconto, $data->retorno->nota_fiscal->valor_faturado);

        $itens = new NotaFiscalItemCollection();

        foreach ($data->retorno->nota_fiscal->itens as $item) {
            $notaItem = new NotaFiscalItem($item->item->id_produto, $item->item->descricao, $item->item->quantidade, $item->item->unidade, $item->item->valor_unitario, $item->item->valor_total, $item->item->ncm, $item->item->cfop, $item->item->natureza);
            $itens->adicionar($notaItem);
        }

        $idVenda = (isset($data->retorno->nota_fiscal->numero_volumes)) ? $data->retorno->nota_fiscal->numero_volumes : null;

        $nota = new NotaFiscal($data->retorno->nota_fiscal->id, $data->retorno->nota_fiscal->numero, $data->retorno->nota_fiscal->data_emissao, $data->retorno->nota_fiscal->data_saida, $data->retorno->nota_fiscal->hora_saida, $itens, $cliente, $endereco, $frete, $totais, $idVenda, 2, $data->retorno->nota_fiscal->natureza_operacao, $data->retorno->nota_fiscal->serie, $data->retorno->nota_fiscal->chave_acesso);
        
        // Info Transprotadora
        $nota->nomeTransportadora = $data->retorno->nota_fiscal->transportador->nome;
        $nota->cnpjTransportadora = $data->retorno->nota_fiscal->transportador->cpf_cnpj;
        $nota->enderecoTransportadora = $data->retorno->nota_fiscal->transportador->endereco;
        $nota->cidadeTransportadora = $data->retorno->nota_fiscal->transportador->cidade;
        $nota->ufTransportadora = $data->retorno->nota_fiscal->transportador->uf;
        
        return $nota;
    }

    public function toPromob($data, $file) {
        $itens = [];

        foreach ($data->getItens()->getLista() as $i => $item) {
            $notaFiscalItem = new \stdClass();
            $notaFiscalItem->Sequence = $i + 1;
            $notaFiscalItem->SalePrice = $item->getValorTotal();
            array_push($itens, $notaFiscalItem);
        }

        $notaFiscal = new \stdClass();
        $notaFiscal->Number = $data->getNumero();
        $notaFiscal->Serie = $data->getSerie();
        $notaFiscal->Emission = $data->getDataEmissao();
        $notaFiscal->AccessKey = $data->getChaveAcesso();
        $notaFiscal->ShippingValue = $data->getTotais()->getValorTotalComDesconto();
        $notaFiscal->Products = $itens;
        $notaFiscal->Type = "Sale";
        $notaFiscal->FileID = $file;

        return json_encode([$notaFiscal]);
    }

}
