<?php

class GerarNewsletters extends ADAO {

	public function listarDadosAMF(PublicacoesVO $dados = null) {

		try {

			//*********************************************
			//INICIA A TRANSAÇÃO
			//*********************************************
			$obQuery = new QueryManager();
			$obQuery->strartTransaction(__METHOD__);

			//*********************************************
			//LISTA LOJAS
			//*********************************************
			$lojas = new Lojas();
			$lojas -> listarDadosAMF(new LojasVO());

			//*********************************************
			//LISTA PÁGINA
			//*********************************************
			$paginasVO = new PaginasVO();
			$paginasVO -> codpagina = $dados -> codpagina;

			if (0 == (int)$paginasVO -> codpagina) {
				throw new SequenceException("Necessário informar o codigo da pagina - " . __LINE__);
			}

			$paginas = new Paginas();
			$paginas -> getPaginaByCod($paginasVO);

			$paginasVO -> codgrupoemail = $paginas -> result[0] -> codgrupoemail;
			$paginasVO -> modelo = trim($paginas -> result[0] -> modelo);

			//*********************************************
			//INSERE NOVA NEWSLETTER E GERA PRÓXIMO CODIGO
			//*********************************************
			$newslettersVO = new NewslettersVO();
			$newsletters = new Newsletters();
			$obNextNews = $newsletters -> inserirDadosAMF($newslettersVO);

			if (0 == (int)$obNextNews -> proximocodigo) {
				throw new SequenceException("Próximo codigo nao foi gerado - " . __LINE__);
			}

			//*********************************************
			// COPIAR OS DADOS E ALTERA O REGISTRO DO NOVO INSERT
			//*********************************************
			$newslettersVO -> codnewsletter = (int)$obNextNews -> proximocodigo;
			$newslettersVO -> codloja = (int)$lojas -> result[0] -> codloja;
			$newslettersVO -> emailremetente = $lojas -> result[0] -> email;
			$newslettersVO -> nomeremetente = $lojas -> result[0] -> fantasia;
			$newslettersVO -> datacriacao = $this -> utils -> setQuotationMarkToDb($this -> utils -> getCurrentDate());
			$newslettersVO -> tipo = 2;
			$newslettersVO -> codpagina = (int)$paginasVO -> codpagina;
			$newslettersVO -> texto = trim(TrataCaracteres::caracteresParaBancoHtml($paginasVO -> modelo));

			//*********************************************
			// LOCALIZAÇAO DA STRING DE LOOP
			//*********************************************
			$loopStartWord = "[publicacao:start-loop]";
			$loopEndWord = "[publicacao:end-loop]";

			$posStartLoop = strpos($newslettersVO -> texto, $loopStartWord);
			$posEndLoop = strpos($newslettersVO -> texto, $loopEndWord);

			$loopStartString = "";
			$loopEndString = "";

			if ($posStartLoop && $posEndLoop) {

				// recorta a parte inicial do modelo
				$loopStartString = substr($newslettersVO -> texto, 0, $posStartLoop);

				// recorta a parte do loop do modelo
				$lenth = ($posEndLoop - ($posStartLoop + strlen($loopStartWord)));
				$loopString = substr($newslettersVO -> texto, $posStartLoop + strlen($loopStartWord), $lenth);

				// recorta a parte final do modelo
				$loopEndString = substr($newslettersVO -> texto, $posEndLoop + strlen($loopEndWord));

			} else {

				$loopString = $newslettersVO -> texto;

			}

			//*********************************************
			//LISTA PUBLICAÇÕES SELECIONADAS NO CONVERSOR
			// loop no array de publicacoes selecionadas
			//*********************************************
			for ($i = 0; $i < getCounter($dados -> publications); $i++) {

				$newLoopString = $loopString;

				// guarda codigo da publicacao na newsletter quando for apenas uma
				$newslettersVO -> codpublicacao = $dados -> publications[$i] -> codpublicacao;
				$newslettersVO -> assunto = $dados -> publications[$i] -> titulo;

				//$publicacoes = new Publicacoes();
				//$publicacoes -> getPublicacaoPaginas($dados);

				if (0 == (int)$newslettersVO -> codpublicacao) {
					throw new SequenceException("Nao foi informado codigo de publicacao para a newsletter " . __LINE__);
				}

				// replaces de textos
				$newLoopString = str_replace(array("[publicacao:titulo]"), $dados -> publications[$i] -> titulo, $newLoopString);
				$newLoopString = str_replace(array("[publicacao:subtitulo]"), $dados -> publications[$i] -> subtitulo, $newLoopString);
				$newLoopString = str_replace(array("[publicacao:texto]"), nl2br($this -> getDinamicText($dados -> publications[$i] -> texto)), $newLoopString);
				$newLoopString = str_replace(array("[publicacao:titulolink]"), $dados -> publications[$i] -> titulolink, $newLoopString);
				$newLoopString = str_replace(array("[publicacao:link]"), $dados -> publications[$i] -> link, $newLoopString);

				$loopStartString .= $newLoopString;

				// copia das imagens por publicacao
				// sera copiado todas as imagens de cada publicacao
				// e sera levado para newletters tendo a capa setado com na publicacao

				$obFotoCadastrosVO = new FotosCadastrosVO();
				$obFotoCadastrosVO -> codpublicacao = $newslettersVO -> codpublicacao;

				$obFotosCadastros = new FotosCadastros();
				$obFotosCadastros -> listToServices($obFotoCadastrosVO);

				for ($ifot = 0; $ifot < $obFotosCadastros -> countResults; $ifot++) {

					$obFotoCadastrosVO = new FotosCadastrosVO();
					$obFotoCadastrosVO -> codnewsletter = $newslettersVO -> codnewsletter;

					$imagemGd = new Imagens("", $this -> utils -> getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros -> getItem($ifot, 'fotogd')));
					$imagemGd -> justCopyFiles("_gd_" . $newslettersVO -> codnewsletter, "fotos", ConexaoPadrao::getSchema());
					$obFotoCadastrosVO -> fotogd = $imagemGd -> getNovoNome();

					$imagemPq = new Imagens("", $this -> utils -> getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros -> getItem($ifot, 'fotopq')));
					$imagemPq -> justCopyFiles("_pq_" . $newslettersVO -> codnewsletter, "fotos", ConexaoPadrao::getSchema());
					$obFotoCadastrosVO -> fotopq = $imagemPq -> getNovoNome();

					$obFotosCadastros -> cadastraImgNewsletters($obFotoCadastrosVO);

				}

			}

			$newslettersVO -> texto = $loopStartString . $loopEndString;
			//$newslettersVO -> texto;
			$newslettersVO -> texto = $this -> utils -> getCompressedText($newslettersVO -> texto);

			//*********************************************
			// LISTA EMAILS
			// HAVENDO DEFINIÇÃO DE GRUPOA NA PAGINA DA PUBLICAÇÃO,
			// ENTÃO SELECIONA OS GRUPOS
			//*********************************************
			if (((int)$paginasVO -> codgrupoemail) > 0) {

				$emailsVO = new EmailsVO();
				$emailsVO -> codgrupoemail = $paginasVO -> codgrupoemail;

				if (0 == (int)$emailsVO -> codgrupoemail) {
					throw new SequenceException("Necessário informar o codigo do grupo de emails - " . __LINE__);
				}

				$emailsNewslettersVO = new EmailsNewslettersVO();
				$emailsNewslettersVO -> codnewsletter = $newslettersVO -> codnewsletter;
				$emailsNewslettersVO -> emails = array();

				$emails = new Emails();
				$emails -> listarDadosAMF($emailsVO);

				for ($i = 0; $i < getCounter($emails -> result); $i++) {

					$emailsNewslettersVO -> emails[] = $emails -> result[$i] -> codemail;
				}

				$emailsNewsletters = new EmailsNewsletters();
				$emailsNewsletters -> inserirDadosAMF($emailsNewslettersVO);

				$newslettersVO -> codgrupoemail = $paginasVO -> codgrupoemail;

			}

			//*********************************************
			// COPIA IMAGENS DA PUBLICACAO
			//*********************************************
			/*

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

			 $obImag = new Imagens(null, $imgTemp);

			 $obFotosCadastros = new FotosCadastros();
			 $obFotoCadastrosVO = new FotosCadastrosVO();
			 $obFotoCadastrosVO -> codproduto = $produtosVO -> codproduto;
			 $obFotoCadastrosVO -> importado = 1;
			 $obFotoCadastrosVO -> fotocapa = 0;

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

			 */

			$newsletters -> emptyRec = false;
			$newsletters -> alterarDadosAMF($newslettersVO);

			//*********************************************
			//FINALIZA A TRANSAÇÃO
			//*********************************************
			$obQuery = new QueryManager();
			$obQuery->commitTransaction(__METHOD__);

			//*********************************************
			//RETORNA O NOVO REGISTRO CRIADO
			//*********************************************
			$newslettersVO = new NewslettersVO();
			$newslettersVO -> codnewsletter = $obNextNews -> proximocodigo;
			return $newsletters -> listarDadosAMF($newslettersVO);

		} catch(SequenceException $e) {
			echo $e -> getMessage();
		}
	}

	// recorte o texto, deixa com uma quantidade especifica de caracteres
	public function getDinamicText($text) {

		if (!empty($text)) {
			$util = new Utils();
			$par = $util -> getValParameter("maxcharsnewstext");
			if ($par != false && 0 < (int)$par) {
				$text = substr($text, 0, $par);

				/* acrecenta texto ao final do texto*/
				$util = new Utils();
				$par = $util -> getValParameter("addnewsfinaltext");
				if ($par != false && strlen($par) > 0) {
					$text .= $par;
				}

			}

		}

		return $text;
	}

}
