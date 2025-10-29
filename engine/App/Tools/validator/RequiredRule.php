<?php

class RequiredRule extends ValidatorRule {

	const DEFAULT_MESSAGE = "O campo :label deve ser preenchido";

	public function __construct($message = "") {
		if(empty($message)) {
			$message = RequiredRule::DEFAULT_MESSAGE;
		}

		parent::__construct("required", $message);
	}

	public function fail($value) {
		return (empty($value));
	}

}
