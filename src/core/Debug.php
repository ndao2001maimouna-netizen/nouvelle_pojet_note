<?php

class Debug
{
    private function __construct(){}
    
    public static function dd()
    {
        echo "<pre>";
        var_dump($data);
        echo "</pre>";
        die;
    }
}
