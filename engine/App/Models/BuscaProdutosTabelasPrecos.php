<?php

class BuscaProdutosTabelasPrecos extends ADAO
{

    public function listarDadosAMF(ProdutosTabelasPrecosVO $dados = null)
    {

        $obQuery = new QueryManager();

        $sqlFiltro = " SELECT
					ptp.*,
					p.descricao AS descproduto,
					p.saldoestoque,
					tp.descricao AS desctabela
					from {$obQuery->getSchema("produtostabelasprecos")} ptp
					left join {$obQuery->getSchema("produtos")} p ON ptp.codproduto = p.codproduto
					left join {$obQuery->getSchema("tabelasprecos")} tp ON tp.codtabelapreco = ptp.codtabelapreco
					WHERE p.reciclar = false
					AND ptp.reciclar = false
					AND tp.reciclar = false ";

        if ($dados->produtosVO && $dados->produtosVO->codproduto) {
            $sqlFiltro .= " AND ptp.codproduto = {$dados->produtosVO->codproduto} ";
        }

        if ($dados->produtosVO && $dados->produtosVO->descricao) {
            $sqlFiltro .= " AND p.descricao ilike '%{$dados->produtosVO->descricao}%' ";
        }

        if ($dados->produtosVO && $dados->produtosVO->codigobarra) {
            $sqlFiltro .= " AND p.codigobarra ilike '%{$dados->produtosVO->codigobarra}%' ";
        }

        if ($dados->tabelasPrecosVO && $dados->tabelasPrecosVO->codtabelapreco) {
            $sqlFiltro .= " AND ptp.codtabelapreco = {$dados->tabelasPrecosVO->codtabelapreco} ";
        }

        if ($dados->codloja) {
            $sqlFiltro .= " AND ptp.codloja = {$dados->codloja} ";
        }

        $sqlFiltro .= " LIMIT " . $dados->limite;

        $obErro = new GeraLogErro();
        $obErro->setErrorBanco(true);
        $obErro->setErrorDescricao("Erro de SQL:", __FILE__, __LINE__, $sqlFiltro);
        $obErro->executaLogErros();

        $obQuery->selectDados($sqlFiltro);

        return $obQuery->getObjetoDados();
    }

}
