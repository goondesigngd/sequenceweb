<?php

/**
 * Trait que disponibilza todas as funções necessárias para classes modais
 *
 */

//namespace App\ModalTools;

trait QueryTools
{

    /**
     * Easy return row from table;
     */
    public function row($table, $field, $value, $throwEx = true)
    {

        return $this->queryManager->getRowByKey($table, $field, $value, $throwEx);

    }

    //
    public function getRowByKey($table, $field, $value, $throwEx = true)
    {
        return $this->queryManager->getRowByKey($table, $field, $value, $throwEx);
    }

    /**
     * Easy return row from table;
     */
    public function rows($table, $field, $value, $throwEx = true, $orderField = null, $orderType = 'ASC')
    {
        return $this->queryManager->getAllRowByKey($table, $field, $value, $throwEx, $orderField, $orderType);
    }

    // Calcula o total de espaço ocupado pelo banco
    public function getSchemaSize($schema = null)
    {

        $queryManager = new QueryManager();

        if (empty($schema)) {

            $schema = $queryManager->getSchema();
        }

        $arr_data = $queryManager->selectDados("select " . $schema . ".pg_schema_size('" . $schema . "')  AS total_size; ");

        return $arr_data[0]->total_size;

    }

    // Calcula o total de espaço ocupado pelo banco
    public function lojaMain()
    {

        return (new QueryManager())->getLojaMain();

    }

    public function getUserPath($folder)
    {
        return DIRUSERS . $this->getSchema() . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR;
    }


}
