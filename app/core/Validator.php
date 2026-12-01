<?php
/** Simple server-side validation. Keeps the first error for each field. */
class Validator
{
    private array $errors = [];

    public function __construct(private array $data) {}

    public function value(string $field): string
    {
        return trim((string) ($this->data[$field] ?? ''));
    }

    public function addError(string $field, string $message): self
    {
        $this->errors[$field] ??= $message;
        return $this;
    }

    public function required(string $field, string $label): self
    {
        if ($this->value($field) === '') {
            $this->addError($field, "$label is required.");
        }
        return $this;
    }

    public function minLength(string $field, string $label, int $min): self
    {
        $v = $this->value($field);
        if ($v !== '' && str_length($v) < $min) {
            $this->addError($field, "$label must be at least $min characters.");
        }
        return $this;
    }

    public function maxLength(string $field, string $label, int $max): self
    {
        if (str_length($this->value($field)) > $max) {
            $this->addError($field, "$label must not be longer than $max characters.");
        }
        return $this;
    }

    public function email(string $field, string $label): self
    {
        $v = $this->value($field);
        if ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, "$label must be a valid email address.");
        }
        return $this;
    }

    public function pattern(string $field, string $label, string $regex, string $hint): self
    {
        $v = $this->value($field);
        if ($v !== '' && !preg_match($regex, $v)) {
            $this->addError($field, "$label $hint");
        }
        return $this;
    }

    public function number(string $field, string $label, float $min, float $max): self
    {
        $v = $this->value($field);
        if ($v === '') {
            return $this;
        }
        if (!is_numeric($v) || (float) $v < $min || (float) $v > $max) {
            $this->addError($field, "$label must be a number between $min and $max.");
        }
        return $this;
    }

    public function date(string $field, string $label): self
    {
        $v = $this->value($field);
        if ($v === '') {
            return $this;
        }
        $d = DateTime::createFromFormat('Y-m-d', $v);
        if (!$d || $d->format('Y-m-d') !== $v) {
            $this->addError($field, "$label must be a valid date (YYYY-MM-DD).");
        } elseif ($d > new DateTime('today')) {
            $this->addError($field, "$label cannot be in the future.");
        }
        return $this;
    }

    public function password(string $field, string $label): self
    {
        $v = (string) ($this->data[$field] ?? '');
        if ($v !== '' && (strlen($v) < 8 || !preg_match('/[A-Za-z]/', $v) || !preg_match('/\d/', $v))) {
            $this->addError($field, "$label must be at least 8 characters and contain a letter and a number.");
        }
        return $this;
    }

    public function matches(string $field, string $otherField, string $message): self
    {
        if (($this->data[$field] ?? '') !== ($this->data[$otherField] ?? '')) {
            $this->addError($field, $message);
        }
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
