<?php

use PostgreSQLTools\util\PostgreSQL;

class BackupManager extends ADAO
{

    public function inserirDadosAMF()
    {
        $this->generate();
    }

    public function deletarDadosAMF(BackupManagerVO $dados)
    {

        if ($dados->countSelects() > 0) {

            for ($i = 0; $i < $dados->countSelects(); $i++) {

                $postgreSQL = new PostgreSQLTools\util\PostgreSQL(ConexaoPadrao::getSchema());
                $postgreSQL->unlinkBackup($dados->selects[$i]);

            }

        }

    }

    public function generate()
    {

        //*********************************************
        //INICIA A TRANSAÇÃO
        //*********************************************
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        // Prevalece o valor do parametro
        $retencao = (int) $this->getValParamForceFalse("retencaobackup");

        if (empty($retencao)) {
            $retencao = BACKUP_RETENTION;
        }

        if (empty($retencao)) {
            throw new SequenceException("Não foi definido valor de retenção.");
        }

        $next_retention = (int) $this->getValParamForceFalse("proxretencao", true);

        $pice_name = "file" . $next_retention;

        $postgreSQL = new PostgreSQLTools\util\PostgreSQL(ConexaoPadrao::getSchema(), $pice_name);
        $postgreSQL->setDatabase(ConexaoPadrao::$servidor->banco);
        $postgreSQL->setUser(ConexaoPadrao::$servidor->usuario);
        $postgreSQL->setHost(ConexaoPadrao::$servidor->servidor);
        $postgreSQL->setPass(ConexaoPadrao::$servidor->senha);
        $postgreSQL->setPort(ConexaoPadrao::$servidor->porta);
        $postgreSQL->setSchema(ConexaoPadrao::$servidor->schema);

        if (!$postgreSQL->dump()) {
            throw new SequenceException("Não foi possível gerar backup.");
        }

        $next_retention++;

        if ($next_retention > $retencao) {
            $next_retention = 1;
        }

        $this->setValParameter("proxretencao", $next_retention);

        //*********************************************
        //FINALIZA A TRANSAÇÃO
        //*********************************************
        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function listarDadosAMF()
    {
        $postgreSQL = new PostgreSQL(ConexaoPadrao::getSchema());
        return $postgreSQL->listFiles();

    }

}
