<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Small form helpers for the views. Values are escaped, and a field shows what
 * the visitor typed when the form comes back with an error.
 */
class Form
{
    public static function open(array $options = [])
    {
        $method = strtolower($options['method'] ?? 'post');
        $attributes = ['method' => $method, 'action' => url($options['url'])] + array_diff_key($options, ['url' => 1, 'method' => 1]);

        return self::html('<form' . self::attributes($attributes) . '>' . ($method == 'post' ? self::token() : ''));
    }

    public static function close()
    {
        return self::html('</form>');
    }

    public static function token()
    {
        return self::html('<input' . self::attributes(['name' => '_token', 'type' => 'hidden', 'value' => csrf_token()]) . '>');
    }

    public static function label($name, $text, array $attributes = [])
    {
        return self::html('<label' . self::attributes(['for' => $name] + $attributes) . '>' . e($text) . '</label>');
    }

    public static function text($name, $value = null, array $attributes = [])
    {
        return self::input('text', $name, old($name, $value), $attributes);
    }

    public static function email($name, $value = null, array $attributes = [])
    {
        return self::input('email', $name, old($name, $value), $attributes);
    }

    public static function password($name, array $attributes = [])
    {
        return self::input('password', $name, '', $attributes);
    }

    public static function radio($name, $value, array $attributes = [])
    {
        return self::input('radio', $name, $value, $attributes);
    }

    public static function submit($text, array $attributes = [])
    {
        return self::html('<input' . self::attributes(['type' => 'submit', 'value' => $text] + $attributes) . '>');
    }

    public static function textarea($name, $value = null, array $attributes = [])
    {
        return self::html('<textarea' . self::attributes(['name' => $name, 'id' => $name] + $attributes) . ">\n" . e(old($name, $value)) . '</textarea>');
    }

    public static function select($name, array $options, $selected = null, array $attributes = [])
    {
        $html = '';
        foreach ($options as $value => $text) {
            $html .= '<option' . self::attributes(['value' => $value, 'selected' => (string) $value === (string) old($name, $selected)]) . '>' . e($text) . '</option>';
        }

        return self::html('<select' . self::attributes(['name' => $name, 'id' => $name] + $attributes) . '>' . $html . '</select>');
    }

    private static function input($type, $name, $value, array $attributes)
    {
        return self::html('<input' . self::attributes(['type' => $type, 'name' => $name, 'id' => $name, 'value' => $value] + $attributes) . '>');
    }

    private static function attributes(array $attributes)
    {
        $html = '';
        foreach ($attributes as $name => $value) {
            if ($value === true) {
                $html .= ' ' . $name;
            } elseif ($value !== false && $value !== null) {
                $html .= ' ' . $name . '="' . e($value) . '"';
            }
        }

        return $html;
    }

    private static function html($html)
    {
        return new HtmlString($html);
    }
}
