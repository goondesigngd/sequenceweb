<?php

class DiretivasConversoesVO extends AVO {

	public $coddiretivaconversao;

	/**
	 * Descrição da diretiva.
	 */
	public $descricao;

	/**
	 * Utilizado para usar de modelo para newsletters
	 */
	public $codpagina;

	/**
	 * Envio automativo nao depende de
	 * informação de agendamento manual
	 */
	public $envioautomatico;

	/**
	 * Utilizado como grupo estacionário
	 */
	public $codgrupoemail;

	/**
	 *
	 */
	public $codtabelagenerica;

	/**
	 * Campo que indica a coluna que estárá o 
	 * nome que será utilizado para descrição do e-mail.
	 */
	public $codcamponome;

	/**
	 * Campo que indica onde estarão os emails 
	 */
	public $codcampoemail;

	/**
	 * Campo que indica onde estarão os telefones 
	 */
	public $codcampofone;

	/**
	 * Campo que indica onde estará o campo de filtro de data
	 */
	public $codfiltrodata;

	/**
	 * Assunto que será utilizado nas conversões
	 */
	public $assunto;

	/**
	 *
	 */
	//public $codcampotabelagenerica;

	/**
	 * Modulo de origen, pelo qual será consultado os dados para obtenção das inforamcoes.
	 * 1 = Cliente (Aniversariantes)
	 * 2 = Publicacoes
	 * 3 = Tabelas genericas
	 * 4 = Produtos
	 * 5 = Aglutinador (Publicacoes, Produtos)
	 */
	public $moduloorigem;

	/**
	 * 1 = Newsletters
	 * 2 = Webspush
	 * 3 = SMS
	 * 4 = Mailing List (Somente manter a lsita de emails atualizada)
	 */
	public $canaldestino;


	/**
	 *    *    *    *    *
	 -    -    -    -    -
	 |    |    |    |    |
	 |    |    |    |    |
	 |    |    |    |    +----- day of week (0 - 7) (Sunday=0 or 7)
	 |    |    |    +---------- month (1 - 12)
	 |    |    +--------------- day of month (1 - 31)
	 |    +-------------------- hour (0 - 23)
	 +------------------------- min (0 - 59)
	 */

	/**
	 * Cron (* * * * *)
	 */
	public $cronminute;

	/**
	 * Cron (* * * * *)
	 */
	public $cronhour;

	/**
	 * Cron (* * * * *)
	 */
	public $cronday;

	/**
	 * Cron (* * * * *)
	 */
	public $cronmonth;

	/**
	 * Cron (* * * * *)
	 */
	public $crondayweek;

	/**
	 * last executed time
	 */
	public $lastexecutedtime;

	/**
	 * last executed date
	 */
	public $lastexecuteddate;


	/**
	 * Next execute time with cron
	 */
	public $nextexecutetime;

	/**
	 * Next execute date with cron
	 */
	public $nextexecutedate;



	// Tratamento de filtros

	/**
	 * Filtro de dia
	 */
	public $filterday;

	/**
	 * Filtro de mês
	 */
	public $filtermonth;

	/**
	 * Filtro de ano
	 */
	public $filteryear;





}
