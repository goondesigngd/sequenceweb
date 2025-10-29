<?php

//namespace App\Controllers;

//use App\Tools\Tools;
use App\Tools\WebSupport;

/**
 * Classe basse para todos os cotrollers da API
 *
 */

class AuthMiddleware
{

    /**
     * integrando o uso de trait
     */
    use Tools;

    use WebSupport;

    /**
     * Example middleware invokable class
     *
     * @param  \Psr\Http\Message\ServerRequestInterface $request  PSR7 request
     * @param  \Psr\Http\Message\ResponseInterface      $response PSR7 response
     * @param  callable                                 $next     Next middleware
     *
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function __invoke($request, $response, $next)
    {

        if (!get_session_login()) {

            Helpers::setSession("_keeplink", Helpers::currentUrl());

            if (Helpers::getCookie("codigo") !== false && Helpers::getCookie("_seqauthhash") !== false) {

                $dtFoca = ConexaoPadrao::getConexaoFoca($this->getBase64Decode(Helpers::getCookie("codigo")));

                $obQuery = new QueryManager($dtFoca);

                $centroAcessosUsuariosVO = new CentroAcessosUsuariosVO();
                $centroAcessosUsuariosVO->hash = Helpers::getCookie("_seqauthhash");
                $centroAcessosUsuariosVO->dispositivo = $this->getBrowserName();
                $centroAcessosUsuariosVO->ipacesso = $this->getIpAddress();

                $centroAcessosUsuarios = new CentroAcessosUsuarios();
                $centroAcessosUsuarios->verifyHash($centroAcessosUsuariosVO);

                if (getCounter($centroAcessosUsuarios->result) > 0) {

                    $user = (new Usuarios())->row("usuarios", "codusuario", $centroAcessosUsuarios->get("codusuario"));

                    $loginVO = new LoginVO();
                    $loginVO->codlojamain = $user->get("codlojamain");
                    $loginVO->usuario = $user->get("usuario");
                    $loginVO->senha = $user->get("senha");

                    $login = new Login();
                    $login->setSessionLogin($login->accessPreparate($loginVO, $dtFoca));

                } else {
                    return $response->withHeader('Location', url_redirect("logout"));
                }

            } else {
                return $response->withHeader('Location', url_redirect("login"));
            }

        }

        $response = $next($request, $response);

        // $response -> getBody() -> write('BEFORE');
        // $response = $next($request, $response);
        // $response -> getBody() -> write('AFTER');

        return $response;
    }

}
