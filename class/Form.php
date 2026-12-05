<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password"];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        if (!is_array($options)) {
            $options = [];
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $id = $this->e($field["name"]);
            $label = $this->e($field["label"]);

            echo '<tr>';
            echo '<td><label for="' . $id . '">' . $label . '</label></td>';
            echo '<td>';

            switch ($field["type"]) {

                case "textarea":
                    echo '<textarea id="' . $id . '" name="' . $name . '" rows="4"></textarea>';
                    break;

                case "select":
                    echo '<select id="' . $id . '" name="' . $name . '">';

                    foreach ($field["options"] as $v => $labelOption) {
                        echo '<option value="' . $this->e($v) . '">'
                            . $this->e($labelOption) . '</option>';
                    }

                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $labelOption) {
                        echo '<label>';
                        echo '<input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '">';
                        echo ' ' . $this->e($labelOption);
                        echo '</label> ';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $v => $labelOption) {
                        echo '<label>';
                        echo '<input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '">';
                        echo ' ' . $this->e($labelOption);
                        echo '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" id="' . $id
                        . '" name="' . $name . '">';
                    break;

                default:
                    echo '<input type="text" id="' . $id
                        . '" name="' . $name . '">';
            }

            echo '</td>';
            echo '</tr>';
        }

        echo '<tr>';
        echo '<td colspan="2">';
        echo '<button type="submit">' . $this->e($this->submit) . '</button>';
        echo '</td>';
        echo '</tr>';

        echo '</table>';
        echo '</form>';
    }
}
?>

