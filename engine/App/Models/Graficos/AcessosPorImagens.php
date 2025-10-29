<?php

class AcessosPorImagens extends ADAO {

	public function listarDadosAMF(AcessosPorImagensVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = " select 1 as tipo,  
						max(fc.fotopq) as fotopq, 
						count(af.codfotocadastro) as qtd , 
						af.codfotocadastro ,
						max(pb.titulo) as titulo
						from {$obQuery->getSchema("analizerfiles")} af 
						inner join {$obQuery->getSchema("fotoscadastros")} fc ON fc.codfotocadastro = af.codfotocadastro 
						inner join {$obQuery->getSchema("publicacoes")} pb ON pb.codpublicacao = fc.codpublicacao
						WHERE 1=1  ";

		if (!empty($dados -> datainicio)) {
			$sqlFiltro .= " AND af.data >= {$dados->datainicio} ";
		}

		if (!empty($dados -> datafinal)) {
			$sqlFiltro .= " AND af.data <= {$dados->datafinal} ";
		}

		$sqlFiltro .= " group by af.codfotocadastro ";

		$sqlFiltro .= " 
			union all ( 
			select 
			2, 
			max(fc.fotopq) , 
			count(af.codfotocadastro) , 
			af.codfotocadastro ,
			max(pd.descricao) 
			from {$obQuery->getSchema("analizerfiles")} af 
			inner join {$obQuery->getSchema("fotoscadastros")} fc ON fc.codfotocadastro = af.codfotocadastro 
			inner join {$obQuery->getSchema("produtos")} pd ON pd.codproduto = fc.codproduto 
			WHERE 1=1 ";

		if (!empty($dados -> datainicio)) {
			$sqlFiltro .= " AND af.data >= {$dados->datainicio} ";
		}

		if (!empty($dados -> datafinal)) {
			$sqlFiltro .= " AND af.data <= {$dados->datafinal} ";
		}

		$sqlFiltro .= " group by af.codfotocadastro ) ";

		$sqlFiltro .= " order by qtd DESC ";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(AcessosPorImagensVO $dados) {

		if ($dados -> fonte != 2) {
			throw new SequenceException("Fonte incorreta utilizada para deletar registro de imagens");
		}

		$obQuery = new QueryManager();

		$sqlFiltro = "DELETE FROM {$obQuery->getSchema("analizerfiles")} 
                                    WHERE data >= {$dados->datainicio}
                                    AND  data <= {$dados->datafinal}";

		if (!empty($dados -> ip)) {
			$sqlFiltro .= " AND ip = '{$dados->ip}' ";
		}

		$obQuery -> deleteDados($sqlFiltro);

		return $obQuery -> getObjetoDados();

	}

}
