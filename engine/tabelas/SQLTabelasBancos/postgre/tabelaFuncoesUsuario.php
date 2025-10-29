<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'funcoesusuario';
$campoChave = 'codfuncaousuario';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			funcname		CHARACTER VARYING(50) NULL,
			valor		 	TEXT NULL,
			descricao		CHARACTER VARYING NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='tbg001' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'tbg001',null,'Funcao do usuario para inclusao e alteracoes antes de inserir no banco de dados de tabelas genericas.', false) ");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='tbg002' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'tbg002',null,'Função do usuário para manipulação de dados da tabela principal na rota de conclusão das incrições de eventos.', false) ");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='tbg003' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'tbg003',null,'Função do usuário para manipulação de dados no salvamento dos dados da tabela Genérica.', false) ");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='tbg004' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'tbg004',null,'Função do usuário para manipulação de dados no salvamento.', false) ");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='tepv001' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'tepv001',null,'Função do usuário chamada na inclusão de nova etapa do pedido de venda.', false) ");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='dmpv001' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'dmpv001',null,'Função do usuário chamada no desmenbramento do Pedido de Venda antes da inclusão do Pedido de compra.', false) ");
}

// produto projeto
if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='pdpj001' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'pdpj001',null,'Função do usuário chamada na Inclusão ou Edição do Produto do Projeto.', false) ");
}

if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='proj001' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'proj001',null,'Função do usuário chamada na Inclusão do Projeto.', false) ");
}

// produto projeto
if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='tkat001' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'tkat001',null,'Função do usuário chamada na Inclusão do Ticket de Atendimento.', false) ");
}

if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='tkat002' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'tkat002',null,'Função do usuário chamada na inclusão de interações do Ticket de Atendimento.', false) ");
}

if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='assdoc001' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'assdoc001',null,'Função do usuário chamada na inclusão do arquivo no assinador de documentos.', false) ");
}

if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='assdoc002' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'assdoc002',null,'Função do usuário chamada no envio de documentos para assinatura.', false) ");
}

if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='cron001' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'cron001',null,'Função do usuário que será executada através de cronjob.', false) ");
}

if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='cron002' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'cron002',null,'Função do usuário que será executada através de cronjob.', false) ");
}

if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='orcven001' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'orcven001',null,'Função executada pré criação do orçamento de vendas, sem ID.', false) ");
}

if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='orcven002' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'orcven002',null,'Função executada pós criação do orçamento de vendas, com ID.', false) ");
}

if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='orcven003' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'orcven003',null,'Função executada pós alteração do orçamento de vendas, depois de concluir transação, com ID.', false) ");
}

if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='ctapi001' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'ctapi001',null,'Função de API customizada.', false) ");
}


if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='ctapi002' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'ctapi002',null,'Função para API customizada.', false) ");
}

if (count(sqlExecute("SELECT {$campoChave} FROM {$obQuery->getSchema($nomeTabela)} WHERE funcname='ctapi003' ")) === 0) {

    inputDadosIniciaisPG("
		INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfuncaousuario, funcname, valor, descricao, reciclar)
		VALUES
		(null,'ctapi003',null,'Função webhook para API customizada.', false) ");
}
