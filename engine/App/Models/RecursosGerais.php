<?php

class RecursosGerais extends ADAO {

	public function inserirDadosAMF(RecursosGeraisVO $dados) {

		if ($dados -> tipo == 1) {
			// cadastra parametros no cadastro da loja
			$lojasVO = new LojasVO();
			$lojasVO -> setProp("codloja", $dados -> codloja);

			$lojas = new Lojas();
			$lojas -> emptyRec = false;

			$lojasVO -> nfeparameters = $lojas -> getConfigJson($lojasVO);

			$lojas -> alterarDadosAMF($lojasVO);

			throw new SequenceException("Parametros gravados com sucesso");

		}

		if ($dados -> tipo == 2) {

			$dados -> mandatoryProp(array("codloja"));

			// gera chave publicas e privadas para cadatro da loja
			$lojasVO = new LojasVO();
			$lojasVO -> setProp("codloja", $dados -> codloja);

			$lojas = new Lojas();
			$lojas -> setNewPublicKeys($lojasVO);

			$lojasVO = new LojasVO();
			$lojasVO -> setProp("codloja", $dados -> codloja);

			return $lojas -> listarDadosAMF($lojasVO);

		}

	}

}
