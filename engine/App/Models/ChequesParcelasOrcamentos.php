<?php

class ChequesParcelasOrcamentos extends ADAO
{

    public function listarDadosAMF(ChequesParcelasOrcamentosVO $dados = null) {
        $this->sql = " SELECT cpo.*, b.descricao as banco FROM {$this->getSchema('chequesparcelasorcamentos')} cpo  
                        INNER JOIN {$this->getSchema('bancos')} b ON cpo.codbanco = b.codbanco 
                        WHERE codparcelaorcamento = {$dados->codparcelaorcamento}  ";
        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ChequesParcelasOrcamentosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codchequeparcelaorcamento) AS proximocodigo
												FROM {$obQuery->getSchema('chequesparcelasorcamentos')} c
												WHERE c.numerocheque is null
												AND codchequeparcelaorcamento is null
												AND c.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('chequesparcelasorcamentos')} (
            									codchequeparcelaorcamento, numerocheque)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codchequeparcelaorcamento),0)) AS proximocodigo
												FROM {$obQuery->getSchema('chequesparcelasorcamentos')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(ChequesParcelasOrcamentosVO $dados)
    {

        $obQuery = new QueryManager();

        $obQuery->updateDados("
									UPDATE {$obQuery->getSchema('chequesparcelasorcamentos')} SET
									codparcelaorcamento = {$dados->codparcelaorcamento},
									codbanco			= {$dados->codbanco},
									numeroparcela		= {$dados->numeroparcela},
									titular				= '{$dados->titular}',
									agencia				= '{$dados->agencia}',
									conta				= '{$dados->conta}',
									previsaocomp		= {$dados->previsaocomp},
									numerocheque		= '{$dados->numerocheque}',
									valor				= {$dados->valor}
									WHERE codchequeparcelaorcamento = {$dados->codchequeparcelaorcamento}
				");

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(ChequesParcelasOrcamentosVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados("
									DELETE FROM {$obQuery->getSchema('chequesparcelasorcamentos')}
									WHERE codchequeparcelaorcamento = {$dados->codchequeparcelaorcamento}
									AND codparcelaorcamento = {$dados->codparcelaorcamento}
									");
    }

    /**
     *
     * Os Chques das parcelas do or�amento tambem usam esta funcao;
     * Classe parcelas do or�amento;
     * @param unknown_type $dados
     */
    public function deletarChequeByCodParcela(ChequesParcelasOrcamentosVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados("
									DELETE FROM {$obQuery->getSchema('chequesparcelasorcamentos')}
									WHERE codparcelaorcamento = {$dados->codparcelaorcamento}
									");
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ChequesParcelasOrcamentosVO $dados) {
        if (empty($dados->codchequeparcelaorcamento)) {
            $dados->codchequeparcelaorcamento = $this->inserirDadosAMF($dados)->codchequeparcelaorcamento;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codchequeparcelaorcamento", "codparcelaorcamento"));

        $this->alterarDadosAMF($dados);

        return $dados->codchequeparcelaorcamento;

    }
    public function excluir(ChequesParcelasOrcamentosVO $dados) {
        $dados->mandatoryProp(array("codchequeparcelaorcamento"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("chequesparcelasorcamentos")}
									WHERE codchequeparcelaorcamento = {$dados->codchequeparcelaorcamento} ");
        //return $obQuery->getObjetoDados();
    }
}
