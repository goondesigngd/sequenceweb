<?php

class Validator {

    const ACTION_INSERT = "insert";
    const ACTION_UPDATE = "update";

	private $fields;

	private $pass;
	private $errorMessages;

	public function __construct() {
		$this->fields = [];
		
		$this->pass = true;
		$this->errorMessages = [];
	}

	public function addField($value, $label) {
		$item = new ValidatorField($value, $label);
		array_push($this->fields, $item);
		return $item;
	}

	public function validateAll() {
		foreach($this->fields as $field) {
			$pass = $field->checkRules();
			
			if(!$pass) {
				$this->pass = false;

				foreach($field->getErrorMessages() as $message) {
					array_push($this->errorMessages, $message);
				}
			}
		}

		if(!$this->pass) {
			throw new SequenceException($this->getMessage());
		}
	}

	public function validateAllByConfig($vo, $reference, $action) {
		require __DIR__ . "/../../../config/fields.php";

		foreach($requiredFields as $module => $actions) {
			if($module == $reference) {
				foreach($actions as $act => $fields) {
					if($act == $action) {
						foreach($fields as $field => $label) {
							$this->addField($vo->{$field}, $label)->required();
						}
					}
				}
			}
		}

		$this->validateAll();
	}

	private function getMessage() {
		$message = "";

		foreach($this->errorMessages as $msg) {
			$message .= "- " . $msg . "<br>";
		}

		return $message;
	}

}
