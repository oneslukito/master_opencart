<?php
if (!function_exists('pre')) {
    function pre($value, $exit = true)
    {
        echo "<pre>";
        print_r($value);
        echo "</pre>";
        if ($exit)
            exit();
    }
}
