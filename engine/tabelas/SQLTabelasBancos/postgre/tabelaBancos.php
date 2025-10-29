<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'bancos';
$campoChave = 'codbanco';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codigo			CHARACTER VARYING(5) NULL,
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
		ADD COLUMN dv CHARACTER VARYING(2) NULL
		");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codgatewaypagamento INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "gatewaypagamento", "codgatewaypagamento", "codgatewaypagamento", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN mensagemboleto TEXT NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN diascancelamentoboleto INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN tipomultaboleto SMALLINT DEFAULT 1 ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN percmultaboleto DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN valormultaboleto DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN tipomoraboleto SMALLINT DEFAULT 1 ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN percmoraboleto DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN valormoraboleto DOUBLE PRECISION NULL ");

if ($sqlCriaTabela) {
    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codbanco, codigo, descricao, reciclar)
			VALUES
				(1001,'184','BANCO ITAU BBA S.A.  ',false),
				(1002,'25', 'BANCO ALFA S.A. ',false),
				(1003,'m01','BANCO AMERICAN EXPRESS S.A. ',false),
				(1004,'237','BANCO BRADESCO S.A. ',false),
				(1005,'748','BANCO COOPERATIVO SICREDI S.A. - BANSICREDI ',false),
				(1006,'3',  'BANCO DA AMAZONIA S.A. ',false),
				(1007,'24', 'BANCO DE PERNAMBUCO S.A. - BANDEPE ',false),
				(1008,'1',  'BANCO DO BRASIL S.A. ',false),
				(1009,'27', 'BANCO DO ESTADO DE SANTA CATARINA S.A. ',false),
				(1010,'47', 'BANCO DO ESTADO DE SERGIPE S.A. ',false),
				(1011,'33', 'BANCO DO ESTADO DE SAO PAULO S.A. - BANESPA ',false),
				(1012,'37', 'BANCO DO ESTADO DO PARA S.A. ',false),
				(1013,'39', 'BANCO DO ESTADO DO PIAUI S.A. - BEP ',false),
				(1014,'41', 'BANCO DO ESTADO DO RIO GRANDE DO SUL S.A. ',false),
				(1015,'4',  'BANCO DO NORDESTE DO BRASIL S.A. ',false),
				(1016,'175','BANCO FINASA S.A. ',false),
				(1017,'341','BANCO ITAU S.A. ',false),
				(1018,'623','BANCO PANAMERICANO S.A. ',false),
				(1019,'611','BANCO PAULISTA S.A. ',false),
				(1020,'453','BANCO RURAL S.A. ',false),
				(1021,'422','BANCO SAFRA S.A. ',false),
				(1022,'351','BANCO SANTANDER S.A. ',false),
				(1023,'743','BANCO SEMEAR S.A. ',false),
				(1024,'347','BANCO SUDAMERIS BRASIL S.A. ',false),
				(1025,'104','CAIXA ECONOMICA FEDERAL ',false),
				(1026,'399','HSBC BANK BRASIL S.A. - BANCO MULTIPLO',false),
				(1027,'409','UNIBANCO - UNIAO DE BANCOS BRASILEIROS S.A.',false),
				(1028,'077','Banco Inter S.A. ',false)
	");
}
