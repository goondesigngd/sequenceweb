<?php

use PostgreSQLTools\util\PostgreSQL;
use Slim\Http\Request;
use Slim\Http\Response;

class BackupManagerController extends Controller
{

    public function download(Request $request, Response $response, $args)
    {

        try {

            // É enecessário autenticação pelo fato de que pode ser um request externo
            if ($this->getVal($args, 'lg')) {
                $this->authStore($this->getVal($args, 'lg'), true);
            }

            $backup_file = $this->getVal($args, 'backup');

            $postgreSQL = new PostgreSQL(ConexaoPadrao::getSchema());
            $link = $postgreSQL->getDir() . $backup_file;

            if (!file_exists($link)) {
                throw new SequenceException(PHP_EOL . "Arquivo não localizado no diretório.");
            }

            // capitura mime do arquivo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $link);
            finfo_close($finfo);

            $response->write(file_get_contents($link));
            return $response->withHeader('Content-Type', $mime_type)
                ->withHeader('Content-Length', filesize($link))
                ->withHeader('Content-Description', 'File Transfer')
                ->withHeader('Content-Transfer-Encoding', 'binary')
                ->withHeader('Content-Disposition', 'attachment; filename="' . $backup_file . '"')
                ->withHeader('Expires', '0')
                ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
                ->withHeader('Pragma', 'public');

        } catch (SequenceException $e) {

            return $response->write($e->getMessage());

        }

    }

}
