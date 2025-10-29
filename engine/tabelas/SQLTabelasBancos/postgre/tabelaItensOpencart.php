<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'itensopencart';
$campoChave = 'coditenopencart';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			opencartnumber 			CHARACTER VARYING(200) NULL,
			codproduto 				INTEGER NULL,
			quantidade 				DOUBLE PRECISION NULL,
			descricao 				CHARACTER VARYING(250) NULL,
			referencia 				CHARACTER VARYING(50) NULL,
			datainclusao    		DATE NULL,
			horainclusao 			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			estagio 				SMALLINT NULL DEFAULT 1,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);

//$sqlInsert = (boolean) createIndexPG($nomeTabela, "codpedidovenda", $obQuery);
$sqlInsert = (boolean) createIndexPG($nomeTabela, "codproduto", $obQuery);

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN ip CHARACTER VARYING(50) NULL
");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN codcliente INTEGER NULL
");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcliente", "codcadastro", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codloja  INTEGER NULL
    ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN cep CHARACTER VARYING(50) NULL
");
