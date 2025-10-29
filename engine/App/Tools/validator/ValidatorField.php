<?php

class ValidatorField {

	private $value;
	private $label;
	private $rules;

	private $pass;
	private $errorMessages;

	public function __construct($value, $label) {
		$this->value = $value;
		$this->label = $label;
		$this->rules = [];

		$this->pass = true;
		$this->errorMessages = [];
	}

	public function validate() {
		foreach($this->rules as $rule) {
			if($rule->fail($this->value)) {
				throw new SequenceException($rule->getMessage($this->label));
			}
		}
	}

	public function required($message = "") {
		array_push($this->rules, new RequiredRule($message));
	}

	public function checkRules() {
		foreach($this->rules as $rule) {
			if($rule->fail($this->value)) {
				array_push($this->errorMessages, $rule->getMessage($this->label));
				$this->pass = false;
			}
		}

		return $this->pass;
	}

	public function getErrorMessages() {
		return $this->errorMessages;
	}

}
