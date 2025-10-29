<?php

abstract class ValidatorRule {

	private $name;
	private $message;

	public function __construct($name, $message) {
		$this->name = $name;
		$this->message = $message;
	}

	abstract public function fail($value);

	public function getMessage($label) {
		return str_replace(":label", $label, $this->message);
	}

}
