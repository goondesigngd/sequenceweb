<?php

class Datas {
	
	private $data;
	public $meses = array (1 => "Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro" );
	
	public function __construct($data = null) {
		$this->data = $data;
	}
	
	public function getDataToBanco() {
		$data = explode ( '/', $this->data );
		return $data [2] . '-' . $data [1] . '-' . $data [0];
	}
	
	public function getDataToApplication($data = null) {
		if ($data != null) {
			$data = explode ( '-', $data );
			return $data [2] . '/' . $data [1] . '/' . $data [0];
		}
		return '';
	}
	
	public function getDataExtenso() {
		$data = explode ( '-', $this->data );
		$data [1] = ( int ) $data [1];
		return $data [2] . ' de ' . $this->meses [$data [1]] . ' de ' . $data [0] . '.';
	}
	
	static public function getDataExtensoDocumentos($dataBanco = '') {
		/*
		if($dataBanco==''){
			return 'Sem data informada.';
		}*/
		
		$meses = array (1 => "Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro" );
		
		$data = explode ( "-", $dataBanco );
		$data [1] = ( int ) $data [1];
		return $data [2] . " de " . $meses [$data [1]] . " de " . $data [0] . ".";
	}
	
	static public function dataParaBanco($data = NULL) {
		$data = explode ( "/", $data );
		return $data [2] . "-" . $data [1] . "-" . $data [0];
	}
	
	static public function nextData($periodo = 0) {
		$timestamp = (@mktime () + (60 * 60 * 24 * $periodo));
		return @date ( 'Y-m-d', $timestamp );
	}
	
	// Passa a data base e o periodo que voce quer que retorne em timestamp;
	static public function getTimestampByData($dataFrom, $periodo) {
		$data = explode ( "-", $dataFrom );
		$data [0] = ( int ) $data [0];
		$data [1] = ( int ) $data [1];
		$data [2] = ( int ) $data [2];
		$timestamp = (@mktime ( null, null, null, $data [1], $data [2], $data [0] ) + (60 * 60 * 24 * $periodo));
		return @date ( 'Y-m-d', $timestamp );
	}
	
	static public function dataParaRelatorios($texto = NULL) {
		
		$expressao = "([0-9]{4})-([0-9]{1,2})-([0-9]{1,2})";
		if (ereg ( $expressao, $texto )) {
			if ($texto == '0000-00-00') {
				return '';
			} else {
				$dt = explode ( '-', $texto );
				return $dt [2] . '/' . $dt [1] . '/' . $dt [0];
			}
		} else {
			return $texto;
		}
	}

}

