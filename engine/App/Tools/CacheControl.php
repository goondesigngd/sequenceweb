<?php

/**
 * Esta classe será utilizada juntamente com as instrucoes de SQL
 * Inserts, update and delete destroi os cache e select cria os caches
 * tudo isto com base na tabela informada
 *
 * Todo insert ocorre em uma tabela especifica.
 * 1 - Toda consulta será feita buscando o conteúdo em um arquivo físico
 *     específico.
 *
 * 2 - Nao havendo o arquivo, será buscado os dados do banco de dados para
 *     entao se criar o arquivo.
 *
 * 3 - No momento da consulta será verificado se o arquivo de cache expirou,
 * 	   se caso positivo um nova consulta será feita.
 *
 * 4 - toda vez que um arquivo nao existir será feita uma consulta, mas se o
 *     arquivos existe com data expirada, deverá ser recriado o arquivo de cache
 * 	   e atualizado o dicionário de cache com a exclusao do registro e insert
 *     de novo.
 *
 * 5 - Insert, update or delete de uma tabela deverá remover o arquivo físico
 *     e seus registros do dicionário de cache.
 *
 * 6 - A data de criacao do registro do dicionário de cache deverá ser a mesma
 *    do arquivo fixo.
 *
 * 7 - A exclusao dos registros físico deverao ser feitas através da relaçao
 *    dos registros do dicionário de cache.
 *
 */

class CacheControl {
	public $result = false;
	/**
	 * Tempo padrão de cache
	 *
	 * @var string
	 */
	private static $time = '10 minutes';
	/**
	 * Local onde o cache será salvo
	 *
	 * Definido pelo construtor
	 *
	 * @var string
	 */
	private $folder;
	/**
	 * Construtor
	 *
	 * Inicializa a classe e permite a definição de onde os arquivos
	 * serão salvos. Se o parâmetro $folder for ignorado o local dos
	 * arquivos temporários do sistema operacional será usado
	 *
	 * @uses Cache::setFolder() Para definir o local dos arquivos de cache
	 *
	 * @param string $folder Local para salvar os arquivos de cache (opcional)
	 *
	 * @return void
	 */
	public function __construct($folder = null) {

		$folder = CACHE_FOLDER . "data";
		
		$this -> setFolder($folder);
	}

	/**
	 * Metodo que recupera o conteúdo de um arquivo fixo com base na
	 * Key informada
	 * @param $key pode ser um SQL
	 */
	public function hasData($key) {
		if (is_array($key) || is_object($key)) {
			$key = serialize($key);
		}

		// check whather data exist in the apc sistem, then retur data from apc, else return false;
		$key_encrypt = $this -> getEncryptedValue($key);

		return $this -> result = $this -> read($key_encrypt);

	}

	public function getData() {
		return $this -> result;
	}

	public function store($key, $data, $time = null) {

		if (is_array($key) || is_object($key)) {
			$key = serialize($key);
		}

		if ($key && $data) {
			$key_encrypt = $this -> getEncryptedValue($key);
			$key = $this -> scapes($this -> getCompressedText($key));
			$key_compact = $this -> getCompactValue($key);
			// exclusao da chave para alteracao do time and date
			$obQueryDel = new QueryManager();
			$sql = " DELETE FROM {$obQueryDel->getSchema('cachecontrol')} WHERE keycache = '{$key_encrypt}' ";
			$obQueryDel -> executeSql($sql);

			$type_cache = CACHECONTROL_TYPE;

			$util = new Utils();
			// 1- Store data in the database chace control
			$obQuery = new QueryManager();
			if ($obQuery -> executeSql(" INSERT INTO {$obQuery->getSchema("cachecontrol")} (keycache, compactsql, fullsql, timecreated, cachetype) 
										VALUES ('{$key_encrypt}','{$key_compact}','{$key}','{$util -> getCurrentTime()}','{$type_cache}')")) {

				return $this -> save($key_encrypt, $data, $time);

			}
		}

		return false;
	}

	public function destroy($key) {

		// distroy all of relationchip that existis in the cache tables
		if (!empty($key)) {
			$reference = trim($key);
			$reference = $this -> getCompactValue($reference);
			$obQueryApc = new QueryManager();

			$sql = "SELECT * FROM {$obQueryApc->getSchema('cachecontrol')} WHERE compactsql ILIKE '%{$reference}%' ";
			$obQueryApc -> executeSql($sql);

			for ($i = 0; $i < getCounter($obQueryApc -> arrResult); $i++) {
				$key = $obQueryApc -> arrResult[$i] -> keycache;
				// 2 - store data in the APC repository

				$this -> deleteData($key);

				$obQueryDel = new QueryManager();
				$sql = " DELETE FROM {$obQueryDel->getSchema('cachecontrol')} WHERE keycache = '{$key}' ";
				$obQueryDel -> executeSql($sql);

			}
		}

	}

	protected function getCompactValue($value) {
		$value = strtoupper(str_replace(['-', '_'], ' ', $value));
		return str_replace(' ', '', $value);
	}

	protected function getEncryptedValue($value) {
		$value = strtoupper(str_replace(['-', '_'], ' ', $value));
		return md5(str_replace(' ', '', $value));
	}

	protected function scapes($value) {
		//return addslashes ( str_replace(array("'","\\"), "", $value));
		return str_replace(array("'", "\\"), array("''", "\\\\"), $value);
	}

	protected function getCompressedText($html) {
		$temp = preg_replace('/\s+/', ' ', $html);
		return trim($temp);
	}

	/**
	 * Define onde os arquivos de cache serão salvos
	 *
	 * Irá verificar se a pasta existe e pode ser escrita, caso contrário
	 * uma mensagem de erro será exibida
	 *
	 * @param string $folder Local para salvar os arquivos de cache (opcional)
	 *
	 * @return void
	 */
	protected function setFolder($folder) {
		// Se a pasta existir, for uma pasta e puder ser escrita

		if (file_exists($folder) && is_dir($folder) && is_writable($folder)) {
			$this -> folder = $folder;
		} else {
			if (!@mkdir($folder, 0777, true)) {
				throw new Exception('Não foi possível acessar/criar a pasta de cache: ' . $folder);
			}
		}
	}

	/**
	 * Gera o local do arquivo de cache baseado na chave passada
	 *
	 * @param string $key Uma chave para identificar o arquivo
	 *
	 * @return string Local do arquivo de cache
	 */
	protected function generateFileLocation($key) {
		//return $this -> folder . DIRECTORY_SEPARATOR . sha1($key) . '.tmp';
		return $this -> folder . DIRECTORY_SEPARATOR . $key . '.tmp';
	}

	/**
	 * Cria um arquivo de cache
	 *
	 * @uses Cache::generateFileLocation() para gerar o local do arquivo de cache
	 *
	 * @param string $key Uma chave para identificar o arquivo
	 * @param string $content Conteúdo do arquivo de cache
	 *
	 * @return boolean Se o arquivo foi criado
	 */
	protected function createCacheFile($key, $content) {
		// Gera o nome do arquivo
		$filename = $this -> generateFileLocation($key);
		// Cria o arquivo com o conteúdo
		$put = file_put_contents($filename, $content);
		if (!$put) {
			throw new Exception('Não foi possível criar o arquivo de cache em:' . $filename);
		}

		return $content;
	}

	/**
	 * Salva um valor no cache
	 *
	 * @uses Cache::createCacheFile() para criar o arquivo com o cache
	 *
	 * @param string $key Uma chave para identificar o valor cacheado
	 * @param mixed $content Conteúdo/variável a ser salvo(a) no cache
	 * @param string $time Quanto tempo até o cache expirar (opcional)
	 *
	 * @return boolean Se o cache foi salvo
	 */
	private function save($key, $content, $time = null) {
		$time = strtotime(!is_null($time) ? $time : self::$time);

		// 2 - store data in the APC repository
		if (CACHECONTROL_TYPE == 'apc') {
			$content = serialize(array('expires' => $time, 'content' => $content));
			//throw new Exception($time);
			return apc_store($key, $content);
		}
		if (CACHECONTROL_TYPE == 'file') {
			$content = serialize(array('expires' => $time, 'content' => $content));
			return $this -> createCacheFile($key, $content);
		}

	}

	/**
	 * Salva um valor do cache
	 *
	 * @uses Cache::generateFileLocation() para gerar o local do arquivo de cache
	 *
	 * @param string $key Uma chave para identificar o valor cacheado
	 *
	 * @return mixed Se o cache foi encontrado retorna o seu valor, caso contrário retorna NULL
	 */
	public function read($key) {

		if (CACHECONTROL_TYPE == 'apc') {

			$cache = unserialize(apc_fetch($key));

			if ($cache['expires'] > time()) {

				return $cache['content'];
			} else {
				$this -> deleteData($key);
			}
		}

		if (CACHECONTROL_TYPE == 'file') {
			$filename = $this -> generateFileLocation($key);
			if (file_exists($filename) && is_readable($filename)) {
				$cache = unserialize(file_get_contents($filename));
				if ($cache['expires'] > time()) {
					return $cache['content'];
				} else {
					@unlink($filename);
				}
			}

		}

		return false;
	}

	public function deleteData($key) {

		if (CACHECONTROL_TYPE == 'apc') {
			apc_delete($key);
		}
		if (CACHECONTROL_TYPE == 'file') {
			$filename = $this -> generateFileLocation($key);
			if (file_exists($filename) && is_readable($filename)) {
				@unlink($filename);
			}
		}

	}

}
