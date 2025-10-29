<?php

class ImagensArmazenamento {

	public function listarDadosAMF(ImagensArmazenamentoVO $dados = null) {

		$obQuery = new QueryManager();

		$arrCollection = array();

		/**
		 * Substiuido
		 * Rodrigo Werlin
		 * 26/06/18
		 */
		//$diretorio = "fotos/" . $obQuery -> getSchema() . "/";

		$diretorio = DIRFOTOS . $obQuery -> getSchema() . DIRECTORY_SEPARATOR;

		// abre o diretório
		if (is_dir($diretorio)) {

			//throw new SequenceException("dentro");

			$ponteiro = opendir($diretorio);
			// monta os vetores com os itens encontrados na pasta
			while ($nome_itens = readdir($ponteiro)) {
				if (is_file($diretorio . $nome_itens)) {

					$fotosCadastrosVO = new FotosCadastrosVO();
					$fotosCadastrosVO -> fotogd = $nome_itens;
					$fotosCadastrosVO -> fotopq = $nome_itens;

					$fotosCadastros = new FotosCadastros();
					$arrDt = array();
					$arrDt = $fotosCadastros -> getImgByName($fotosCadastrosVO);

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

	public function deletarDadosAMF(ImagensArmazenamentoVO $dados = null) {
		@unlink($dados -> name);
	}

}
