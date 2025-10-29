<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'paises';
$campoChave = 'codpais';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING NULL,
			codigoarea	 	INTEGER NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codigopaisbacen INTEGER NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ALTER COLUMN codigopaisbacen TYPE CHARACTER VARYING(10)
  ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN sigla CHARACTER VARYING(5) NULL
  ");

if ($sqlCriaTabela) {
    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (descricao, codigopaisbacen,sigla, reciclar)
			VALUES ('Brasil','1058','BR',false),
				   ('Argentina',null,'AR',false),
				   ('Paraguay',null,'PY',false),
				   ('Chile',null,'CL',false),
				   ('Mexico',null,'MX',false),
				   ('Peru',null,'PE',false),
				   ('Estados Unidos',null,'US',false),
				   ('Canada',null,'CA',false),
				   ('Uruguai',null,'UY',false),
				   ('Bolivia',null,'BO',false)
		");
}
