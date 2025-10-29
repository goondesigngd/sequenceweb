<?php

class AcessosIpsOpenCart extends AcessosAVO {

	public function listarDadosAMF(AcessosIpsVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = " select 
					coalesce(ip,'nao consta') as ip, 
					max(datainclusao) as datainclusao, 
					count(ip) as qtd 
					from {$obQuery->getSchema("itensopencart")} 
					WHERE reciclar = false ";

		if (!empty($dados -> datainicio)) {
			$sqlFiltro .= " AND datainclusao >= {$dados->datainicio} ";
		}

		if (!empty($dados -> datafinal)) {
			$sqlFiltro .= " AND datainclusao <= {$dados->datafinal} ";
		}

		$sqlFiltro .= " group by ip 
						order by datainclusao ASC ";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

}
