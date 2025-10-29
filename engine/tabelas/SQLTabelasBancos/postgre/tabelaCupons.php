<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'cupons';
$campoChave = 'codcupom';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codloja			  INTEGER NULL,
			cupom	 		    CHARACTER VARYING NULL,
			descricao	 	  CHARACTER VARYING NULL,
			inativar		  BOOLEAN NOT NULL DEFAULT false,
			reciclar		  BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// Limite por cupons utilizado
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN opcaodesconto  SMALLINT NOT NULL DEFAULT 0
");

// Limite por cupons utilizado
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN limiteporcupom  SMALLINT NOT NULL DEFAULT 0
");

// Limite por pedido de vendas
// $sqlInsert = (boolean) criaTabelas("
//             ALTER TABLE {$obQuery->getSchema($nomeTabela)}
//             ADD COLUMN limiteporpedido  SMALLINT NOT NULL DEFAULT 0
// ");

// Limite por pedido de vendas
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN limiteporcliente  SMALLINT NOT NULL DEFAULT 0
");

// Valor (R$ / %)
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN valor DOUBLE PRECISION NULL
");

// Valor (R$ / %)
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN valorminimo DOUBLE PRECISION NULL
");

//
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN datavalidadeinicio DATE NULL
");

//
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN horavalidadeinicio TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
");

//
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN datavalidadefim DATE NULL
");

//
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN horavalidadefim TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
");
