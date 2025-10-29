<?php
class FileImportManager
{

    private $post = null;
    private $files = null;
    private $new_directory = "";
    private $new_cp_files = array();
    public $new_name_files = array();

    public static $element_error = "error";
    public static $element_name = "name";
    public static $element_type = "type";
    public static $element_tmp_name = "tmp_name";
    public static $element_size = "size";

    public function __construct($fname = "file")
    {
        //print_r($_FILES);
        //exit();

        if ($_FILES && isset($_FILES[$fname])) {

            if (is_array($_FILES[$fname]['tmp_name'])) {

                if (is_uploaded_file($_FILES[$fname]['tmp_name'][0])) {
                    $this->files = $_FILES[$fname];
                }

            } else {

                foreach ($_FILES[$fname] as $key => $value) {
                    $this->files[$key][0] = $value;
                }
                //    print_r($this -> files);
            }

        }

        if ($_POST) {
            $this->post = $_POST;
        }

    }

    public function setTempCopy($dir)
    {

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        for ($i = 0; $i < getCounter($this->files[FileImportManager::$element_tmp_name]); $i++) {

            $new_name = sha1(mktime(0, 0, 0, 0, 0, 0) * mt_rand(0, 500));

            $arr_ext = explode(".", $this->files[FileImportManager::$element_name][$i]);
            if (getCounter($arr_ext) == 0) {
                throw new Exception("Arquivo sem extenssao, verificar");
            }

            $new_name .= "." . $arr_ext[getCounter($arr_ext) - 1];

            $this->new_directory = $dir;

            $file = $this->new_directory . DIRECTORY_SEPARATOR . $new_name;

            copy($this->files[FileImportManager::$element_tmp_name][$i], $file);

            chmod($file, 0777);

            if (file_exists($file)) {
                $this->new_name_files[] = $new_name;
                $this->new_cp_files[] = $file;
            } else {
                throw new SequenceException("Aquiro na pode ser copiado");

            }

        }

        return $this->new_cp_files;

    }

    public function getDir()
    {

        return $this->new_directory;
    }

    public function getFiles($element = null, $index = null)
    {

        if ($this->files != null) {

            if (is_null($index) && !is_null($element)) {
                $arr_new = array();
                foreach ($this->files as $key => $value) {
                    if ($key == $element) {
                        $arr_new[] = $value;
                    }
                }
                return $arr_new;

            }

            if (!is_null($index) && !is_null($element)) {

                return $this->files[$element][$index];
            }

            if (!is_null($index) && is_null($element)) {

                $arr_new = array();
                foreach ($this->files as $key => $value) {
                    if ($key == $index) {
                        $arr_new[] = $value[$index];
                    }
                }
                return $arr_new;
            }
        }
        return $this->files;
    }

    public function getPost($key = null)
    {

        if (is_null($key)) {
            return $_POST;
        } else {
            if (isset($this->post[$key])) {
                return $this->post[$key];
            }

        }

        return null;
    }

}
