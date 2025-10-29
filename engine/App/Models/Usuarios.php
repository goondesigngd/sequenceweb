<?php

class Usuarios extends ADAO
{

    public function listarDadosAMF(UsuariosVO $dados = null)
    {

        /** ATENÇÃO
        // Necessário informar de forma explicita todas as colunas necessárias,
        // pois a coluna senha não pode retornar para o front.
         */
        $this->sql = "
                SELECT u.codusuario as id,
                u.codusuario,
                u.nome,
                u.usuario,
                u.codlojamain,
                u.codlojausuario,
                u.codcolaboradorpadrao,
                u.codfornecedor,
                u.codfuncionario,
                u.codtransportadora,
                u.email,
                u.ultimoacesso,
                u.hora,
                u.codcadastro,
                u.coddashboard,
                u.coddepartamentousuario,
                u.codgrupousuario,
                u.inativar,
                u.ipacesso,
                u.expiraacesso,
                (SELECT count(codpermissao) FROM {$this->getSchema('permissoes')} WHERE codusuario = u.codusuario) AS totalpermissoes,
                (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = u.codlojausuario) AS loja,
                (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = u.codcadastro) AS cliente,
                (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = u.codcolaboradorpadrao) AS colaborador,
                (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = u.codfornecedor) AS fornecedor,
                (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = u.codfuncionario) AS funcionario,
                (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = u.codtransportadora) AS transportadora,
                (SELECT descricao FROM {$this->getSchema('dashboards')} WHERE coddashboard = u.coddashboard) AS dashboard,
                (SELECT descricao FROM {$this->getSchema('departamentosusuario')} WHERE coddepartamentousuario = u.coddepartamentousuario) AS departamento,
                (SELECT descricao FROM {$this->getSchema('gruposusuario')} WHERE codgrupousuario = u.codgrupousuario) AS grupo
                FROM {$this->getSchema('usuarios')} u
				WHERE u.reciclar = false ";

        if (!empty($dados->codusuario)) {
            $this->sql .= " AND codusuario = {$dados->codusuario} ";
        }

        if (!empty($dados->coddepartamentousuario)) {
            $this->sql .= " AND coddepartamentousuario = {$dados->coddepartamentousuario} ";
        }

        if (!empty($dados->codgrupousuario)) {
            $this->sql .= " AND codgrupousuario = {$dados->codgrupousuario} ";
        }

        if (!empty($dados->usuario)) {
            $this->sql .= " AND usuario ILIKE '%{$dados->usuario}%' ";
        }

        if (!empty($dados->nome)) {

            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||nome||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->nome}'))||'%' ";

        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND u.inativar = true ";
            } else {
                $this->sql .= " AND u.inativar = false ";
            }
        }

        // testar se está setado por causa do flex
        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY usuario ASC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToServices(UsuariosVO $dados)
    {

        $this->sql = "
				SELECT * FROM {$obQuery->getSchema('usuarios')}
				WHERE reciclar = false
				ORDER BY usuario ASC
				";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function validateAccess(UsuariosVO $dados)
    {

        $sql = "
				SELECT
                nome,
                usuario,
                codusuario,
                codcolaboradorpadrao
                FROM {$this->getSchema('usuarios')}
				WHERE reciclar = false
				AND usuario ILIKE '{$dados->usuario}'
                AND senha = '{$dados->senha}' ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkExistentUser(UsuariosVO $dados)
    {

        $dados->mandatoryProp(array('usuario', 'codusuario'));

        $arr = $this->select("SELECT u.usuario FROM {$this->getSchema('usuarios')} u
                                WHERE u.usuario = '{$dados->usuario}'
                                AND u.codusuario != {$dados->codusuario}");

        return (getCounter($arr) > 0);

    }

    public function inserirDadosAMF(UsuariosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codusuario) AS proximocodigo
												FROM {$obQuery->getSchema('usuarios')} a
												WHERE a.nome is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('usuarios')}(
            									codusuario, nome)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codusuario),0)) AS proximocodigo
												FROM {$obQuery->getSchema('usuarios')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(UsuariosVO $dados)
    {

        if (!empty($dados->usuario)) {
            if ($this->checkExistentUser($dados)) {
                throw new SequenceException("O usuário {$dados->usuario} já está em uso.");
            }
        }

        $dados->nome = TrataCaracteres::caracteresParaBanco($dados->nome);
        $dados->usuario = TrataCaracteres::caracteresParaBanco($dados->usuario);
        $dados->senha = TrataCaracteres::caracteresParaBanco($dados->senha);
        $dados->email = TrataCaracteres::caracteresParaBanco($dados->email);

        $this->setTable($this->getSchema("usuarios"));
        $this->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("usuario", $dados->usuario, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codlojamain", $dados->codlojamain, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codlojausuario", $dados->codlojausuario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcolaboradorpadrao", $dados->codcolaboradorpadrao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("email", $dados->email, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("coddashboard", $dados->coddashboard, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("coddepartamentousuario", $dados->coddepartamentousuario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupousuario", $dados->codgrupousuario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfuncionario", $dados->codfuncionario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codtransportadora", $dados->codtransportadora, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("expiraacesso", $dados->expiraacesso, QueryManager::$tipo_data, $this->emptyRec);

        if (!empty($dados->senha)) {
            $dados->senha = $this->encrypt($dados->senha);
            $this->setFieldAndValue("senha", $dados->senha, QueryManager::$tipo_char, $this->emptyRec);
        }

        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codusuario", $dados->codusuario);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(UsuariosVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('usuarios')}
                                WHERE codusuario 	= {$dados->codusuario} ");

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewUsers(UsuariosVO $dados)
    {
        if (empty($dados->codusuario)) {
            $dados->codusuario = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("nome", "usuario", "codusuario"));

        $this->alterarDadosAMF($dados);

        return $dados->codusuario;

    }

    public function excluir(UsuariosVO $dados)
    {
        $dados->mandatoryProp(array("codusuario"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("usuarios")}
									WHERE codusuario = {$dados->codusuario} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(UsuariosVO $dados)
    {
        $dados->mandatoryProp(["codusuario", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("usuarios"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codusuario", $dados->codusuario, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(UsuariosVO $dados = null)
    {

        $this->sql = "SELECT count(codusuario) FROM {$this->getSchema("usuarios")} WHERE reciclar = false ";

        if (!empty($dados->codusuario)) {
            $this->sql .= " AND codusuario = {$dados->codusuario} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->coddepartamentousuario)) {
            $this->sql .= " AND coddepartamentousuario = {$dados->coddepartamentousuario} ";
        }

        if (!empty($dados->codgrupousuario)) {
            $this->sql .= " AND codgrupousuario = {$dados->codgrupousuario} ";
        }

        if (!empty($dados->razao)) {
            $this->sql .= " AND razao ILIKE '%{$dados->razao}%' ";
        }

        if (!empty($dados->fantasia)) {
            $this->sql .= " AND fantasia ILIKE '%{$dados->fantasia}%' ";
        }

        if (!empty($dados->cnpj)) {
            $this->sql .= " AND cnpj ILIKE '%{$dados->cnpj}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function clonar(UsuariosVO $dados)
    {

        $dados->mandatoryProp(array("codusuario"));

        //********************************************
        //**** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
        //********************************************
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $vo = new UsuariosVO();
        $vo->codusuario = $dados->codusuario;

        $permissoesVO = new PermissoesVO();
        $permissoesVO->codusuario = $vo->codusuario;

        $modelPermissoes = new Permissoes();
        $modelPermissoes->listarDadosAMF($permissoesVO);

        if ($modelPermissoes->countResults == 0) {
            throw new SequenceException("O usuário {$dados->usuario} não possui permissões concedidas.");
        }

        $model = new Usuarios();
        $model->listarDadosAMF($vo);

        $vo = new UsuariosVO();
        $vo = $this->prepareVO($model->result[0], new UsuariosVO);

        // gera novo codigo
        $vo->codusuario = (new Usuarios())->inserirDadosAMF()->proximocodigo;

        // Constroi novo nome
        $vo->nome = $vo->nome . " - copy";
        $vo->usuario = $vo->usuario . "-" . $vo->codusuario;
        $vo->senha = $this->encrypt($vo->usuario);

        $model = new Usuarios();
        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($vo);

        $arr_new_permissoes = [];

        for ($i2 = 0; $i2 < $modelPermissoes->countResults; $i2++) {

            $permissoesVO = $this->prepareVO($modelPermissoes->result[$i2], new PermissoesVO);
            $permissoesVO->modulo = $modelPermissoes->result[$i2]->modulosistema;
            $permissoesVO->codusuario = $vo->codusuario;

            $arr_new_permissoes[] = $permissoesVO;

        }

        $modelPermissoes = new Permissoes();
        $modelPermissoes->inserirDadosAMF($arr_new_permissoes);

        //********************************************
        //**** CONFIRMA ALTERAÇÕES DOS DADOS NO BANCO
        //********************************************
        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function updateUserPermissionsByGroup(UsuariosVO $dados)
    {

        // Executa apenas se possui grupo vinculado
        if (!empty($dados->codgrupousuario)) {

            // Exclui as permissões do usuário
            $permissoesVO = new PermissoesVO();
            $permissoesVO->codusuario = $dados->codusuario;
            $permissoesModel = new Permissoes();
            $permissoesModel->excluirPorUsuario($permissoesVO);

            // Obtem as permissões do grupo
            $concessoeVO = new ConcessoesPermissoesGrupoUsuarioVO();
            $concessoeVO->codgrupousuario = $dados->codgrupousuario;
            $concessoesModel = new ConcessoesPermissoesGrupoUsuario();
            $concessoesModel->listarDadosAMF($concessoeVO);

            // Percorre as permissões do grupo e insere nas permissões do usuário
            foreach ($concessoesModel->result as $concessao) {
                $permissoesVO = new PermissoesVO();
                $permissoesVO->codusuario = $dados->codusuario;
                $permissoesVO->permissao = $concessao->codpermissaosistema;
                $permissoesVO->modulo = null;

                $permissoesModel = new Permissoes();
                $permissoesModel->insertUserPermissions($permissoesVO);
            }

        }

    }

    public function toggleDarkMode(UsuariosVO $dados)
    {
        $dados->mandatoryProp(["codusuario", "darkmode"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("usuarios"));

        $this->setFieldAndValue("darkmode", $dados->darkmode, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codusuario", $dados->codusuario, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

}
