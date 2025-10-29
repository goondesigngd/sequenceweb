<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'fotoscadastros';
$campoChave = 'codfotocadastro';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codcadastro 	INTEGER NULL,
			fotogd	 		CHARACTER VARYING(250) NULL,
			fotopq	 		CHARACTER VARYING(250) NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codpublicacao INTEGER NULL 
	");

// $sqlInsert = ( boolean ) criaTabelas("
//  delete from {$obQuery->getSchema('fotoscadastros')}  where codfotocadastro in (
//  select f.codfotocadastro from {$obQuery->getSchema('fotoscadastros')} f where f.codpublicacao
//  not in ( select codpublicacao from {$obQuery->getSchema('publicacoes')} )
//  and f.codpublicacao is not null) ");

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "publicacoes", "codpublicacao", "codpublicacao", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codproduto INTEGER NULL 
	");

// $sqlInsert = ( boolean ) criaTabelas("
//  delete from {$obQuery->getSchema('fotoscadastros')} where codfotocadastro in (
//  select f.codfotocadastro from {$obQuery->getSchema('fotoscadastros')} f where f.codproduto
//  not in (select codproduto from {$obQuery->getSchema('produtos')} )
//  and f.codproduto is not null) ");

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN importado SMALLINT NULL DEFAULT 0
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN fotocapa SMALLINT NULL DEFAULT 0
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codnewsletter INTEGER NULL
	");

// $sqlInsert = ( boolean ) criaTabelas("
// 			 delete from {$obQuery->getSchema('fotoscadastros')} where codfotocadastro in (
// 			 select f.codfotocadastro from {$obQuery->getSchema('fotoscadastros')} f where f.codnewsletter
// 			 not in ( select codnewsletter from {$obQuery->getSchema('newsletters')} )
// 			 and f.codnewsletter is not null) ");

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "newsletters", "codnewsletter", "codnewsletter", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codnotificacao INTEGER NULL
	");

// $sqlInsert = ( boolean ) criaTabelas("
// 			 delete from {$obQuery->getSchema('fotoscadastros')} where codfotocadastro in (
// 			 select f.codfotocadastro from {$obQuery->getSchema('fotoscadastros')} f where f.codnotificacao
// 			 not in ( select codnotificacao from {$obQuery->getSchema('notificacoes')} )
// 			 and f.codnotificacao is not null) ");

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "notificacoes", "codnotificacao", "codnotificacao", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codloja INTEGER NULL
	");

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codevento INTEGER NULL
	");

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "eventos", "codevento", "codevento", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN nome CHARACTER VARYING(250) NULL
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN title CHARACTER VARYING(250) NULL
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN coddiretivaconversao INTEGER NULL
	");

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "diretivasconversoes", "coddiretivaconversao", "coddiretivaconversao", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codcheckinmercadoria INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "checkinmercadorias", "codcheckinmercadoria", "codcheckinmercadoria", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codfornecedor INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codfornecedor", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codlead INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "leads", "codlead", "codlead", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN ordem INTEGER NOT NULL DEFAULT 0 ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codusuario INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "usuarios", "codusuario", "codusuario", "CASCADE", "CASCADE", $obQuery);
