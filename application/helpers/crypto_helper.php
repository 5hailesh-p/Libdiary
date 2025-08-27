<?php 
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('encrypt_password')) {
    function encrypt_password($password, $key) {
        // Generate an initialization vector
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
        
        // Encrypt the password
        $encrypted = openssl_encrypt($password, 'aes-256-cbc', $key, 0, $iv);
        
        // Encode to base64 to store in DB
        return base64_encode($iv . '::' . $encrypted);
    }
}

if (!function_exists('decrypt_password')) {
    function decrypt_password($encryptedPassword, $key) {
        // Decode from base64
        list($iv, $encrypted) = explode('::', base64_decode($encryptedPassword), 2);
        
        // Decrypt the password
        return openssl_decrypt($encrypted, 'aes-256-cbc', $key, 0, $iv);
    }
}
