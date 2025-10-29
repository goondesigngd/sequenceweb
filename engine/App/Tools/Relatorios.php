<?php

class Relatorios {
	
	private $nomeUsuario;
	private $tituloRelatorio;
	private $nomeLoja;
	private $filtros;
	private $dataEmissao;
	
	private $textoRodape;
	
	public function setCabecalho($nomeUsuario = '', $tituloRelatorio = '', $nomeLoja = '', $filtros = NULL) {
		
		$nomeLoja == '' ? $this->nomeUsuario = 'ANONIMO' : $this->nomeUsuario = strtoupper ( $nomeUsuario );
		
		$tituloRelatorio == '' ? $this->tituloRelatorio = 'XXX' : $this->tituloRelatorio = $tituloRelatorio;
		
		$nomeLoja == '' ? $this->nomeLoja = 'XXX' : $this->nomeLoja = strtoupper ( $nomeLoja );
		
		if ($filtros != NULL) {
			foreach ( $filtros as $key => $item ) {
				if ((($item != 0) && ($item != 'true'))) {
					$this->filtros .= $key . ', ';
				}
			}
		} else {
			$this->filtros = '';
		}
		
		$this->dataEmissao = date ( 'd/m/Y H:i' );
	}
	
	public function setRodape($value = '') {
		if ($value == '') {
			$this->textoRodape = 'bsinfo - integrar para simplificar - sistema@bsinfotecnologia.com.br';
		} else {
			$this->textoRodape = $value;
		}
	}
	
	public function getCabecalho() {
		$cabecalho = "
				<table>
					<tr>
						<!-- <td class=\"cabecalhoUsuario\">Usuário: {$this->nomeUsuario}--></td>
						<td class=\"cabecalhoUsuario\"></td>
						<td class=\"cabecalhoData\">Data: {$this->dataEmissao}</td>
					</tr>
					<tr class=\"sombraTituloRel\">
						<td colspan=\"2\" ><p class=\"tituloCabecalho\">{$this->tituloRelatorio}</p></td>
					</tr>
					<tr>
						<td class=\"cabecalhoUsuario\">Loja: {$this->nomeLoja}</td>
						<td class=\"cabecalhoData\">Filtros: {$this->filtros}</td>
					</tr>
				</table> ";
		return $cabecalho;
	}
	
	public function getCabecalhoContratos() {
		$cabecalho = "
				<table>
					<tr>
						<td></td>
						<td></td>
					</tr>
					<tr>
						<td colspan=\"2\" ><p class=\"tituloCabecalhoContrato\">{$this->tituloRelatorio}</p></td>
					</tr>
					<tr>
						<td></td>
						<td></td>
					</tr>
				</table> ";
		return $cabecalho;
	}
	
	public function getRodape() {
		$rodape = "
			<address>{$this->textoRodape}</address> ";
		return $rodape;
	}
	
	public function getTipoRelatorio($relatorio) {
		
		return 'includes/' . $relatorio . '.php';
	
	}

}
