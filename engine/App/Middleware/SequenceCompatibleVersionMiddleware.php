<?php

class SequenceCompatibleVersionMiddleware
{

    use Tools;

    public function __invoke($request, $response, $next)
    {

        try {

            if (CORS_ORIGIN != '*' && $request->getHeader('origin')[0] != CORS_ORIGIN) {
                return $response->withJson(['success' => false, 'msg' => 'Origem de acesso improcedente para ' . $request->getHeader('origin')[0]], 400);
            }

            // Se não passou o header na request, retorna erro
            if (empty($request->getHeader('sequence-version')) || empty($request->getHeader('sequence-version')[0])) {
                return $response->withJson(['success' => false, 'msg' => 'Versão do sistema não identificado no cabeçalho http.'], 400);
            }

            // Se as versões não conferem, retorna erro
            if ($request->getHeader('sequence-version')[0] != SEQUENCE_VERSION) {
                return $response->withJson(['success' => false, 'msg' => 'Sua versão do sistema é incompatível e precisa ser atualizada. Experimente limpar o cache do seu navegador com CTRL+SHIFT+R e tente acesse-lo novamente.'], 400);
            }

            return $next($request, $response);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }

    }
}
