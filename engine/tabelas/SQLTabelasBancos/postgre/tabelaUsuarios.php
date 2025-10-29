<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'usuarios';
$campoChave = 'codusuario';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			nome 					CHARACTER VARYING(100),
  			usuario 				CHARACTER VARYING(20),
  			senha 					CHARACTER VARYING(20),
  			codlojamain 			INTEGER NULL,
  			codlojausuario 			INTEGER NULL,
			codcolaboradorpadrao 	INTEGER NULL,
  			email 					CHARACTER VARYING(100),
  			ultimoacesso 			DATE NULL,
  			inativar 				BOOLEAN DEFAULT false,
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
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN hora	TIME WITHOUT TIME ZONE NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN ipacesso	CHARACTER VARYING(100) NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN codcadastro INTEGER NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN coddashboard INTEGER NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN expiraacesso	DATE NULL
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "dashboards", "coddashboard", "coddashboard", "RESTRICT", "RESTRICT", $obQuery);

// cadastra uma nova loja, e vincula ao codigo no foca;
if ($sqlCriaTabela) {

    $util = new Utils();
    $pass = $util->encrypt('user');

    inputDadosIniciaisPG("
				INSERT INTO {$obQuery->getSchema($nomeTabela)}(
            	nome,
            	usuario,
            	senha,
            	codlojamain,
				codlojausuario,
            	reciclar
				)VALUES(
				'Initial User',
            	'user',
            	'{$pass}',
            	'{$codFoca}',
				1,
            	false
            	);
			");
}

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN coddepartamentousuario INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "departamentosusuario", "coddepartamentousuario", "coddepartamentousuario", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codgrupousuario INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "gruposusuario", "codgrupousuario", "codgrupousuario", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codfornecedor INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codfuncionario INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfuncionario", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codtransportadora INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codtransportadora", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN darkmode BOOLEAN DEFAULT false ");