<?php

class CamposTabelasGenericasController extends Controller {

	/**
	 * Lista dos registros para responder com json
	 */
	public function data($request, $response) {

		/**
		 * Listagem de dados
		 */

		//$this -> getVal($body, 'email');
		$body = $request -> getParsedBody();

		// print_r($body);
		// exit ;

		$modelVO = new CamposTabelasGenericasVO();
		$modelVO -> codcampotabelagenerica = $this -> getVal($body, 'id');
		$modelVO -> codtabelagenerica = $this -> getVal($body, 'codtabelagenerica');

		$model = new CamposTabelasGenericas();
		$model -> listToServices($modelVO);

		//$result["draw"] = 1;
		$result["recordsTotal"] = $model -> countResults;
		$result["recordsFiltered"] = $model -> countResults;
		$result["success"] = true;
		$result["result"] = $model -> result;

		return $response -> withJson($result, 200);

	}

}
