<?php

if (!function_exists('display_error')) {
    function display_error($validation, $field)
    {
        if ($validation->hasError($field)) {
            return '<div class="text-danger">' . $validation->getError($field) . '</div>';
        }
        return '';
    }
}
