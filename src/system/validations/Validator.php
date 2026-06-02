<?php

class Validations_Validator
{
    private $errors = array();
    private $data = array();
    private $rules = array();

    public function __construct($data, $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->run();
    }

    public function fails() { return !empty($this->errors); }

    public function all()
    {
        $all = array();
        foreach ($this->errors as $fieldErrors) {
            foreach ($fieldErrors as $msg) $all[] = $msg;
        }
        return $all;
    }

    private function run()
    {
        foreach ($this->rules as $field => $ruleString) {
            $value = trim((string)(isset($this->data[$field]) ? $this->data[$field] : ''));
            $rules = explode('|', $ruleString);

            foreach ($rules as $rule) {
                if ($rule === 'required' && $value === '') {
                    $this->errors[$field][] = ucfirst(str_replace('_',' ',$field)) . ' is required.';
                    continue 2;
                }

                if ($value === '') continue;

                if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = 'Invalid email format.';
                }

                if (strpos($rule,'min:')===0) {
                    $min = (int)substr($rule,4);
                    if (strlen($value)<$min) $this->errors[$field][] = ucfirst($field) . ' must be at least ' . $min . ' characters.';
                }
            }
        }
    }
}
