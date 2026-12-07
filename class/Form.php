<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];
    private $bound = false;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attrs (opsional): ["required" => true, "default" => "nilai awal"]
     */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attrs" => $attrs
        ];
    }

    // Isi ulang form (data POST / data dari database)
    public function setValues(array $values)
    {
        $this->values = $values;
        $this->bound = true;
    }

    // Pesan kesalahan per field: ["nama_field" => "pesan"]
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function value($field)
    {
        $name = $field["name"];
        $isCheck = $field["type"] === "checkbox";
        if (array_key_exists($name, $this->values)) return $this->values[$name];
        if ($this->bound) return $isCheck ? [] : "";
        return $field["attrs"]["default"] ?? ($isCheck ? [] : "");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $val = $this->value($field);
            $req = !empty($field["attrs"]["required"]) ? ' required' : '';
            echo '<tr><td><label>' . $this->e($field["label"])
                . '</label></td><td>';
            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e(is_array($val) ? "" : $val) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$val) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$val) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    foreach ($field["options"] as $v => $label) {
                        $chk = (is_array($val) && in_array((string)$v, array_map('strval', $val), true)) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e(is_array($val) ? "" : $val) . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e(is_array($val) ? "" : $val) . '"' . $req . '>';
            }
            if (!empty($this->errors[$field["name"]])) {
                echo '<br><small style="color:red">'
                    . $this->e($this->errors[$field["name"]]) . '</small>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
