<?php

function path($path): string
{
    return ROOT_PATH . "/" . $path;
}
function encrypt($in): string
    {
        $ciphering = "AES-128-CTR";
        $options = 0;
        $iv_length = openssl_cipher_iv_length($ciphering);
        $encryption_iv = CONFIG['encryption_iv'];
        $encryption_key = CONFIG['encryption_key'];
        return openssl_encrypt($in, $ciphering, $encryption_key, $options, $encryption_iv);
    }
function decrypt($in): string
    {
        $ciphering = "AES-128-CTR";
        $options = 0;
        $iv_length = openssl_cipher_iv_length($ciphering);
        $decryption_iv = CONFIG['encryption_iv'];
        $decryption_key = CONFIG['encryption_key'];
        return openssl_decrypt($in, $ciphering, $decryption_key, $options, $decryption_iv);
    }

function add_plugin($name): void
    {
        if (file_exists(path($name)) . ".php") {
            include_once path($name) . ".php";
        }
    }
function rand_str($length = 10): string
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()_';
    $charactersLength = strlen($characters);
    $randomString = '';

    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }

    return $randomString;
}
function error(){
    if($_SESSION["error"] == 0){
        return true;
    }elseif ($_SESSION["error"] == 1){
        return false;
    }
}
