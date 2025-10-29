<?php

class GeraTxtSession
{

    private $diretorioBase;
    private $nomeArquivo;
    private $extenssao;

    public function __construct()
    {

        $this->diretorioBase = DIRLOG . "Sessions/";

        //throw new SequenceException($this -> diretorioBase);

        $this->nomeArquivo = "loja";
        $this->extenssao = ".str";
    }

    // Cria file com os dados da loja e o cookie com o codigo da loja;
    public function setSessionServidor($dados)
    {

        if (!is_dir($this->diretorioBase)) {
            if (!mkdir($this->diretorioBase, 0777, true)) {
                throw new SequenceException("Nao foi possivel criar o arquivo em " . $this->diretorioBase);
            }
        }

        $file = $this->diretorioBase . $this->nomeArquivo . $dados->codlojamain . $this->extenssao;

        $put = file_put_contents($file, serialize($dados));

        if (!$put) {
            throw new SequenceException('Não foi possível criar o arquivo de cache em: ' . $file);
        }

        $secure = (strtolower(DOMAINPROTOCOL) == 'https');

        if (!setcookie("codigo", $this->getBase64Encode($dados->codlojamain), (time() + 60 * 60 * 24 * 1), "/", DOMAINCOOKIE, $secure, $secure)) {
            throw new SequenceException("Não foi possivel salvar cookie de: " . DOMAINCOOKIE);
        }

    }

    // Cria file com os dados da loja e o cookie com o codigo da loja;
    public function createUsersEnvironment($dados)
    {

        $this->diretorioBase = DIRUSERS . $dados->schema . DIRECTORY_SEPARATOR;

        if (!is_dir($this->diretorioBase)) {
            if (!mkdir($this->diretorioBase, 0777, true)) {
                throw new SequenceException("Nao foi possivel criar o arquivo em " . $this->diretorioBase);
            }
        }

        $file = $this->diretorioBase . '.env';

        if (!file_exists($file)) {

            $put = file_put_contents($file, "user_view_salesorder=");

            if ($put === false) {
                throw new SequenceException('Não foi possível criar o arquivo de cache em: ' . $file);
            }

            /**
             * Criando a estrutura de pastas do usuário
             */

            $us_folders = array("files", "fotos", "resources");

            foreach ($us_folders as $key => $value) {
                # code...
                if (!mkdir($this->diretorioBase . $value, 0777, true)) {
                    throw new SequenceException("Nao foi possivel criar o arquivo em " . $this->diretorioBase);
                }

            }
        }

    }

    /**
     * Armazena dados no arquivo INIT para ser lido antes do acesso ao banco de dados
     */
    public function setDataInit(array $data, $codloja)
    {

        if (!is_dir($this->diretorioBase)) {
            if (!mkdir($this->diretorioBase, 0777, true)) {
                throw new SequenceException("Nao foi possivel criar o arquivo em " . $this->diretorioBase);
            }
        }

        $file = $this->diretorioBase . 'data_ini' . $codloja . $this->extenssao;

        $put = file_put_contents($file, serialize($data));

        if (!$put) {
            throw new SequenceException('Não foi possível criar o arquivo de cache em: ' . $file);
        }

    }

    /**
     * Resgata os dados do arquivo INIT
     */
    public function getDataInit($codloja)
    {

        $file = $this->diretorioBase . 'data_ini' . $codloja . $this->extenssao;

        if (!file_exists($file)) {
            throw new SequenceException("Arquivo de data init não encontrado para esta loja.");
        }

        $data = unserialize(file_get_contents($file));

        if (!$data) {
            $this->monitorErrosProcesso("Não foi possivel abrir o arquivos de sessao para a loja.");
            throw new SequenceException("Não foi possível abrir o arquivos.");
        }

        return $data;

    }

    public function setSessionByHttp($dados)
    {
        throw new SequenceException("Cookie utilizado");
        // if (!setcookie("codigo", $this -> getBase64Encode($dados -> codlojamain))) {
        // throw new SequenceException("Nao foi possível salvar cookie no micro");
        // }
    }

    public function getCodigoLojaCookie()
    {

        if (isset($_POST['codlojamain'])) {
            return $_POST['codlojamain'];
        }

        if (isset($_GET['codlojamain'])) {
            return $_GET['codlojamain'];
        }

        if (isset($_COOKIE["codigo"])) {
            return $this->getBase64Decode($_COOKIE["codigo"]);
        }

        /**
         * Não encontrando as opcoes acima, retorna o valor da constante CODEMPRESA do main .env
         * Rodrigo Werlin
         * 06/06/2018
         */

        if (CODEMPRESA > 0) {
            return CODEMPRESA;
        }

        return false;
        //throw new SequenceException("Nao foi possivel resgatar o código do cookie ou do arquivo de configuração, tente acessar o sistema com os dados da loja.");

    }

    // pega informacoes do TXT com base no codigo da loja que esta no cookie
    public function getSessionServidor($codLoja = null)
    {

        $codlojamain = 0;

        if ($codLoja != null) {
            $codlojamain = (integer) $codLoja;
        } else {
            // se o cookie nao puder se resgatado, entao sera forcado a obtencao dos dados pelo arquivo de log;
            // para isto deve ser passado o codigo forcados

            $codlojamain = $this->getCodigoLojaCookie();

            //dd($codlojamain);
        }

        $file = $this->diretorioBase . $this->nomeArquivo . $codlojamain . $this->extenssao;

        if (!file_exists($file)) {
            //throw new SequenceException("Arquivo de cache não encontrado no diretório: " . $file); <<< não pode
            throw new SequenceException("Arquivo de cache não encontrado no diretório de sessoes");
        }

        $obServidorVO = (object) unserialize(file_get_contents($file));

        if (!$obServidorVO) {
            $this->monitorErrosProcesso("Não foi possivel abrir o arquivos de sessao para a loja.");
            throw new SequenceException("Não foi possível abrir o arquivos");
        }

        return $obServidorVO;

    }

    public function setCookiesSite($value)
    {

        $secure = (strtolower(DOMAINPROTOCOL) == 'https');

        // cooki setado para usuario de site.
        // se este cookie existir e pq o mesmo e um usuario do sequence tambem
        // este podera ver publicacoes nao publicadas ainda, apenas internamente
        if (!setcookie("_sequs", md5($value), 0, "/", DOMAINCOOKIE, $secure, $secure)) {
            throw new SequenceException("Não foi possível salvar cookie _sequs no navegador");
        }

    }

    public function setCookiesUser($value)
    {

        // cooki setado para usuario de site.
        // se este cookie existir e pq o mesmo e um usuario do sequence tambem
        // este podera ver publicacoes nao publicadas ainda, apenas internamente
        if (!setcookie("_seqid", md5($value), 0, "/", DOMAINCOOKIE)) {
            throw new SequenceException("nao foi possivel salvar cookie _sequs no micro");
        }

    }

    public function setCookiesHashUser($value)
    {

        // cooki setado para usuario de site.
        // se este cookie existir e pq o mesmo e um usuario do sequence tambem
        // este podera ver publicacoes nao publicadas ainda, apenas internamente
        if (!setcookie("_seqauthhash", $value, strtotime('+30 days'), "/", DOMAINCOOKIE)) {
            throw new SequenceException("nao foi possivel salvar cookie _sequs no micro");
        }

    }

    public function distroyCookiesUser($name)
    {

        // cooki setado para usuario de site.
        // se este cookie existir e pq o mesmo e um usuario do sequence tambem
        // este podera ver publicacoes nao publicadas ainda, apenas internamente
        if (!setcookie($name, "", time() - 3600, "/", DOMAINCOOKIE)) {
            throw new SequenceException("nao foi possivel salvar cookie _sequs no micro");
        }

    }

    private function monitorErrosProcesso($text)
    {
        $obErro = new GeraLogErro();
        $obErro->setErrorBanco("COOKIE");
        $obErro->setErrorDescricao("COOKIE ERROR:", __FILE__, __LINE__, $text);
        $obErro->executaLogErros();
    }

    private function getBase64Encode($value)
    {
        return base64_encode($value);
    }

    private function getBase64Decode($value)
    {
        return base64_decode($value);
    }

}
