<?php

class Encrypt{

    private $text;
    private $word;


    public function encrypt($text) {
        $this->text = $text;
        $encrypted = base64_encode($text);
        return $encrypted;
    } 

    public function descrypt($text){
        $descrypted = base64_decode($text);
        return $descrypted;
    }
    
    public function checkWord($w){
        $this->word = $w;
        $val = $this->encrypt($w);
        if ($val = $w) {
           return false;
        }

    }

}

?>