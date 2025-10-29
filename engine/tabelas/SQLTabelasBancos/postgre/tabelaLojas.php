<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'lojas';
$campoChave = 'codloja';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			razao			CHARACTER VARYING(200) NULL,
			fantasia		CHARACTER VARYING(200) NULL,
			endereco 		CHARACTER VARYING(100) NULL,
			numero 			CHARACTER VARYING(10)  NULL,
			complemento 	CHARACTER VARYING(100) NULL,
			cep 			CHARACTER VARYING(20)  NULL,
			email			CHARACTER VARYING(250) NULL,
			fone			CHARACTER VARYING(20)  NULL,
			celular			CHARACTER VARYING(20)  NULL,
			fax				CHARACTER VARYING(20)  NULL,
			codpais 		INTEGER NULL,
			codestado 		INTEGER NULL,
			codcidade 		INTEGER NULL,
			codbairro 		INTEGER NULL,
			codregiao 		INTEGER NULL,
			fundacao		DATE NULL,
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
			ADD COLUMN codlojafoca INTEGER NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN cnpj	CHARACTER VARYING(50) NULL,
			ADD COLUMN ie	CHARACTER VARYING(50) NULL,
			ADD COLUMN prazoentrega SMALLINT NULL,
			ADD COLUMN prazomontagem SMALLINT NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			DROP COLUMN ipmicromatricial,
			DROP COLUMN nomecompartilhamento,
			DROP COLUMN portaserial
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN iploja CHARACTER VARYING(50) NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codfornecedorpadrao INTEGER NULL DEFAULT 0
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT lojas_codbairro_fkey FOREIGN KEY (codbairro)
		REFERENCES {$obQuery->getSchema('bairros')}(codbairro) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT lojas_codcidade_fkey FOREIGN KEY (codcidade)
		REFERENCES {$obQuery->getSchema('cidades')} (codcidade) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT lojas_codestado_fkey FOREIGN KEY (codestado)
		REFERENCES {$obQuery->getSchema('estados')} (codestado) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT lojas_codpais_fkey FOREIGN KEY (codpais)
		REFERENCES {$obQuery->getSchema('paises')} (codpais) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT lojas_codregiao_fkey FOREIGN KEY (codregiao)
		REFERENCES {$obQuery->getSchema('regioes')} (codregiao) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN ambientenfe SMALLINT NULL DEFAULT 2
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN  diretorionfe TEXT NULL
	");

// COLUNAS PARA CONFIGURACAO DOS SITES
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN title CHARACTER VARYING(250) NULL,
			ADD COLUMN keywordtitle	TEXT NULL,
			ADD COLUMN description TEXT NULL,
			ADD COLUMN logomarca CHARACTER VARYING(250) NULL,
			ADD COLUMN facebook CHARACTER VARYING(250) NULL,
			ADD COLUMN googlemais CHARACTER VARYING(250) NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN  emailremetente CHARACTER VARYING(250) NULL,
			ADD COLUMN  site CHARACTER VARYING(250) NULL
	");

// para as atuenticacoes de email de SMTP
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN  host CHARACTER VARYING(250) NULL,
			ADD COLUMN  username CHARACTER VARYING(250) NULL,
			ADD COLUMN  password CHARACTER VARYING(250) NULL,
			ADD COLUMN  port     INTEGER NULL,
			ADD COLUMN  authentication BOOLEAN NULL DEFAULT FALSE,
			ADD COLUMN  secure   CHARACTER VARYING(10) NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  cnae CHARACTER VARYING(10) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  inscmunicipal CHARACTER VARYING(10) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  crt CHARACTER VARYING(10) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  nfeparameters TEXT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  cst CHARACTER VARYING(10) NULL
    ");

// Enquadramento legal IPI
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  celipi CHARACTER VARYING(5) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  cstipi CHARACTER VARYING(10) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  cstpis CHARACTER VARYING(10) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  cstcofins CHARACTER VARYING(10) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  publickey TEXT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  privatekey CHARACTER VARYING NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  subject CHARACTER VARYING NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  colortheme CHARACTER VARYING NULL
    ");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codpagina INTEGER NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  coderecaptcha TEXT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN canalyoutube CHARACTER VARYING(250) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN modalidadelojavirtual INTEGER NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  codetheme TEXT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  googleapikey CHARACTER VARYING(250) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  textoanexocotacao CHARACTER VARYING(250) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  extensoesanexocotacao CHARACTER VARYING(250) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  latitudeaddress CHARACTER VARYING(250) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  longitudeaddress CHARACTER VARYING(250) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN chatoption SMALLINT NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  tokenchat CHARACTER VARYING(250) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN  facebookpixel CHARACTER VARYING(250) NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  googletrackingid CHARACTER VARYING(250) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN linkedin CHARACTER VARYING(250) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN instagram CHARACTER VARYING(250) NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN numerowhatsapp CHARACTER VARYING(20) NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN textowhatsapp TEXT NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN whatsapp TEXT NULL
	");

/**
 * Tipo de cliente que podem comprar na loja
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN tipoclienteecommerce SMALLINT NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  mecanismoemail CHARACTER VARYING(50) NULL DEFAULT 'smtp'
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  horarios TEXT NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN  iframemap TEXT NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN googlebusiness CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN valminpedvend DOUBLE PRECISION NULL
");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN qtdminitenspedvend SMALLINT NULL
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN  emailresposta CHARACTER VARYING(250) NULL
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN rotanewsletters CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN rotaimagens CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN rotafiles CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN coddashboard INTEGER NULL
    ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "dashboards", "coddashboard", "coddashboard", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  facebookdomainverification CHARACTER VARYING NULL
    ");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  pessoacontato CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN facebookverification CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN periodoarmazenagem INTEGER NULL ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN pesobaseembalagem DOUBLE PRECISION NULL ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN twitter CHARACTER VARYING(250) NULL ");

//https://www.google.com.br/maps/place/Vin%C3%ADcola+Maximo+Boschi/@-29.1941261,-51.6030002,779m/data=!3m1!1e3!4m12!1m6!3m5!1s0x951c3fb3d9ec4d5b:0x3fc92e4085c3ea3!2sVin%C3%ADcola+Maximo+Boschi!8m2!3d-29.1941264!4d-51.6008288!3m4!1s0x951c3fb3d9ec4d5b:0x3fc92e4085c3ea3!8m2!3d-29.1941264!4d-51.6008288

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN linkmaps CHARACTER VARYING NULL ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN markup DOUBLE PRECISION NULL ");

// cadastra uma nova loja, e vincula ao codigo no foca;
if ($sqlCriaTabela) {
    inputDadosIniciaisPG("
					INSERT INTO {$obQuery->getSchema($nomeTabela)}(
					razao,
					fantasia,
					endereco,
					complemento,
					cnpj,
					ie,
					cep,
					fone,
					colortheme,
					codlojafoca,
					coddashboard,
					reciclar
					)VALUES(
					'{$lojasVO->razao}',
					'{$lojasVO->fantasia}',
					'{$lojasVO->endereco}',
					'{$lojasVO->complemento}',
					'{$lojasVO->cnpj}',
					'{$lojasVO->ie}',
					'{$lojasVO->cep}',
					'{$lojasVO->fone}',
					'ff0000',
					$codFoca,
					1,
					false);
					");
}
