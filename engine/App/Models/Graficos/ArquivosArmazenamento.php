<?php

class ArquivosArmazenamento {

	public function listarDadosAMF(ArquivosArmazenamentoVO $dados = null) {

		$obQuery = new QueryManager();

		$arrCollection = array();

		/**
		 * Substiuido
		 * Rodrigo Werlin
		 * 26/06/18
		 */
		//$diretorio = "fotos/" . $obQuery -> getSchema() . "/";

		$diretorio = DIRFILES . $obQuery -> getSchema() . DIRECTORY_SEPARATOR;

		//$diretorio = "files/" . $obQuery -> getSchema() . "/";

		// abre o diretório
		if (is_dir($diretorio)) {
			$ponteiro = opendir($diretorio);
			// monta os vetores com os itens encontrados na pasta
			while ($nome_itens = readdir($ponteiro)) {
				if (is_file($diretorio . $nome_itens)) {

					$filesVO = new FilesVO();
					$filesVO -> link = $nome_itens;

					$files = new Files();
					$arrDt = array();
					$arrDt = $files -> getFileByName($filesVO);

					$obClass = new stdClass();
					$obClass -> name = $diretorio . $nome_itens;
					$obClass -> size = filesize($diretorio . $nome_itens);
					$obClass -> reference = (getCounter($arrDt) > 0 ? 1 : 0);
					$arrCollection[] = $obClass;
				}
			}

			return $arrCollection;
		}

	}

	public function deletarDadosAMF(ArquivosArmazenamentoVO $dados = null) {
		@unlink($dados -> name);
	}

}
