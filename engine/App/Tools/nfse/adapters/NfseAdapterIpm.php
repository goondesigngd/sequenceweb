<?php

namespace Nfse\adapters;

use SimpleXMLElement;

/**
 * http://demonstracao.nfs-e.net/fiscalweb.php
 */

class NfseAdapterIpm extends NfseAdapter
{

    public function from($xml, $action = 1): \SimpleXMLElement
    {

        if ($action == self::ACTION_TRANSMITIR) {

        }

        if ($action == self::ACTION_CONSULTAR) {

            $simpleXMLElement = new SimpleXMLElement($xml);

            return $simpleXMLElement;

        }

        return null;

    }

    public function tagParent($node, $tag, $value = null)
    {

        return $node->addChild($tag);

    }

    public function tag($node, $tag, $value = null, $force_tag = false)
    {

        if (!empty($value) || $force_tag == true) {
            $node->addChild($tag, $value);
        }

        return $node;

    }

    public function to(\Nfse\models\Nfse $nfse, $action = 1): String
    {

        if ($action == self::ACTION_TRANSMITIR || $action == self::ACTION_CANCELAR) {

            $tag_nfse = new SimpleXMLElement('<?xml version="1.0" encoding="ISO-8859-1"?><nfse></nfse>', LIBXML_NOEMPTYTAG);

            //throw new \Exception("tag amb: " . $nfse->getNfse_teste());

            $this->tag($tag_nfse, 'nfse_teste', $nfse->getNfse_teste());

            $this->tag($tag_nfse, 'identificador', $nfse->getIdentificador());

            if (!empty($nfse->getNro_recibo_provisorio())) {

                $tag_rps = $this->tagParent($tag_nfse, 'rps');
                $this->tag($tag_rps, 'nro_recibo_provisorio', $nfse->getNro_recibo_provisorio());
                $this->tag($tag_rps, 'serie_recibo_provisorio', $nfse->getSerie_recibo_provisorio());
                $this->tag($tag_rps, 'data_emissao_recibo_provisorio', $nfse->getData_emissao_recibo_provisorio());
                $this->tag($tag_rps, 'hora_emissao_recibo_provisorio', $nfse->getHora_emissao_recibo_provisorio());
            }

            if (!empty($nfse->getCod_equipamento_automatico())) {
                $tag_pedagio = $this->tagParent($tag_nfse, 'pedagio');
                $this->tag($tag_pedagio, "cod_equipamento_automatico", $nfse->getCod_equipamento_automatico());
            }

            $tag_nf = $this->tagParent($tag_nfse, 'nf');
            // if (!empty($nfse->getNumero())) {
            $this->tag($tag_nf, 'numero', $nfse->getNumero());
            //}

            $this->tag($tag_nf, 'situacao', $nfse->getSituacao());

            // if ($nfse->getSituacao() == "C") {
            //     if (empty($nfse->getObservacao())) {
            //         throw new \Exception("Cancelamento existe um texto de justificativa.");
            //     }
            // }

            $this->tag($tag_nf, 'data_fato_gerador', $nfse->getData_fato_gerador());
            $this->tag($tag_nf, 'valor_total', $nfse->getValor_total());
            $this->tag($tag_nf, 'valor_desconto', $nfse->getValor_desconto());
            $this->tag($tag_nf, 'valor_ir', $nfse->getValor_ir());
            $this->tag($tag_nf, 'valor_inss', $nfse->getValor_inss());
            $this->tag($tag_nf, 'valor_contribuicao_social', $nfse->getValor_contribuicao_social());
            $this->tag($tag_nf, 'valor_rps', $nfse->getValor_rps());
            $this->tag($tag_nf, 'valor_pis', $nfse->getValor_pis());
            $this->tag($tag_nf, 'valor_cofins', $nfse->getValor_cofins());
            $this->tag($tag_nf, 'observacao', $nfse->getObservacao(), true);

            $tag_prestador = $this->tagParent($tag_nfse, 'prestador');
            $tag_prestador->addChild('cpfcnpj', $nfse->getCpfcnpj_prestador());
            $tag_prestador->addChild('cidade', $nfse->getCidade_prestador());

            $tag_tomador = $this->tagParent($tag_nfse, 'tomador');
            $this->tag($tag_tomador, 'endereco_informado', $nfse->getEndereco_informado_tomador());
            $this->tag($tag_tomador, 'tipo', $nfse->getTipo_tomador());
            $this->tag($tag_tomador, 'identificador', $nfse->getIdentificador_tomador());
            $this->tag($tag_tomador, 'estado', $nfse->getEstado_tomador());
            $this->tag($tag_tomador, 'pais', $nfse->getPais_tomador());
            $this->tag($tag_tomador, 'cpfcnpj', $nfse->getCpfcnpj_tomador());
            $this->tag($tag_tomador, 'ie', $nfse->getIe_tomador(), true);
            $this->tag($tag_tomador, 'nome_razao_social', $nfse->getNome_razao_social_tomador());
            $this->tag($tag_tomador, 'sobrenome_nome_fantasia', $nfse->getSobrenome_nome_fantasia_tomador());
            $this->tag($tag_tomador, 'logradouro', $nfse->getLogradouro_tomador());
            $this->tag($tag_tomador, 'email', $nfse->getEmail_tomador());
            $this->tag($tag_tomador, 'numero_residencia', $nfse->getNumero_residencia_tomador());
            $this->tag($tag_tomador, 'complemento', $nfse->getComplemento_tomador());
            $this->tag($tag_tomador, 'ponto_referencia', $nfse->getPonto_referencia_tomador());
            $this->tag($tag_tomador, 'bairro', $nfse->getBairro_tomador());
            $this->tag($tag_tomador, 'cidade', $nfse->getCidade_tomador());
            $this->tag($tag_tomador, 'cep', $nfse->getCep_tomador());
            $this->tag($tag_tomador, 'ddd_fone_comercial', $nfse->getDdd_fone_comercial_tomador(), true);
            $this->tag($tag_tomador, 'fone_comercial', $nfse->getFone_comercial_tomador(), true);
            $this->tag($tag_tomador, 'ddd_fone_residencial', $nfse->getDdd_fone_residencial_tomador(), true);
            $this->tag($tag_tomador, 'fone_residencial', $nfse->getFone_residencial_tomador(), true);
            $this->tag($tag_tomador, 'ddd_fax', $nfse->getDdd_fax_tomador(), true);
            $this->tag($tag_tomador, 'fone_fax', $nfse->getFone_fax_tomador(), true);

            /**
             * Itens da NFS-e
             */
            $tag_itens = $this->tagParent($tag_nfse, 'itens');

            foreach ($nfse->getItens_Servico()->getLista() as $item) {

                $tag_lista = $this->tagParent($tag_itens, 'lista');

                $this->tag($tag_lista, 'tributa_municipio_prestador', $item->getTributa_municipio_prestador());
                $this->tag($tag_lista, 'codigo_local_prestacao_servico', $item->getCodigo_local_prestacao_servico());
                $this->tag($tag_lista, 'unidade_codigo', $item->getUnidade_codigo(), true);
                $this->tag($tag_lista, 'unidade_quantidade', $item->getUnidade_quantidade(), true);
                $this->tag($tag_lista, 'unidade_valor_unitario', $item->getUnidade_valor_unitario(), true);
                $this->tag($tag_lista, 'codigo_item_lista_servico', $item->getCodigo_item_lista_servico());
                $this->tag($tag_lista, 'descritivo', $item->getDescritivo());
                $this->tag($tag_lista, 'aliquota_item_lista_servico', $item->getAliquota_item_lista_servico());
                $this->tag($tag_lista, 'situacao_tributaria', $item->getSituacao_tributaria());
                $this->tag($tag_lista, 'valor_tributavel', $item->getValor_tributavel());
                $this->tag($tag_lista, 'valor_deducao', $item->getValor_deducao());
                $this->tag($tag_lista, 'valor_issrf', $item->getValor_issrf());

            }

            /**
             * Itens da NFS-e
             */
            if (getCounter($nfse->getTitulos()->getLista()) > 0) {

                $tag_titulos = $this->tagParent($tag_nfse, 'genericos');

                foreach ($nfse->getTitulos()->getLista() as $item) {

                    $tag_linha = $this->tagParent($tag_titulos, 'linha');

                    $this->tag($tag_linha, 'titulo', $item->getTitulo());
                    $this->tag($tag_linha, 'descricao', $item->getDescricao());

                }
            }

            $tag_itens = $this->tag($tag_nfse, 'produtos', ' ', true);

            return $tag_nfse->asXML();
        }

        if ($action == self::ACTION_CONSULTAR) {

            $tag_nfse = new SimpleXMLElement('<?xml version="1.0" encoding="ISO-8859-1"?> <consulta_rps></consulta_rps>', LIBXML_NOEMPTYTAG);

            $this->tag($tag_nfse, 'cidade', $nfse->getCidade_prestador());
            $this->tag($tag_nfse, 'numero_rps', $nfse->getNro_recibo_provisorio());
            $this->tag($tag_nfse, 'serie_rps', $nfse->getSerie_recibo_provisorio());

            return $tag_nfse->asXML();
        }

    }

}
