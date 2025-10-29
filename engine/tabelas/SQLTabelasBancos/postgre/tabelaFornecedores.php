<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'fornecedores';
$campoChave = 'codfornecedor';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codgrupocolaborador	INTEGER NULL,
			razao 				CHARACTER VARYING(150) NULL,
			fantasia 			CHARACTER VARYING(150) NULL,
			cnpj				CHARACTER VARYING(50) NULL,
			ie					CHARACTER VARYING(50) NULL,
			estadocivil			SMALLINT NULL,
			sexo				SMALLINT NULL,
			fone 				CHARACTER VARYING(100) NULL,
			fax 				CHARACTER VARYING(50) NULL,
			cel 				CHARACTER VARYING(50) NULL,
			email				CHARACTER VARYING(50) NULL,
			endereco 			CHARACTER VARYING(100) NULL,
			numero 				CHARACTER VARYING(50) NULL,
			complemento 		CHARACTER VARYING(100) NULL,
			cep 				CHARACTER VARYING(50) NULL,
			codpais 			INTEGER NULL,
			codestado 			INTEGER NULL,
			codcidade 			INTEGER NULL,
			codbairro 			INTEGER NULL,
			codregiao 			INTEGER NULL,
			nascionalidade 		CHARACTER VARYING(50) NULL,
			naturalidade 		CHARACTER VARYING(50) NULL,
			observacoes 		TEXT NULL,
			datanascimento 		DATE NULL,
			comissao			DOUBLE PRECISION NULL,
			funcionario 		BOOLEAN NULL DEFAULT false,
			fornecedor	 		BOOLEAN NULL DEFAULT false,
			colaborador	 		BOOLEAN NULL DEFAULT false,
			inativar			BOOLEAN NOT NULL DEFAULT false,
			reciclar			BOOLEAN NOT NULL DEFAULT true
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
			ADD COLUMN marca SMALLINT NULL
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN transportadora BOOLEAN NULL DEFAULT false;
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT fornecedores_codbairro_fkey FOREIGN KEY (codbairro)
		REFERENCES {$obQuery->getSchema('bairros')} (codbairro) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT fornecedores_codcidade_fkey FOREIGN KEY (codcidade)
		REFERENCES {$obQuery->getSchema('cidades')} (codcidade) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT fornecedores_codestado_fkey FOREIGN KEY (codestado)
		REFERENCES {$obQuery->getSchema('estados')} (codestado) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT fornecedores_codpais_fkey FOREIGN KEY (codpais)
		REFERENCES {$obQuery->getSchema('paises')} (codpais) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT fornecedores_codregiao_fkey FOREIGN KEY (codregiao)
		REFERENCES {$obQuery->getSchema('regioes')} (codregiao) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT fornecedores_codgrupocolaborador_fkey FOREIGN KEY (codgrupocolaborador)
		REFERENCES {$obQuery->getSchema('grupocolaboradores')} (codgrupocolaborador) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN tipo SMALLINT NULL
		");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN tipopessoa SMALLINT NULL DEFAULT 1
		");

// altera o nome do campo
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			RENAME COLUMN marca TO codmarca
		");

// altera o nome do campo
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ALTER COLUMN codmarca TYPE INTEGER
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN codtransportadora INTEGER NULL ");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN identificador CHARACTER VARYING(100) NULL ");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN datacadastro DATE NULL ");

// libera o fornecedor para receber pedido de compra por desmembramento
// de pedido de vendas.
// padrão true;
$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN participarsplit BOOLEAN NULL DEFAULT true ");

// Permite replicação / sincronização automatica do produto
// para o marketplace deste fornecedor.
// padrão true;
$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN sincronizaprodmktplace BOOLEAN NULL DEFAULT true ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codtransportadora", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codgatewaymarketplace INTEGER NULL ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "codgatewaymarketplaces", "codgatewaymarketplace", "codgatewaymarketplace", "CASCADE", "SET NULL", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN idexterno CHARACTER VARYING NULL");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN coragenda CHARACTER VARYING NULL ");

if ($sqlCriaTabela) {
    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfornecedor, razao, fantasia,fornecedor,transportadora, tipo, datacadastro, reciclar)
		VALUES
			(null,'Padrão','Padrão', true, false, 2 , current_date, false),
			(null,'Correios','Correios', true, true, 2 , current_date, false)
	");
}
