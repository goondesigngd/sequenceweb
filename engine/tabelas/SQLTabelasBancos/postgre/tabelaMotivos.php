<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'motivos';
$campoChave = 'codmotivo';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)} (
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING(100) NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

if ($sqlCriaTabela) {
	inputDadosIniciaisPG ( "
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (descricao, reciclar)
			VALUES ('Fechou com Dellanno',false),
				   ('Fechou com Finger',false),
				   ('Fechou com New',false),
				   ('Fechou com Todeschinni',false),
				   ('Fechou com Florence',false),
				   ('Fechou com Favo',false),
				   ('Fechou com Criare',false),
				   ('Fechou com Marel',false),
				   ('Fechou com Celmar',false),
				   ('Fechou com Favorita',false),
				   ('Fechou com Italinea',false),
				   ('Fechou com SCA',false),
				   ('Fechou com Evviva Bertolini',false),
				   ('Fechou com Manfroi',false),
				   ('Fechou com Unna',false),
				   ('Fechou com Herval',false),
				   ('Fechou com MultMoveis',false),
				   ('Fechou com Formaplas',false),
				   ('Fechou com Bontempo',false),
				   ('Fechou com Roma',false),
				   ('Fechou com Lacca',false),
				   ('Fechou com 3L',false),
				   ('Fechou com Marcato',false),
				   ('Fechou com Rudnick',false),
				   ('Fechou com Sandrin',false),
				   ('Fechou com Marcenaria',false),
				   ('Fechou com Seletta',false),
				   ('Fechou com Portiere',false),
				   ('Fechou com Duocasa',false),
				   ('Fechou com Simonetto',false),
				   ('Fechou com Adesso',false),
				   ('Fechou com Idelli',false),
				   ('Fechou com Romanzza',false),
				   ('Fechou com Arvy',false),
				   ('Fechou com Evo',false),
				   ('Fechou com Cenci',false),
				   ('Fechou com Difratelli',false),
				   ('Fechou com Eko',false),
				   ('Fechou com if',false),
				   ('Fechou com Bartzen',false),
				   ('Desistencia',false)
		" );
}