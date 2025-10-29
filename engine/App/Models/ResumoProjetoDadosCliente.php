<?php

class ResumoProjetoDadosCliente {
	
	public function listarDadosAMF(OrcamentosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " 
				SELECT 
				p.codprojeto,
				c.*,
				d.numerodocumento 	AS cpf,
				drg.numerodocumento AS rg,
				drg.orgaoemissor	AS orgaoemissorrg,
				prof.descricao 		AS descprofissao,
				prof.descricao 		AS descprofissao,
				e.complemento,
				e.endereco,
				e.numero,
				e.tipoimovel,
				ed.nomeedificio 	AS nomeedificio,
				b.descricao 		AS descbairro,
				cid.descricao 		AS desccidade,
				es.descricao 		AS descestado,
				pa.descricao 		AS descpais,
				fc.telefone				
				FROM {$obQuery->getSchema('projetos')} p
				LEFT JOIN {$obQuery->getSchema('cadastros')}  c 		ON c.codcadastro 		= p.codcliente
				LEFT JOIN {$obQuery->getSchema('documentos')}  d 		ON c.codcadastro 		= d.codcadastro AND d.tipodocumento = 1
				LEFT JOIN {$obQuery->getSchema('documentos')}  drg 	ON c.codcadastro 		= drg.codcadastro AND drg.tipodocumento = 3
				LEFT JOIN {$obQuery->getSchema('profissoes')}  prof 	ON prof.codprofissao 	= c.codprofissao
				LEFT JOIN {$obQuery->getSchema('enderecos')}  e 		ON e.codendereco 		= p.codendereco
				LEFT JOIN {$obQuery->getSchema('edificios')}  ed 		ON ed.codedificio 		= e.codedificio
				LEFT JOIN {$obQuery->getSchema('bairros')}  b 		ON b.codbairro 			= e.codbairro
				LEFT JOIN {$obQuery->getSchema('cidades')}  cid 		ON cid.codcidade 		= e.codcidade
				LEFT JOIN {$obQuery->getSchema('estados')}  es 		ON es.codestado 		= e.codestado
				LEFT JOIN {$obQuery->getSchema('paises')}  pa 		ON pa.codpais 			= e.codpais
				LEFT JOIN {$obQuery->getSchema('formascontatos')}  fc ON fc.codcadastro 	= c.codcadastro		
				WHERE p.codprojeto = {$dados->codprojeto}
				LIMIT 1 " );
		
		return $obQuery->getObjetoDados ();
	}
}