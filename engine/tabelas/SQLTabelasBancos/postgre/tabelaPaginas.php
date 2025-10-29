<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'paginas';
$campoChave = 'codpagina';

$sqlCriaTabela = ( boolean ) criaTabelas("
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

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN tipodimensaopq	SMALLINT NULL DEFAULT 1,
			ADD COLUMN tipodimensaogd	SMALLINT NULL DEFAULT 1,
			ADD COLUMN dimensaofixapq   DOUBLE PRECISION NULL DEFAULT 50,
			ADD COLUMN dimensaofixagd   DOUBLE PRECISION NULL DEFAULT 50,
			ADD COLUMN alturafixapq     DOUBLE PRECISION NULL DEFAULT 10,
			ADD COLUMN largurafixapq    DOUBLE PRECISION NULL DEFAULT 10,
			ADD COLUMN alturafixagd     DOUBLE PRECISION NULL DEFAULT 10,
			ADD COLUMN largurafixagd    DOUBLE PRECISION NULL DEFAULT 10
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN questionaimg    	BOOLEAN NOT NULL DEFAULT false,
			ADD COLUMN questionadtretirada    BOOLEAN NOT NULL DEFAULT false				
	");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN questionafile     BOOLEAN NOT NULL DEFAULT false          
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN questionacategoria     BOOLEAN NOT NULL DEFAULT false          
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN questionalink      BOOLEAN NOT NULL DEFAULT false,
            ADD COLUMN questionasubtitulo BOOLEAN NOT NULL DEFAULT false,
            ADD COLUMN questionatexto     BOOLEAN NOT NULL DEFAULT true           
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN questionanewsletter 	BOOLEAN NOT NULL DEFAULT false,
            ADD COLUMN codgrupoemail     	INTEGER NULL,
            ADD COLUMN modelo     			TEXT NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN permitewysywyg     BOOLEAN NOT NULL DEFAULT false           
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN permitepalavraschave  BOOLEAN NOT NULL DEFAULT false           
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN qualidadeimg  INTEGER NULL DEFAULT 75      
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN registrosporpagina  INTEGER NULL DEFAULT 10      
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN permiteyoutube  BOOLEAN NOT NULL DEFAULT false      
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN finpublicacao BOOLEAN NOT NULL DEFAULT true      
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN permitemodulo BOOLEAN NOT NULL DEFAULT false      
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN questionaevento     BOOLEAN NOT NULL DEFAULT false          
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN pagename     CHARACTER VARYING NULL          
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN aliastitulo     CHARACTER VARYING NULL          
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN aliassubtitulo     CHARACTER VARYING NULL          
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN aliastexto     CHARACTER VARYING NULL          
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN aliascategoria     CHARACTER VARYING NULL          
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN permitetags BOOLEAN NOT NULL DEFAULT false      
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN permiteidiomas BOOLEAN NOT NULL DEFAULT false      
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN permitecomplemento3  BOOLEAN NOT NULL DEFAULT false           
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN aliascomplemento3  CHARACTER VARYING NULL          
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN atualizadatapublicacao BOOLEAN NOT NULL DEFAULT false 
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN msgpublicacao TEXT NULL 
");

// cria registros padrões
if ($sqlCriaTabela) {
	inputDadosIniciaisPG("					
				INSERT INTO {$obQuery->getSchema($nomeTabela)}(
            	codpagina, 
            	descricao,
            	pagename, 
            	reciclar
            	)VALUES
            	(null,'Sistema > Logo','sistema-logo',false),
            	(null,'Website > Banners','website-banners',false),
				(null,'Website > Home','website-home',false),
            	(null,'Website > Contatos','website-contatos',false),
            	(null,'Website > Empresa','website-empresa',false),
                (null,'Website > Servicos','website-servicos',false),
                (null,'Loja Virtual > Banners','lojavirtual-banners',false)
            	");
}

$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN permitecadastro BOOLEAN NOT NULL DEFAULT false ");