<?php
class Form
{
    private $fields = [];
    private $hidden = [];
    private $values = [];
    private $errors = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attr: "required" => bool, "value" => nilai default (array untuk checkbox)
     */
    public function addField($name, $label, $type = "text", $options = [], $attr = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email"];
        if (!in_array($type, $allowed, true)) $type = "text";

        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options,
            "required" => !empty($attr["required"]),
            "value" => $attr["value"] ?? ""
        ];
    }

    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
    }

    /** Mengisi ulang form, misalnya dari $_POST atau data database */
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function isSelected($current, $option)
    {
        if (is_array($current)) {
            return in_array((string)$option, array_filter($current, 'is_string'), true);
        }
        return (string)$current === (string)$option;
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->hidden as $name => $value) {
            echo '<input type="hidden" name="' . $this->e($name) . '" value="' . $this->e($value) . '">';
        }
        echo '<table class="form">';

        foreach ($this->fields as $field) {
            $key = $field["name"];
            $name = $this->e($key);
            $value = array_key_exists($key, $this->values) ? $this->values[$key] : $field["value"];
            // checkbox yang tidak dicentang tidak ikut terkirim
            if ($field["type"] === "checkbox" && $this->values && !isset($this->values[$key])) $value = [];
            $text = is_array($value) ? "" : $value;
            $req = $field["required"] ? ' required' : '';

            echo '<tr><td><label>' . $this->e($field["label"])
                . ($field["required"] ? ' <span class="wajib">*</span>' : '')
                . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>' . $this->e($text) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        echo '<option value="' . $this->e($v) . '"'
                            . ($this->isSelected($value, $v) ? ' selected' : '') . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $req
                            . ($this->isSelected($value, $v) ? ' checked' : '') . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    // atribut required tidak dipasang: HTML akan mewajibkan SEMUA kotak.
                    // Field checkbox wajib divalidasi di sisi server.
                    foreach ($field["options"] as $v => $label) {
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"'
                            . ($this->isSelected((array)$value, $v) ? ' checked' : '') . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                default: // text, date, email
                    echo '<input type="' . $field["type"] . '" name="' . $name
                        . '" value="' . $this->e($text) . '"' . $req . '>';
            }
            if (isset($this->errors[$key])) {
                echo '<small class="error">' . $this->e($this->errors[$key]) . '</small>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td></td><td><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
