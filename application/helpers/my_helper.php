<?php
defined('BASEPATH') or exit('No direct script access allowed');


// url fuctions

if (!function_exists('asset_url')) {
    function asset_url()
    {
        return base_url() . "assets/";
    }
}
if (!function_exists('asdmin_url')) {
    function asdmin_url()
    {
        return base_url() . "assets/admin/";
    }
}

// basic function
if (!function_exists('get_month_name')) {
    function get_month_name($monthNumber) {
        $dateObj = DateTime::createFromFormat('!m', $monthNumber);
        return $dateObj->format('F');  
    }
}



