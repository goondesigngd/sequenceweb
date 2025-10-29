<?php

namespace Pagamentos\models;

use Pagamentos\collections\PagamentoItemCollection;

class PagamentoTransparente extends Pagamento {


	private $itens;
	private $valorFrete;
	private $descricaoFrete;
	private $parcelas;
	private $cartaoCredito;

    public function __construct($id, $referencia, $valor, $callbackSucesso, $callbackErro, $cliente, $endereco, $formaPagamento, $observacoes = "", $itens = null, $parcelas = 1, $valorFrete = 0, $descricaoFrete = "") {
        parent::__construct($id, $referencia, $valor, $callbackSucesso, $callbackErro, $cliente, $endereco, $formaPagamento, $observacoes);

		$this->parcelas = $parcelas;
        $this->valorFrete = $valorFrete;
        $this->descricaoFrete = $descricaoFrete;

		if(is_null($itens)) {
			$this->itens = new PagamentoItemCollection();
		} else {
			$this->itens = $itens;
		}
    }



	public function getItens() {
		return $this->itens;
	}

	public function setItens($itens) {
		$this->itens = $itens;
	}

	public function getValorFrete() {
		return $this->valorFrete;
	}

	public function setValorFrete($valorFrete) {
		$this->valorFrete = $valorFrete;
	}

	public function getDescricaoFrete() {
		return $this->descricaoFrete;
	}

	public function setDescricaoFrete($descricaoFrete) {
		$this->descricaoFrete = $descricaoFrete;
	}

	public function getParcelas() {
		return $this->parcelas;
	}

	public function setParcelas($parcelas) {
		$this->parcelas = $parcelas;
	}

	public function getCartaoCredito() {
		return $this->cartaoCredito;
	}

	public function setCartaoCredito($cartaoCredito) {
		$this->cartaoCredito = $cartaoCredito;
	}

}
