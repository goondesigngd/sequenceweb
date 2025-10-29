<?php

/**
 * Promove relacionamento entre tags e publicações
 * Viabiliza acesso a busca de tags por publicações
 * Autor: Rodrigo Werlin
 * Data: 24-08-2018
 * *************************************************
 *
 */

class RelacoesTagsController extends Controller {

	/* to API */
	public function lista($request, $response) {

		try {
			$this -> initApiValidations($request, $response);

			/**
			 * Abre conexao mediante autorizacao de loja
			 */
			$this -> authStore($this -> getObjectElementByProperty($this -> json_parsed, 'lg'));

			$relacoesTagsVO = new RelacoesTagsVO();

			//$relacoesTagsVO -> codpagina = $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "codpagina");
			$relacoesTagsVO -> codtag = (int)$this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "codtag");
			$relacoesTagsVO -> codpublicacao = (int)$this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "codpublicacao");
			$relacoesTagsVO -> inativar = $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "inativar");
			$relacoesTagsVO -> limite = $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "limite");

			if (isset($this -> json_parsed -> filter_params -> ordem)) {

				foreach ($this -> json_parsed -> filter_params -> ordem as $key => $value) {
					$relacoesTagsVO -> ordem[$key] = strip_tags($value);
				}

			}

			if (isset($this -> json_parsed -> filter_params -> conditions)) {

				foreach ($this -> json_parsed -> filter_params -> conditions as $key => $value) {
					$relacoesTagsVO -> sqlcondition[] = strip_tags($value);
				}

			}

			$relacoesTags = new RelacoesTags();
			$relacoesTags -> listDistinctToAPi($relacoesTagsVO);

			$this -> data = $this -> paginations($relacoesTags -> result);

			$this -> data = $this -> getDataResponseClient($this -> data);

		} catch(SequenceException $e) {
			$this -> data = $this -> getDataResponseClient($this -> data, $e -> getMessage(), false);

		}

		return $response -> withJson($this -> data, 200);

	}

}
