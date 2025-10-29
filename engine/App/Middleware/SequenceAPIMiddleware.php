<?php

class SequenceAPIMiddleware
{

    use Tools;

    public function __invoke($request, $response, $next)
    {

        try {

			//throw new SequenceException("tooken: ".$request->getHeader('token')[0]);
			//throw new SequenceException("tooken: ".$request->getHeader('codloja')[0]);

            // Se não passou o token na request, retorna 403
            if (empty($request->getHeader('token'))) {
                throw new SequenceException("Token não identificado.");
            }

            // Se não passou o lg na request, retorna 403
            if (empty($request->getHeader('lg'))) {
                throw new SequenceException("Campo loja principal não informado");
            }

            // Armazena o lg convertido
            //$lg = $this->getBase64Decode($request->getHeader('lg')[0]);
            $lg = $request->getHeader('lg')[0];

            // Conecta com o banco correto
            $obGeraSession = new GeraTxtSession();
            $servidorVO = $obGeraSession->getSessionServidor($lg);
            $queryManager = new QueryManager($servidorVO);


            @$user_id = $request->getHeader('sequence_user_id')[0];

			if(empty($user_id)){

                $user_id = API_DEFAULT_USER;

            }

			if(empty($user_id)){

                throw new SequenceException("usuário de sistema deve ser informado no uso da API.");

            }

            $usuario = $queryManager->getRowByKey("usuarios", "codusuario", $user_id, $throwEx = false);

            if(empty($usuario->get("codusuario"))){
                throw new SequenceException("usuário de sistema inválido no uso da API.");
            }


			@$lg_unit = $request->getHeader('sequence_lg_unit')[0];

			//if(empty($lg_unit)){
				//throw new SequenceException("Código filial não reconhecido.");
			//}

            $GLOBALS['global_sequence_session_date'] = (object) ["sequence_user_id"=>$user_id, "sequence_lg_main"=>$lg,"sequence_lg_unit"=>$lg_unit];

            // Se não passou o codloja na request, pega a loja padrão
            if (empty($request->getHeader('codloja'))) {
                $lojasModel = new Lojas();
                $lojasModel->listarDadosLojaPrincipal();
                $codloja = $lojasModel->get('codloja');
            } else {
                $codloja = $request->getHeader('codloja')[0];
            }

            // Busca pelo token e pelo codloja
            $apiClientsVO = new ApiClientsVO();
            $apiClientsVO->token = $request->getHeader('token')[0];
            $apiClientsVO->codloja = $codloja;
            
            $apiClientsModel = new ApiClients();
            $apiClientsModel->listarDadosAMF($apiClientsVO);

            // Se não encontrar o token para a loja, retorna 403
            if (empty($apiClientsModel->result)) {
                throw new SequenceException("Token de acesso inválido");
            }

            // Se o token é válido, manda para o fluxo do sistema
            return $next($request, $response);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 403);
        }
    }
}
