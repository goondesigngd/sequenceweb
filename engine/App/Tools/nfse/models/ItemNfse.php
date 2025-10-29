<?php

namespace Nfse\models;

class ItemNfse
{

    /**
     * http://demonstracao.nfs-e.net/datacenter/integrador/Manual%20Eletron%20V2.pdf
     */

    private $tributa_municipio_prestador;
    private $codigo_local_prestacao_servico;
    private $unidade_codigo;
    private $unidade_quantidade;
    private $unidade_valor_unitario;
    private $codigo_item_lista_servico;
    private $descritivo;
    private $aliquota_item_lista_servico;
    private $situacao_tributaria;
    private $valor_tributavel;
    private $valor_deducao;
    private $valor_issrf;

    public function __construct(
        $tributa_municipio_prestador = null,
        $codigo_local_prestacao_servico = null,
        $unidade_codigo = null,
        $unidade_quantidade = null,
        $unidade_valor_unitario = null,
        $codigo_item_lista_servico = null,
        $descritivo = null,
        $aliquota_item_lista_servico = null,
        $situacao_tributaria = null,
        $valor_tributavel = null,
        $valor_deducao = null,
        $valor_issrf = null) {

        $this->tributa_municipio_prestador = $tributa_municipio_prestador;
        $this->codigo_local_prestacao_servico = $codigo_local_prestacao_servico;
        $this->unidade_codigo = $unidade_codigo;
        $this->unidade_quantidade = $unidade_quantidade;
        $this->unidade_valor_unitario = $unidade_valor_unitario;
        $this->codigo_item_lista_servico = $codigo_item_lista_servico;
        $this->descritivo = $descritivo;
        $this->aliquota_item_lista_servico = $aliquota_item_lista_servico;
        $this->situacao_tributaria = $situacao_tributaria;
        $this->valor_tributavel = $valor_tributavel;
        $this->valor_deducao = $valor_deducao;
        $this->valor_issrf = $valor_issrf;

    }

    public function getTributa_municipio_prestador()
    {
        return $this->tributa_municipio_prestador;
    }

    public function setTributa_municipio_prestador($tributa_municipio_prestador)
    {
        $this->tributa_municipio_prestador = $tributa_municipio_prestador;
    }

    public function getCodigo_local_prestacao_servico()
    {
        return $this->codigo_local_prestacao_servico;
    }

    public function setCodigo_local_prestacao_servico($codigo_local_prestacao_servico)
    {
        $this->codigo_local_prestacao_servico = $codigo_local_prestacao_servico;
    }

    public function getUnidade_codigo()
    {
        return $this->unidade_codigo;
    }

    public function setUnidade_codigo($unidade_codigo)
    {
        $this->unidade_codigo = $unidade_codigo;
    }

    public function getUnidade_quantidade()
    {
        return $this->unidade_quantidade;
    }

    public function setUnidade_quantidade($unidade_quantidade)
    {
        $this->unidade_quantidade = $unidade_quantidade;
    }

    public function getUnidade_valor_unitario()
    {
        return $this->unidade_valor_unitario;
    }

    public function setUnidade_valor_unitario($unidade_valor_unitario)
    {
        $this->unidade_valor_unitario = $unidade_valor_unitario;
    }

    public function getCodigo_item_lista_servico()
    {
        return $this->codigo_item_lista_servico;
    }

    public function setCodigo_item_lista_servico($codigo_item_lista_servico)
    {
        $this->codigo_item_lista_servico = $codigo_item_lista_servico;
    }

    public function getDescritivo()
    {
        return $this->descritivo;
    }

    public function setDescritivo($descritivo)
    {
        $this->descritivo = $descritivo;
    }

    public function getAliquota_item_lista_servico()
    {
        return $this->aliquota_item_lista_servico;
    }

    public function setAliquota_item_lista_servico($aliquota_item_lista_servico)
    {
        $this->aliquota_item_lista_servico = $aliquota_item_lista_servico;
    }

    public function getSituacao_tributaria()
    {
        return $this->situacao_tributaria;
    }

    public function setSituacao_tributaria($situacao_tributaria)
    {
        $this->situacao_tributaria = $situacao_tributaria;
    }

    public function getValor_tributavel()
    {
        return $this->valor_tributavel;
    }

    public function setValor_tributavel($valor_tributavel)
    {
        $this->valor_tributavel = $valor_tributavel;
    }

    public function getValor_deducao()
    {
        return $this->valor_deducao;
    }

    public function setValor_deducao($valor_deducao)
    {
        $this->valor_deducao = $valor_deducao;
    }

    public function getValor_issrf()
    {
        return $this->valor_issrf;
    }

    public function setValor_issrf($valor_issrf)
    {
        $this->valor_issrf = $valor_issrf;
    }
}
