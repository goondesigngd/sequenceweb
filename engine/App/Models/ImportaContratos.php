<?php

class ImportaContratos {
	
	private $contratos;
	private $pedidos;
	
	public function listarDadosAMF(ContratosVO $dados = null) {
		$obQuery = new QueryManager ();
		
		$sqlFiltro = " SELECT
			p.codpedido,
			con.*,
			c.nome,
			e.endereco,
			e.numero,
			COALESCE((SELECT SUM(quantidade) 	FROM ambientescontratos WHERE codcontrato = con.codcontrato ),0) AS contaambientes,
			COALESCE((SELECT SUM(quantidade) 	FROM produtoscontratos  WHERE codcontrato = con.codcontrato ),0) AS contaprodutos,
			(SELECT SUM(valortotalcomdesconto) 	FROM ambientescontratos WHERE codcontrato = con.codcontrato ) AS totalbrutoamb,
			(SELECT SUM(valortotalcomdesconto) 	FROM produtoscontratos 	WHERE codcontrato = con.codcontrato ) AS totalbrutoprod
			FROM contratos con
			LEFT JOIN cadastros c ON c.codcadastro = con.codcliente
			LEFT JOIN enderecos e ON e.codendereco = con.codenderecoprojeto
			LEFT JOIN pedidos p ON p.codcontrato = con.codcontrato
			WHERE con.reciclar = false 
			AND p.codpedido is null
			AND con.aprovado = true ";
		
		if (! empty ( $dados->codprojeto )) {
			$sqlFiltro .= " AND con.codprojeto = {$dados->codprojeto } ";
		}
		
		if (! empty ( $dados->codcontrato )) {
			$sqlFiltro .= " AND con.codcontrato = {$dados->codcontrato} ";
		}
		
		if (! empty ( $dados->codcliente )) {
			$sqlFiltro .= " AND con.codcliente = {$dados->codcliente} ";
		}
		
		if (! empty ( $dados->codloja )) {
			$sqlFiltro .= " AND con.codloja = {$dados->codloja} ";
		}
		
		$obQuery->selectDados ( $sqlFiltro );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(PedidosVO $dados = NULL) {
		
		$this->pedidos = new Pedidos ();
		$this->contratos = new Contratos ();
		
		if (! empty ( $dados->codcontrato )) {
			// se houver contrato, então inclua um pedido com os dados do contrato.
			$dados->codpedido = ( int ) $this->pedidos->inserirDadosAMF ( $dados )->proximocodigo;
			$this->importarPedidos ( $dados );
			return $this->pedidos->listarDadosAMF ( $dados );
		}
	}
	
	private function importarPedidos(PedidosVO $pedidosVO) {
		
		$obQuery = new QueryManager ();
		$obQuery->selectDados ( " SELECT * FROM contratos WHERE codcontrato = {$pedidosVO->codcontrato} " );
		$arrDadosContrato = array ();
		$arrDadosContrato = $obQuery->getObjetoDados ();
		$pedidosVO->codcontrato = $arrDadosContrato [0]->codcontrato;
		$pedidosVO->codcliente = $arrDadosContrato [0]->codcliente;
		$pedidosVO->codendereco = $arrDadosContrato [0]->codenderecoprojeto;
		$pedidosVO->codloja = $arrDadosContrato [0]->codloja;
		$pedidosVO->codprojeto = $arrDadosContrato [0]->codprojeto;
		$pedidosVO->emissao = $pedidosVO->emissao;
		$this->pedidos->alterarDadosAMF ( $pedidosVO );
		// importa��o dos ambientes  e produtos do contrato para o pedido;
		

		//------------------------------------------------------
		//------------------------------------------------------		
		// loop nos ambientes do contrato;
		//------------------------------------------------------
		$ambientesContratosVO = new AmbientesContratosVO ();
		$ambientesContratosVO->codcontrato = $pedidosVO->codcontrato;
		$ambientesContratos = new AmbientesContratos ();
		$arrAmbientesContratos = array ();
		$arrAmbientesContratos = $ambientesContratos->listarDadosAMF ( $ambientesContratosVO );
		$ambientesPedidos = new AmbientesPedidos ();
		
		for($i = 0; $i < count ( $arrAmbientesContratos ); $i ++) {
			
			$obAmbientesPedidosVO = new AmbientesPedidosVO ();
			$obAmbientesPedidosVO->codpedido = $pedidosVO->codpedido;
			$obAmbientesPedidosVO->codambiente = $arrAmbientesContratos [$i]->codambiente;
			$obAmbientesPedidosVO->codfornecedor = $arrAmbientesContratos [$i]->codfornecedor;
			$obAmbientesPedidosVO->quantidade = $arrAmbientesContratos [$i]->quantidade;
			
			$obAmbientesPedidosVO->valorprojeto = $arrAmbientesContratos [$i]->valorunitario;
			$obAmbientesPedidosVO->valornegociado = $arrAmbientesContratos [$i]->valortotalcomdesconto;
			$obAmbientesPedidosVO->valorconferido = 0;
			$obAmbientesPedidosVO->codposicaopedido = 0;
			
			$obAmbientesPedidosVO->descricaoauxiliar = $arrAmbientesContratos [$i]->descricaoauxiliar;
			$obAmbientesPedidosVO->descricaocomplementar = $arrAmbientesContratos [$i]->descricaocomplementar;
			
			$obAmbientesPedidosVO->porta = $arrAmbientesContratos [$i]->porta;
			$obAmbientesPedidosVO->modeloporta = $arrAmbientesContratos [$i]->modeloporta;
			$obAmbientesPedidosVO->caixa = $arrAmbientesContratos [$i]->caixa;
			$obAmbientesPedidosVO->modelocaixa = $arrAmbientesContratos [$i]->modelocaixa;
			$obAmbientesPedidosVO->puxador = $arrAmbientesContratos [$i]->puxador;
			$obAmbientesPedidosVO->tampo = $arrAmbientesContratos [$i]->tampo;
			$obAmbientesPedidosVO->aramado = $arrAmbientesContratos [$i]->aramado;
			
			$arrProximoCodigo = $ambientesPedidos->inserirDadosAMF ();
			$obAmbientesPedidosVO->codambientepedido = $arrProximoCodigo->proximocodigo;
			$ambientesPedidos->alterarDadosAMF ( $obAmbientesPedidosVO );
		}
		
		//------------------------------------------------------
		//------------------------------------------------------		
		// loop nos ambientes do contrato;
		//------------------------------------------------------
		$produtosContratosVO = new ProdutosContratosVO ();
		$produtosContratosVO->codcontrato = $pedidosVO->codcontrato;
		$produtosContratos = new ProdutosContratos ();
		$arrProdutosContratos = array ();
		$arrProdutosContratos = $produtosContratos->listarDadosAMF ( $produtosContratosVO );
		$produtosPedidos = new ProdutosPedidos ();
		
		for($i = 0; $i < count ( $arrProdutosContratos ); $i ++) {
			$obProdutosPedidosVO = new ProdutosPedidosVO ();
			$obProdutosPedidosVO->codpedido = $pedidosVO->codpedido;
			$obProdutosPedidosVO->codproduto = $arrProdutosContratos [$i]->codproduto;
			$obProdutosPedidosVO->codfornecedor = $arrProdutosContratos [$i]->codfornecedor;
			$obProdutosPedidosVO->quantidade = $arrProdutosContratos [$i]->quantidade;
			
			$obProdutosPedidosVO->valorprojeto = $arrProdutosContratos [$i]->valorunitario;
			$obProdutosPedidosVO->valornegociado = $arrProdutosContratos [$i]->valortotalcomdesconto;
			$obProdutosPedidosVO->valorconferido = 0;
			$obProdutosPedidosVO->codposicaopedido = 0;
			
			$obProdutosPedidosVO->descricaoauxiliar = $arrProdutosContratos [$i]->descricaoauxiliar;
			$obProdutosPedidosVO->descricaocomplementar = $arrProdutosContratos [$i]->descricaocomplementar;
			
			$arrProximoCodigo = $produtosPedidos->inserirDadosAMF ();
			$obProdutosPedidosVO->codprodutopedido = $arrProximoCodigo->proximocodigo;
			$produtosPedidos->alterarDadosAMF ( $obProdutosPedidosVO );
		}
	}
}