<?php
class Form {
    var $fields = array();
    var $action;
    var $submit = "";
    var $jumField = 0;

    function __construct($action, $submit) {
        $this->action = $action;
        $this->submit = $submit;
    }

    function addText($name, $label) {
        $this->fields[$this->jumField] = array(
            'type'  => 'text',
            'name'  => $name,
            'label' => $label
        );
        $this->jumField++;
    }

    function addPassword($name, $label) {
        $this->fields[$this->jumField] = array(
            'type'  => 'password',
            'name'  => $name,
            'label' => $label
        );
        $this->jumField++;
    }

    function addRadio($name, $label, $options = array()) {
        $this->fields[$this->jumField] = array(
            'type'    => 'radio',
            'name'    => $name,
            'label'   => $label,
            'options' => $options
        );
        $this->jumField++;
    }

    function addCheckbox($name, $label, $options = array()) {
        $this->fields[$this->jumField] = array(
            'type'    => 'checkbox',
            'name'    => $name,
            'label'   => $label,
            'options' => $options
        );
        $this->jumField++;
    }

    function addDropdown($name, $label, $options = array()) {
        $this->fields[$this->jumField] = array(
            'type'    => 'select',
            'name'    => $name,
            'label'   => $label,
            'options' => $options
        );
        $this->jumField++;
    }

    function addTextarea($name, $label) {
        $this->fields[$this->jumField] = array(
            'type'  => 'textarea',
            'name'  => $name,
            'label' => $label
        );
        $this->jumField++;
    }

    function displayForm() {
        echo "<form action='".$this->action."' method='post' style='max-width:600px; margin-left:0;'>";
        echo "<table width='100%' cellspacing='8' cellpadding='5' style='border-collapse: collapse;'>";

        foreach ($this->fields as $field) {
            echo "<tr>";
            echo "<td align='left' width='30%'><b>".$field['label']."</b></td>";
            echo "<td width='70%'>";

            switch ($field['type']) {
                case 'text':
                case 'password':
                    echo "<input type='".$field['type']."' name='".$field['name']."' 
                          style='width: 100%; padding: 6px; border:1px solid #ccc; 
                          border-radius:4px; box-sizing:border-box;' />";
                    break;

                case 'textarea':
                    echo "<textarea name='".$field['name']."' rows='4' 
                          style='width: 100%; padding:6px; border:1px solid #ccc; 
                          border-radius:4px; box-sizing:border-box;'></textarea>";
                    break;

                case 'radio':
                    foreach ($field['options'] as $val => $text) {
                        echo "<label><input type='radio' name='".$field['name']."' value='".$val."' /> ".$text."</label> &nbsp; ";
                    }
                    break;

                case 'checkbox':
                    foreach ($field['options'] as $val => $text) {
                        echo "<label><input type='checkbox' name='".$field['name']."[]' value='".$val."' /> ".$text."</label> &nbsp; ";
                    }
                    break;

                case 'select':
                    echo "<select name='".$field['name']."' 
                           style='width: 100%; padding:6px; border:1px solid #ccc; 
                           border-radius:4px; box-sizing:border-box;'>";
                    foreach ($field['options'] as $val => $text) {
                        echo "<option value='".$val."'>".$text."</option>";
                    }
                    echo "</select>";
                    break;
            }

            echo "</td>";
            echo "</tr>";
        }

        echo "<tr><td colspan='2' align='left'>
              <input type='submit' name='tombol' value='".$this->submit."' 
              style='background:#28a745; color:white; padding:10px 20px; 
              border:none; border-radius:4px; cursor:pointer;' />
              </td></tr>";

        echo "</table>";
        echo "</form>";
    }
}
?>
