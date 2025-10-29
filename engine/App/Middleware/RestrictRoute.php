<?php

use Respect\Validation\Validator as v;

/**
 * RestrictRoute for Slim.
 */
class RestrictRoute {

	use \Tools;

	protected $options = ['ip' => null, ];

	/**
	 * Create new RestrictRoute service provider.
	 *
	 * @param array $options
	 */
	public function __construct(array $options = []) {
		$this -> options = array_merge($this -> options, $options);
	}

	/**
	 * RestrictRoute.
	 * Verifica o IP do servidor, armazenado no arquivo data_ini
	 * Caso IP do usuário esteja dentro do range permitido, será possível acessar o site/api
	 * caso contrário, é retornado um erro de acesso 401
	 */
	public function __invoke($request, $response, $next) {

		$ipAddress = $request -> getServerParam('REMOTE_ADDR');
		
		try {
			$this -> getOrigemAddr($this -> getLoja());
			
		} catch (Exception $cod_loja) {
			return $response -> withStatus(401);
		}

		if ($this -> options['ip']) {
			if (is_array($this -> options['ip'])) {
				$isAllowed = false;
				foreach ($this->options['ip'] as $range) {
					if (v::ip($range) -> validate($ipAddress)) {
						$isAllowed = true;
					}
				}
				if ($isAllowed === false) {
					return $response -> withStatus(401);
				}
			} elseif (!v::ip($this -> options['ip']) -> validate($ipAddress)) {
				return $response -> withStatus(401);
			}
		}

		return $next($request, $response);
	}

	/**
	 * Retorna o código da loja
	 *
	 * @return array
	 */
	public function getLoja() {

		$cod = (int)\Helpers::getVariableByGet('cod_loja');

		/**
		 * Não encontrando o código da loja, retorna o valor da constante CODEMPRESA do main .env
		 * Rodrigo Werlin
		 * 06/06/2018
		 */

		if ($cod === 0) {
			$cod = (CODEMPRESA ?? $cod);
		}

		return $cod;

	}

	/**
	 * Set the options array.
	 *
	 * @param array $options The options array.
	 */
	public function setOptions(array $options) {
		$this -> options = $options;
	}

	public function getOrigemAddr($cod_loja) {

		$obGeraSession = new GeraTxtSession();

		$this -> options['ip'] = preg_split('/\r\n|\r|\n/', $obGeraSession -> getDataInit($cod_loja)['ipacessoapi']);

	}

}
