<?php

class AcessosIps {

	public function listarDadosAMF(AcessosIpsVO $dados = null) {

		/* RETORNA O IPS DO ANALYZER LINKS */

		if ($dados -> fonte == 1) {

			$obQuery = new QueryManager();

			$sqlFiltro = " select 
					ip, 
					max(data) as data, 
					count(ip) as qtd 
					from {$obQuery->getSchema("analizerlinks")} 
					WHERE 1=1 ";

			if (!empty($dados -> datainicio)) {
				$sqlFiltro .= " AND data >= {$dados->datainicio} ";
			}

			if (!empty($dados -> datafinal)) {
				$sqlFiltro .= " AND data <= {$dados->datafinal} ";
			}

			$sqlFiltro .= " group by ip 
						order by data ASC ";

			$obQuery -> selectDados($sqlFiltro);

			return $obQuery -> getObjetoDados();
		}

		/* RETORNA O IPS DO ANALYZER FILES */

		if ($dados -> fonte == 2) {

			$obQuery = new QueryManager();

			$sqlFiltro = " select 
					ip, 
					max(data) as data, 
					count(ip) as qtd 
					from {$obQuery->getSchema("analizerfiles")} 
					WHERE 1=1 ";

			if (!empty($dados -> datainicio)) {
				$sqlFiltro .= " AND data >= {$dados->datainicio} ";
			}

			if (!empty($dados -> datafinal)) {
				$sqlFiltro .= " AND data <= {$dados->datafinal} ";
			}

			$sqlFiltro .= " group by ip 
						order by data ASC ";

			$obQuery -> selectDados($sqlFiltro);

			return $obQuery -> getObjetoDados();
		}

		throw new SequenceException("as");

	}

}
