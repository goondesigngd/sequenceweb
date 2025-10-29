<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'edificios';
$campoChave = 'codedificio';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			tipoedificio	SMALLINT NULL,
			nomeedificio	CHARACTER VARYING NULL,
			endereco		CHARACTER VARYING NULL,
			numero			CHARACTER VARYING NULL,		
			complemento		CHARACTER VARYING NULL,
			cep 			CHARACTER VARYING NULL,
			codpais			INTEGER NULL,
			codestado		INTEGER NULL,
			codcidade		INTEGER NULL,
			codbairro		INTEGER NULL,
			codregiao		INTEGER NULL,				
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

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT edificios_codbairro_fkey FOREIGN KEY (codbairro)
		REFERENCES {$obQuery->getSchema('bairros')} (codbairro) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
		" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT edificios_codcidade_fkey FOREIGN KEY (codcidade)
		REFERENCES {$obQuery->getSchema('cidades')} (codcidade) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
		" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT edificios_codestado_fkey FOREIGN KEY (codestado)
		REFERENCES {$obQuery->getSchema('estados')} (codestado) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
		" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT edificios_codpais_fkey FOREIGN KEY (codpais)
		REFERENCES {$obQuery->getSchema('paises')} (codpais) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
		" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT edificios_codregiao_fkey FOREIGN KEY (codregiao)
		REFERENCES {$obQuery->getSchema('regioes')} (codregiao) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
		" );