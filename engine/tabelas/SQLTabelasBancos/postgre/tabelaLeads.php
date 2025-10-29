<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'leads';
$campoChave = 'codlead';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			assunto	 		CHARACTER VARYING NULL,
			nomecontato	 	CHARACTER VARYING NULL,
			codcargo	 	INTEGER NULL,
			telefone	 	CHARACTER VARYING NULL,
			celular	 		CHARACTER VARYING NULL,
			email	 		CHARACTER VARYING NULL,
			nomeinstituicao	CHARACTER VARYING NULL,
			website	 		CHARACTER VARYING NULL,
			endereco	 	CHARACTER VARYING NULL,
			complemento	 	CHARACTER VARYING NULL,
			numero	 		CHARACTER VARYING NULL,
			bairro	 		CHARACTER VARYING NULL,
			codregiao	 	INTEGER NULL,
			codestado	 	INTEGER NULL,
			codcidade	 	INTEGER NULL,
			codpais	 		INTEGER NULL,
			cep	 			CHARACTER VARYING NULL,
			observacoes	 	TEXT NULL,
			codorigemlead	 		INTEGER NULL,
			codclassificacaolead	INTEGER NULL,
			codproprietariolead	 	INTEGER NULL,
			codstatuslead	 	INTEGER NULL,
			valorestimado 	DOUBLE PRECISION NULL,
			valordisponivel DOUBLE PRECISION NULL,
			datacadastro    DATE NULL,
			previsaocompra  DATE NULL,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cidades", "codcidade", "codcidade", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "estados", "codestado", "codestado", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "paises", "codpais", "codpais", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "regioes", "codregiao", "codregiao", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "classificacoesleads", "codclassificacaolead", "codclassificacaolead", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "statusleads", "codstatuslead", "codstatuslead", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "origensleads", "codorigemlead", "codorigemlead", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codproprietariolead", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codloja INTEGER  NULL ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codusuario INTEGER NULL ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "usuarios", "codusuario", "codusuario", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN cpf CHARACTER VARYING NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN cnpj CHARACTER VARYING NULL ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codcadastro INTEGER  NULL ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcadastro", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN tagsleads CHARACTER VARYING NULL");