<?php

class ConcessoesPermissoesGrupoUsuario extends ADAO
{

    public function listarDadosAMF(ConcessoesPermissoesGrupoUsuarioVO $dados)
    {

        $dados->mandatoryProp(array("codgrupousuario"));

        $this->sql = " SELECT cpgu.*,
                        ( SELECT descricao FROM {$this->getSchema('permissoessistema')} WHERE codpermissaosistema = cpgu.codpermissaosistema ) AS permissao
		                FROM {$this->getSchema('concessoespermissoesgrupousuario')} cpgu
                        WHERE 1=1 ";

        $this->sql .= " AND cpgu.codgrupousuario = {$dados->codgrupousuario} ";

        if (!empty($dados->codpermissaosistema)) {
            $this->sql .= " AND cpgu.codpermissaosistema = {$dados->codpermissaosistema} ";
        }

        $this->sql .= " ORDER BY codpermissaosistema ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // Checa a existência de uma concessão repetida
    public function checkConcessaoExists(ConcessoesPermissoesGrupoUsuarioVO $dados)
    {
        $dados->mandatoryProp(array('codpermissaosistema', 'codgrupousuario'));

        $this->select("SELECT codconcessaopermissaogrupousuario FROM {$this->getSchema('concessoespermissoesgrupousuario')} cpgu
                        WHERE cpgu.codpermissaosistema = {$dados->codpermissaosistema} AND cpgu.codgrupousuario = {$dados->codgrupousuario} ");

        return ($this->countResults > 0);
    }

    public function inserirDadosAMF(ConcessoesPermissoesGrupoUsuarioVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $dados->codpermissaosistema = $dados->selects[$i];
                if ($this->checkConcessaoExists($dados)) {
                    continue;
                }

                $dados->mandatoryProp(array("codpermissaosistema", "codgrupousuario"));

                $obQuery = new QueryManager();
                $obQuery->setTable($this->getSchema("concessoespermissoesgrupousuario"));
                $obQuery->setFieldAndValue("codpermissaosistema", $dados->codpermissaosistema, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("codgrupousuario", $dados->codgrupousuario, QueryManager::$tipo_number);

                $obQuery->setReturningFields(array("codconcessaopermissaogrupousuario"), array("proximocodigo"));
                $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
            }
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);
    }

    public function deletarDadosAMF(ConcessoesPermissoesGrupoUsuarioVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $ConcessoesPermissoesGrupoUsuarioVO = new ConcessoesPermissoesGrupoUsuarioVO();
                $ConcessoesPermissoesGrupoUsuarioVO->codconcessaopermissaogrupousuario = $dados->selects[$i];
                $this->deleteRow($ConcessoesPermissoesGrupoUsuarioVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);
    }

    public function deleteRow(ConcessoesPermissoesGrupoUsuarioVO $dados)
    {
        $dados->mandatoryProp(array("codconcessaopermissaogrupousuario"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('concessoespermissoesgrupousuario')} WHERE codconcessaopermissaogrupousuario = {$dados->codconcessaopermissaogrupousuario} ");
    }

    public function insertDados(ConcessoesPermissoesGrupoUsuarioVO $dados)
    {

        $this->setTable($this->getSchema("concessoespermissoesgrupousuario"));
        $this->setFieldAndValue("codconcessaopermissaogrupousuario", null, QueryManager::$tipo_number);
        $this->setFieldAndValue("codgrupousuario", $dados->codgrupousuario, QueryManager::$tipo_number);
        $this->setFieldAndValue("codpermissaosistema", $dados->codpermissaosistema, QueryManager::$tipo_number);

        $this->setReturningFields(array("codconcessaopermissaogrupousuario"), array("proximocodigo"));

        return $this->getNewCodeByInsert();

    }

    public function updateDados(ConcessoesPermissoesGrupoUsuarioVO $dados)
    {
        $this->setTable($this->getSchema("concessoespermissoesgrupousuario"));
        $this->setFieldAndValue("codgrupousuario", $dados->codgrupousuario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpermissaosistema", $dados->codpermissaosistema, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codconcessaopermissaogrupousuario", $dados->codconcessaopermissaogrupousuario, QueryManager::$tipo_number);
        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function excluir(ConcessoesPermissoesGrupoUsuarioVO $dados)
    {
        $dados->mandatoryProp(array("codconcessaopermissaogrupousuario"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("concessoespermissoesgrupousuario")} WHERE codconcessaopermissaogrupousuario = {$dados->codconcessaopermissaogrupousuario} ");
    }

    public function excluirPorGrupoUsuario(ConcessoesPermissoesGrupoUsuarioVO $dados)
    {
        $dados->mandatoryProp(array("codgrupousuario"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("concessoespermissoesgrupousuario")} WHERE codgrupousuario = {$dados->codgrupousuario} ");
    }

    public function excluirPorPermissao(ConcessoesPermissoesGrupoUsuarioVO $dados)
    {
        $dados->mandatoryProp(array("codpermissaosistema"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("concessoespermissoesgrupousuario")} WHERE codpermissaosistema = {$dados->codpermissaosistema} ");
    }

    // Métodos Sequence Angular
    public function insertGroupPermissions(ConcessoesPermissoesGrupoUsuarioVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->insertDados("INSERT INTO {$obQuery->getSchema("concessoespermissoesgrupousuario")}(
					codgrupousuario,
					codpermissaosistema
					)VALUES (
					{$dados->codgrupousuario},
					{$dados->codpermissaosistema}) ");
    }

}
