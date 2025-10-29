<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'estados';
$campoChave = 'codestado';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING NULL,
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

criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN sigla CHARACTER VARYING(2) NULL
	");

criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codigouf SMALLINT NULL
	");

// ie de subtituicao tributaria do emitente
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN iest CHARACTER VARYING(10) NULL
	");

if ($sqlCriaTabela) {
    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (descricao,reciclar,sigla, codigouf)
			VALUES ('Rio de Janeiro',			false, 'RJ', 33),
				   ('Rio Grande do Sul',		false, 'RS', 43),
				   ('Rio Grande do Norte',		false, 'RN', 24),
				   ('Paraná',					false, 'PR', 41),
				   ('Minas Gerais',				false, 'MG', 31),
				   ('Mato Grosso do Sul',		false, 'MS', 50),
				   ('Mato Grosso',				false, 'MT', 51),
				   ('Santa Catarina',			false, 'SC', 42),
				   ('Tocantins',				false, 'TO', 17),
				   ('Espírito Santo',			false, 'ES', 32),
				   ('Maranhão',					false, 'MA', 21),
				   ('Ceará',					false, 'CE', 23),
				   ('Bahia',					false, 'BA', 29),
				   ('São Paulo',				false, 'SP', 35),
				   ('Amazonas',					false, 'AM', 13),
				   ('Rondônia',					false, 'RO', 11),
				   ('Pará',						false, 'PA', 15),
				   ('Acre',						false, 'AC', 12),
				   ('Goiás',					false, 'GO', 52),
				   ('Distrito Federeal',		false, 'DF', 53),
				   ('Pernanbuco',				false, 'PE', 26),
				   ('Amapá',					false, 'AP', 16),
				   ('Alagoas',					false, 'AL', 27),
				   ('Piauí',					false, 'PI', 22),
				   ('Paraíba',					false, 'PB', 25),
				   ('Roraima',					false, 'RR', 14),
				   ('Sergipe',					false, 'SE', 28),
				   ('Exterior',					false, 'EX', 99)
		");
}
