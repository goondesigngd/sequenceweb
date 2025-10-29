<?php

class GruposUsuarioVO extends AVO {

	public $codgrupousuario;
	public $descricao;

	// Flag para replicar permissões do grupo em todos os usuários dele
	public $updateuserpermissions;

}