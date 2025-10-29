<?php

class Permissoes extends ADAO
{

    public function listarDadosAMF(PermissoesVO $dados = null)
    {

        $this->sql = " SELECT 
                        p.*, 
                        ps.descricao, 
                        ps.routemenu, 
                        ps.labelmenu, 
                        ps.modulo as modulosistema 
                        FROM {$this->getSchema("permissoes")} p
						LEFT JOIN {$this->getSchema("permissoessistema")} ps ON ps.codpermissaosistema = p.permissao
						WHERE 1=1 ";

        if (!empty($dados->codusuario)) {
            $this->sql .= " AND codusuario = {$dados->codusuario} ";
        }

        $this->sql .= " ORDER BY p.permissao ASC";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // recebe uma array do flex;
    public function inserirDadosAMF(Array $dados)
    {

        if(getCounter($dados) == 0){
            throw new SequenceException("O usuário {$dados->usuario} não possui permissões concedidas.");
        }

        $obQuery = new QueryManager();

        $objPermissoesVO = new PermissoesVO();
        $objPermissoesVO->codusuario = $dados[0]->codusuario;

        $this->deletarDadosAMF($objPermissoesVO);

        for ($i = 0; $i < getCounter($dados); $i++) {
            $objPermissoesVO = new PermissoesVO();
            $objPermissoesVO->codusuario = $dados[$i]->codusuario;
            $objPermissoesVO->permissao = $dados[$i]->permissao;
            $objPermissoesVO->modulo = $dados[$i]->modulo;

            $obQuery->insertDados("
			INSERT INTO {$obQuery->getSchema("permissoes")}(
		            codusuario,
		            permissao,
		            modulo
		            )VALUES (
		    		{$objPermissoesVO->codusuario},
		    		{$objPermissoesVO->permissao},
		            {$objPermissoesVO->modulo}) ");
        }
        return $this->listarDadosAMF($objPermissoesVO);
    }

    public function alterarDadosAMF(PermissoesVO $dados)
    {

        $obQuery = new QueryManager();
    }

    public function deletarDadosAMF(PermissoesVO $dados)
    {

        $dados->mandatoryProp(array('codusuario'));

        $obQuery = new QueryManager();
        $obQuery->deleteDados("
								DELETE FROM {$obQuery->getSchema("permissoes")} x
								WHERE codusuario = {$dados->codusuario}
								");

    }

    // Métodos Sequence Angular
    public function insertUserPermissions(PermissoesVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->insertDados("INSERT INTO {$obQuery->getSchema("permissoes")}(
					codusuario,
					permissao
					)VALUES (
					{$dados->codusuario},
					{$dados->permissao}) ");
    }
    
    public function excluirPorUsuario(PermissoesVO $dados) {
        $dados->mandatoryProp(array("codusuario"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("permissoes")} WHERE codusuario = {$dados->codusuario} ");
    }

}
