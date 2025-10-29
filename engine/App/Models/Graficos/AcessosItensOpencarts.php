<?php

class AcessosItensOpencarts
{

    public function listarDadosAMF(AcessosItensOpenCartsVO $dados = null)
    {

        $obQuery = new QueryManager();

        $sqlFiltro = "
				SELECT
				p.descricao AS descproduto,
				p.referencia,
				i.datainclusao,
				i.horainclusao,
				i.quantidade,
				i.opencartnumber,
                i.ip,
                i.cep,
				coalesce( (SELECT nome FROM {$obQuery->getSchema("cadastros")} WHERE codcadastro = i.codcliente), 'anônimo') as cliente
				FROM {$obQuery->getSchema("itensopencart")} i
				LEFT JOIN {$obQuery->getSchema("produtos")} p ON p.codproduto = i.codproduto
				WHERE i.reciclar = false
				AND p.reciclar = false ";

        if (!empty($dados->datainicio)) {
            $sqlFiltro .= " AND i.datainclusao >= {$dados->datainicio} ";
        }

        if (!empty($dados->datafinal)) {
            $sqlFiltro .= " AND i.datainclusao <= {$dados->datafinal} ";
        }

        if (!empty($dados->ip)) {
            $sqlFiltro .= " AND i.ip = '{$dados->ip}' ";
        }

        if (!empty($dados->estagio)) {
            $sqlFiltro .= " AND i.estagio = {$dados->estagio} ";
        }

        if (!empty($dados->opencartnumber)) {
            $sqlFiltro .= " AND i.opencartnumber = '{$dados->opencartnumber}' ";
        }

        $sqlFiltro .= " ORDER BY i.datainclusao DESC, i.horainclusao DESC, i.opencartnumber ASC  ";

        //throw new Exception($sqlFiltro);

        $obQuery->selectDados($sqlFiltro);

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(AcessosItensOpenCartsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("itensopencart")}
									WHERE ip = '{$dados->ip}'
									AND opencartnumber = '{$dados->opencartnumber}' ");

        return $obQuery->getObjetoDados();
    }

}
