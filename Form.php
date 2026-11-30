<?php
class Form
{
    private array $fields = [];
    private string $action;
    private string $submit;

    public function __construct(string $action = "", string $submit = "Submit")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField(
        string $name,
        string $label,
        string $type = "text",
        array $options = [],
        string $value = "",
        bool $required = false
    ): void {
        $allowed = ["text", "email", "date", "textarea", "select", "radio", "checkbox", "password"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = compact("name", "label", "type", "options", "value", "required");
    }

    private function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm(): void
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" class="form">';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $value = $this->e($field["value"]);
            $required = $field["required"] ? " required" : "";

            echo '<div class="form-group"><label for="' . $name . '">' .
                $this->e($field["label"]) . '</label>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="' . $name . '" name="' . $name . '" rows="6"' .
                        $required . '>' . $value . '</textarea>';
                    break;

                case "select":
                    echo '<select id="' . $name . '" name="' . $name . '"' . $required . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$v === (string)$field["value"]) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' .
                            $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$v === (string)$field["value"]) ? " checked" : "";
                        echo '<label class="choice"><input type="radio" name="' . $name .
                            '" value="' . $this->e($v) . '"' . $checked . $required . '> ' .
                            $this->e($label) . '</label>';
                    }
                    break;

                case "checkbox":
                    $selectedValues = is_array($field["value"]) ? $field["value"] : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, $selectedValues, true) ? " checked" : "";
                        echo '<label class="choice"><input type="checkbox" name="' . $name .
                            '[]" value="' . $this->e($v) . '"' . $checked . '> ' .
                            $this->e($label) . '</label>';
                    }
                    break;

                default:
                    echo '<input id="' . $name . '" type="' . $this->e($field["type"]) .
                        '" name="' . $name . '" value="' . $value . '"' . $required . '>';
            }

            echo '</div>';
        }

        echo '<button class="button" type="submit">' . $this->e($this->submit) . '</button>';
        echo '</form>';
    }
}
