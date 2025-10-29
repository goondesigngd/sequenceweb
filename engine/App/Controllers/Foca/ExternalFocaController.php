<?php

//namespace foca;

use Slim\Http\Request;
use Slim\Http\Response;

class ExternalFocaController extends Controller {


	/**
	 * Gerar a estrutura de banco de dados para o foca
	 * se não houver
	 */
	public function generate(Request $request, Response $response) {
		
		try{


			$conexaoFoca = ConexaoFoca::getConnection();

			if(!$conexaoFoca -> checkStructure()){
				$conexaoFoca -> generate();
			}
		 
			return $response -> withHeader('Location', url("foca/form"));

		} catch(SequenceException $e) {
			return $e -> getMessage();
		}
	}

	/* descadastra o email da lista de mailing*/
	public function browser(Request $request, Response $response, $args) {
		

		$conexaoFoca = ConexaoFoca::getConnection();

		if(!$conexaoFoca -> checkStructure()){
			return $response -> withHeader('Location', url("foca/generate"));
		}

		if(!$conexaoFoca -> checkExistentRow()){
			return $response -> withHeader('Location', url("foca/form"));
		}

		/**
		 * Listagem de publicacoes
		 */
		$conexaoFoca = ConexaoFoca::getConnection();
		$conexaoFoca -> listAnyCustomers(new ConexaoFocaVO());

		$this -> addMeta("title", "Lista empresas Foca");
		
		return view("foca", array("result" => $conexaoFoca -> result, "meta" => $this -> getMeta()));

	}

	/**
	 * descadastra o email da lista de mailing 
	 */
	public function form(Request $request, Response $response, $args = null) {

		$conexaoFocaVO = new ConexaoFocaVO();
		$conexaoFocaVO -> clientes_id = $this -> getVal($args, 'lg');

		$conexaoFoca = ConexaoFoca::getConnection();

		
		// Não havendo código de empresa, busca da session
		if(!empty($conexaoFocaVO -> clientes_id)){

			$conexaoFoca -> listAnyCustomers($conexaoFocaVO);

			$result_serv =  $conexaoFoca->result;
			
		}else{
			
			$result_serv = array(new stdClass());
			$result_serv[0]->servidor = FOCA_LOCALBANCO;
			$result_serv[0]->nomebancodados = FOCA_NOMEBANCO;
			$result_serv[0]->usuariobancodados = FOCA_USUARIOBANCO;
			$result_serv[0]->senhabancodados = FOCA_SENHABANCO;
			$result_serv[0]->portaservidor = FOCA_PORTA;
			$result_serv[0]->schema = "sch_";
			$result_serv[0]->dominio = DOMAIN;
		}

		$this -> addMeta("title", "Form Cadastro Foca");

		return view("foca-form", array("result" => $conexaoFoca -> result,"result_serv" => $result_serv, "meta" => $this -> getMeta()));

	}

	/**
	 * Recepciona dados do formulário para insert ou update para cliente INTERNO
	 * */
	public function save(Request $request, Response $response) {

		$body = $request -> getParsedBody();

		/**
		 * Atribuindo valores ao aobjeto VO
		 */
		try {
		
			$conexaoFoca = ConexaoFoca::getConnection();
			if($conexaoFoca -> insertUpdate($this -> prepareVO($body, new FocaVO))){

				$lockFocaAccess = new LockFocaAccess();
				$lockFocaAccess -> setFile();
				
			}

			$data = array('success' => true, 'msg' => "Loja principal cadastrada com sucesso, favor, gerar as tabelas do sequence web.");

		} catch(SequenceException $e) {
			$data = array('success' => false, 'msg' => $e -> getMessage());

		}

		return $response -> withJson($data, 200);

	}

}
