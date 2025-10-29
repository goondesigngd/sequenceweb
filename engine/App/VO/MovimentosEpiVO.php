<?php

class MovimentosEpiVO extends AVO {

	public $codmovimentoepi;
	public $codcliente;
	public $codfuncionario;
	
	// 1 - Entrada, 2 - Saída
	public $tipomovimento;
	
	public $datamovimento;
	public $horamovimento;
	public $datarecibo;
	public $horarecibo;
	public $datacomprovante;
	public $horacomprovante;
	public $dataentrega;
	public $horaentrega;

	// Campos para filtros
	public $datamovimentoinicial;
	public $datamovimentofinal;
	public $datareciboinicial;
	public $datarecibofinal;
	public $datacomprovanteinicial;
	public $datacomprovantefinal;
	public $dataentregainicial;
	public $dataentregafinal;




    public $datalimiteutilizacaoinicial;
    public $datalimiteutilizacaofinal;

}