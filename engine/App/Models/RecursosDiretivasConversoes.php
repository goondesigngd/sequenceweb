<?php

class RecursosDiretivasConversoes extends ADAO {

	public function listarDadosAMF(RecursosDiretivasConversoesVO $dados) {

		$diretivasConversoesVO = new DiretivasConversoesVO();
		$diretivasConversoesVO -> coddiretivaconversao = $dados -> coddiretivaconversao;

		$ddiretivasConversoes = new DiretivasConversoes();
		$ddiretivasConversoes -> convert($diretivasConversoesVO);

	}

}
