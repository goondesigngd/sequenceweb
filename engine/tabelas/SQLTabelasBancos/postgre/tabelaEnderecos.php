<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'enderecos';
$campoChave = 'codendereco';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codcadastro 			INTEGER NULL,
			tipoimovel 				SMALLINT NULL,
			descricaoimovel			CHARACTER VARYING(100) NULL,
			endereco 				CHARACTER VARYING(100) NULL,
			numero 					CHARACTER VARYING(50) NULL,
			complemento 			CHARACTER VARYING(100) NULL,
			cep 					CHARACTER VARYING(50) NULL,
			codpais 				INTEGER NULL,
			codestado 				INTEGER NULL,
			codcidade 				INTEGER NULL,
			codbairro 				INTEGER NULL,
			codregiao 				INTEGER NULL,
			horarioentregainicio 	TIME WITHOUT TIME ZONE NULL,
			horarioentregatermino 	TIME WITHOUT TIME ZONE NULL,
			horariomontageminicio 	TIME WITHOUT TIME ZONE NULL,
			horariomontagemtermino 	TIME WITHOUT TIME ZONE NULL,
			elevadoraltura 			DOUBLE PRECISION NULL,
			elevadorlargura 		DOUBLE PRECISION NULL,
			elevadorprofundidade 	DOUBLE PRECISION NULL,
			escadaaltura 			DOUBLE PRECISION NULL,
			escadalargura 			DOUBLE PRECISION NULL,
			inativar				BOOLEAN NOT NULL DEFAULT false,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN
			codedificio INTEGER NULL
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN latitude DOUBLE PRECISION NULL,
		ADD COLUMN longitude DOUBLE PRECISION NULL
");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "edificios", "codedificio", "codedificio", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "bairros", "codbairro", "codbairro", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cidades", "codcidade", "codcidade", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "estados", "codestado", "codestado", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "paises", "codpais", "codpais", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "regioes", "codregiao", "codregiao", "RESTRICT", "RESTRICT", $obQuery);

//$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} DROP CONSTRAINT enderecos_codcadastro_fkey CASCADE ");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcadastro", "codcadastro", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ALTER COLUMN complemento TYPE TEXT
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN adicional1 CHARACTER VARYING NULL
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN adicional2 CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN principal BOOLEAN NOT NULL DEFAULT false
");


$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN tipoendereco SMALLINT NULL DEFAULT 1
");
