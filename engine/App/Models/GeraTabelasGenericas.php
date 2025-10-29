<?php

class GeraTabelasGenericas extends ADAO
{

    public function listarDadosAMF(TabelasGenericasVO $dados = null)
    {

        $sql = " SELECT
				 p.*,
				 (select count(*) from {$this->getSchema('campostabelasgenericas')} where p.codtabelagenerica = codtabelagenerica and reciclar = false ) as qtdcampos
				 FROM  {$this->getSchema('tabelasgenericas')} p
				 WHERE reciclar = false ";

        /*
         * if (!empty($dados -> codtabelagenerica)) {
        $sql .= " AND codtabelagenerica = {$dados->codtabelagenerica} ";
        }*/

        $sql .= " ORDER BY nome ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /*
     * EXECUTA PROCESSO DE CRIAÇAO DE TABELAS E CAMPOS GENERICOS
     */
    public function execute(TabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array("codtabelagenerica"));

        $this->executeSql("BEGIN TRANSACTION;");

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->codtabelagenerica = $dados->codtabelagenerica;

        $tabelasGenericas = new TabelasGenericas();
        $tabelasGenericas->getTableIfExist($dados);

        if (getCounter($tabelasGenericas->result) > 0) {
            /*
             * VERIFICA TABELAS
             */

            $tbg_table = COMP_TAB_GEN . $tabelasGenericas->get("nome");
            $tbg_column = COMP_TAB_GEN . ID_NAME_TAB_GEN;
            $tbg_seq = $tbg_table . "_seq";

            $sqlTestTab = " SELECT
                     table_schema,table_name
                     FROM
                     information_schema.tables
                     WHERE trim(lower(table_schema)) = trim(lower('{$this->getSchema()}'))
                     AND table_name = '{$tbg_table}'";

            $this->select($sqlTestTab);

            if (getCounter($this->result) == 0) {
                // SE NAO HOUVER TABELA, CRIAR
                $commandTb = " CREATE TABLE " . $this->getSchema($tbg_table) . "();";
                $this->executeSql($commandTb);

                try {
                    $command = " CREATE SEQUENCE " . $this->getSchema($tbg_seq) . " START 1;";
                    $this->executeSql($command);

                    $command = " ALTER TABLE " . $this->getSchema($tbg_table) . " ADD COLUMN {$tbg_column} integer NOT NULL DEFAULT nextval('{$this->getSchema($tbg_seq)}'::regclass); ";
                    $this->executeSql($command);

                    $command = " ALTER TABLE " . $this->getSchema($tbg_table) . " ADD COLUMN hash_id CHARACTER VARYING NULL; ";
                    $this->executeSql($command);

                } catch (SequenceException $e) {

                }

            }

            // VARIFICA A EXISTENCIA NOVAMENTE
            $this->select($sqlTestTab);

            if (getCounter($this->result) > 0) {

                // HAVENDO A TABELA JA CRIADA, ENTRA EM MODO DE ALTERACAO
                $commandTb = " ALTER TABLE " . $this->getSchema($tbg_table);

                /*
                 * LISTA CAMPOS DO DICIONÁRO DO SEQUENCE
                 */
                $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
                $CamposTabelasGenericasVO->codtabelagenerica = $dados->codtabelagenerica;

                $camposTabelasGenericas = new CamposTabelasGenericas();
                $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

                // faz o loop nos campos e verifica existen dos mesmos no banco
                for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

                    $field_name = $camposTabelasGenericas->result[$i]->nome;

                    // validação para nomação de campo de tabelas relacionais
                    // if ($camposTabelasGenericas->getItemNew("formatacao", $i) == CamposTabelasGenericas::FORMAT_FIELD_RELACIONAL) {

                    //     $tabelaRelacional = $this->row('tabelasgenericas', 'codtabelagenerica', $camposTabelasGenericas->getItemNew("codtabelarelacional", $i));

                    //     $field_name = $field_name . "_" . COMP_TAB_GEN . $tabelaRelacional->get("nome");

                    // }

                    // Veerifica existencia lógica do campo no bando de dados
                    $sql = " SELECT column_name
                      FROM information_schema.columns
                      WHERE table_name = '{$tbg_table}'
                      AND table_schema = '{$this->getSchema()}'
                      AND column_name = '{$field_name}'; ";

                    $this->select($sql);

                    if (getCounter($this->result) > 0) {
                        $commandCol = " ALTER COLUMN ";
                        $commandType = " TYPE " . $this->getTextType($camposTabelasGenericas->getItemNew("tipo", $i));
                    } else {
                        $commandCol = " ADD COLUMN ";
                        $commandType = $this->getTextType($camposTabelasGenericas->getItemNew("tipo", $i)) . " NULL";
                    }

                    $command = $commandTb . $commandCol . " " . $field_name . " " . $commandType;

                    $this->executeSql($command);

                    // Se campo de relacionamento
                    if ($camposTabelasGenericas->getItemNew("formatacao", $i) == CamposTabelasGenericas::FORMAT_FIELD_RELACIONAL) {

                        $relacoesTabelasGenericasVO = new RelacoesTabelasGenericasVO();
                        $relacoesTabelasGenericasVO->descricao = $camposTabelasGenericas->getItemNew("nome", $i);
                        $relacoesTabelasGenericasVO->codtabelagenerica = $camposTabelasGenericas->getItemNew("codtabelagenerica", $i);
                        $relacoesTabelasGenericasVO->codtabelarelacional = $camposTabelasGenericas->getItemNew("codtabelarelacional", $i);

                        $relacoesTabelasGenericas = new RelacoesTabelasGenericas();
                        $relacoesTabelasGenericas->checkRelation($relacoesTabelasGenericasVO);

                        if (getCounter($relacoesTabelasGenericas->result) == 0) {
                            (new RelacoesTabelasGenericas)->inserirDadosAMF($relacoesTabelasGenericasVO);
                        }

                    }

                }

                $command = " ALTER TABLE " . $this->getSchema($tbg_table) . " OWNER TO " . ConexaoPadrao::getLoginRoleUso();

                $this->executeSql($command);

            }

            $this->executeSql("COMMIT;");

        }

    }

    public function getTextType($val)
    {

        //1 Inteiro. 2 Numerico, 3 Texto, 4 Caracter, 5 Data, 6 Boleano
        switch ($val) {
            case CamposTabelasGenericas::TYPE_FIELD_INTEGER:
                return "integer";
                break;
            case CamposTabelasGenericas::TYPE_FIELD_DOUBLE:
                return "double precision";
                break;
            case CamposTabelasGenericas::TYPE_FIELD_TEXT:
                return "text";
                break;
            case CamposTabelasGenericas::TYPE_FIELD_CHARACTER:
                return "character varying";
                break;
            case CamposTabelasGenericas::TYPE_FIELD_DATE:
                return "date";
                break;
            case CamposTabelasGenericas::TYPE_FIELD_BOOLEAN:
                return "boolean";
                break;
            case CamposTabelasGenericas::TYPE_FIELD_TIME:
                return "time without time zone";
                break;
            default:
                return "";
                break;
        }

    }

}
