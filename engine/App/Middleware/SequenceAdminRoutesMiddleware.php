<?php


// Utilizando na rota backend para rotas do Angular
class SequenceAdminRoutesMiddleware {

	use Tools;

	public function __invoke($request, $response, $next) {
		
		
		try{

			$lg = $request->getHeader('lg');

			if(!empty($lg)){
				$lg = $this->getBase64Decode($lg[0]);
			}

			if(empty($lg)){

				// não havendo header, tenta o cookie
				// imagens/arquivos internas não pdoem ser acessiveis publicamente.
				$obGeraSession = new GeraTxtSession();
				$lg = $obGeraSession-> getCodigoLojaCookie();


				//dd($lg);
				//throw new SequenceException("Código principal não recebido no header.");
			}
			
			// Posicionamento do arquivo de banco de dados
			// através do header do angular
			if(empty($lg)){
				throw new SequenceException("Código principal não reconhecido.");
			}

			@$user_id = $request->getHeader('sequence-user-id')[0];

			//if(empty($user_id)){
				//throw new SequenceException("Código usuario não reconhecido.");
			//}

			@$lg_unit = $request->getHeader('sequence-lg-unit')[0];

			//if(empty($lg_unit)){
				//throw new SequenceException("Código filial não reconhecido.");
			//}

			$GLOBALS['global_sequence_session_date'] = (object) ["sequence_user_id"=>$user_id, "sequence_lg_main"=>$lg,"sequence_lg_unit"=>$lg_unit];

			$obGeraSession = new GeraTxtSession();
			//$lg = $obGeraSession-> getCodigoLojaCookie();
			$servidorVO = $obGeraSession->getSessionServidor($lg);
			$queryManager = new QueryManager($servidorVO);
			
			return $next($request, $response);

		}catch(SequenceException $e){
	
			return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 403);

		}


		return $response->withJson(array('success' => false, 'msg' => 'Loja principal não informada.'), 403);
		
	}
}
