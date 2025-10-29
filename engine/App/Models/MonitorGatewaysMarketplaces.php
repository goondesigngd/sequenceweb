<?php

class MonitorGatewaysMarketplaces extends ADAO
{

    public function getAll(MonitorGatewaysMarketplacesVO $dados = null)
    {

        $sql = " SELECT
        gm.codgatewaymarketplace as id,
        gm.descricao as gateway,
        gm.*,
        (SELECT COUNT(codprodutomarketplace) FROM {$this->getSchema("produtosmarketplaces")} where codgatewaymarketplace = gm.codgatewaymarketplace AND inativar=false ) as qtdatribuido,
        (SELECT COUNT(codprodutomarketplace) FROM {$this->getSchema("produtosmarketplaces")} where codgatewaymarketplace = gm.codgatewaymarketplace AND inativar=false AND mensagem ilike '%aguardando%' ) as qtdaguardando,
        (SELECT COUNT(codprodutomarketplace) FROM {$this->getSchema("produtosmarketplaces")} where codgatewaymarketplace = gm.codgatewaymarketplace AND inativar=false AND mensagem ilike '%falha%' ) as qtdfalha
        ";

        $sql .= $this->getFilter($dados);

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY descricao ASC";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function countData(MonitorGatewaysMarketplacesVO $dados = null)
    {
        $sql = "SELECT COUNT(gm.codgatewaymarketplace) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getFilter(MonitorGatewaysMarketplacesVO $dados = null)
    {

        $sql = "  FROM {$this->getSchema("gatewaymarketplace ")} gm
                        WHERE reciclar = false ";

        if (!empty($dados->codgatewaymarketplace)) {
            $sql .= " AND gm.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND gm.codgatewaymarketplace = {$dados->id} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND gm.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||gm.descricao||' '))
			ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        $sql .= " AND (select count(codpermissaomarketplace) FROM {$this->getSchema("concessoespermissoesmarketplace")}
                    WHERE gm.codgatewaymarketplace = codgatewaymarketplace
                    AND codpermissaomarketplace IN (4)
        ) = 0 ";

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        return $sql;

    }

}
