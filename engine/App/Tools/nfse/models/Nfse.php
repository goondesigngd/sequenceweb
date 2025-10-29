<?php

namespace Nfse\models;

use Nfse\collections\ItensCollection;
use Nfse\collections\TitulosCollection;

class Nfse
{

    /**
     * http://demonstracao.nfs-e.net/datacenter/integrador/Manual%20Eletron%20V2.pdf
     */

    private $nfse_teste;
    private $identificador;
    private $nro_recibo_provisorio;
    private $serie_recibo_provisorio;
    private $data_emissao_recibo_provisorio;
    private $hora_emissao_recibo_provisorio;
    private $cod_equipamento_automatico;

    private $numero;
    private $situacao;
    private $data_fato_gerador;
    private $valor_total;
    private $valor_desconto;
    private $valor_ir;
    private $valor_inss;
    private $valor_contribuicao_social;
    private $valor_rps;
    private $valor_pis;
    private $valor_cofins;
    private $observacao;
    private $cpfcnpj_prestador;
    private $cidade_prestador;

    private $endereco_informado_tomador;
    private $tipo_tomador;
    private $identificador_tomador;
    private $estado_tomador;
    private $pais_tomador;
    private $cpfcnpj_tomador;
    private $ie_tomador;
    private $nome_razao_social_tomador;
    private $sobrenome_nome_fantasia_tomador;
    private $logradouro_tomador;
    private $email_tomador;
    private $numero_residencia_tomador;
    private $complemento_tomador;
    private $ponto_referencia_tomador;
    private $bairro_tomador;
    private $cidade_tomador;
    private $cep_tomador;
    private $ddd_fone_comercial_tomador;
    private $fone_comercial_tomador;
    private $ddd_fone_residencial_tomador;
    private $fone_residencial_tomador;
    private $ddd_fax_tomador;
    private $fone_fax_tomador;

    private $tributa_municipio_prestador;

    /**
     * Array de itens de serviços;
     */
    private $itens_servico;

    /**
     * Array de titulos / faturas;
     */
    private $titulos;

    public function getNfse_teste()
    {
        return $this->nfse_teste;
    }

    public function setNfse_teste($nfse_teste)
    {
        $this->nfse_teste = $nfse_teste;
    }

    public function getIdentificador()
    {
        return $this->identificador;
    }

    public function setIdentificador($identificador)
    {
        $this->identificador = $identificador;
    }

    public function getNro_recibo_provisorio()
    {
        return $this->nro_recibo_provisorio;
    }

    public function setNro_recibo_provisorio($nro_recibo_provisorio)
    {
        $this->nro_recibo_provisorio = $nro_recibo_provisorio;
    }

    public function getSerie_recibo_provisorio()
    {
        return $this->serie_recibo_provisorio;
    }

    public function setSerie_recibo_provisorio($serie_recibo_provisorio)
    {
        $this->serie_recibo_provisorio = $serie_recibo_provisorio;
    }

    public function getData_emissao_recibo_provisorio()
    {
        return $this->data_emissao_recibo_provisorio;
    }

    public function setData_emissao_recibo_provisorio($data_emissao_recibo_provisorio)
    {
        $this->data_emissao_recibo_provisorio = $data_emissao_recibo_provisorio;
    }

    public function getHora_emissao_recibo_provisorio()
    {
        return $this->hora_emissao_recibo_provisorio;
    }

    public function setHora_emissao_recibo_provisorio($hora_emissao_recibo_provisorio)
    {
        $this->hora_emissao_recibo_provisorio = $hora_emissao_recibo_provisorio;
    }

    public function getCod_equipamento_automatico()
    {
        return $this->cod_equipamento_automatico;
    }

    public function setCod_equipamento_automatico($cod_equipamento_automatico = null)
    {
        $this->cod_equipamento_automatico = $cod_equipamento_automatico;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function setNumero($numero)
    {
        $this->numero = $numero;
    }

    public function getSituacao()
    {
        return $this->situacao;
    }

    public function setSituacao($situacao = null)
    {
        $this->situacao = $situacao;
    }

    public function getData_fato_gerador()
    {
        return $this->data_fato_gerador;
    }

    public function setData_fato_gerador($data_fato_gerador)
    {
        $this->data_fato_gerador = $data_fato_gerador;
    }

    public function getValor_total()
    {
        return $this->valor_total;
    }

    public function setValor_total($valor_total)
    {
        $this->valor_total = $valor_total;
    }

    public function getValor_desconto()
    {
        return $this->valor_desconto;
    }

    public function setValor_desconto($valor_desconto)
    {
        $this->valor_desconto = $valor_desconto;
    }

    public function getValor_ir()
    {
        return $this->valor_ir;
    }

    public function setValor_ir($valor_ir)
    {
        $this->valor_ir = $valor_ir;
    }

    public function getValor_inss()
    {
        return $this->valor_inss;
    }

    public function setValor_inss($valor_inss)
    {
        $this->valor_inss = $valor_inss;
    }

    public function getValor_contribuicao_social()
    {
        return $this->valor_contribuicao_social;
    }

    public function setValor_contribuicao_social($valor_contribuicao_social)
    {
        $this->valor_contribuicao_social = $valor_contribuicao_social;
    }

    public function getValor_rps()
    {
        return $this->valor_rps;
    }

    public function setValor_rps($valor_rps)
    {
        $this->valor_rps = $valor_rps;
    }

    public function getValor_pis()
    {
        return $this->valor_pis;
    }

    public function setValor_pis($valor_pis)
    {
        $this->valor_pis = $valor_pis;
    }

    public function getValor_cofins()
    {
        return $this->valor_cofins;
    }

    public function setValor_cofins($valor_cofins)
    {
        $this->valor_cofins = $valor_cofins;
    }

    public function getObservacao()
    {
        return $this->observacao;
    }

    public function setObservacao($observacao)
    {
        $this->observacao = $observacao;
    }

    public function getCpfcnpj_prestador()
    {
        return $this->cpfcnpj_prestador;
    }

    public function setCpfcnpj_prestador($cpfcnpj_prestador)
    {
        $this->cpfcnpj_prestador = $cpfcnpj_prestador;
    }

    public function getCidade_prestador()
    {
        return $this->cidade_prestador;
    }

    public function setCidade_prestador($cidade_prestador)
    {
        $this->cidade_prestador = $cidade_prestador;
    }

    public function getEndereco_informado_tomador()
    {
        return $this->endereco_informado_tomador;
    }

    public function setEndereco_informado_tomador($endereco_informado_tomador)
    {
        $this->endereco_informado_tomador = $endereco_informado_tomador;
    }

    public function getTipo_tomador()
    {
        return $this->tipo_tomador;
    }

    public function setTipo_tomador($tipo_tomador)
    {
        $this->tipo_tomador = $tipo_tomador;
    }

    public function getIdentificador_tomador()
    {
        return $this->identificador_tomador;
    }

    public function setIdentificador_tomador($identificador_tomador)
    {
        $this->identificador_tomador = $identificador_tomador;
    }

    public function getEstado_tomador()
    {
        return $this->estado_tomador;
    }

    public function setEstado_tomador($estado_tomador)
    {
        $this->estado_tomador = $estado_tomador;
    }

    public function getPais_tomador()
    {
        return $this->pais_tomador;
    }

    public function setPais_tomador($pais_tomador)
    {
        $this->pais_tomador = $pais_tomador;
    }

    public function getCpfcnpj_tomador()
    {
        return $this->cpfcnpj_tomador;
    }

    public function setCpfcnpj_tomador($cpfcnpj_tomador)
    {
        $this->cpfcnpj_tomador = $cpfcnpj_tomador;
    }

    public function getIe_tomador()
    {
        return $this->ie_tomador;
    }

    public function setIe_tomador($ie_tomador)
    {
        $this->ie_tomador = $ie_tomador;
    }

    public function getNome_razao_social_tomador()
    {
        return $this->nome_razao_social_tomador;
    }

    public function setNome_razao_social_tomador($nome_razao_social_tomador)
    {
        $this->nome_razao_social_tomador = $nome_razao_social_tomador;
    }

    public function getSobrenome_nome_fantasia_tomador()
    {
        return $this->sobrenome_nome_fantasia_tomador;
    }

    public function setSobrenome_nome_fantasia_tomador($sobrenome_nome_fantasia_tomador)
    {
        $this->sobrenome_nome_fantasia_tomador = $sobrenome_nome_fantasia_tomador;
    }

    public function getLogradouro_tomador()
    {
        return $this->logradouro_tomador;
    }

    public function setLogradouro_tomador($logradouro_tomador)
    {
        $this->logradouro_tomador = $logradouro_tomador;
    }

    public function getEmail_tomador()
    {
        return $this->email_tomador;
    }

    public function setEmail_tomador($email_tomador)
    {
        $this->email_tomador = $email_tomador;
    }

    public function getNumero_residencia_tomador()
    {
        return $this->numero_residencia_tomador;
    }

    public function setNumero_residencia_tomador($numero_residencia_tomador)
    {
        $this->numero_residencia_tomador = $numero_residencia_tomador;
    }

    public function getComplemento_tomador()
    {
        return $this->complemento_tomador;
    }

    public function setComplemento_tomador($complemento_tomador)
    {
        $this->complemento_tomador = $complemento_tomador;
    }

    public function getPonto_referencia_tomador()
    {
        return $this->ponto_referencia_tomador;
    }

    public function setPonto_referencia_tomador($ponto_referencia_tomador)
    {
        $this->ponto_referencia_tomador = $ponto_referencia_tomador;
    }

    public function getBairro_tomador()
    {
        return $this->bairro_tomador;
    }

    public function setBairro_tomador($bairro_tomador = null)
    {
        $this->bairro_tomador = $bairro_tomador;
    }

    public function getCidade_tomador()
    {
        return $this->cidade_tomador;
    }

    public function setCidade_tomador($cidade_tomador)
    {
        $this->cidade_tomador = $cidade_tomador;
    }

    public function getCep_tomador()
    {
        return $this->cep_tomador;
    }

    public function setCep_tomador($cep_tomador)
    {
        $this->cep_tomador = $cep_tomador;
    }

    public function getDdd_fone_comercial_tomador()
    {
        return $this->ddd_fone_comercial_tomador;
    }

    public function setDdd_fone_comercial_tomador($ddd_fone_comercial_tomador = null)
    {
        $this->ddd_fone_comercial_tomador = $ddd_fone_comercial_tomador;
    }

    public function getFone_comercial_tomador()
    {
        return $this->fone_comercial_tomador;
    }

    public function setFone_comercial_tomador($fone_comercial_tomador = null)
    {
        $this->fone_comercial_tomador = $fone_comercial_tomador;
    }

    public function getDdd_fone_residencial_tomador()
    {
        return $this->ddd_fone_residencial_tomador;
    }

    public function setDdd_fone_residencial_tomador($ddd_fone_residencial_tomador = null)
    {
        $this->ddd_fone_residencial_tomador = $ddd_fone_residencial_tomador;
    }

    public function getFone_residencial_tomador()
    {
        return $this->fone_residencial_tomador;
    }

    public function setFone_residencial_tomador($fone_residencial_tomador = null)
    {
        $this->fone_residencial_tomador = $fone_residencial_tomador;
    }

    public function getDdd_fax_tomador()
    {
        return $this->ddd_fax_tomador;
    }

    public function setDdd_fax_tomador($ddd_fax_tomador = null)
    {
        $this->ddd_fax_tomador = $ddd_fax_tomador;
    }

    public function getFone_fax_tomador()
    {
        return $this->fone_fax_tomador;
    }

    public function setFone_fax_tomador($fone_fax_tomador = null)
    {
        $this->fone_fax_tomador = $fone_fax_tomador;
    }

    public function getTributa_municipio_prestador()
    {
        return $this->tributa_municipio_prestador;
    }

    public function setTributa_municipio_prestador($tributa_municipio_prestador = null)
    {
        $this->tributa_municipio_prestador = $tributa_municipio_prestador;
    }

    public function getItens_Servico()
    {
        return $this->itens_servico;
    }

    public function setItens_Servico(ItensCollection $itensCollection)
    {
        $this->itens_servico = $itensCollection;
    }

    public function getTitulos()
    {
        return $this->titulos;
    }

    public function setTitulos(TitulosCollection $titulosCollection)
    {
        $this->titulos = $titulosCollection;
    }

}
