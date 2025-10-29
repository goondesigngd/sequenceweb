<?php

class CaracteristicasProdutos extends ADAO
{

    public function listarDadosAMF(CaracteristicasProdutosVO $dados)
    {

        if (empty($dados->codcaracteristicaproduto)) {
            $dados->mandatoryProp(array("codproduto"));
        }

        $this->sql = " SELECT
					p.*,
					pa.*
					FROM {$this->getSchema("caracteristicasprodutos")} pa
					INNER JOIN {$this->getSchema("publicacoes")} p  ON p.codpublicacao = pa.codpublicacao
					WHERE pa.reciclar = false
					AND p.reciclar = false ";

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pa.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codpublicacao)) {
            $this->sql .= " AND pa.codpublicacao = {$dados->codpublicacao} ";
        }

        if (!empty($dados->codcaracteristicaproduto)) {
            $this->sql .= " AND pa.codcaracteristicaproduto = {$dados->codcaracteristicaproduto} ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT " . $dados->limite;
        }

        $this->sql .= " ORDER BY pa.codcaracteristicaproduto ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function listToServices(CaracteristicasProdutosVO $dados = null)
    {

        $this->sql = " SELECT
					p.*,
					pa.*
					FROM {$this->getSchema("caracteristicasprodutos")} pa
					INNER JOIN {$this->getSchema("publicacoes")} p  ON p.codpublicacao = pa.codpublicacao
					WHERE pa.reciclar = false
					AND p.reciclar = false ";

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pa.codproduto = {$dados->codproduto} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND p.codpublicacao = 0 ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT " . $dados->limite;
        }

        $this->sql .= " ORDER BY pa.codcaracteristicaproduto ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(CaracteristicasProdutosVO $dados)
    {

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("caracteristicasprodutos"));
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto);
        $obQuery->setFieldAndValue("codpublicacao", null);

        $obQuery->setReturningFields(array("codcaracteristicaproduto"), array("proximocodigo"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(CaracteristicasProdutosVO $dados)
    {
        $this->setTable($this->getSchema("caracteristicasprodutos"));
        //$this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpublicacao", $dados->codpublicacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("titulocaracteristica", $dados->titulocaracteristica, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("textocaracteristica", $dados->textocaracteristica, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcaracteristicaproduto", $dados->codcaracteristicaproduto, QueryManager::$tipo_number);
        $this->update($this->getPreparedUpdateStatement());
    }

    public function deletarDadosAMF(CaracteristicasProdutosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("caracteristicasprodutos")}
								WHERE codcaracteristicaproduto = {$dados->codcaracteristicaproduto} ");
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(CaracteristicasProdutosVO $dados)
    {
        if (empty($dados->codcaracteristicaproduto)) {
            $dados->codcaracteristicaproduto = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codcaracteristicaproduto", "codproduto", "codpublicacao"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(CaracteristicasProdutosVO $dados)
    {
        $dados->mandatoryProp(array("codcaracteristicaproduto"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("caracteristicasprodutos")}
									WHERE codcaracteristicaproduto = {$dados->codcaracteristicaproduto} ");

    }

}
