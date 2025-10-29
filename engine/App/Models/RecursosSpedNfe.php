<?php

class RecursosSpedNfe extends ADAO
{

    public function inserirDadosAMF(RecursosSpedNfeVO $dados)
    {

        $dados->mandatoryProp(array("codloja", "chavenfe", "tipo", "operacaofiscal"));

        // transmitir
        if ($dados->tipo == 1) {
            $spedNfe = new SpedNfe();
            $spedNfe->transmitir($dados);
            throw new SequenceException("Transmissão executada, verifique as mensagens.");
        }

        // consulta
        if ($dados->tipo == 4) {
            $spedNfe = new SpedNfe();
            $spedNfe->consultar($dados);
            throw new SequenceException("Nota consultada, verifique os logs.");
        }

        // cancelamento
        if ($dados->tipo == 5) {
            $spedNfe = new SpedNfe();
            $spedNfe->cancelar($dados);
            throw new SequenceException("Cancelamento enviado, verifique os logs.");
        }

        // assinar xml
        if ($dados->tipo == 6) {
            $spedNfe = new SpedNfe();
            $spedNfe->assinar($dados);
            $spedNfe->validar($dados);
            throw new SequenceException("XML Assinado, verifique os logs");
        }

        // enviar
        if ($dados->tipo == 8) {
            try {
                $spedNfe = new SpedNfe();
                $spedNfe->sendMail($dados);
                throw new SequenceException("E-mail da nota {$dados->chavenfe} enviado com sucesso.");
            } catch (SequenceException $e) {
                throw new SequenceException($e->getMessage());
            }
        }

    }

    /**
     * Metodo que executa processo de:
     * Assinatura
     * Validaçao
     * Transmissao
     * Consulta
     * Envio
     **/
    public function automatizarTransmissao()
    {

        /**
         * Lista todos os registro pendentes do SPED
         */

        $_spedNfe_pendente = new SpedNfe();
        $_spedNfe_pendente->getPendenteAutorizacao();

        if ($_spedNfe_pendente->getCount() == 0) {
            throw new SequenceException("Nao houve notas para transmitir");

        }

        for ($i = 0; $i < $_spedNfe_pendente->getCount(); $i++) {

            $recursosSpedNfeVO = new RecursosSpedNfeVO();
            $recursosSpedNfeVO->codloja = $_spedNfe_pendente->get('codloja');
            $recursosSpedNfeVO->chavenfe = $_spedNfe_pendente->get('chavenfe');
            $recursosSpedNfeVO->operacaofiscal = $_spedNfe_pendente->get('operacaofiscal');

            if ($_spedNfe_pendente->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFE) {

                /**
                 * Assina e valida
                 */

                $recursosSpedNfeVO->tipo = 6;
                $this->inserirDadosAMF($recursosSpedNfeVO);

                /**
                 * Transmitir $i
                 */
                $mensagensSpedNfeVO = new MensagensSpedNfeVO();
                $mensagensSpedNfeVO->chavenfe = $_spedNfe_pendente->getItemNew('chavenfe', $i);
                $mensagensSpedNfeVO->status = '103';

                // check se existe status 103, se nao houver recibo
                // entao executa  transmissao
                $mensagensSpedNfe = new MensagensSpedNfe();

                if (!$mensagensSpedNfe->checkStatusMessNfe($mensagensSpedNfeVO)) {

                    $recursosSpedNfeVO->tipo = 1;
                    $this->inserirDadosAMF($recursosSpedNfeVO);

                }

                /**
                 * Consulta $i
                 */
                $mensagensSpedNfeVO = new MensagensSpedNfeVO();
                $mensagensSpedNfeVO->chavenfe = $_spedNfe_pendente->getItemNew('chavenfe', $i);
                $mensagensSpedNfeVO->status = '103';

                // check se existe status 103, se houver recibo
                // entao executa  consulta
                $mensagensSpedNfe = new MensagensSpedNfe();

                if ($mensagensSpedNfe->checkStatusMessNfe($mensagensSpedNfeVO)) {

                    $recursosSpedNfeVO->tipo = 4;

                    $this->inserirDadosAMF($recursosSpedNfeVO);

                }

                /**
                 * Checka autorizacao  para envio de email $i
                 */
                $mensagensSpedNfeVO = new MensagensSpedNfeVO();
                $mensagensSpedNfeVO->chavenfe = $_spedNfe_pendente->getItemNew('chavenfe', $i);
                $mensagensSpedNfeVO->status = '100';

                // check se existe status 100, se houver recibo
                // entao executa  consulta
                $mensagensSpedNfe = new MensagensSpedNfe();

                if ($mensagensSpedNfe->checkStatusMessNfe($mensagensSpedNfeVO)) {

                    $recursosSpedNfeVO->tipo = 8;

                    $this->inserirDadosAMF($recursosSpedNfeVO);

                }

            }

            if ($_spedNfe_pendente->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFSE) {


                /**
                 * Assinar
                 */
                try {
                    $recursosSpedNfeVO->tipo = 6;
                    $this->inserirDadosAMF($recursosSpedNfeVO);
                } catch (SequenceException $e) {

                }

                /**
                 * Transmitir
                 */
                try {
                    $recursosSpedNfeVO->tipo = 1;
                    $this->inserirDadosAMF($recursosSpedNfeVO);
                } catch (SequenceException $e) {

                }

                /**
                 * Consultar
                 */
                // try {
                //     $recursosSpedNfeVO->tipo = 4;
                //     $this->inserirDadosAMF($recursosSpedNfeVO);
                // } catch (SequenceException $e) {

                // }

                /**
                 * Send mail
                 */
                try {
                    $recursosSpedNfeVO->tipo = 8;
                    $this->inserirDadosAMF($recursosSpedNfeVO);
                } catch (SequenceException $e) {

                }

            }
        }

    }

}
