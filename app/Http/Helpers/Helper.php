<?php
namespace App\Http\Helpers;

class Helper {
    public static function getShortName($str) {
        $acronym = '';
        $word = '';
        $words = preg_split("/(\s|\-|\.)/", $str);
        foreach($words as $key => $w) {
            if($key <= 1)
                $acronym .= substr($w,0,1);
        }
        $word = $word . $acronym ;
        return $word;
    }
}