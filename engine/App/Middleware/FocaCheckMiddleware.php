<?php

//namespace App\Controllers;

use App\Tools\WebSupport;
/**
 * Classe basse para todos os cotrollers da API
 *
 */

class FocaCheckMiddleware {

	/**
	 * integrando o uso de trait
	 */
	use Tools;

	use WebSupport;

	private $msg_access = "Acesso somente com autenticação neste momento.";

	/**
	 * Example middleware invokable class
	 *
	 * @param  \Psr\Http\Message\ServerRequestInterface $request  PSR7 request
	 * @param  \Psr\Http\Message\ResponseInterface      $response PSR7 response
	 * @param  callable                                 $next     Next middleware
	 *
	 * @return \Psr\Http\Message\ResponseInterface
	 */
	public function __invoke($request, $response, $next) {

		$lockFocaAccess = new LockFocaAccess();
		
		if($lockFocaAccess -> checkLock()){
			return $response -> withJson(['msg'=>$this->msg_access], 503);
		}

		$response = $next($request, $response);

		// $response -> getBody() -> write('BEFORE');
		// $response = $next($request, $response);
		// $response -> getBody() -> write('AFTER');

		return $response;
	}

}
