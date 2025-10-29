<?php

/**
 * Block Simultaneos Processes
 */
class LookProcess
{
    private static $name;
    private static $hashed;
    private static $file;

    const MESSAGE = "Bloqueio temporário de processo";

    public static function getDir()
    {
        $dir = DIRLOG . "blockers" . DIRECTORY_SEPARATOR;

        if (!is_dir($dir)) {
            if (@mkdir($dir, 0777, true) === false) {
                throw new Exception("Não foi possivel criar o diretório de processos");
            }
        }

        return $dir;
    }

    /**
     * check by name function
     */
    public static function check($name)
    {

        self::$name = $name;
        self::$hashed = md5(self::$name);

        self::$file = self::getDir() . self::$hashed;

        // nao existe                    // expirou
        if (!file_exists(self::$file) || self::isExpired(self::$file)) {

            return self::save(self::$file, $name);
        }

        self::$file = null;

        return false;

    }

    public static function save($file, $content)
    {
        $time = "30 minutes";
        $time = strtotime($time);
        $content = serialize(array('expires' => $time, 'content' => $content));

        return file_put_contents($file, $content) !== false;
    }

    private static function isExpired($file)
    {
        if (file_exists($file) && is_readable($file)) {
            $cache = unserialize(file_get_contents($file));
            return ($cache['expires'] <= time());
        }
        return false;
    }

    public static function free()
    {
        if (file_exists(self::$file)) {
            @unlink(self::$file);
        }

    }

}
