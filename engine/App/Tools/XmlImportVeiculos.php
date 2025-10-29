<?php

class XmlImportVeiculos {

	private $url;
	private $content;
	private $diretorioBaseColagem;
	private $subdir;
	private $paginasVO;

	public function __construct($url, $subdir, $codpagina) {
		$this -> url = $url;

		$this -> diretorioBaseColagem = "temp/";
		$this -> subdir = $subdir;

		///echo $this->diretorioBaseColagem ;
		if (!is_dir($this -> diretorioBaseColagem)) {
			if (!mkdir($this -> diretorioBaseColagem, 0777)) {
				$this -> msgErroGeral = 'nao foi possivel cria o diretorio';
				$this -> obErro -> setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this -> msgErroGeral);
				$this -> obErro -> executaLogErros();
				throw new Exception("Nao foi possivel criar o diretorio: " . $this -> diretorioBaseColagem);
			}
		}

		//echo $this->diretorioBaseColagem . $subDir;
		$this -> diretorioBaseColagem .= $this -> subdir . '/';
		if (!is_dir($this -> diretorioBaseColagem)) {
			if (!mkdir($this -> diretorioBaseColagem, 0777)) {
				$this -> msgErroGeral = 'nao foi possivel cria o diretorio';
				$this -> obErro -> setErrorDescricao("Erro Class: " . __CLASS__, __FILE__, __LINE__, $this -> msgErroGeral);
				$this -> obErro -> executaLogErros();
				throw new Exception("Nao foi possivel criar o diretorio: " . $this -> diretorioBaseColagem);
			}
		}

		$this -> content = @file_get_contents($this -> url);
		if (!$this -> content) {
			throw new Exception('Nao foi possivel recuperar arquivo remoto de ' . $this -> url);
		}

		$paginas = new Paginas();
		$this -> paginasVO = new PaginasVO();
		$this -> paginasVO -> codpagina = $codpagina;

		$arrpag = $paginas -> listarDadosAMF($this -> paginasVO);

		$this -> paginasVO -> alturafixagd = $arrpag[0] -> alturafixagd;
		$this -> paginasVO -> tipodimensaopq = $arrpag[0] -> tipodimensaopq;
		// tipo de tratamento de dimenssao de imagens pequenas
		$this -> paginasVO -> tipodimensaogd = $arrpag[0] -> tipodimensaogd;
		// tipo de tratamento de dimenssao de imagens grandes
		$this -> paginasVO -> dimensaofixapq = $arrpag[0] -> dimensaofixapq;
		// dimensao fixa para recortar a imagem grande
		$this -> paginasVO -> dimensaofixagd = $arrpag[0] -> dimensaofixagd;
		// dimensao fixa para recortar a imagem grande
		$this -> paginasVO -> alturafixapq = $arrpag[0] -> alturafixapq;
		$this -> paginasVO -> largurafixapq = $arrpag[0] -> largurafixapq;
		$this -> paginasVO -> alturafixagd = $arrpag[0] -> alturafixagd;
		$this -> paginasVO -> largurafixagd = $arrpag[0] -> largurafixagd;
	}

	public function loadXml() {
		//$url = utf8_encode($url);
		$arrSimpleXMLElement = array();
		$arrSimpleXMLElement = simplexml_load_string($this -> content);
		for ($i = 0; $i < getCounter($arrSimpleXMLElement -> veiculo); $i++) {

			/*********** ALTERAÇAO INCLUSAO DE CATEGORIAS
			 ***************************************/
			$grupoProdutos1 = new GrupoProdutos1();
			$grupoProdutos1VO = new GrupoProdutos1VO();
			$grupoProdutos1VO -> descricao = $arrSimpleXMLElement -> veiculo[$i] -> categoria;
			$arrGprod1 = $grupoProdutos1 -> listarDadosAMF($grupoProdutos1VO);
			if (getCounter($arrGprod1) == 0) {
				$grupoProdutos1VO -> codgrupo1 = $grupoProdutos1 -> inserirDadosAMF() -> proximocodigo;
			} else {
				$grupoProdutos1VO -> codgrupo1 = $arrGprod1[0] -> codgrupo1;
			}
			$grupoProdutos1VO -> inativar = 'false';
			$grupoProdutos1 -> alterarDadosAMF($grupoProdutos1VO);

			/*********** ALTERAÇAO INCLUSAO DE MARCAS
			 ***************************************/
			$grupoProdutos2 = new GrupoProdutos2();
			$grupoProdutos2VO = new GrupoProdutos2VO();
			$grupoProdutos2VO -> descricao = $arrSimpleXMLElement -> veiculo[$i] -> marca;
			$arrGprod2 = $grupoProdutos2 -> listarDadosAMF($grupoProdutos2VO);
			if (getCounter($arrGprod2) == 0) {
				$grupoProdutos2VO -> codgrupo2 = $grupoProdutos2 -> inserirDadosAMF() -> proximocodigo;
			} else {
				$grupoProdutos2VO -> codgrupo2 = $arrGprod2[0] -> codgrupo2;
			}
			$grupoProdutos2VO -> inativar = 'false';
			$grupoProdutos2 -> alterarDadosAMF($grupoProdutos2VO);

			/*********** ALTERAÇAO INCLUSAO DE ??
			 ***************************************/
			/*
			 $grupoProdutos3 = new GrupoProdutos3();
			 $grupoProdutos3VO = new GrupoProdutos3VO();
			 $grupoProdutos3VO -> descricao = $arrSimpleXMLElement -> veiculo[$i] -> modelo;
			 $arrGprod3 = $grupoProdutos3 -> listarDadosAMF($grupoProdutos3VO);
			 if (getCounter($arrGprod3) == 0) {
			 $grupoProdutos3VO -> codgrupo3 = $grupoProdutos3 -> inserirDadosAMF() -> proximocodigo;
			 } else {
			 $grupoProdutos3VO -> codgrupo3 = $arrGprod3[0] -> codgrupo3;
			 }
			 $grupoProdutos3VO -> inativar = 'false';
			 $grupoProdutos3 -> alterarDadosAMF($grupoProdutos3VO);*/

			// Alteraca ou inclusao de produto
			$produtosVO = new ProdutosVO();
			$produtosVO -> referencia = $arrSimpleXMLElement -> veiculo[$i] -> id_anuncio;
			$produtosVO -> importado = 1;

			$produtos = new Produtos();
			$arrProd = $produtos -> pesquisaParaImportacaoXml($produtosVO);
			if (getCounter($arrProd) == 0) {
				$produtosVO -> codproduto = $produtos -> inserirDadosAMF() -> proximocodigo;
			} else {
				$produtosVO -> codproduto = $arrProd[0] -> codproduto;
			}

			if ($produtosVO -> codproduto == null) {
				throw new Exception("Código do produto nao encontrato");
			}

			$produtosVO -> codgrupo1 = $grupoProdutos1VO -> codgrupo1;
			$produtosVO -> codgrupo2 = $grupoProdutos2VO -> codgrupo2;
			//$produtosVO->codgrupo3 = $grupoProdutos3VO -> codgrupo3;
			$produtosVO -> descricao = $arrSimpleXMLElement -> veiculo[$i] -> modelo;
			$produtosVO -> observacoes = $arrSimpleXMLElement -> veiculo[$i] -> observacoes;
			$produtosVO -> venda = $arrSimpleXMLElement -> veiculo[$i] -> valor;
			$produtosVO -> un = 1;
			$produtosVO -> codpagina = $this -> paginasVO -> codpagina;

			$produtosVO -> fichatecnica .= "Ano Fabricaçao " . $arrSimpleXMLElement -> veiculo[$i] -> anof . ",\r\n";
			$produtosVO -> fichatecnica .= "Ano Modelo " . $arrSimpleXMLElement -> veiculo[$i] -> anom . ",\r\n";
			$produtosVO -> fichatecnica .= "Status " . $arrSimpleXMLElement -> veiculo[$i] -> status . ",\r\n";
			$produtosVO -> fichatecnica .= "Placa " . $arrSimpleXMLElement -> veiculo[$i] -> placa . "\,r\n";
			$produtosVO -> fichatecnica .= "KM " . $arrSimpleXMLElement -> veiculo[$i] -> kilometragem . ",\r\n";
			$produtosVO -> fichatecnica .= "Cambio " . $arrSimpleXMLElement -> veiculo[$i] -> cambio . ",\r\n";
			$produtosVO -> fichatecnica .= "Portas " . $arrSimpleXMLElement -> veiculo[$i] -> portas . ",\r\n";
			$produtosVO -> fichatecnica .= "Combustível " . $arrSimpleXMLElement -> veiculo[$i] -> combustivel . ",\r\n";
			$produtosVO -> fichatecnica .= "Cor " . $arrSimpleXMLElement -> veiculo[$i] -> cor . ",\r\n";
			$produtosVO -> fichatecnica .= "Cidade " . $arrSimpleXMLElement -> veiculo[$i] -> cidade . ",\r\n";
			/*
			 $arrSimpleXMLElement -> veiculo[$i] -> anof;
			 $arrSimpleXMLElement -> veiculo[$i] -> anom;
			 $arrSimpleXMLElement -> veiculo[$i] -> status;
			 $arrSimpleXMLElement -> veiculo[$i] -> placa;
			 $arrSimpleXMLElement -> veiculo[$i] -> kilometragem;
			 $arrSimpleXMLElement -> veiculo[$i] -> cambio;
			 $arrSimpleXMLElement -> veiculo[$i] -> portas;
			 $arrSimpleXMLElement -> veiculo[$i] -> combustivel;
			 $arrSimpleXMLElement -> veiculo[$i] -> cor;

			 $arrSimpleXMLElement -> veiculo[$i] -> complemento_valor;

			 $arrSimpleXMLElement -> veiculo[$i] -> caminho_fotos;
			 $arrSimpleXMLElement -> veiculo[$i] -> foto1;
			 $arrSimpleXMLElement -> veiculo[$i] -> num_fotos;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_air_bag;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_air_bag_duplo;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_alarme;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_ar_condicionado;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_ar_quente;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_bagageiro;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_bancos_eletricos;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_bancos_couro;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_blindado;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_cd_player;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_computador_bordo;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_conta_giros;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_desembacador_traseiro;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_direcao_hidraulica;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_disqueteira;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_farol_neblina;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_freio_abs;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_freio_disco;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_interface;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_limpador_traseiro;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_lona_maritima;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_mp3_player;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_partida_eletrica;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_protetor_cacamba;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_radio;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_retrovisores_eletricos;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_rodas_liga_leve;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_sensor_chuva;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_sensor_estacionamento;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_teto_solar;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_travas_eletricas;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_turbo;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_vidros_eletricos;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_vidros_verdes;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_volante_regulagem;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_adaptado_deficiente;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_inter_clima;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_inter_cooler;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_rodoar;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_sofa_cama;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_cabine;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_suspensao;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_tracao;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_carroceria;
			 $arrSimpleXMLElement -> veiculo[$i] -> opc_chassi;
			 $arrSimpleXMLElement -> veiculo[$i] -> data_cadastro;*/

			$produtos -> alterarDadosAMF($produtosVO);

			// inclusao das imagens
			$arrPhotos = array();
			$arrPhotos = explode(';', $arrSimpleXMLElement -> veiculo[$i] -> fotos);

			// DELETA TODAS AS IMAGEMS DO PRODUTO EM QUESTAO
			$obFotosCadastros = new FotosCadastros();
			$obFotoCadastrosVO = new FotosCadastrosVO();
			$obFotoCadastrosVO -> codproduto = $produtosVO -> codproduto;
			$obFotoCadastrosVO -> importado = 1;

			$obFotosCadastros -> excluirFotosPorGrupo($obFotoCadastrosVO);

			// LOOP DAS IMAGENS QUE VEM DO XML
			for ($i2 = 0; $i2 < getCounter($arrPhotos); $i2++) {

				$arrPhotos[$i2] = trim($arrPhotos[$i2]);

				if (!empty($arrPhotos[$i2])) {

					$imgTemp = $this -> diretorioBaseColagem . $arrPhotos[$i2];

					$this -> baixaImagem($arrSimpleXMLElement -> veiculo[$i] -> caminho_fotos, $arrPhotos[$i2], $imgTemp);

					$obImag = new Imagens(null, $imgTemp);

					$obFotosCadastros = new FotosCadastros();
					$obFotoCadastrosVO = new FotosCadastrosVO();
					$obFotoCadastrosVO -> codproduto = $produtosVO -> codproduto;
					$obFotoCadastrosVO -> importado = 1;
					$obFotoCadastrosVO -> fotocapa = 0;
					
					if ($arrPhotos[$i2] == trim($arrSimpleXMLElement -> veiculo[$i] -> foto1)) {
						$obFotoCadastrosVO -> fotocapa = 1;
					}

					if (!empty($obFotoCadastrosVO -> codproduto)) {

						if ($this -> paginasVO -> tipodimensaogd == 1) {
							$obImag -> carregaImagem($this -> paginasVO -> dimensaofixagd, '_gd_' . $obFotoCadastrosVO -> codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
						} else {
							$obImag -> carregaImagemTamanhoFixo($this -> paginasVO -> largurafixagd, $this -> paginasVO -> alturafixagd, '_gd_' . $obFotoCadastrosVO -> codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
						}

						$obFotoCadastrosVO -> fotogd = $obImag -> getNovoNome();

						if ($this -> paginasVO -> tipodimensaopq == 1) {
							$obImag -> carregaImagem($this -> paginasVO -> dimensaofixapq, '_pq_' . $obFotoCadastrosVO -> codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
						} else {
							//se a imagem for cortada, entao primeiro redimensione a imagem para um tamanho aproximado, e entao corte.
							$obImag -> carregaImagem($this -> paginasVO -> largurafixapq, '_pq_' . $obFotoCadastrosVO -> codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
							$obImag -> carregaImagemTamanhoFixo($this -> paginasVO -> largurafixapq, $this -> paginasVO -> alturafixapq, '_pq_' . $obFotoCadastrosVO -> codproduto, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag -> getDirBaseColagem());
						}

						$obFotoCadastrosVO -> fotopq = $obImag -> getNovoNome();

						$obFotosCadastros -> cadastraImgProdutos($obFotoCadastrosVO);

						unlink($imgTemp);
					}

				}

			}

			/*

			 <>CHEVROLET</marca>
			 <>MONTANA SPORT 1.8 LEG.BAIXA</modelo>
			 <>2004</anof>
			 <>2005</anom>
			 <>SEMINOVO</status>
			 <>I</placa>
			 <>0</kilometragem>
			 <>Manual</cambio>
			 <>2 portas</portas>
			 <>Gasolina</combustivel>
			 <>VERMELHA</cor>
			 <>24900.00</valor>
			 <></complemento_valor>
			 <>BENTO GONÇALVES</cidade>
			 <>Veículo em ótimas condições, legalizada baixa!!  Venha conferir!!</observacoes>
			 <>http://cache.carrosnaserra.com.br/anuncios/uploads/fotos/roni/G/</caminho_fotos>
			 <>5112576432c079ab63905c96c8e456ed.jpg</foto1>
			 <>5112576432c079ab63905c96c8e456ed.jpg;1f265df1881099db2512e9ed4eeb7beb.jpg;9b097fc8eeedb08073e24317de6ac00a.jpg;caa0346664bdf5f0c0f49a847c752686.jpg;83c86f9d49eee35dad51cf5c383551c5.jpg</fotos>

			 <>si
			 <>2014-10-09</data_cadastro>
			 * */

		}

		throw new Exception('Importaçao finalizada com sucesso');
	}

	private function baixaImagem($path, $img, $paste) {

		$dir = '';
		$link = $path . $img;

		$dadosImagem = getimagesize($link);

		switch ($dadosImagem [2]) {
			case IMAGETYPE_GIF :
				$imgType = imagecreatefromgif($link);
				break;
			case IMAGETYPE_JPEG :
				$imgType = imagecreatefromjpeg($link);
				break;
			case IMAGETYPE_PNG :
				$imgType = imagecreatefrompng($link);
				break;
		}

		$imgAlocada = imagecreatetruecolor($dadosImagem[0], $dadosImagem[1]);
		imagecopyresampled($imgAlocada, $imgType, 0, 0, 0, 0, $dadosImagem[0], $dadosImagem[1], $dadosImagem[0], $dadosImagem[1]);

		switch ($dadosImagem [2]) {
			case IMAGETYPE_GIF :
				imagegif($imgAlocada, $paste);
				break;
			case IMAGETYPE_JPEG :
				imagejpeg($imgAlocada, $paste, 100);
				break;
			case IMAGETYPE_PNG :
				imagepng($imgAlocada, $paste, 1, PNG_NO_FILTER);
				break;
		}

	}

}
