<?php

class BrowserSeek
{

    public function listarDadosAMF(BrowserSeekVO $dados = null)
    {

        if (empty($dados->seekvalue)) {
            //throw new Exception("propriedade seekvalue vazia");
        }

        if (getCounter($dados->columns) == 0) {
            throw new Exception("propriedade columns vazia");
        }

        $obQuery = new QueryManager();

        $columns = "";

        for ($i = 0; $i < getCounter($dados->columns); $i++) {
            $columns .= $dados->columns[$i] . ",";
        }

        $columns = substr($columns, 0, strlen($columns) - 1);
        //$columns .= " * ";

        $filtro = " SELECT
		{$columns}
		FROM
		{$obQuery->getSchema($dados->table)}
		WHERE reciclar = false ";
        //AND inativar = false ";

        $filtro .= " AND cast({$dados->index} AS CHARACTER VARYING) ILIKE '%{$dados->seekvalue}%' ";

        if (!empty($dados->hashTagId)) {

            $parametrosVO = new ParametrosVO();
            $parametrosVO->tipo = 2;
            $parametrosVO->parametro = $dados->hashTagId;
            $parametros = new Parametros();
            $arrPar = array();
            $arrPar = $parametros->listarDadosAMF($parametrosVO);

            if (getCounter($arrPar) == 0) {
                throw new SequenceException("Não foi encontrado parametro para este filtro " . $dados->hashTagId);
            }

            //print_r($arrPar);
            //exit();
            if ($dados->objectToFixedFilter) {
                //print_r($dados -> objectToFixedFilter);
                //coleta os dados do objeto de referencia par usar nos filtros
                // codcadastro = codcodastro; codcidade = codcidade
                $arrCond = explode(";", $arrPar[0]->valor);
                foreach ($arrCond as $valueCond) {
                    $valueCond = trim($valueCond);
                    if (!empty($valueCond)) {
                        $arrRef = explode("=", $valueCond);
                        $field_src = trim($arrRef[0]);
                        $field_to = trim($arrRef[1]);
                        $val = $dados->objectToFixedFilter->$field_to;
                        $filtro .= " AND {$field_src} = {$val} ";
                    }

                }
            } else {

                #planocontacaixa
                if (trim($arrPar[0]->valor) != null) {
                    $arrCond = explode(";", $arrPar[0]->valor);
                    foreach ($arrCond as $valueCond) {
                        $valueCond = trim($valueCond);
                        if (!empty($valueCond)) {
                            $arrRef = explode("=", $valueCond);
                            $arrRef[0] = trim($arrRef[0]);
                            $arrRef[1] = trim($arrRef[1]);
                            $val = $arrRef[1];
                            $filtro .= " AND cast({$arrRef[0]} AS CHARACTER VARYING) = '{$val}' ";
                        }

                    }

                }
            }

        }

        $filtro .= " ORDER BY {$dados->index} ASC ";

        $filtro .= " LIMIT 50 ";

        $obQuery->selectDados($filtro);

        return $obQuery->getObjetoDados();
    }

}
