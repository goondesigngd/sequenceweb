<?php

namespace PostgreSQLTools\util;

class PostgreSQL
{

    use \PostgreSQLTools\util\Auth;

    private $file_out = "backup.backup";

    const cmd_dump = "dmp";
    const cmd_imp = "imp";

    public $dir = "";
    public $pice_name;

    public function __construct($dir, $pice_name = null)
    {
        $this->dir = $dir . DIRECTORY_SEPARATOR;
        $this->pice_name = $pice_name;

        if (is_null($this->pice_name)) {
            $this->pice_name = date("Y-m-d-His");
        }

    }

    public function getDir()
    {
        $dir = DIRTABELAS . "backups" . DIRECTORY_SEPARATOR . $this->dir;

        if (!is_dir($dir)) {
            if (!mkdir($dir, 0777, true)) {
                throw new \Exception("Não foi possível criar o diretório: " . $dir);
            }
        }

        return $dir;

    }

    /**
     * Comandos de DUMP para geração de arquivos SQL
     */
    public function cmd($cmd, $file = null)
    {

        // BACKUP
        if ($cmd == PostgreSQL::cmd_dump) {

            $this->file_out = $this->getDir() . implode("-", array("bd", $this->getDatabase(), "schema", $this->getSchema(), $this->pice_name, $this->file_out));
            //throw new \Exception($this->file_out);
            $cmd = "PGPASSWORD={$this->getPass()} ";
            $cmd .= "pg_dump -h {$this->getHost()} -p {$this->getPort()} -U {$this->getUser()} -n {$this->getSchema()} -F c -b -v {$this->getDatabase()} > {$this->file_out} ";
        }

        // RESTORE
        if ($cmd == PostgreSQL::cmd_imp) {

            //$this->file_out = $this->file_out = $this->getDir() . $this->file_out;

            $cmd = "PGPASSWORD={$this->getPass()} ";
            $cmd .= "pg_restore -h {$this->getHost()} -p {$this->getPort()} -U {$this->getUser()} -C -F p -v -d {$this->getDatabase()} {$this->file_out} ";
        }

        return $cmd;
    }

    public function dump()
    {

        // Executa o comando pg_dump que esta na variável cmd

        $cmd = $this->cmd(PostgreSQL::cmd_dump);
        
        exec($cmd, $output, $return);

        return ($return == 0 ?? $return);

    }

    public function imp()
    {

        // Executa o comando pg_dump que esta na variável cmd
        exec($this->cmd(), $output, $return);

        return ($return == 0 ?? $return);

    }

    /**
     * Lista os arquivos de backup do diretorio
     */
    public function listFiles()
    {

        $arr_files = array();
        if ($handle = opendir($this->getDir())) {

            while (false !== ($entry = readdir($handle))) {

                if ($entry != "." && $entry != ".." && strpos($entry, ".backup") > 5) {

                    $file = $this->getDir() . $entry;

                    if (is_file($file)) {

                        $arr_files[] = array("backup" => $entry, "modified" => date("d-m-Y H:i:s", filemtime($file)), "size" => filesize($file));

                    }

                }
            }

            closedir($handle);

        }

        return $arr_files;

    }

    /**
     * Remove arquivo backup
     */
    public function unlinkBackup($name)
    {

        $file = $this->getDir() . $name;

        //throw new \Exception($file);

        @unlink($file);

    }

}
