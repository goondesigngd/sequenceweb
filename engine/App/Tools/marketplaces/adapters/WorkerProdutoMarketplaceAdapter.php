<?php

namespace Marketplaces\adapters;

class WorkerProdutoMarketplaceAdapter {

  public function toWorker($object, $api, $token, $lg, $sku, $item) {
    $object->api = $api;
    $object->token = $token;
    $object->sku = $sku;
    $object->lg = $lg;
    $object->codloja = $item->codloja;
    $object->codprodutomarketplace = $item->codprodutomarketplace;
    $object->idanuncio = $item->idanuncio;
    $object->codcategoriamarketplace = $item->codcategoriamarketplace;
    $object->codgatewaymarketplace = $item->codgatewaymarketplace;
    $object->codproduto = $item->codproduto;
    $object->codfornecedor = $item->codfornecedor;
    $object->idcategoriamarketplace = $item->idcategoriamarketplace;
    $object->quantidade = $item->quantidade;
    $object->preco = $item->preco;
    $object->precopromocional = $item->precopromocional;
    $object->dataalteracao = $item->dataalteracao;
    $object->horaalteracao = $item->horaalteracao;
    $object->descricao = $item->descricao;
    $object->observacoes = $item->observacoes;
    
    return $object;
  }

}
