<?php
class Form
{
    private $action;
    private $method;
    private $fields = [];
    private $submitText;

    public function __construct($action = "", $method = "post", $submitText = "Simpan")
    {
        $this->action = $action;
        $this->method = $method;
        $this->submitText = $submitText;
    }

    public function addField($name, $label, $type = "text", $value = "", $attrs = "")
    {
        $this->fields[] = compact("name", "label", "type", "value", "attrs");
    }

    public function display()
    {
        echo '<form method="' . e($this->method) . '" action="' . e($this->action) . '">';
        foreach ($this->fields as $f) {
            if ($f["type"] === "hidden") {
                echo '<input type="hidden" name="' . e($f["name"]) . '" value="' . e($f["value"]) . '">';
                continue;
            }
            echo '<p><label>' . e($f["label"]) . '</label><br>';
            if ($f["type"] === "textarea") {
                echo '<textarea name="' . e($f["name"]) . '" rows="6" ' . $f["attrs"] . '>' . e($f["value"]) . '</textarea>';
            } else {
                echo '<input type="' . e($f["type"]) . '" name="' . e($f["name"]) . '" value="' . e($f["value"]) . '" ' . $f["attrs"] . '>';
            }
            echo '</p>';
        }
        echo '<button type="submit">' . e($this->submitText) . '</button></form>';
    }
}
