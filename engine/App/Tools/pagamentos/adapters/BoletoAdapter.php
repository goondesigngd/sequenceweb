<?php

namespace Pagamentos\adapters;

use Pagamentos\utils\Utilities;
use Pagamentos\models\Boleto;
use Pagamentos\interfaces\AdapterBoletoSendInterface;

class BoletoAdapter implements AdapterBoletoSendInterface {

    public function toBancoInter($boleto) {
        $cliente = new \stdClass();
        $cliente->cpfCnpj = \TrataCaracteres::returnOnlyNumber($boleto->getCliente()->getNumeroDocumento());
        $cliente->tipoPessoa = ($boleto->getCliente()->getTipoDocumento() == 1 ? "FISICA" : "JURIDICA");
        $cliente->nome = $boleto->getCliente()->getNome();
        $cliente->email = $boleto->getCliente()->getEmail();
        $cliente->ddd = substr(\TrataCaracteres::returnOnlyNumber($boleto->getCliente()->getTelefone()), 0, 2);
        $cliente->telefone = substr(\TrataCaracteres::returnOnlyNumber($boleto->getCliente()->getTelefone()), 2);
        $cliente->endereco = $boleto->getEndereco()->getEndereco();
        $cliente->numero = $boleto->getEndereco()->getNumero();
        $cliente->complemento = $boleto->getEndereco()->getComplemento();
        $cliente->bairro = $boleto->getEndereco()->getBairro();
        $cliente->cidade = $boleto->getEndereco()->getCidade();
        $cliente->uf = $boleto->getEndereco()->getEstado();
        $cliente->cep = \TrataCaracteres::returnOnlyNumber($boleto->getEndereco()->getCep());

        $desconto = new \stdClass();
        $desconto->codigoDesconto = "NAOTEMDESCONTO";
        $desconto->taxa = 0;
        $desconto->valor = 0;

        $mensagem = new \stdClass();

        if($boleto->getMensagem()) {
            $msg = explode("\n", $boleto->getMensagem());
    
            $mensagem->linha1 = (isset($msg[0])) ? $msg[0] : "";
            $mensagem->linha2 = (isset($msg[1])) ? $msg[1] : "";
            $mensagem->linha3 = (isset($msg[2])) ? $msg[2] : "";
            $mensagem->linha4 = (isset($msg[3])) ? $msg[3] : "";
            $mensagem->linha5 = (isset($msg[4])) ? $msg[4] : "";
        }

        $multa = new \stdClass();

        switch($boleto->getTipoMulta()) {

            case 1:
                $multa->codigoMulta = "NAOTEMMULTA";
                $multa->taxa = 0;
                $multa->valor = 0;
                break;

            case 2:
                $multa->codigoMulta = "VALORFIXO";
                $multa->data = date("Y-m-d", strtotime($boleto->getVencimento() . "+1 day"));
                $multa->taxa = 0;
                $multa->valor = (float) $boleto->getValorMulta();
                break;

            case 3:
                $multa->codigoMulta = "PERCENTUAL";
                $multa->data = date("Y-m-d", strtotime($boleto->getVencimento() . "+1 day"));
                $multa->taxa = (float) $boleto->getPercentualMulta();
                $multa->valor = 0;
                break;

        }

        $mora = new \stdClass();

        switch($boleto->getTipoMora()) {

            case 1:
                $mora->codigoMora = "VALORDIA";
                $mora->data = date("Y-m-d", strtotime($boleto->getVencimento() . "+1 day"));
                $mora->taxa = 0;
                $mora->valor = (float) $boleto->getValorMora();
                break;

            case 2:
                $mora->codigoMora = "TAXAMENSAL";
                $mora->data = date("Y-m-d", strtotime($boleto->getVencimento() . "+1 day"));
                $mora->taxa = (float) $boleto->getPercentualMora();
                $mora->valor = (float) $boleto->getValorMora();
                break;

            case 3:
                $mora->codigoMora = "ISENTO";
                $mora->taxa = 0;
                $mora->valor = 0;
                break;

            case 4:
                $mora->codigoMora = "CONTROLEDOBANCO";
                $mora->taxa = 0;
                $mora->valor = 0;
                break;

        }

        $data = new \stdClass();
        $data->seuNumero = $boleto->getSeuNumero();
        $data->valorNominal = (float) $boleto->getValor();
        $data->dataVencimento = $boleto->getVencimento();
        $data->numDiasAgenda = (int) $boleto->getDiasCancelamento();
        $data->pagador = $cliente;
        $data->mensagem = $mensagem;
        $data->desconto1 = $desconto;
        $data->desconto2 = $desconto;
        $data->desconto3 = $desconto;
        $data->multa = $multa;
        $data->mora = $mora;

        return $data;
    }

}
