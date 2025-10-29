<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'opcoesrespostapesquisa';
$campoChave = 'codopcaorespostapesquisa';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codperguntapesquisa	    INTEGER NULL,
			descricao               CHARACTER VARYING NULL,
			inativar				BOOLEAN NOT NULL DEFAULT false,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );
		
		

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "perguntaspesquisa", "codperguntapesquisa", "codperguntapesquisa", "CASCADE","CASCADE",$obQuery);


// cria o index da tabela
//$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codproduto", $obQuery);
		