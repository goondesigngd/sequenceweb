<?php

class DadosFixos {
	
	public static $tiposAgendamentos = array (1 => 'Medida', 'Apresenta��o', 'Agendamento', 'Agendamento de pend�ncias', 'Compromissos' );
	
	static public function getTiposAgendamentos($value = null) {
		return self::$tiposAgendamentos [$value];
	}

}

