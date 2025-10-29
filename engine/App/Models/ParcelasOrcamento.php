<?php

class ParcelasOrcamento extends  ADAO {

	public function listarDadosAMF(ParcelasOrcamentoVO $dados = null) {

		// Esta fun��o � usada pra pesquisar as parcelas da nota, e as parcelas do or�amento.
		// se for pesquisado no or�amento, ent�o � necess�rio passar o numero do or�amento apenas
		// se for pesquisado no faturamento mas gerado pelo projeto, ent�o � necess�rio codigo do projeto e codigo de contrato.
		// se for pesquisado no faturamento mas gerado pelo faturamento, ent�o  somente precisa do codigo do faturamento.

		$this->sql = " SELECT
					po.*,
					p.descricao AS descportador,
					(SELECT COUNT(codparcelaorcamento) FROM {$this->getSchema('chequesparcelasorcamentos')} WHERE codparcelaorcamento = po.codparcelaorcamento) AS contacheques,
					(SELECT max(numerocheque)  FROM {$this->getSchema('chequesparcelasorcamentos')} WHERE codparcelaorcamento = po.codparcelaorcamento) AS numerocheque
					FROM {$this->getSchema('parcelasorcamento')} po
					LEFT JOIN {$this->getSchema('portadores')} p ON po.codportador = p.codportador
					WHERE po.reciclar = false ";

		// se houver somente numero de orcamento.
		if (!empty($dados -> codorcamento) && ($dados -> codorcamento != 'null')) {
			$this->sql .= " AND po.codorcamento = {$dados->codorcamento} ";
		} else {

			// se houver somente numero de faturamento.
			if (!empty($dados -> codfaturamento) && ($dados -> codfaturamento != 'null')) {
				// Se houver codigo de projeto vinculado ao faturamento, ent�o traga as parcelas do projeto.
				if (!empty($dados -> codprojeto) && ($dados -> codprojeto != 'null') && !empty($dados -> codfaturamento) && ($dados -> codfaturamento != 'null')) {
					$this->sql .= " AND po.codprojeto = {$dados->codprojeto}
						 AND po.codorcamento = (SELECT codorcamento FROM {$this->getSchema('orcamentos')}  WHERE codprojeto = {$dados->codprojeto} AND selecionado = true)";
				} else {
					$this->sql .= " AND po.codfaturamento = {$dados->codfaturamento} ";
				}
			}

			// se houver somente numero de faturamento.
			if (!empty($dados -> codpedidovenda) && ($dados -> codpedidovenda != 'null')) {
				$this->sql .= " AND po.codpedidovenda = {$dados->codpedidovenda} ";
			}
			if (!empty($dados -> codparcelaorcamento) && ($dados -> codparcelaorcamento != 'null')) {
				$this->sql .= " AND po.codparcelaorcamento = {$dados->codparcelaorcamento} ";
			}

		}
		
		$this->sql .= " ORDER BY po.numeroparcela ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
	}

	public function listaParcelaToFaturas(ParcelasOrcamentoVO $dados = null) {

		// Esta fun��o � usada pra pesquisar as parcelas da nota, e as parcelas do or�amento.
		// se for pesquisado no or�amento, ent�o � necess�rio passar o numero do or�amento apenas
		// se for pesquisado no faturamento mas gerado pelo projeto, ent�o � necess�rio codigo do projeto e codigo de contrato.
		// se for pesquisado no faturamento mas gerado pelo faturamento, ent�o  somente precisa do codigo do faturamento.

		$this -> sql = " SELECT
					po.*,
					p.descricao AS descportador,
					(SELECT COUNT(codparcelaorcamento) FROM {$this->getSchema('chequesparcelasorcamentos')} WHERE codparcelaorcamento = po.codparcelaorcamento) AS contacheques,
					(SELECT max(numerocheque)  FROM {$this->getSchema('chequesparcelasorcamentos')} WHERE codparcelaorcamento = po.codparcelaorcamento) AS numerocheque
					FROM {$this->getSchema('parcelasorcamento')} po
					LEFT JOIN {$this->getSchema('portadores')} p ON po.codportador = p.codportador
					WHERE p.reciclar = false ";

		// se houver somente numero de faturamento.
		if (!empty($dados -> codfaturamento)) {
			$this -> sql .= " AND po.codfaturamento = {$dados->codfaturamento} ";
			$this -> lock = false;
		}

		// se houver somente numero de faturamento.
		if (!empty($dados -> codpedidovenda)) {
			$this -> sql .= " AND po.codpedidovenda = {$dados->codpedidovenda} ";
			$this -> lock = false;
		}

		if ($this -> lock) {
			$this -> sql .= " AND po.codparcelaorcamento = 0";
		}

		$this -> sql .= " ORDER BY po.numeroparcela ASC ";

		//throw new Exception($this -> sql);

		parent::select($this -> sql);

		return parent::getObjetoDados();
	}

	/* ##########  ATENÇÃO #############
	 * * FUTURAMENTE PRECISA SER CRIADA UMA CLASSE ESPECIFICA PARA A GERAÇÃO DE PARCELAS, ONDE AS INFORMAÇÕES PASSADAS SERÃO DA CLASSE
	 * ORCAMENTOS, ONDE ESTA CLASSE TERIA UMA PROPRIEDADE DO TIPO ARRAY QYE TRARÁ TODAS AS PARCELAS A SEREM GERADAS DE UMA UNICA VEZ.
	 * OS DEMAIS MÓDULOS IRAM UTILIZAR A CLASSE ORCAMENTO E A PROPRIEDADE PARCELAS (array) TAMBEM.
	 * ENTAO O CONTEUDO DA inserirDadosAMF DEVERÁ SER JOGADO PARA ESTA NOVA CLASSE
	 * */
	public function inserirDadosAMF($dados = null) {

		if ($dados == null) {

			$obQuery = new QueryManager();

			$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codparcelaorcamento) AS proximocodigo
												FROM {$obQuery->getSchema('parcelasorcamento')}  p
												WHERE p.codparcelaorcamento is null
												AND p.numeroparcela is null 
												AND p.reciclar = true ");

			$obQuery -> setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema('parcelasorcamento')}  (
            									codparcelaorcamento, numeroparcela)
    											VALUES (null,null) ");

			$obQuery -> setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codparcelaorcamento),0)) AS proximocodigo
												FROM {$obQuery->getSchema('parcelasorcamento')}   ");

			return $obQuery -> getCodigoRegistro();

		} else {

			$obQuery = new QueryManager();
			$obQuery -> strartTransaction(__METHOD__);

			$obQuery = new QueryManager();

			$obParcOrc = new ParcelasOrcamentoVO();
			// $obParcOrc -> codorcamento = TrataCaracteres::controleValorZerado($dados[0] -> codorcamento);
			// $obParcOrc -> codfaturamento = TrataCaracteres::controleValorZerado($dados[0] -> codfaturamento);
			// $obParcOrc -> codpedidovenda = TrataCaracteres::controleValorZerado($dados[0] -> codpedidovenda);
			$obParcOrc -> codorcamento = TrataCaracteres::controleValorZerado($dados->codorcamento);
			$obParcOrc -> codfaturamento = TrataCaracteres::controleValorZerado($dados->codfaturamento);
			$obParcOrc -> codpedidovenda = TrataCaracteres::controleValorZerado($dados->codpedidovenda);

			// $obQuery -> deleteDados("
			// DELETE FROM {$obQuery->getSchema('parcelasorcamento')}  
			// WHERE (codorcamento = {$obParcOrc->codorcamento}   
			// OR codfaturamento = {$obParcOrc->codfaturamento} 
			// OR codpedidovenda = {$obParcOrc->codpedidovenda}) 
			// ");

			$obParcOrc = new ParcelasOrcamentoVO();

			$dados->codorcamento = TrataCaracteres::controleValorZerado($dados->codorcamento);
			$dados->codfaturamento = TrataCaracteres::controleValorZerado($dados->codfaturamento);
			$dados->codpedidovenda = TrataCaracteres::controleValorZerado($dados->codpedidovenda);
			$dados->codprojeto = TrataCaracteres::controleValorZerado($dados->codprojeto);
			$dados->codportador = TrataCaracteres::controleValorZerado($dados->codportador);

			$obParcOrc->codorcamento = $dados->codorcamento;
			$obParcOrc->codportador = $dados->codportador;
			$obParcOrc->codfaturamento = $dados->codfaturamento;
			$obParcOrc->codpedidovenda = $dados->codpedidovenda;
			$obParcOrc->codprojeto = $dados->codprojeto;
			$obParcOrc->numeroparcela = $dados->numeroparcela;
			$obParcOrc->descricao = $dados->descricao;
			$obParcOrc->valorparcela = $dados->valorparcela;
			$obParcOrc->vencimento = $dados->vencimento;

			$obQuery -> insertDados("
		INSERT INTO {$obQuery->getSchema('parcelasorcamento')} (
				codportador, 
				codorcamento,
				codfaturamento,
				codpedidovenda,
				codprojeto, 
				numeroparcela, 
				vencimento, 
				descricao, 
				valorparcela,
				reciclar
				)VALUES (
				{$obParcOrc->codportador},
				{$obParcOrc->codorcamento},
				{$obParcOrc->codfaturamento},
				{$obParcOrc->codpedidovenda},
				{$obParcOrc->codprojeto},
				{$obParcOrc->numeroparcela},
				'{$obParcOrc->vencimento}',
				'{$obParcOrc->descricao}', 
				{$obParcOrc->valorparcela},
				false) ");

			// for ($i = 0; $i < getCounter($dados); $i++) {
			// 	$obParcOrc = new ParcelasOrcamentoVO();

			// 	$dados[$i] -> codorcamento = TrataCaracteres::controleValorZerado($dados[$i] -> codorcamento);
			// 	$dados[$i] -> codfaturamento = TrataCaracteres::controleValorZerado($dados[$i] -> codfaturamento);
			// 	$dados[$i] -> codpedidovenda = TrataCaracteres::controleValorZerado($dados[$i] -> codpedidovenda);
			// 	$dados[$i] -> codprojeto = TrataCaracteres::controleValorZerado($dados[$i] -> codprojeto);
			// 	$dados[$i] -> codportador = TrataCaracteres::controleValorZerado($dados[$i] -> codportador);

			// 	$obParcOrc -> codorcamento = $dados[$i] -> codorcamento;
			// 	$obParcOrc -> codportador = $dados[$i] -> codportador;
			// 	$obParcOrc -> codfaturamento = $dados[$i] -> codfaturamento;
			// 	$obParcOrc -> codpedidovenda = $dados[$i] -> codpedidovenda;
			// 	$obParcOrc -> codprojeto = $dados[$i] -> codprojeto;
			// 	$obParcOrc -> numeroparcela = $dados[$i] -> numeroparcela;
			// 	$obParcOrc -> descricao = $dados[$i] -> descricao;
			// 	$obParcOrc -> valorparcela = $dados[$i] -> valorparcela;
			// 	$obParcOrc -> vencimento = Datas::dataParaBanco($dados[$i] -> vencimento);

			// 	$obQuery -> insertDados("
			// INSERT INTO {$obQuery->getSchema('parcelasorcamento')} (
		    //         codportador, 
		    //         codorcamento,
		    //         codfaturamento,
		    //         codpedidovenda,
		    //         codprojeto, 
		    //         numeroparcela, 
		    //         vencimento, 
		    //         descricao, 
		    //         valorparcela,
		    //         reciclar
		    //         )VALUES (
        	// 	    {$obParcOrc->codportador},
        	// 	    {$obParcOrc->codorcamento},
        	// 	    {$obParcOrc->codfaturamento},
        	// 	    {$obParcOrc->codpedidovenda},
        	// 	    {$obParcOrc->codprojeto},
        	// 	    {$obParcOrc->numeroparcela},
            //         '{$obParcOrc->vencimento}',
            //         '{$obParcOrc->descricao}', 
            //         {$obParcOrc->valorparcela},
        	// 	    false) ");
			// }

			$obQuery = new QueryManager();
			$obQuery -> commitTransaction(__METHOD__);

			return $this -> listarDadosAMF($obParcOrc);
		}
	}

	public function alterarDadosAMF(ParcelasOrcamentoVO $dados) {

		$obQuery = new QueryManager();

		$dados -> descricao = TrataCaracteres::caracteresParaBanco($dados -> descricao);

		if ($dados -> codorcamento > 0) {
			// Pega o total das parcelas...
			$obQuery -> selectDados("
				SELECT 	{$obQuery->getSchema('ajustaparcelas('.$dados->codorcamento.','. $dados->valorparcela.', '.$dados->numeroparcela.','. $dados->codfaturamento.','. $dados->codpedidovenda.')')} ");

			// atualiza o regitro espcifico sem o valor da parcela;
			if (!empty($dados -> codorcamento)) {
				$obQuery -> updateDados("
                UPDATE {$obQuery->getSchema('parcelasorcamento')} SET 
                codportador         = {$dados->codportador}, 
                codorcamento        = {$dados->codorcamento}, 
                numeroparcela       = {$dados->numeroparcela}, 
                vencimento          = {$dados->vencimento}, 
                descricao           = '{$dados->descricao}'
                WHERE codparcelaorcamento = {$dados->codparcelaorcamento}  
                AND codorcamento    = {$dados->codorcamento} 
                AND numeroparcela   = {$dados->numeroparcela} 
                ");
			}

		}

		//** classe prepara notas usar este UPDATE pra gerar os titulos, gambiarra horivel, corrigir isto logo!
		if (!empty($dados -> codfaturamento)) {
			$obQuery -> updateDados("
				UPDATE {$obQuery->getSchema('parcelasorcamento')} SET 
				codportador			= {$dados->codportador},
				codfaturamento      = {$dados->codfaturamento}, 
				numeroparcela		= {$dados->numeroparcela}, 
       			vencimento			= {$dados->vencimento},
       			valorparcela           = {$dados->valorparcela},  
       			descricao			= '{$dados->descricao}'
				WHERE codparcelaorcamento = {$dados->codparcelaorcamento} 
				");
		}

		if (!empty($dados -> codpedidovenda)) {
			$obQuery -> updateDados("
                UPDATE {$obQuery->getSchema('parcelasorcamento')} SET 
                codportador         = {$dados->codportador}, 
                numeroparcela       = {$dados->numeroparcela}, 
                vencimento          = '{$dados->vencimento}', 
                descricao           = '{$dados->descricao}'
                WHERE codparcelaorcamento = {$dados->codparcelaorcamento}  
                AND codpedidovenda  = {$dados->codpedidovenda} 
                AND numeroparcela   = {$dados->numeroparcela} 
                ");
		}

		if ($dados -> copiarcheques == true) {
			$this -> copiarChequesParcelasOrcamento($dados);
		}
	}

	private function copiarChequesParcelasOrcamento(ParcelasOrcamentoVO $dados) {

		$obQuery = new QueryManager();
		$dados -> copiarcheques = ( boolean )$dados -> copiarcheques;

		// ************************************************************************
		// capitura as informa��es do cheque base;
		//************************************************************************
		$obQuery -> selectDados("
					SELECT *FROM {$obQuery->getSchema('chequesparcelasorcamentos')} 
					WHERE codparcelaorcamento = {$dados->codparcelaorcamento}
					AND numeroparcela = {$dados->numeroparcela} 
					LIMIT 1 
			");

		$dadosChequeBase = array();
		$dadosChequeBase = $obQuery -> getObjetoDados();

		$chequeBase = new ChequesParcelasOrcamentosVO();
		$chequeBase -> codparcelaorcamento = $dadosChequeBase[0] -> codparcelaorcamento;
		$chequeBase -> codbanco = $dadosChequeBase[0] -> codbanco;
		$chequeBase -> numeroparcela = $dadosChequeBase[0] -> numeroparcela;
		$chequeBase -> titular = $dadosChequeBase[0] -> titular;
		$chequeBase -> agencia = $dadosChequeBase[0] -> agencia;
		$chequeBase -> conta = $dadosChequeBase[0] -> conta;
		$chequeBase -> previsaocomp = $dadosChequeBase[0] -> previsaocomp;
		$chequeBase -> numerocheque = ( float )$dadosChequeBase[0] -> numerocheque;
		$chequeBase -> valor = $dadosChequeBase[0] -> valor;

		////////////////////////////////////////////////////////////////////////////
		// ************************************************************************
		// Lista todas as parcelas do orcamento, menos a atual;
		//************************************************************************
		$obQuery -> selectDados("
					SELECT *FROM {$obQuery->getSchema('parcelasorcamento')} 
					WHERE codorcamento 		 = {$dados->codorcamento} 
					AND codparcelaorcamento != {$dados->codparcelaorcamento} 
					AND numeroparcela 		> {$dados->numeroparcela}
					ORDER BY numeroparcela ASC 
			");

		$arrayParcelasOrcamento = array();
		$arrayParcelasOrcamento = $obQuery -> getObjetoDados();

		$controleNumCheque = $chequeBase -> numerocheque;

		$chequesParcelasOrcamentos = new ChequesParcelasOrcamentos();

		for ($i = 0; $i < getCounter($arrayParcelasOrcamento); $i++) {

			$chequesParcelasOrcamentosVO = new ChequesParcelasOrcamentosVO();

			$controleNumCheque++;

			$chequesParcelasOrcamentosVO -> codparcelaorcamento = $arrayParcelasOrcamento[$i] -> codparcelaorcamento;
			$chequesParcelasOrcamentosVO -> codbanco = $chequeBase -> codbanco;
			$chequesParcelasOrcamentosVO -> numeroparcela = $arrayParcelasOrcamento[$i] -> numeroparcela;
			$chequesParcelasOrcamentosVO -> titular = $chequeBase -> titular;
			$chequesParcelasOrcamentosVO -> agencia = $chequeBase -> agencia;
			$chequesParcelasOrcamentosVO -> conta = $chequeBase -> conta;
			$chequesParcelasOrcamentosVO -> previsaocomp = $arrayParcelasOrcamento[$i] -> vencimento;
			$chequesParcelasOrcamentosVO -> numerocheque = $controleNumCheque;
			$chequesParcelasOrcamentosVO -> valor = $arrayParcelasOrcamento[$i] -> valorparcela;

			//exclir o cheque corrente antes de criar a proxima;

			$chequesParcelasOrcamentos -> deletarChequeByCodParcela($chequesParcelasOrcamentosVO);

			$obQuery -> selectDados("
						INSERT INTO {$obQuery->getSchema('chequesparcelasorcamentos')} (
			            codparcelaorcamento, 
			            codbanco, 
			            numeroparcela, 
			            titular, 
			            agencia, 
			            conta, 
			            previsaocomp, 
			            numerocheque, 
			            valor, 
			            reciclar
			            )VALUES(
			            {$chequesParcelasOrcamentosVO->codparcelaorcamento},
			            {$chequesParcelasOrcamentosVO->codbanco},
			            {$chequesParcelasOrcamentosVO->numeroparcela},
			            '{$chequesParcelasOrcamentosVO->titular}', 
			            '{$chequesParcelasOrcamentosVO->agencia}',
			            '{$chequesParcelasOrcamentosVO->conta}',
			            '{$chequesParcelasOrcamentosVO->previsaocomp}',
			            '{$chequesParcelasOrcamentosVO->numerocheque}',
			            {$chequesParcelasOrcamentosVO->valor},
			            false )
			            ");
		}

	}

	public function deletarDadosAMF(ParcelasOrcamentoVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$obQuery->getSchema('agenda')}
									WHERE codagenda = {$dados->codbairro}
									AND codcolaborador = {$dados->codcolaborador} 
									");
		return $obQuery -> getObjetoDados();

	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ParcelasOrcamentoVO $dados) {
        if (empty($dados->codparcelaorcamento)) {
            $dados->codparcelaorcamento = $this->inserirDadosAMF($dados)->codparcelaorcamento;
        } else {
			if (empty($dados->inativar)) {
				$dados->inativar = 'f';
			}
	
			$dados->mandatoryProp(array("codparcelaorcamento", "codpedidovenda"));
	
			$this->alterarDadosAMF($dados);
		}

        return $dados->codparcelaorcamento;

    }
    public function excluir(ParcelasOrcamentoVO $dados) {
        $dados->mandatoryProp(array("codparcelaorcamento"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("parcelasorcamento")}
									WHERE codparcelaorcamento = {$dados->codparcelaorcamento} ");
        //return $obQuery->getObjetoDados();
    }

}
