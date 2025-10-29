<?php

class Auditoria extends ADAO
{


    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(AuditoriaVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new AuditoriaVO();
                $vo->id = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(AuditoriaVO $dados)
    {

        $dados->mandatoryProp(array("id"));
        
        $this->setTable($this->getSchema("auditoria"));
        $this->setFieldAndValueWhereCondition("id", $dados->id, QueryManager::$tipo_char);
        $this->delete($this->getPreparedDeleteStatement());

    }

    /**
     * Load all records
     */
    public function getAll(AuditoriaVO $dados = null)
    {

        $sql = " SELECT
                id as id,
                (SELECT nome FROM  {$this->getSchema('usuarios')} WHERE codusuario =  i.codusuario ) as usuario,
                * " . $this->getFilter($dados);

        $sql .= " ORDER BY dataoperacao DESC, horaoperacao DESC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    /**
     * Load record just to count
     */
    public function countData(AuditoriaVO $dados = null)
    {

        $sql = " SELECT count(id) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(AuditoriaVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('auditoria')} i
	            WHERE 1=1 ";

        if (!empty($dados->id)) {
            $sql .= " AND id = '{$dados->id}' ";
        }

        if (!empty($dados->codusuario)) {
            $sql .= " AND codusuario = '{$dados->codusuario}' ";
        }

        if (!empty($dados->operacao)) {
            $sql .= " AND operacao = '{$dados->operacao}' ";
        }

        if (!empty($dados->informacao)) {
            $sql .= " AND informacao = '{$dados->informacao}' ";
        }

        if (!empty($dados->contexto)) {
            $sql .= " AND contexto = '{$dados->contexto}' ";
        }


        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(informacao,'')||coalesce(contexto,'')||coalesce(operacao,'')||' '))
			ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        return $sql;

    }


}
