<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'produtosmarketplaces';
$campoChave = 'codprodutomarketplace';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			inativar				BOOLEAN NOT NULL DEFAULT false,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);

			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

/**
 * Código da loja
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codloja INTEGER NULL
");


// Para isntalações antigas que tenha NOT NULL
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ALTER COLUMN codloja DROP NOT NULL
");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

/**
 * Código do produto
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codproduto INTEGER NULL
");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);

/**
 * Código do da categoria do marketplace
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codgatewaymarketplace INTEGER NULL
");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "gatewaymarketplace", "codgatewaymarketplace", "codgatewaymarketplace", "RESTRICT", "RESTRICT", $obQuery);

/**
 * Código do da categoria do marketplace
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codcategoriamarketplace INTEGER  NULL
");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "categoriasmarketplaces", "codcategoriamarketplace", "codcategoriamarketplace", "RESTRICT", "RESTRICT", $obQuery);

/**
 * ID do da categoria do marketplace
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN idcategoriamarketplace CHARACTER VARYING NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN preco DOUBLE PRECISION NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN precopromocional DOUBLE PRECISION NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN quantidade DOUBLE PRECISION NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN dataenvio DATE NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horaenvio TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ALTER COLUMN horaenvio DROP NOT NULL 
");

/**
 * Data da alteração do registro pelo usuário
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN dataalteracao DATE NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horaalteracao TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
");

/**
 * Status
 * 1 Enabled, 2 Disabled
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN status SMALLINT NOT NULL DEFAULT 1
");

/**
 * Status
 * 1 Enabled, 2 Disabled
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN mensagem TEXT NULL
");

/**
 * ID DO ANUNCION  QUE VEM DA API
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN idanuncio CHARACTER VARYING NULL
");

/**
 * ID DO VIDEO DO YOUTUBE
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN idvideo CHARACTER VARYING NULL
");

/**
 * LINK DO PRODUTO QUE VEM DA API
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN linkproduto TEXT NULL
");

/**
 * DESCRIÇÃO
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN descricao CHARACTER VARYING NULL
");

/**
 * OBSERVAÇÕES
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN observacoes TEXT NULL
");


/**
 * Código do produto
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codfornecedor INTEGER NULL
");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN dataenvioworker DATE NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horaenvioworker TIME WITHOUT TIME ZONE NULL DEFAULT '00:00:00'
");

/**
 * nome do 
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codinstanciaworker CHARACTER VARYING NULL
");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "instanciasworkers", "codinstanciaworker", "codinstanciaworker", "RESTRICT", "RESTRICT", $obQuery);


/**
 * Remover o idanuncio dos produtos que não foram sincronizados
 * 
 
SELECT *
	FROM sch_chiccharm.produtosmarketplaces 
	where mensagem ilike '%a consulta%';
	
--UPDATE sch_chiccharm.produtosmarketplaces 
--SET inativar=true 
--WHERE mensagem ILIKE '%a consulta%' 
--AND inativar = false;

-- Pegar produtos que o seller não possui
SELECT *
	FROM sch_chiccharm.produtosmarketplaces 
	where (mensagem not ilike '%sincronizado' and mensagem not ilike '%aguardando%')
	AND inativar = false;


SELECT *
	FROM sch_chiccharm.produtosmarketplaces 
	where (mensagem not ilike '%sincronizado' and mensagem not ilike '%aguardando%' and mensagem not ilike '%o acesso a api%')
	AND inativar = false;
	
update sch_chiccharm.produtosmarketplaces 
set dataalteracao=current_date, horaalteracao=current_time, mensagem='Aguardando Sincronização'
where mensagem ilike '%aguarde alguns minutos%' 
AND dataalteracao >(current_date -2);

SELECT * FROM sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 7;

UPDATE sch_chiccharm.produtosmarketplaces SET idanuncio=null, inativar=false where codgatewaymarketplace = 7;

SELECT codgatewaymarketplace, descricao FROM sch_chiccharm.gatewaymarketplace;


update sch_chiccharm.produtosmarketplaces set inativar=true 
where codgatewaymarketplace = 7 
and codproduto not in (select codproduto FROM sch_chiccharm.produtos where inativar=false)
and (mensagem ilike '%sincronizado');





 SELECT *
 FROM sch_chiccharm.produtosmarketplaces pmp
 where quantidade > 0
 AND inativar=false
 AND (CAST(pmp.dataalteracao+pmp.horaalteracao AS timestamp) < CAST(pmp.dataenvio+pmp.horaenvio AS timestamp) ) 
 AND codproduto IN (SELECT codproduto FROM sch_chiccharm.produtos WHERE inativar=true )
 
 --UPDATE sch_chiccharm.produtosmarketplaces 
 SET
	dataalteracao=current_date,
	horaalteracao=current_time,
	quantidade=0,
	mensagem='Aguardando Sincronização - Produto Inativado'
 where quantidade > 0
 AND inativar=false
 AND (CAST(dataalteracao+horaalteracao AS timestamp) < CAST(dataenvio+horaenvio AS timestamp) ) 
 AND codproduto IN (SELECT codproduto FROM sch_chiccharm.produtos WHERE inativar=true )


SELECT quantidade
FROM sch_chiccharm.produtosmarketplaces pmp
ORDER BY pmp.quantidade DESC;
	
	

--UPDATE sch_chiccharm.produtosmarketplaces 
--set quantidade=0 
--where quantidade is null;

UPDATE sch_chiccharm.produtosmarketplaces 
set inativar=true 
where codgatewaymarketplace = 15;


	UPDATE sch_vgsimport.produtosmarketplaces 
	set inativar=true 
	where codgatewaymarketplace = 5;


delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 30;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 35;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 17;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 28;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 33;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 12;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 18;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 26;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 40;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 19;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 27;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 30;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 42;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 35;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 18;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 23;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 49;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 47;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 52;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 42;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 52;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 20;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 56;



delete from sch_vgsimport.produtosmarketplaces where codgatewaymarketplace = 11;
delete from sch_vgsimport.produtosmarketplaces where codgatewaymarketplace = 6;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 58;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 62;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 68;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 67;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 69;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 72;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 60;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 74;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 56;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 69;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 59;


delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 62;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 54;



delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 75;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 76;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 77;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 57;


delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 67;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 58;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 60;


delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 69;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 68;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 71;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 64;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 65;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 61;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 73;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 59;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 54;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 57;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 62;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 75;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 62;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 65;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 67;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 60;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 61;

delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 54;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 62;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 56;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 79;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 56;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 67;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 64;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 81;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 82;
delete from sch_chiccharm.produtosmarketplaces where codgatewaymarketplace = 82;







 * 
 * 
 * 
 */