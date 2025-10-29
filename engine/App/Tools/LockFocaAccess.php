<?php



class LockFocaAccess {

	private $diretorioBase;
	private $nomeArquivo;
	private $extenssao;

	public function __construct() {

		$this -> diretorioBase = DIRLOG . "Sessions/";

		//throw new SequenceException($this -> diretorioBase);

		$this -> nomeArquivo = "foca-lock";
		$this -> extenssao = ".fca";
	}

	// Cria file com os dados da loja e o cookie com o codigo da loja;
	public function setFile() {

		if (!is_dir($this -> diretorioBase)) {
			if (!mkdir($this -> diretorioBase, 0777, true)) {
				throw new SequenceException("Nao foi possivel criar o arquivo em " . $this -> diretorioBase);
			}
		}

		$file = $this -> diretorioBase . $this -> nomeArquivo . $this -> extenssao;

		$put = file_put_contents($file, serialize(["time"=>time()]));

		if (!$put) {
			throw new SequenceException('Não foi possível criar o arquivo de lock foca em: ' . $file);
		}

	}

	// Check File Lock Exist
	public function checkLock() {

		$file = $this -> diretorioBase . $this -> nomeArquivo . $this -> extenssao;
		return file_exists($file);

	}


}
