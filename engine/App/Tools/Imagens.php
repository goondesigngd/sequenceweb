<?php

//recepcao do FILE

class Imagens
{
    private $name;
    private $tmp_name;
    private $type;
    private $size;
    private $error;
    private $novoNome;

    private $msgErroGeral;
    private $qualidade;
    private $diretorioBaseColagem;
    private $dimenssao;
    private $diretorioImagens;

    private $obErro;
    private $imgfix;

    private $multipleName;

    /* integrando o uso de trait */
    use Tools;

    public function __construct($tmp_file, $imgfix = null, $quality = 99)
    {

        $this->obErro = new GeraLogErros();
        $this->obErro->setErrorBanco(true);

        $this->qualidade = $quality;

        if ($imgfix == null) {

            // havendo upload de imagens
            if (isset($_FILES[$tmp_file]['name']) && is_array($_FILES[$tmp_file]['name'])) {

                // checagem de multiplos arquivos
                $this->tmp_name = $_FILES[$tmp_file]['tmp_name'];
                $this->name = $_FILES[$tmp_file]['name'];
                $this->size = $_FILES[$tmp_file]['size'];
                $this->error = $_FILES[$tmp_file]['error'];

                foreach ($this->name as $key => $value) {

                    if ($value != '') {
                        $arr_tipo = explode('.', $value);
                        $this->type[$key] = $arr_tipo[getCounter($arr_tipo) - 1];
                    }

                }

            } else {

                $tmp_name = $_FILES[$tmp_file]['tmp_name'];
                $name = $_FILES[$tmp_file]['name'];
                $size = $_FILES[$tmp_file]['size'];
                $erro = $_FILES[$tmp_file]['error'];

                if ($tmp_name != '') {
                    $this->tmp_name = $tmp_name;
                    $this->name = $name;
                    $arr_tipo = explode('.', $name);
                    $this->type = $arr_tipo[getCounter($arr_tipo) - 1];
                    $this->size = $size;
                    $this->error = $erro;
                }

            }

        } else {
            // se houver imagem fixa
            $this->imgfix = $imgfix;
            $arrImg = getimagesize($imgfix);
            //echo basename($imgfix);
            $this->tmp_name = $imgfix;
            $this->name = basename($imgfix);
            $arr_tipo = explode('.', $this->name);
            $this->type = $arr_tipo[getCounter($arr_tipo) - 1];
            $this->size = $arrImg['bits'];
            //$this -> error = $erro;
        }

    }

    /**
     * Check if there is any type like setted
     * @param $arr_types_allowed = array('jpg','jpeg','png' )
     */
    public function checkType(array $arr_types_allowed)
    {

        foreach ($arr_types_allowed as $key => $value) {
            if (in_array($value, array($this->type))) {
                return true;
            }
        }
        return false;

    }

    /**
     * Check if there any file less than param or get_ini();
     * @param $max_size = 2M or null to get_ini max_file_size
     */
    public function checkSize($max_size = null)
    {

        //ini_set('upload_max_filesize', '5K');

        if ($max_size == null) {
            $max_size = ini_get('upload_max_filesize');
        }

        $max_size = $this->return_bytes($max_size);

        $total = 0;
        // se for array, some todos os size dos arquivos enviado;
        if (is_array($this->size)) {
            foreach ($this->size as $key => $value) {
                $total += $value;
            }
        } else {
            $total += $this->size;

        }

        if ($total >= $max_size) {
            return false;
        }

        return true;
    }

    /**
     * Verifica a existencia de algum upload de arquivos.
     */
    public function checkThereIsFile()
    {
        return $this->tmp_name != "";
    }

    // TRATA IMAGEM COM BASE NO CODIGO CRIPTOGRAFADO.
    public function geraImagemEncoding($dimenssao, $database, $complementoNome, $pasta = 'fotos/')
    {

        $this->dimenssao = $dimenssao;
        if (empty($dimenssao)) {
            $this->dimenssao = 100;
        }

        $this->diretorioBaseColagem = $pasta;
        $this->diretorioImagens = $pasta;

        if (!is_dir($this->diretorioBaseColagem)) {
            if (!mkdir($this->diretorioBaseColagem, 0777)) {
                $this->msgErroGeral = 'nao foi possivel cria o diretorio';
                $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                $this->obErro->executaLogErros();
            }
        }

        @$this->novoNome = sha1(mktime(0, 0, 0, 0, 0, 0) * mt_rand(0, 500)) . $complementoNome . '.jpg';
        $this->diretorioBaseColagem .= $this->novoNome;

        if ($rsFile = fopen($this->diretorioBaseColagem, 'w')) {
            fwrite($rsFile, base64_decode($database));
        }
        fclose($rsFile);

        $dadosImagem = getimagesize($this->diretorioBaseColagem);

        //            if(!$this->controlaImagemTypes($this->type)){
        //                    $this->obErro->setErrorDescricao("Erro Class: ".__CLASS__, __FILE__ , __LINE__,$this->msgErroGeral);
        //                    $this->obErro->executaLogErros();
        //                exit();
        //            }

        if ($this->type == "webp") {

            $imgType = imagecreatefromwebp($this->tmp_name);
            $x = imagesx($imgType);
            $y = imagesy($imgType);

        } else {

            switch ($dadosImagem[2]) {
                case IMAGETYPE_GIF:
                    $imgType = imagecreatefromgif($this->diretorioBaseColagem);
                    break;
                case IMAGETYPE_JPEG:
                    $imgType = imagecreatefromjpeg($this->diretorioBaseColagem);
                    break;
                case IMAGETYPE_PNG:
                    $imgType = imagecreatefrompng($this->diretorioBaseColagem);
                    break;
            }

            $x = $dadosImagem[0];
            $y = $dadosImagem[1];

        }

        // se largura maior que altura;
        if ($x > $y) {
            if ($this->dimenssao > $x) {
                $this->dimenssao = $x;
            }

            $largura = $this->dimenssao;
            $altura = ($y * $this->dimenssao / $x);

        } else { // se a altura for maior que largura;
            if ($this->dimenssao > $y) {
                $this->dimenssao = $y;
            }

            $altura = $this->dimenssao;
            $largura = ($x * $this->dimenssao / $y);
        }

        $imgAlocada = imagecreatetruecolor($largura, $altura);
        imagecopyresampled($imgAlocada, $imgType, 0, 0, 0, 0, $largura, $altura, $x, $y);

        if ($this->type == "webp") {
            imagewebp($imgAlocada, $this->diretorioBaseColagem, $this->qualidade);
        } else {
            imagejpeg($imgAlocada, $this->diretorioBaseColagem, $this->qualidade);

            /*
             * Compressão de imagens
             */
            $this->imgCompress($this->diretorioBaseColagem, $this->type, $this->qualidade);

            //$this->diretorioBaseColagem = null;
        }
    }

    private function tratamentoError($index = null)
    {
        switch (($index == null ? $this->error : $this->error[$index])) {
            case UPLOAD_ERR_INI_SIZE:
                $this->msgErroGeral = 'O Arquivo excede o tamanho maximo permitido por este servidor';
                return $this->msgErroGeral;
                break;
            case UPLOAD_ERR_FORM_SIZE:
                $this->msgErroGeral = 'O Arquivo enviado e muito grande.';
                return $this->msgErroGeral;
                break;
            case UPLOAD_ERR_PARTIAL:
                $this->msgErroGeral = 'O Arquivo nao foi completamente eviado';
                return $this->msgErroGeral;
                break;
            case UPLOAD_ERR_NO_FILE:
                $this->msgErroGeral = 'Nenhum arquivo foi informado para download';
                return $this->msgErroGeral;
                break;
            default:
                $this->msgErroGeral = 'Nao foi possivel carregar arquivo, pois pode ser maior que o permitido';
                return $this->msgErroGeral;
                break;
        }
    }

    private function controlaImagemTypes($type, $index = null)
    {

        $return = true;

        // Rodrigo werlin - 01/9/2017
        // acrescentado os tipos jpg2 e jpeg2

        switch ($index === null ? $type : $type[$index]) {
            case 'JPEG':
            case 'jpeg':
            case 'JPG':
            case 'jpg':
            case 'jpg2':
            case 'jpeg2':
                $type = 'jpg';
                break;
            case 'GIF':
                $type = 'gif';
                break;
            case 'PNG':
            case 'x-png':
            case 'png':
                $type = 'png';
                break;
            case 'webp':
                $type = 'webp';
                break;
            default:
                //$this -> type = null;
                $this->msgErroGeral = 'Tipo ' . ($index === null ? $type : $type[$index]) . ' nao encontrado';
                break;
        }

        if ($index === null) {
            $this->type = $type;
        } else {
            $this->type[$index] = $type;
        }

        return $return;

    }

    // metodo de redimenssionamento de imagem;
    public function carregaImagem($dimenssao, $complementoNome, $pasta, $subDir)
    {
        $this->dimenssao = $dimenssao;
        if ((int) $this->dimenssao <= 0) {
            $this->dimenssao = 100;
        }

        if (!is_uploaded_file($this->tmp_name) && ($this->imgfix == null)) {
            $this->msgErroGeral = $this->tratamentoError();
            $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
            $this->obErro->executaLogErros();
            exit();
        }
        /*
        $this -> diretorioBaseColagem = $pasta . DIRECTORY_SEPARATOR;
        ///echo $this->diretorioBaseColagem ;
        if (!is_dir($this -> diretorioBaseColagem)) {
        if (!mkdir($this -> diretorioBaseColagem, 0777)) {
        $this -> msgErroGeral = 'nao foi possivel cria o diretorio';
        $this -> obErro -> setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this -> msgErroGeral);
        $this -> obErro -> executaLogErros();
        exit();
        }
        }*/

        //echo $this->diretorioBaseColagem . $subDir;
        $this->diretorioBaseColagem = $pasta . DIRECTORY_SEPARATOR . $subDir . DIRECTORY_SEPARATOR;
        if (!is_dir($this->diretorioBaseColagem)) {
            if (!mkdir($this->diretorioBaseColagem, 0777, true)) {
                $this->msgErroGeral = 'nao foi possivel cria o diretorio';
                $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                $this->obErro->executaLogErros();
                exit();
            }
        }

        if (!$this->controlaImagemTypes($this->type)) {
            $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
            $this->obErro->executaLogErros();
            exit();
        }

        $dadosImagem = getimagesize($this->tmp_name);

        if ($this->type == "webp") {

            $imgType = imagecreatefromwebp($this->tmp_name);
            $x = imagesx($imgType);
            $y = imagesy($imgType);

        } else {

            switch ($dadosImagem[2]) {
                case IMAGETYPE_GIF:
                    $imgType = imagecreatefromgif($this->tmp_name);
                    break;
                case IMAGETYPE_JPEG:
                    $imgType = imagecreatefromjpeg($this->tmp_name);
                    break;
                case IMAGETYPE_PNG:
                    $imgType = imagecreatefrompng($this->tmp_name);
                    break;
            }

            $x = $dadosImagem[0];
            $y = $dadosImagem[1];
        }

        // se largura maior que altura;
        if ($x > $y) {
            if ($this->dimenssao > $x) {
                $this->dimenssao = $x;
            }

            $largura = $this->dimenssao;
            $altura = ($y * $this->dimenssao / $x);

        } else { // se a altura for maior que largura;
            if ($this->dimenssao > $y) {
                $this->dimenssao = $y;
            }

            $altura = $this->dimenssao;
            $largura = ($x * $this->dimenssao / $y);
        }

        $this->novoNome = sha1(mktime(0, 0, 0, 0, 0, 0) * mt_rand(0, 500)) . $complementoNome . '.' . $this->type;
        $this->diretorioBaseColagem .= $this->novoNome;

        $imgAlocada = imagecreatetruecolor($largura, $altura);
        $white = imagecolorallocate($imgAlocada, 255, 255, 255);
        imagefill($imgAlocada, 0, 0, $white);
        imagecopyresampled($imgAlocada, $imgType, 0, 0, 0, 0, $largura, $altura, $x, $y);

        if ($this->type == "webp") {
            imagewebp($imgAlocada, $this->diretorioBaseColagem, $this->qualidade);
        } else {

            imagejpeg($imgAlocada, $this->diretorioBaseColagem, $this->qualidade);

            /*
             * Compressão de imagens
             */
            $this->imgCompress($this->diretorioBaseColagem, $this->type, $this->qualidade);

            //$this->diretorioBaseColagem = null;
        }
    }

    // metodo de redimenssionamento de imagem;
    public function carregaImageMultiple($dimenssao, $complementoNome, $pasta, $subDir)
    {

        $this->multipleName = array();

        for ($i = 0; $i < getCounter($this->tmp_name); $i++) {

            $this->dimenssao = $dimenssao;
            if (empty($dimenssao)) {
                $this->dimenssao = 100;
            }

            if (!is_uploaded_file($this->tmp_name[$i]) && ($this->imgfix == null)) {
                $this->msgErroGeral = $this->tratamentoError($i);
                $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                $this->obErro->executaLogErros();
                exit();
            }

            //echo $this->diretorioBaseColagem . $subDir;
            $this->diretorioBaseColagem = $pasta . DIRECTORY_SEPARATOR . $subDir . DIRECTORY_SEPARATOR;
            if (!is_dir($this->diretorioBaseColagem)) {
                if (!mkdir($this->diretorioBaseColagem, 0777, true)) {
                    $this->msgErroGeral = 'nao foi possivel cria o diretorio';
                    $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                    $this->obErro->executaLogErros();
                    exit();
                }
            }

            if (!$this->controlaImagemTypes($this->type, $i)) {
                $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                $this->obErro->executaLogErros();
                exit();
            }

            $dadosImagem = getimagesize($this->tmp_name[$i]);

            if ($this->type == "webp") {

                $imgType = imagecreatefromwebp($this->tmp_name);
                $x = imagesx($imgType);
                $y = imagesy($imgType);

            } else {

                switch ($dadosImagem[2]) {
                    case IMAGETYPE_GIF:
                        $imgType = imagecreatefromgif($this->tmp_name[$i]);
                        break;
                    case IMAGETYPE_JPEG:
                        $imgType = imagecreatefromjpeg($this->tmp_name[$i]);
                        break;
                    case IMAGETYPE_PNG:
                        $imgType = imagecreatefrompng($this->tmp_name[$i]);
                        break;
                }

                $x = $dadosImagem[0];
                $y = $dadosImagem[1];

            }

            // se largura maior que altura;
            if ($x > $y) {
                if ($this->dimenssao > $x) {
                    $this->dimenssao = $x;
                }

                $largura = $this->dimenssao;
                $altura = ($y * $this->dimenssao / $x);

            } else { // se a altura for maior que largura;
                if ($this->dimenssao > $y) {
                    $this->dimenssao = $y;
                }

                $altura = $this->dimenssao;
                $largura = ($x * $this->dimenssao / $y);
            }

            $this->novoNome = sha1(mktime(0, 0, 0, 0, 0, 0) * mt_rand(0, 500)) . $complementoNome . '.' . $this->type[$i];
            $this->diretorioBaseColagem .= $this->novoNome;

            $imgAlocada = imagecreatetruecolor($largura, $altura);
            $white = imagecolorallocate($imgAlocada, 255, 255, 255);
            imagefill($imgAlocada, 0, 0, $white);
            imagecopyresampled($imgAlocada, $imgType, 0, 0, 0, 0, $largura, $altura, $x, $y);

            if ($this->type == "webp") {
                imagewebp($imgAlocada, $this->diretorioBaseColagem, $this->qualidade);
            } else {
                imagejpeg($imgAlocada, $this->diretorioBaseColagem, $this->qualidade);

                /*
                 * Compressão de imagens
                 */
                $this->imgCompress($this->diretorioBaseColagem, $this->type, $this->qualidade);

                $this->multipleName[] = $this->novoNome;

                //print_r($this -> multipleName);
            }

        }

        //$this->diretorioBaseColagem = null;
    }

    //metodo de tamanho fixo de imagem;
    public function carregaImagemTamanhoFixo($largura, $altura, $complementoNome, $pasta, $subDir, $srcImg = null)
    {

        if ($largura == null) {
            throw new SequenceException("Necessario informa largura para imagen de tamanho fixo" . __CLASS__ . __FILE__ . __LINE__);
        }

        if ($altura == null) {
            throw new SequenceException("Necessario informa altura para imagen de tamanho fixo" . __CLASS__ . __FILE__ . __LINE__);
        }

        if (!is_uploaded_file($this->tmp_name)) {
            $this->msgErroGeral = $this->tratamentoError();
            $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
            $this->obErro->executaLogErros();
            exit();
        }

        /*
        $this -> diretorioBaseColagem = $pasta . DIRECTORY_SEPARATOR;
        ///echo $this->diretorioBaseColagem ;
        if (!is_dir($this -> diretorioBaseColagem)) {
        if (!mkdir($this -> diretorioBaseColagem, 0777)) {
        $this -> msgErroGeral = 'nao foi possivel cria o diretorio';
        $this -> obErro -> setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this -> msgErroGeral);
        $this -> obErro -> executaLogErros();
        exit();
        }
        }*/

        //echo $this->diretorioBaseColagem . $subDir;
        $this->diretorioBaseColagem = $pasta . DIRECTORY_SEPARATOR . $subDir . DIRECTORY_SEPARATOR;
        if (!is_dir($this->diretorioBaseColagem)) {
            if (!mkdir($this->diretorioBaseColagem, 0777, true)) {
                $this->msgErroGeral = 'nao foi possivel cria o diretorio';
                $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                $this->obErro->executaLogErros();
                exit();
            }
        }

        if (!$this->controlaImagemTypes($this->type)) {
            $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
            $this->obErro->executaLogErros();
            exit();
        }

        $local_temp_name = $this->tmp_name;

        if (!empty($srcImg)) {
            $local_temp_name = $srcImg;
        }

        $dadosImagem = getimagesize($local_temp_name);

        if ($this->type == "webp") {

            $imgType = imagecreatefromwebp($this->tmp_name);
            $x = imagesx($imgType);
            $y = imagesy($imgType);

        } else {

            switch ($dadosImagem[2]) {
                case IMAGETYPE_GIF:
                    $imgType = imagecreatefromgif($local_temp_name);
                    break;
                case IMAGETYPE_JPEG:
                    $imgType = imagecreatefromjpeg($local_temp_name);
                    break;
                case IMAGETYPE_PNG:
                    $imgType = imagecreatefrompng($local_temp_name);
                    break;
            }

            $x = $dadosImagem[0];
            $y = $dadosImagem[1];

        }

        if (!empty($srcImg)) {

            if ($y < $altura) {
                $altura = $y;
            }

            if ($x < $largura) {
                $largura = $x;
            }
        }

        // validacao..
        // imagem recebida nao pode ter a largura menor que a largura definida.
        // imagem recebida nao pode ter a altura menor que a altura definida.
        if ($x < $largura) {
            throw new SequenceException("A largura da imagem ($x $complementoNome ) não pode ser menor que os tamanhos definidos na página: $largura");
        }

        if ($y < $altura) {
            throw new SequenceException("A Altura da imagem ($y $complementoNome) nao pode ser menor que os tamanhos definidos na pagina: $altura");
        }

        $xIniOrigem = 0;
        $yIniOrigem = 0;

        $yDestino = 0;
        $xDestino = 0;
        // se largura maior que altura;
        $xIniOrigem = ($x - $largura) / 2;
        $yIniOrigem = ($y - $altura) / 2;

        // for passada uma imagem já trabalahda, entao usa o mesmo nome

        $this->novoNome = sha1(mktime(0, 0, 0, 0, 0, 0) * mt_rand(0, 500)) . $complementoNome . '.' . $this->type;
        $this->diretorioBaseColagem .= $this->novoNome;

        $imgAlocada = imagecreatetruecolor($largura, $altura);
        //imagecopyresampled ( $imgAlocada, $imgType, 0, 0, 0, 0, $largura, $altura, $x, $y );
        imagecopy($imgAlocada, $imgType, $xDestino, $yDestino, $xIniOrigem, $yIniOrigem, $largura, $altura);

        if ($this->type == "webp") {
            imagewebp($imgAlocada, $this->diretorioBaseColagem, $this->qualidade);
        } else {
            imagejpeg($imgAlocada, $this->diretorioBaseColagem, $this->qualidade);

            /*
             * Compressão de imagens
             */
            $this->imgCompress($this->diretorioBaseColagem, $this->type, $this->qualidade);

        }

        // excluir imagem antigo
        if (!empty($srcImg)) {
            unlink($srcImg);
        }

        //$this->diretorioBaseColagem = null;
    }

    // recorta as imagens que passaram do valor de dimenss�es X e Y;
    private function recortaImagem($corteX, $corteY)
    {

        $dadosImagem = getimagesize($this->diretorioBaseColagem);

        if ($this->type == "webp") {

            $imgType = imagecreatefromwebp($this->tmp_name);
            $x = imagesx($imgType);
            $y = imagesy($imgType);

        } else {

            switch ($dadosImagem[2]) {
                case IMAGETYPE_GIF:
                    $imgType = imagecreatefromgif($this->diretorioBaseColagem);
                    break;
                case IMAGETYPE_JPEG:
                    $imgType = imagecreatefromjpeg($this->diretorioBaseColagem);
                    break;
                case IMAGETYPE_PNG:
                    $imgType = imagecreatefrompng($this->diretorioBaseColagem);
                    break;
            }

            //print_r ( $dadosImagem );
            $x = $dadosImagem[0];
            $y = $dadosImagem[1];

        }

        $largura = $x;
        if ($x > $corteX) {
            $largura = $corteX;
        }

        $altura = $y;
        if ($y > $corteY) {
            $altura = $corteY;
        }

        $imgAlocada = imagecreatetruecolor($largura, $altura);
        imagecopyresampled($imgAlocada, $imgType, 0, 0, 0, 0, $largura, $altura, $largura, $altura);

        if ($this->type == "webp") {
            imagewebp($imgAlocada, $this->diretorioBaseColagem, $this->qualidade);
        } else {
            imagejpeg($imgAlocada, $this->diretorioBaseColagem, $this->qualidade);

            /*
             * Compressão de imagens
             */
            $this->imgCompress($this->diretorioBaseColagem, $this->type, $this->qualidade);
        }

        imagedestroy($imgAlocada);

        //$this->diretorioBaseColagem = null;
    }

    //tratamento de imagem para cartaz - multiplos;
    public function carregaImagemTamanhoOriginalMultiples($complementoNome, $pasta, $subDir)
    {

        $this->multipleName = array();

        for ($i = 0; $i < getCounter($this->tmp_name); $i++) {

            if (!is_uploaded_file($this->tmp_name[$i])) {
                $this->msgErroGeral = $this->tratamentoError($i);
                $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                $this->obErro->executaLogErros();
                exit();
            }

            //echo $this->diretorioBaseColagem . $subDir;
            $this->diretorioBaseColagem = $pasta . DIRECTORY_SEPARATOR . $subDir . DIRECTORY_SEPARATOR;
            if (!is_dir($this->diretorioBaseColagem)) {
                if (!mkdir($this->diretorioBaseColagem, 0777, true)) {
                    $this->msgErroGeral = 'nao foi possivel cria o diretorio';
                    $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                    $this->obErro->executaLogErros();
                    exit();
                }
            }

            if (!$this->controlaImagemTypes($this->type, $i)) {
                $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                $this->obErro->executaLogErros();
                exit();
            }

            $this->novoNome = sha1(mktime(0, 0, 0, 0, 0, 0) * mt_rand(0, 500)) . $complementoNome . '.' . $this->type[$i];

            $this->diretorioBaseColagem .= $this->novoNome;
            copy($this->tmp_name[$i], $this->diretorioBaseColagem);

            $this->multipleName[$i] = $this->novoNome;

        }

    }

    //tratamento de imagem para cartaz;
    public function carregaImagemTamanhoOriginal($complementoNome, $pasta, $subDir)
    {
        if (!is_uploaded_file($this->tmp_name)) {
            $this->msgErroGeral = $this->tratamentoError();
            $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
            $this->obErro->executaLogErros();
            exit();
        }

        //echo $this->diretorioBaseColagem . $subDir;
        $this->diretorioBaseColagem = $pasta . DIRECTORY_SEPARATOR . $subDir . DIRECTORY_SEPARATOR;
        if (!is_dir($this->diretorioBaseColagem)) {
            if (!mkdir($this->diretorioBaseColagem, 0777, true)) {
                $this->msgErroGeral = 'nao foi possivel cria o diretorio';
                $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                $this->obErro->executaLogErros();
                exit();
            }
        }

        if (!$this->controlaImagemTypes($this->type)) {
            $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
            $this->obErro->executaLogErros();
            exit();
        }

        $this->novoNome = sha1(mktime(0, 0, 0, 0, 0, 0) * mt_rand(0, 500)) . $complementoNome . '.' . $this->type;
        $this->diretorioBaseColagem .= $this->novoNome;
        copy($this->tmp_name, $this->diretorioBaseColagem);

        /*
         * Compressão de imagens
         */
        $this->imgCompress($this->diretorioBaseColagem, $this->type, $this->qualidade);
    }

    //tratamento de imagem para cartaz;
    public function carregaFiles($complementoNome, $pasta, $subDir)
    {
        if (!is_uploaded_file($this->tmp_name)) {
            $this->msgErroGeral = $this->tratamentoError();
            $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
            $this->obErro->executaLogErros();
            throw new SequenceException($this->msgErroGeral);

        }

        //echo $this->diretorioBaseColagem . $subDir;
        $this->diretorioBaseColagem = $pasta . DIRECTORY_SEPARATOR . $subDir . DIRECTORY_SEPARATOR;
        if (!is_dir($this->diretorioBaseColagem)) {
            if (!mkdir($this->diretorioBaseColagem, 0777, true)) {
                $this->msgErroGeral = 'nao e possivel criar diretorio';
                $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                $this->obErro->executaLogErros();
                throw new SequenceException($this->msgErroGeral);
            }
        }

        $this->novoNome = sha1(mktime(0, 0, 0, 0, 0, 0) * mt_rand(0, 500)) . $complementoNome . '.' . $this->type;
        $this->diretorioBaseColagem .= $this->novoNome;
        copy($this->tmp_name, $this->diretorioBaseColagem);

        // Se o arquivo for uma imagem, fazemos o tratamento dela
        if (in_array(strtolower($this->type), ['jpeg', 'jpe', 'jpg', 'jpg2', 'jpeg2', 'gif', 'png', 'x-png'])) {
            $this->imgCompress($this->diretorioBaseColagem, $this->type, $this->qualidade);
            $this->size = filesize($this->diretorioBaseColagem);
        }
    }

    //tratamento de imagem para cartaz;
    public function justCopyFiles($complementoNome, $pasta, $subDir)
    { 

        //echo $this->diretorioBaseColagem . $subDir;
        $this->diretorioBaseColagem = $this->stripLastSlaches($pasta) . DIRECTORY_SEPARATOR . $subDir . DIRECTORY_SEPARATOR;

        //throw new SequenceException($this -> diretorioBaseColagem);
        if (!is_dir($this->diretorioBaseColagem)) {
            if (!mkdir($this->diretorioBaseColagem, 0777, true)) {
                $this->msgErroGeral = 'nao e possivel criar diretorio';
                $this->obErro->setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this->msgErroGeral);
                $this->obErro->executaLogErros();
                throw new SequenceException($this->msgErroGeral);
            }
        }

        $this->novoNome = sha1(mktime(0, 0, 0, 0, 0, 0) * mt_rand(0, 500)) . $complementoNome . '.' . $this->type;
        $this->diretorioBaseColagem .= $this->novoNome;

        //throw new SequenceException($this -> diretorioBaseColagem);

        //throw new SequenceException($this -> tmp_name);
        if (copy($this->tmp_name, $this->diretorioBaseColagem) === false) {
            throw new SequenceException("Não foi possivel copiar origem de {$this->tmp_name} para {$this->diretorioBaseColagem}");
        }

        $this->size = filesize($this->diretorioBaseColagem);

        //throw new SequenceException("de {$this -> tmp_name} para {$this -> diretorioBaseColagem}");

    }

    public function getMime()
    {
        return $this->type;
    }

    public function getTamanho()
    {
        return $this->size;
    }

    public function getName()
    {
        return $this->name;
    }

    /**
     * @return filename without extenssion
     */
    public function getTitle()
    {
        return $this->getBaseName($this->name);
    }

    public function getDirBaseColagem()
    {
        return $this->diretorioBaseColagem;
    }

    public function getNovoNome()
    {
        return $this->novoNome;
    }

    public function getMultipleName()
    {
        return $this->multipleName;
    }

    public function deleteImgFile($filename)
    {
        unlink($this->diretorioImagens . $filename);
    }

    public function deleteImgFileGeral($filename)
    {
        unlink($filename);
    }

    public function getErro()
    {
        return $this->msgErroGeral;
    }

    /**
     * Tratamento e compreensão de imagens
     */
    public function imgCompress($path, $tipo, $quality)
    {

        //return $path;
        /*
         * Testando se a imagem é null
         */
        if (!file_exists($path)) {
            throw new SequenceException("Imagem não localizada no diretório " . $path);
        }

        /*
         * Verifica se o Imagick está habilitado
         */
        if (!class_exists('imagick')) {
            return $path;
            //throw new SequenceException("Imagick não configurado no servidor!");
        }

        /*
         * Carrega classe
         */
        $image = new Imagick();

        /*
         * Carrega a imagem Original
         */
        $image->readImage($path);

        /* __________ START bloco de alteração para trabalhar com imagem exif __________ */

        // Obtém a orientação da câmera na hora da obtenção da imagem
        $orientation = $image->getImageOrientation();

        // Rotaciona a image de acordo com a orientação da câmera
        switch ($orientation) {
            case imagick::ORIENTATION_BOTTOMRIGHT:
                $image->rotateimage("#000", 180);
                break;
            case imagick::ORIENTATION_RIGHTTOP:
                $image->rotateimage("#000", 90);
                break;
            case imagick::ORIENTATION_LEFTBOTTOM:
                $image->rotateimage("#000", -90);
                break;
        }

        // Define a orientação padrão após rotacionar se necesário
        $image->setImageOrientation(imagick::ORIENTATION_TOPLEFT);

        // Remove os cabeçalhos exif
        $image->stripImage();

        /* __________ END bloco de alteração para trabalhar com imagem exif __________ */

        /*
         * Seta o formato de saída
         */
        $image->setImageFormat($tipo);

        /*
         * Define a qualidade da imagem
         */
        $image->setImageCompressionQuality($quality);

        /*
         * Grava a nova imagem otimizada
         */
        $image->writeImage($path);

    }

}
