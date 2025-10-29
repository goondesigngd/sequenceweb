<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'motivosunsubscribeemail';
$campoChave = 'codmotivounsubscribemail';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)} (
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING(100) NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true,
			hash	 		CHARACTER VARYING NULL
			)
			WITH (
			  OIDS=FALSE
			);
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

if ($sqlCriaTabela) {
	inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (descricao, reciclar)
			VALUES ('Simplesmente não quero mais receber e-mails.',false),
				   ('Recebo muitos e-mails deste site.',false),
				   ('Nada do meu interesse.',false),
				   ('Gosto dos e-mails, mas não posso receber mais.',false),
				   ('Outros motivos.',false)
				   
		");
}