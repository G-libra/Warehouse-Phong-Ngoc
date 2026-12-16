<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Usage:
 *   $v = Validator::make($request->all(), [
 *       'name'  => 'required|string|max:200',
 *       'price' => 'required|numeric',
 *       'email' => 'nullable|email',
 *   ]);
 *   if ($v->fails()) Response::validationError($v->errors());
 *   $clean = $v->validated();
 */
final class Validator
{
    
    private array $data;
    private array $rules;
    private array $errors = [];

    private function __construct(array $data, array $rules)
    {
        error_log('[VALIDATOR FILE] ' . __FILE__);
        $this->data = $data;
        $this->rules = $rules;
        $this->run();
    }

    public static function make(array $data, array $rules): self
    {
        return new self($data, $rules);
    }

    private function run(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = $this->data[$field] ?? null;
            $nullable = in_array('nullable', $rules, true);

            if (($value === null || $value === '') && $nullable) {
                continue;
            }

            foreach ($rules as $rule) {
                $this->applyRule($field, $value, $rule);
            }
        }
    }

    private function applyRule(string $field, mixed $value, string $rule): void
    {
        $param = null;
        if (str_contains($rule, ':')) {
            [$rule, $param] = explode(':', $rule, 2);
        }

        switch ($rule) {
            case 'required':
                if ($value === null || $value === '' || $value === []) {
                    $this->addError($field, "Trường '{$field}' là bắt buộc.");
                }
                break;

            case 'string':
                if ($value !== null && !is_string($value)) {
                    $this->addError($field, "Trường '{$field}' phải là chuỗi ký tự.");
                }
                break;

            case 'numeric':
                if ($value !== null && !is_numeric($value)) {
                    $this->addError($field, "Trường '{$field}' phải là số.");
                }
                break;

            case 'integer':
                if ($value !== null && filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $this->addError($field, "Trường '{$field}' phải là số nguyên.");
                }
                break;

            case 'boolean':
                if ($value !== null && !in_array($value, [0, 1, '0', '1', true, false], true)) {
                    $this->addError($field, "Trường '{$field}' phải là true/false.");
                }
                break;

            case 'email':
                if ($value !== null && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "Trường '{$field}' phải là email hợp lệ.");
                }
                break;

            case 'date':
                if ($value !== null && strtotime((string) $value) === false) {
                    $this->addError($field, "Trường '{$field}' phải là ngày hợp lệ.");
                }
                break;

            case 'min':
                if (is_string($value) && mb_strlen($value) < (int) $param) {
                    $this->addError($field, "Trường '{$field}' phải có ít nhất {$param} ký tự.");
                } elseif (is_numeric($value) && (float) $value < (float) $param) {
                    $this->addError($field, "Trường '{$field}' phải >= {$param}.");
                }
                break;

            case 'max':
                error_log(
                    '[VALIDATOR MAX] field=' . $field
                    . ' value=' . var_export($value, true)
                    . ' type=' . gettype($value)
                    . ' param=' . var_export($param, true)
                    . ' strlen=' . (is_string($value) ? mb_strlen($value) : 'N/A')
                );

                if (is_string($value)) {
                    if (mb_strlen($value) > (int) $param) {
                        $this->addError(
                            $field,
                            "Trường '{$field}' không được vượt quá {$param} ký tự."
                        );
                    }
                } elseif (is_numeric($value)) {
                    if ((float) $value > (float) $param) {
                        $this->addError(
                            $field,
                            "Trường '{$field}' phải <= {$param}."
                        );
                    }
                }
                break;

            case 'in':
                $options = explode(',', (string) $param);
                if ($value !== null && !in_array((string) $value, $options, true)) {
                    $this->addError($field, "Trường '{$field}' không hợp lệ.");
                }
                break;

            case 'array':
                if ($value !== null && !is_array($value)) {
                    $this->addError($field, "Trường '{$field}' phải là danh sách.");
                }
                break;
        }
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    /** Returns only the fields that had a rule defined, trimmed if string. */
    public function validated(): array
    {
        $out = [];
        foreach (array_keys($this->rules) as $field) {
            if (array_key_exists($field, $this->data)) {
                $value = $this->data[$field];
                $out[$field] = is_string($value) ? trim($value) : $value;
            }
        }
        return $out;
    }
}
