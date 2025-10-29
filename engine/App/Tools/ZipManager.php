<?php

namespace App\Tools;

class ZipManager {

    public static function createZip($name, $path, $files = []) {
        $fullname = $path . "/" . $name . ".zip";
        $zip = new \ZipArchive();
        
        if($zip->open($fullname, \ZipArchive::CREATE)) {

            foreach($files as $name => $file) {
                $zip->addFile($file, $name);
            }

            $zip->close();
        }

        if(!file_exists($fullname)) {
            throw new SequenceException('Ocorreu um problema ao gerar o arquivo ZIP com os comprovantes');
        } 

        return $fullname;
    }

    public static function downloadAndDeleteZip($name, $path, $files = []) {
        $fullname = self::createZip($name, $path, $files);

        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $name . '.zip"');
        header("Content-Length: " . filesize($fullname));
        ob_end_clean();
        readfile($fullname);
        unlink($fullname);
    }

}