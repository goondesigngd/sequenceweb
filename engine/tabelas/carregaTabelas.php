<?php 

ob_start();

session_start();

// Rodrigo 15/05/2020
// necessário deixar este erros ativos
error_reporting(E_ALL);

//ini_set('default_charset', 'UTF-8');
//header('Content-type: text/html; charset=UTF-8');

include ".." . DIRECTORY_SEPARATOR . 'vendor/autoload.php';

App\Tools\Main::initialize('./../');

$_SESSION['cont_index'] = 1;
$_SESSION['cont_sucess'] = 1;
$_SESSION['cont_errors'] = 1;

$servidorVO = new stdClass();
$usuariosVO = new UsuariosVO();

$updtPermissoes = isset($_POST['updt_permissoes']);

if (!isset($_POST['codigo'])) {

    // Recebe do foca e do sequence
    if (isset($_POST['codlojamain'])) {

        $servidorVO->porta = $_POST['porta'];
        $servidorVO->codlojamain = $_POST['codlojamain'];
        $servidorVO->banco = $_POST['banco'];
        $servidorVO->servidor = $_POST['servidor'];
        $servidorVO->senha = $_POST['senha'];
        $servidorVO->usuario = $_POST['usuario'];
        $servidorVO->schema = $_POST['schema'];

    } else {

        if (isset($_GET['codlojamain'])) {
            // Acesso direto por URL para preencher os campos
            // Aqui é necessário haver alguma autenticação
            $usuariosVO->codlojamain = $_GET['codlojamain'];
            $servidorVO = ConexaoPadrao::getConexaoFoca($usuariosVO->codlojamain);
        }

    }
} else {

    // recebe form do prório carregador
    $servidorVO->porta = $_POST['porta'];
    $servidorVO->codlojamain = $_POST['codigo'];
    $servidorVO->banco = $_POST['banco'];
    $servidorVO->servidor = $_POST['servidor'];
    $servidorVO->senha = $_POST['senha'];
    $servidorVO->usuario = $_POST['usuario'];
    $servidorVO->schema = $_POST['schema'];
}

if (empty($servidorVO->codlojamain)) {
    die("Código de loja principal não informado.");
}

$usuariosVO->codlojamain = $servidorVO->codlojamain;

?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link href="css/estilo.css" type="text/css" rel="stylesheet" />
<title>Carrega Tabelas</title>
</head>
<body>
<div class="global">
<div class="logo">
	<!-- <img alt="logo" src=""> -->
	<br/>
	<p>Gerador de tabelas Sequence Web Framework®</p>
</div>
<div class="formulariosServer">
<form action="carregaTabelas.php" method="post"><label for="codigo">
C&oacute;digo Loja Principal <input type="text" name="codigo" readonly
	value="<?php echo $servidorVO->codlojamain; ?>"> </label> <br />
<label for="servidor"> Servidor do banco de dados<input type="text" name="servidor" readonly
	value="<?php echo $servidorVO->servidor; ?>"> </label> <br />
<label for="Banco"> Nome do Banco <input type="text" name="banco" readonly
	value="<?php echo $servidorVO->banco; ?>"> </label> <br />
<label for="Usuário"> Usuário do Banco <input type="text" readonly
	name="usuario" value="<?php echo $servidorVO->usuario; ?>"> </label> <br />
<label for="senha"> Senha do Banco  <input type="password" readonly
	name="senha" value="<?php echo $servidorVO->senha; ?>"> </label> <br />
<label for="porta"> Porta do Banco <input type="text" readonly
	name="porta" value="<?php echo $servidorVO->porta; ?>"> </label> <br />
<label for="schema"> Schema do Banco <input type="text" readonly
	name="schema" value="<?php echo $servidorVO->schema; ?>"> </label> <br />

<label for="permissoes">
<input type="checkbox" name="updt_permissoes" value="updt" <?php echo ($updtPermissoes === true ? 'checked' : ''); ?> >
Atualizar Permissões?
</label>

<br /><br />

<label for="salvar">
<input type="submit" class="btgerar"  value="Gerar Tabelas">
</label>
</form>

<?php

if (!isset($_POST['codigo'])) {
    exit();
}

$usuariosVO->codlojamain = $servidorVO->codlojamain;

ConexaoPadrao::getConexaoFoca($usuariosVO->codlojamain);

$loginRoleUso = ConexaoPadrao::getLoginRoleUso();
$bancoUso = $loginRoleUso;
$codFoca = ConexaoPadrao::getCodigoLojaUso();
echo "<p>Codigo Loja: " . ConexaoPadrao::getCodigoLojaUso() . "</p>";
echo "<p>Servidor: " . ConexaoPadrao::getServidorUso() . "</p>";
echo "<p>Banco: " . ConexaoPadrao::getBancoUso() . "</p>";
echo "<p>Login Role: " . ConexaoPadrao::getLoginRoleUso() . "</p>";
echo "<p>Schema: " . ConexaoPadrao::getSchema() . "</p>";

$lojasVO = ConexaoPadrao::getClienteFoca();
echo "<p>Loja: " . $lojasVO->razao . "</p>";

ConexaoPadrao::getConexao($servidorVO);

$obQuery = new QueryManager($servidorVO);
?>
		<hr>
</div>

<div class="listaSQL">

	<table>
	<tr>
		<th>Parameters</th>
		<th>Values</th>
	</tr>
	<?php

$sqlQuery = "SELECT * FROM pg_settings WHERE
	name in ('lc_collate',
	'lc_ctype',
	'lc_messages',
	'lc_monetary',
	'lc_numeric',
	'lc_time',
	'client_encoding',
	'server_encoding',
	'server_version',
	'server_version_num')";

$rsSql = @pg_query($sqlQuery);

while (($fetch = pg_fetch_object($rsSql)) == true) {
    ?>
	<tr>
		<td><?php echo $fetch->name; ?></td>
		<td><?php echo $fetch->setting; ?></td>
	</tr>
	<?php
}

$rsSql = null;
$sqlQuery = "";

$sqlQuery = "SELECT version();";

$rsSql = @pg_query($sqlQuery);

while (($fetch = pg_fetch_object($rsSql)) == true) {
    ?>
	<tr>
		<td>Version</td>
		<td><?php echo $fetch->version; ?></td>
	</tr>
	<?php
}

$rsSql = null;
$sqlQuery = "";
?>

	</table>

</div>

<div class="listaSQL">
<table cellspacing="1">
	<tr>
		<th>ID</th>
		<th>STATUS</th>
		<th>SQL</th>
		<th>ERRO</th>
	</tr>
		<?php

//--------------------------------------- FUNÇAO PARA CONTROLE DAS ALTERAÇÕES DAS TABELAS

function sqlExecute($value)
{

    $rs = @pg_query($value);

    $data = array();

    if ($rs) {

        while (($result = pg_fetch_object($rs)) == true) {

            $data[] = $result;
        }

        pg_free_result($rs);

    }

    return $data;
}

function criaTabelas($valor)
{
    $contIndex = $_SESSION['cont_index']++;

    if (@pg_query($valor)) {
        $_SESSION['cont_sucess']++;
        echo "<tr>";
        echo '<td>' . $contIndex . '</td><td class="sucesso">SUCESSO</td><td> "' . substr($valor, 0, 150) . '"</td><td>' . pg_errormessage() . "</td>";
        echo pg_errormessage();
        echo "</tr>";
        return true;
    } else {
        $_SESSION['cont_errors']++;
        echo "<tr>";
        echo '<td>' . $contIndex . '</td><td class="erro">FALHA</td><td> "' . substr($valor, 0, 150) . '" Nao pode ser criada </td><td>' . pg_errormessage() . "</td>";
        echo "</tr>";
        return false;
    }

}

function inputDadosIniciaisPG($valor)
{
    if (!@pg_query($valor)) {
        echo pg_errormessage();
        echo '<br/><br/>Input de dados @@@>>:';
    } else {
        return true;
    }
}

function createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery)
{
    return criaTabelas("
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('add_codigo_' . $nomeTabela . '()')}
			  RETURNS trigger AS
			\$BODY\$
			DECLARE
				codigo INTEGER;
			BEGIN
				codigo := (SELECT COALESCE(MAX($campoChave),0)+1 FROM {$obQuery->getSchema($nomeTabela)});
				IF (codigo<1) THEN
					codigo := 1;
				END IF;
				NEW.$campoChave := codigo;
				RETURN NEW;
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	");
}

function dropIncrementFunctionPG($nomeTabela, $obQuery)
{
    return criaTabelas(" DROP FUNCTION {$obQuery->getSchema('add_codigo_' . $nomeTabela . '()')} ", $obQuery);
}

function dropIncrementTriggerPG($triggerName, $tableName, $obQuery)
{
    return criaTabelas(" DROP TRIGGER {$triggerName} ON {$obQuery->getSchema($tableName)} ", $obQuery);
}

function createIncrementTriggerPG($nomeTabela, $obQuery)
{

    dropIncrementTriggerPG("tr_codigo", $nomeTabela, $obQuery);

    return criaTabelas("
			CREATE TRIGGER tr_codigo
			BEFORE INSERT
			ON {$obQuery->getSchema($nomeTabela)}
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('add_codigo_' . $nomeTabela . '()')};");
}

function dropReferencesContraits($nomeTabela, $constraitName, $obQuery)
{
    return criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} DROP CONSTRAINT {$constraitName} ");
}

/**
 * @name createReferencesConstraitsPG
 * @param Primeiro parametro é a tabela filha
 * @param Segundo parametro é a tabela pai
 * (excluindo tupla da pai, as tuplas referecidas nas filhas também será excluída se ON DELETE for cascade)
 */
function createReferencesConstraitsPG($tableName, $tableReference, $fieldFrom, $fieldTo, $onup = "RESTRICT", $ondel = "RESTRICT", $obQuery)
{

    dropReferencesContraits($tableName, "{$tableName}_{$fieldFrom}_fkey", $obQuery);

    return criaTabelas(" ALTER TABLE {$obQuery->getSchema($tableName)}
						ADD CONSTRAINT {$tableName}_{$fieldFrom}_fkey FOREIGN KEY ({$fieldFrom})
						REFERENCES {$obQuery->getSchema($tableReference)} ({$fieldTo}) MATCH SIMPLE
						ON UPDATE {$onup}
						ON DELETE {$ondel} ");
}

function dropIndexPG($indexName, $obQuery)
{
    return criaTabelas(" DROP INDEX {$obQuery->getSchema($indexName)} ");
}

function createIndexPG($tableName, $fieldIndex, $obQuery, $using = "btree")
{

    dropIndexPG("ix_{$tableName}_{$fieldIndex}", $obQuery);

    return criaTabelas(" CREATE INDEX ix_{$tableName}_{$fieldIndex}
								 ON {$obQuery->getSchema($tableName)}
								 USING {$using} ({$fieldIndex} )", $obQuery);
}

function setPermissions($id, $description, $module, $labelmenu, $routemenu, $obQuery)
{

    $arr_perm = sqlExecute("SELECT descricao FROM {$obQuery->getSchema('permissoessistema')} WHERE codpermissaosistema={$id} ");

    if (count($arr_perm) > 0) {

        //Update
        sqlExecute(" UPDATE {$obQuery->getSchema('permissoessistema')}
					 SET descricao='{$description}', modulo={$module}, labelmenu='{$labelmenu}', routemenu='{$routemenu}'
					 WHERE codpermissaosistema={$id} AND datamanutencao IS NULL ");

    } else {

        // Insert
        sqlExecute(" INSERT INTO {$obQuery->getSchema('permissoessistema')} (codpermissaosistema, descricao, modulo, labelmenu, routemenu)
					 VALUES ($id, '{$description}',$module, '{$labelmenu}', '{$routemenu}')  ");

    }

}

//############################################
//######VERIFICAÇÃO DOS ARQUIVOS DO BANCO;
include_once 'PostgreIncludes.php';
?>


	<tr>
		<th></th>
		<th></th>
		<th></th>
		<th></th>
	</tr>
		<tr>
		<th></th>
		<th></th>
		<th>Total Sucessos: <?php echo $_SESSION['cont_sucess']; ?> - Total Erros: <?php echo $_SESSION['cont_errors']; ?></th>
		<th></th>
	</tr>
</table>
</div>
</div>
</body>
</html>


<?php 

ob_end_flush();