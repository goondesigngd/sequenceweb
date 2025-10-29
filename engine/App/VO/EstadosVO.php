<?php
class EstadosVO extends AVO {
    public $codestado;
    public $descricao;
    public $codigouf;
    public $sigla;

    /**
     * Caso o emitente tenha numero de inscricao estadual para sub. tributaria no seu estado ou no estado de destino
     *
     * o campo para Inscr. Estad. ST deve ser preenchido quando o emitente tiver inscrição de substituto tributário no estado em que a mercadoria será destinada
     */
    public $iest;
}
