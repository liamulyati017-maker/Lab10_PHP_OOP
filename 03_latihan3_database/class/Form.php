<?php
class Form
{
    private $fields = [];
    private $hidden = [];
    private $values = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $default = "")
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email"];
        if (!in_array($type, $allowed, true)) $type = "text";

        $this->fields[] = compact("name", "label", "type", "options", "required", "default");
    }

    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
    }

    /** Isi ulang form (data lama saat ubah, atau input saat validasi gagal). */
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->hidden as $name => $value) {
            echo '<input type="hidden" name="' . $this->e($name) . '" value="' . $this->e($value) . '">';
        }
        echo '<table class="form">';

        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $value = $this->values[$field["name"]] ?? $field["default"];
            $req   = $field["required"] ? " required" : "";
            $mark  = $field["required"] ? ' <span class="wajib">*</span>' : "";

            echo '<tr><td><label for="' . $name . '">' . $this->e($field["label"]) . $mark . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="' . $name . '" name="' . $name . '" rows="5"' . $req . '>'
                        . $this->e($value) . '</textarea>';
                    break;
                case "select":
                    echo '<select id="' . $name . '" name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                case "checkbox":
                    $isBox = $field["type"] === "checkbox";
                    $checked = array_map("strval", (array)$value);
                    foreach ($field["options"] as $v => $label) {
                        $on = in_array((string)$v, $checked, true) ? " checked" : "";
                        // required pada checkbox akan mewajibkan SEMUA kotak, jadi dicek di server saja.
                        echo '<label class="pilihan"><input type="' . $field["type"] . '" name="' . $name
                            . ($isBox ? "[]" : "") . '" value="' . $this->e($v) . '"'
                            . $on . ($isBox ? "" : $req) . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    // Password sengaja tidak diisi ulang.
                    echo '<input type="password" id="' . $name . '" name="' . $name . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="' . $field["type"] . '" id="' . $name . '" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td></td><td><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
