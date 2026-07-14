<?php
namespace Core;

class Validator
{
    protected $errors = [];

    public function validate($data, $rules)
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = isset($data[$field]) ? $data[$field] : null;

            foreach ($rules as $rule) {
                $this->applyRule($field, $value, $rule);
            }
        }

        return empty($this->errors);
    }

    public function errors()
    {
        return $this->errors;
    }

    protected function applyRule($field, $value, $rule)
    {
        if ($rule === 'required' && empty($value)) {
            $this->errors[$field][] = ucfirst($field) . ' is required';
        }

        if (strpos($rule, 'min:') === 0) {
            $min = substr($rule, 4);
            if (strlen($value) < $min) {
                $this->errors[$field][] = ucfirst($field) . ' must be at least ' . $min . ' characters';
            }
        }

        if (strpos($rule, 'max:') === 0) {
            $max = substr($rule, 4);
            if (strlen($value) > $max) {
                $this->errors[$field][] = ucfirst($field) . ' must not exceed ' . $max . ' characters';
            }
        }

        if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = 'Invalid email format';
        }

        if ($rule === 'numeric' && !is_numeric($value)) {
            $this->errors[$field][] = ucfirst($field) . ' must be a number';
        }

        if (strpos($rule, 'unique:') === 0) {
            $table = substr($rule, 7);
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("SELECT COUNT(*) FROM {$table} WHERE {$field} = ?");
            $stmt->execute([$value]);
            if ($stmt->fetchColumn() > 0) {
                $this->errors[$field][] = ucfirst($field) . ' already exists';
            }
        }

        if ($rule === 'confirmed') {
            $confirmField = $field . '_confirm';
            if ($value !== ($_POST[$confirmField] ?? null)) {
                $this->errors[$field][] = ucfirst($field) . ' does not match confirmation';
            }
        }
    }
}