<?php

class RegrasPedidoVendas extends ADAO
{

    const OPCAO_DESC_PERCENTUAL_FRETE = 1;
    const OPCAO_DESC_PERCENTUAL_PEDIDO = 2;
    const OPCAO_CONDICOES_ESPECIAIS_PAGAMENTO = 3;

    public function listarDadosAMF(RegrasPedidoVendasVO $dados = null)
    {

        $sql = " SELECT
				 *
				 FROM  {$this->getSchema('regraspedidovendas')}
				 WHERE reciclar = false ";

        if (!empty($dados->codregrapedidovenda)) {
            $sql .= " AND codregrapedidovenda = {$dados->codregrapedidovenda} ";
        }

        $sql .= " ORDER BY codregrapedidovenda ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(RegrasPedidoVendasVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("regraspedidovendas")}
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Check if rule exists, and it is avaiabled to be used
     */
    public function validateRule(RegrasPedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("acao"));

        $sql = " SELECT  *
						FROM {$this->getSchema("regraspedidovendas")}
						WHERE inativar = false
						AND reciclar = false
						AND acao = {$dados->acao}
                        AND coalesce((current_date+current_time)
                                BETWEEN cast(datavalidadeinicio+horavalidadeinicio as timestamp)
                                AND cast(datavalidadefim+horavalidadefim as timestamp),false) ";

        if (!empty($dados->valorminimo)) {
            $sql .= " AND valorminimo < {$dados->valorminimo} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND (codloja = {$dados->codloja} OR codloja IS NULL)";
        }

        parent::select($sql);

        //throw new SequenceException($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(RegrasPedidoVendasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codregrapedidovenda) AS proximocodigo
												FROM {$obQuery->getSchema('regraspedidovendas')} a
												WHERE a.acao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  {$obQuery->getSchema('regraspedidovendas')}(
            									codregrapedidovenda, acao)
    											VALUES (null,0) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codregrapedidovenda),0)) AS proximocodigo
												FROM  {$obQuery->getSchema('regraspedidovendas')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(RegrasPedidoVendasVO $dados)
    {

        $this->setTable($this->getSchema("regraspedidovendas"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("acao", $dados->acao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorminimo", $dados->valorminimo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datavalidadeinicio", $dados->datavalidadeinicio, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horavalidadeinicio", $dados->horavalidadeinicio, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("datavalidadefim", $dados->datavalidadefim, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horavalidadefim", $dados->horavalidadefim, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("limiteporpedido", $dados->limiteporpedido, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codregrapedidovenda", $dados->codregrapedidovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(RegrasPedidoVendasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $RegrasPedidoVendasVO = new RegrasPedidoVendasVO();
                $RegrasPedidoVendasVO->codregrapedidovenda = $dados->selects[$i];
                $this->deleteRow($RegrasPedidoVendasVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function deleteRow(RegrasPedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codregrapedidovenda"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('regraspedidovendas')}
									WHERE codregrapedidovenda = {$dados->codregrapedidovenda} ");

    }

    // Smart insert
    public function insertNew(RegrasPedidoVendasVO $dados)
    {

        if (empty($dados->codregrapedidovenda)) {
            $dados->codregrapedidovenda = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("acao"));

        $this->alterarDadosAMF($dados);

    }

}
