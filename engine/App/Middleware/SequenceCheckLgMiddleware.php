<?php

class SequenceCheckLgMiddleware
{

    use Tools;

    public function __invoke($request, $response, $next)
    {

        try {
            $route = $request->getAttribute('route');
            $args = $route->getArguments();

            $lg = $this->getVal($args, 'lg');

            if (!empty($lg)) {
                $lg = $this->getBase64Decode($lg);
            }

            // if (empty($lg)) {
            //     $obGeraSession = new GeraTxtSession();
            //     $lg = $obGeraSession->getCodigoLojaCookie();
            // }

            if (empty($lg)) {
                throw new SequenceException("Código principal não reconhecido.");
            }

            $obGeraSession = new GeraTxtSession();
            $servidorVO = $obGeraSession->getSessionServidor($lg);
            $queryManager = new QueryManager($servidorVO);

            return $next($request, $response);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 403);
        }

        return $response->withJson(array('success' => false, 'msg' => 'Loja principal não informada.'), 403);

    }
}
