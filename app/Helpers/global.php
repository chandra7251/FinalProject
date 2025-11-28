<?php

// global helper functions loaded via composer "files"

if (!function_exists('base_url')) {
    function base_url($path = "") {

        if (class_exists(\App\Config\DBConnection::class)) {
            return rtrim(\App\Config\DBConnection::getBaseUrl(), "/") 
                 . "/" . ltrim($path, "/");
        }

        return "/" . ltrim($path, "/");
    }
}
