<?php

class SolicitacoesCompra extends ADAO {
	
	public function listarDadosAMF(SolicitacoesCompraVO $dados = null) {
		$this->sql = " SELECT sc.codsolicitacaocompra as id, 
                        (SELECT l.razao FROM {$this->getSchema('lojas')} l WHERE sc.codloja = l.codloja AND reciclar = false  LIMIT 1) AS loja,
                        (SELECT c.nome FROM {$this->getSchema('cadastros')} c WHERE sc.codcliente = c.codcadastro AND reciclar = false LIMIT 1) AS cliente, 
                        (SELECT count(ppc.*) FROM {$this->getSchema('produtospedidocompras')} ppc WHERE sc.codsolicitacaocompra = ppc.codsolicitacaocompra) AS qtdpedidos, 
                        sc.* 
                        FROM {$this->getSchema('solicitacoescompra')} sc 
                        WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND sc.codsolicitacaocompra = {$dados->id} ";
        }

        if (!empty($dados->codsolicitacaocompra)) {
            $this->sql .= " AND sc.codsolicitacaocompra = {$dados->codsolicitacaocompra} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND sc.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND sc.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND sc.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->datasolicitacaoinicial)) {
            $this->sql .= " AND sc.datasolicitacao >= '{$dados->datasolicitacaoinicial}' ";
        }

        if (!empty($dados->datasolicitacaofinal)) {
            $this->sql .= " AND sc.datasolicitacao <= '{$dados->datasolicitacaofinal}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY sc.datasolicitacao DESC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
	}
	
	public function inserirDadosAMF(SolicitacoesCompraVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codsolicitacaocompra) AS proximocodigo FROM {$obQuery->getSchema('solicitacoescompra')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('solicitacoescompra')}(codsolicitacaocompra, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codsolicitacaocompra),0)) AS proximocodigo FROM {$obQuery->getSchema('solicitacoescompra')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(SolicitacoesCompraVO $dados) {
        $this->setTable($this->getSchema("solicitacoescompra"));
        
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datasolicitacao", $dados->datasolicitacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("cor", $dados->cor, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tamanho", $dados->tamanho, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorunitario", $dados->valorunitario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("marca", $dados->marca, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("linkreferencia", $dados->linkreferencia, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codsolicitacaocompra", $dados->codsolicitacaocompra, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(SolicitacoesCompraVO $dados) {
        if (empty($dados->codsolicitacaocompra)) {
            $dados->codsolicitacaocompra = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(["codloja", "codcliente", "descricao", "datasolicitacao", "codsolicitacaocompra"]);

        $this->alterarDadosAMF($dados);

        return $dados->codsolicitacaocompra;
    }

    public function excluir(SolicitacoesCompraVO $dados) {
        $dados->mandatoryProp(["codsolicitacaocompra"]);
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("solicitacoescompra")} WHERE codsolicitacaocompra = {$dados->codsolicitacaocompra} ");
    }

    public function countData(SolicitacoesCompraVO $dados = null) {
        $this->sql = "SELECT count(sc.codsolicitacaocompra) FROM {$this->getSchema("solicitacoescompra")} sc WHERE 1=1 ";

        if (!empty($dados->codsolicitacaocompra)) {
            $this->sql .= " AND sc.codsolicitacaocompra = {$dados->codsolicitacaocompra} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND sc.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND sc.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND sc.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->datasolicitacaoinicial)) {
            $this->sql .= " AND sc.datasolicitacao >= '{$dados->datasolicitacaoinicial}' ";
        }

        if (!empty($dados->datasolicitacaofinal)) {
            $this->sql .= " AND sc.datasolicitacao <= '{$dados->datasolicitacaofinal}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
	
	public function listarDadosToApi(SolicitacoesCompraVO $dados = null) {
		$this->sql = " SELECT sc.codsolicitacaocompra as id, 
                        (SELECT l.razao FROM {$this->getSchema('lojas')} l WHERE sc.codloja = l.codloja AND reciclar = false  LIMIT 1) AS loja,
		 		        (SELECT c.nome FROM {$this->getSchema('cadastros')} c WHERE sc.codcliente = c.codcadastro AND reciclar = false LIMIT 1) AS cliente, 
                        (SELECT count(ppc.*) FROM {$this->getSchema('produtospedidocompras')} ppc WHERE sc.codsolicitacaocompra = ppc.codsolicitacaocompra) AS qtdpedidos, 
                        sc.codcliente,  
                        sc.descricao,  
                        sc.datasolicitacao,  
                        sc.cor,  
                        sc.tamanho,  
                        sc.quantidade,  
                        sc.valorunitario,  
                        sc.valortotal,  
                        sc.observacoes,  
                        sc.marca,  
                        sc.linkreferencia 
                        FROM {$this->getSchema('solicitacoescompra')} sc 
                        WHERE (SELECT count(ppc.*) FROM {$this->getSchema('produtospedidocompras')} ppc WHERE sc.codsolicitacaocompra = ppc.codsolicitacaocompra) <= 0 ";

        if (!empty($dados->codsolicitacaocompra)) {
            $this->sql .= " AND sc.codsolicitacaocompra = {$dados->codsolicitacaocompra} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND sc.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND sc.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND sc.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->datasolicitacaoinicial)) {
            $this->sql .= " AND sc.datasolicitacao >= '{$dados->datasolicitacaoinicial}' ";
        }

        if (!empty($dados->datasolicitacaofinal)) {
            $this->sql .= " AND sc.datasolicitacao <= '{$dados->datasolicitacaofinal}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY sc.datasolicitacao DESC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
	}

    public function countDataToApi(SolicitacoesCompraVO $dados = null) {
        $this->sql = "SELECT count(sc.codsolicitacaocompra) FROM {$this->getSchema("solicitacoescompra")} sc WHERE (SELECT count(ppc.*) FROM {$this->getSchema('produtospedidocompras')} ppc WHERE sc.codsolicitacaocompra = ppc.codsolicitacaocompra) <= 0 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND sc.codsolicitacaocompra = {$dados->id} ";
        }

        if (!empty($dados->codsolicitacaocompra)) {
            $this->sql .= " AND sc.codsolicitacaocompra = {$dados->codsolicitacaocompra} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND sc.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND sc.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND sc.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->datasolicitacaoinicial)) {
            $this->sql .= " AND sc.datasolicitacao >= '{$dados->datasolicitacaoinicial}' ";
        }

        if (!empty($dados->datasolicitacaofinal)) {
            $this->sql .= " AND sc.datasolicitacao <= '{$dados->datasolicitacaofinal}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function insertNewApi(SolicitacoesCompraVO $dados) {
        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codsolicitacaocompra)) {
            $dados->codsolicitacaocompra = $this->inserirDadosAMF($dados)->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;
        }

        $dados->mandatoryProp(["codloja", "codcliente", "descricao", "datasolicitacao"]);

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados;
    }

}