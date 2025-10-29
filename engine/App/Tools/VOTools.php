<?php

/**
 * Trait que disponibilza todas as funções necessárias para classes VO
 *
 */

//namespace App\VOTools;

trait VOTools
{

    // para uso das paginacoes da API
    public $offset;

    /**
     * @var  propriedade usada para indicar
     * qual campo será usando para set de update
     * de registro no banco
     */
    public $arr_where_field = array();

    /**
     * @var  propriedade usada para limitar a quantidade
     * de registro retornada do site
     */
    public $limite;

    /**
     * @var Variável que mantém o retorno dos
     * registro de banco zerados, caso nao haja nenhuim filtro
     * entrada true ou false
     */
    public $lockfree;

    public $ordem = array();

    /**
     * @var Utilizado para fazer in ('camop','campo2') SQL;
     */
    public $in = array();

    /**
     * @var Utilizado para fazer extract de datas no postgre para comparacao de datas
     *
     *
     */
    public $extract = array();

    /**
     * @var usado para expressar uma condiçao SQL qualquer
     */
    public $sqlcondition = array();

    public function setProp($prop, $value)
    {
        $this->$prop = $value;
        return $this;
    }

    /**
     * @param $this array ou objeto instanciado
     * @param $arr_prop um arry de propriedades que serao validadas
     */
    public function mandatoryProp(array $arr_prop, $msg = "")
    {

        foreach ($arr_prop as $key => $value) {

            if (!isset($this->$value) || (empty($this->$value))) {

                if (empty($msg)) {
                    $msg = "A propriedade " . $value . " não pode estar vazia em " . get_class($this);
                }

                throw new SequenceException($msg);
            }

        }

    }

    public function addOrder($field, $order = "ASC")
    {

        $this->ordem[$field] = $order;

    }

    public function addLimit(int $limit)
    {

        $this->limite = $limit;

    }

    public function addIn($field)
    {

        $this->in[] = $field;

    }

    /*
    private function get($name) {

    if (isset($this -> $name)) {
    return $this -> $name;
    }

    throw new SequenceException("Proriedade: " . $name . " nao existe em " . get_class($this));
    }

     */

    // propriedade array que carrega todos os itens de multseleção.
    public $selects = array();

    public function countSelects()
    {
        return getCounter($this->selects);
    }

    // statement of sql
    public $sql_statement;

    public function inForMultiSelect($field, $value, $op="OR")
    {
        $statement = "(";

        $arr = explode(",", $value);

        foreach ($arr as $key => $value) {
            # code...
            $statement .= " ".$field . " ILIKE '%" . $value . "%' ";

            $statement .= (count($arr) > 1 && $key < (count($arr)-1) ? $op : '');

        }

        return $statement .= ")";

    }

}
