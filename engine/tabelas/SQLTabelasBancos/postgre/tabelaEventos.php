<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'eventos';
$campoChave = 'codevento';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codloja                 INTEGER NULL,
			titulo	      			CHARACTER VARYING NULL,
			texto                   CHARACTER VARYING NULL,
			codtabelagenerica       INTEGER NULL,
			campochave       		INTEGER NULL,
			datainicio           	DATE NULL,
            horainicio  			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
            datatermino             DATE NULL,
            horatermino 			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			datainiciocredenciamento           	DATE NULL,            
            dataterminocredenciamento           DATE NULL,            
            emailnotificacao 		CHARACTER VARYING(250) NULL,
            enviaemail 				BOOLEAN NOT NULL DEFAULT false,
            redirect 				TEXT NULL,
            aceitartermo			BOOLEAN NOT NULL DEFAULT false,
            textotermo             	TEXT NULL,
            hash  					CHARACTER VARYING NULL,
            youtube             	TEXT NULL,
			inativar				BOOLEAN NOT NULL DEFAULT false,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "tabelasgenericas", "codtabelagenerica", "codtabelagenerica", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "campostabelasgenericas", "campochave", "codtabelagenerica", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codpagina INTEGER NULL
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN marcarecaptcha BOOLEAN NOT NULL DEFAULT false
");

// campos utilizados para somar e levar valores ao gateway de pagamento
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN coderecaptcha TEXT NULL
	");

// campos utilizados para somar e levar valores ao gateway de pagamento
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN camposgenericosvalores TEXT NULL
	");

// descontinuado, nem chegamos a utilizar
// $sqlInsert = ( boolean ) criaTabelas("
// ALTER TABLE {$obQuery->getSchema($nomeTabela)}
// ADD COLUMN camposgenericosdados TEXT NULL
// ");

// campos utilizados para apontar os emails de callback
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN camposemails TEXT NULL
	");

// campos utilizados para apontas os emails de callback
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericonome CHARACTER VARYING NULL
	");

// campos utilizados para cadastro de emails marketing
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN camposgenericosemailsnews TEXT NULL
	");

//pagseguro, mercadopago
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN gateway CHARACTER VARYING NULL 
");

// redireciona depois do pagamento
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN redirecionapospagamento TEXT NULL 
");

// dados do vendedor para gateway de pagametno
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN mailvendedor CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN tokenvendedor CHARACTER VARYING NULL 
");

// dados do comprador para gateway de pagametno
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericoemailcomp CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericonomecomp CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericodoccomp CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericofonecomp CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericoendcomp CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericonumendcomp CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericocomplemcomp CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericocepcomp CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericobairrocomp CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN camposgenericoscidadecomp CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericoestadocomp CHARACTER VARYING NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN campogenericopaiscomp CHARACTER VARYING NULL 
");
