<?php
/**
 * Class Form - membangun form HTML secara dinamis.
 * Tipe field: text, textarea, select, radio, checkbox, password, date, email.
 * File ini hanya berisi deklarasi class (tidak mencetak apa pun saat di-include).
 */
class Form
{
    private const TYPES = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email"];

    private array $fields = [];
    private array $hidden = [];
    private array $values = [];
    private array $errors = [];
    private string $action;
    private string $submit;
    private ?string $cancelUrl = null;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * @param string $name    atribut name
     * @param string $label   teks label
     * @param string $type    salah satu dari TYPES (selain itu dianggap "text")
     * @param array  $options pilihan untuk select/radio/checkbox [nilai => label]
     * @param array  $attrs   opsional: required (bool), default (mixed), placeholder (string)
     */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        if (!in_array($type, self::TYPES, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attrs" => $attrs,
        ];
        return $this;
    }

    /** Field tersembunyi, mis. token CSRF. */
    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
        return $this;
    }

    /** Isi nilai field (mis. dari $_POST atau data database) agar input tidak hilang. */
    public function setValues(array $values)
    {
        $this->values = $values;
        return $this;
    }

    /** Pesan kesalahan per field: ["nama" => "Nama wajib diisi"]. */
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
        return $this;
    }

    public function setCancel($url)
    {
        $this->cancelUrl = $url;
        return $this;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function valueOf(array $field)
    {
        $name = $field["name"];
        $value = array_key_exists($name, $this->values)
            ? $this->values[$name]
            : ($field["attrs"]["default"] ?? null);

        if ($field["type"] === "checkbox") {
            return is_array($value) ? $value : ($value === null || $value === "" ? [] : [$value]);
        }
        if ($field["type"] === "password") {
            return ""; // password tidak pernah diisi ulang
        }
        return is_array($value) || $value === null ? "" : (string)$value;
    }

    /** Menghasilkan HTML form sebagai string. */
    public function render()
    {
        $out = '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->hidden as $n => $v) {
            $out .= '<input type="hidden" name="' . $this->e($n) . '" value="' . $this->e($v) . '">';
        }
        $out .= '<table class="form-table">';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $id = "f_" . $name;
            $value = $this->valueOf($field);
            $required = !empty($field["attrs"]["required"]);
            $req = $required ? " required" : "";
            $ph = isset($field["attrs"]["placeholder"])
                ? ' placeholder="' . $this->e($field["attrs"]["placeholder"]) . '"' : "";
            $isGroup = in_array($field["type"], ["radio", "checkbox"], true);

            $out .= '<tr><td class="form-label"><label' . ($isGroup ? "" : ' for="' . $id . '"') . '>'
                . $this->e($field["label"]) . ($required ? ' <span class="req">*</span>' : "")
                . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    $out .= '<textarea id="' . $id . '" name="' . $name . '" rows="4"' . $req . $ph . '>'
                        . $this->e($value) . '</textarea>';
                    break;
                case "select":
                    $out .= '<select id="' . $id . '" name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? " selected" : "";
                        $out .= '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    $out .= '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? " checked" : "";
                        $out .= '<label class="opt"><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $checked = array_map("strval", $value);
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $checked, true) ? " checked" : "";
                        $out .= '<label class="opt"><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    $out .= '<input type="password" id="' . $id . '" name="' . $name . '"' . $req . $ph . '>';
                    break;
                case "date":
                    $out .= '<input type="date" id="' . $id . '" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $req . '>';
                    break;
                case "email":
                    $out .= '<input type="email" id="' . $id . '" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $req . $ph . '>';
                    break;
                default:
                    $out .= '<input type="text" id="' . $id . '" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $req . $ph . '>';
            }

            if (!empty($this->errors[$field["name"]])) {
                $out .= '<div class="field-error">' . $this->e($this->errors[$field["name"]]) . '</div>';
            }
            $out .= '</td></tr>';
        }

        $out .= '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button>';
        if ($this->cancelUrl !== null) {
            $out .= ' <a href="' . $this->e($this->cancelUrl) . '">Batal</a>';
        }
        $out .= '</td></tr></table></form>';
        return $out;
    }

    /** Mencetak form (sesuai alur modul: new Form -> addField -> displayForm). */
    public function displayForm()
    {
        echo $this->render();
    }
}
