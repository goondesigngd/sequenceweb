<?php

class GeraLogErros {

	private $diretorioBase;
	private $nomeArquivo = 'erros.txt';
	private $arquivo;
	private $linha;
	private $sql;
	private $erroBanco;
	private $codigoloja;
	public $erro;

	public function __construct() {
		
		$this -> diretorioBase = DIRLOG;

	}

	public function setNomeArquivo($nome) {
		$this -> nomeArquivo = $nome;
	}

	public function setDiretorioBase($diretorio) {
		$this -> diretorioBase = $diretorio;
	}

	public function setErrorBanco($erro) {
		$this -> erroBanco = $erro;
	}

	public function setErrorDescricao($textErro, $arquivo, $linha, $sql = null) {
		$this -> erro = utf8_decode($textErro);
		$this -> arquivo = $arquivo;
		$this -> linha = $linha;
		$this -> sql = $sql;
	}

	public function executaLogErros() {

		if ($this -> erroBanco == true) {

			$nomeDefinitivo = $this -> diretorioBase . '/' . $this -> nomeArquivo;
			$dataCorrente = @date('d/m/Y - H:i:s');
			$menssagem = "";
			$menssagem .= "Codigo Loja:  Nao informado \n";
			$menssagem .= "Erro: Erro Sistema ZEND. \n";
			$menssagem .= "Descricao: {$this->erro} \n";
			$menssagem .= "Data de log: {$dataCorrente} \n";
			$menssagem .= "Arquivo: {$this -> arquivo } \n";
			$menssagem .= "Linha: {$this -> linha } \n";

			if ($this -> sql != null) {
				$menssagem .= "SQL USADO: " . $this -> sql . " \n";
			}

			$menssagem .= str_repeat("-", 100) . "\n";
			$menssagem .= "\n\n";

			if (!is_dir($this -> diretorioBase)) {
				if (@mkdir($this -> diretorioBase, 0777, true) === false) {
					throw new Exception($menssagem);
				}
			}

			$recFile = fopen($nomeDefinitivo, "a+");
			fwrite($recFile, $menssagem);
			fclose($recFile);
		}
	}

	public function newExecErrors() {

		if ($this -> erroBanco == true) {
			$nomeDefinitivo = $this -> diretorioBase . '/' . $this -> nomeArquivo;
			$dataCorrente = @date('d/m/Y - H:i:s');
			$menssagem = "";
			$menssagem .= "Erro: Erro Sistema ZEND.\n";
			$menssagem .= "Descricao: {$this->erro }\n";
			$menssagem .= "Data de log: {$dataCorrente} \n";
			$menssagem .= "Arquivo: {$this -> arquivo} \n";
			$menssagem .= "Linha: {$this -> linha} \n";

			$menssagem .= str_repeat("-", 100) . "\n";
			$menssagem .= "\n\n";

			if (!is_dir($this -> diretorioBase)) {
				mkdir($this -> diretorioBase, 0777, true);
			}

			$recFile = fopen($nomeDefinitivo, "a+");
			fwrite($recFile, $menssagem);
			fclose($recFile);
		}
	}

	public function writeExceptionsErrors($codempresa, $empresa, $class, $function, $message) {
		$nomeDefinitivo = $this -> diretorioBase . '/' . $this -> nomeArquivo;
		$dataCorrente = @date('d/m/Y - H:i:s');
		$menssagem = "";
		$menssagem .= "Cod: {$codempresa} \n";
		$menssagem .= "Empresa: {$empresa} \n";
		$menssagem .= "Erro: Excessoes \n";
		$menssagem .= "Data de log: {$dataCorrente} \n";
		$menssagem .= "Arquivo: {$class} \n";
		$menssagem .= "Funcao: {$function} \n";
		$menssagem .= "Mensagem: {$message} \n";

		$menssagem .= str_repeat("-", 100) . "\n";
		$menssagem .= "\n\n";

		if (!is_dir($this -> diretorioBase)) {
			mkdir($this -> diretorioBase, 0777, true);
		}

		$recFile = fopen($nomeDefinitivo, "a+");
		fwrite($recFile, $menssagem);
		fclose($recFile);
	}

}
