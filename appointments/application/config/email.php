<?php defined('BASEPATH') or exit('No direct script access allowed');

// Add custom values by settings them to the $config array.
// Example: $config['smtp_host'] = 'smtp.gmail.com';
// @link https://codeigniter.com/user_guide/libraries/email.html

$config['useragent'] = 'Visualz Studio';
$config['protocol'] = 'smtp'; // or 'smtp'
$config['mailtype'] = 'html'; // or 'text'
$config['smtp_debug'] = '0'; // or '1'
$config['smtp_auth'] = TRUE; //or FALSE for anonymous relay.
$config['smtp_host'] = 'smtp.gmail.com';
$config['smtp_user'] = 'visualzstudio.barbershop@gmail.com';
$config['smtp_pass'] = 'dqgfxfmjlgdvlvco';
$config['smtp_crypto'] = 'ssl'; // or 'tls'
$config['smtp_port'] = 465;
$config['from_name'] = 'Visualz Studio';
$config['from_address'] = 'no-reply@visualz-studio.com';
$config['reply_to'] = 'no-reply@visualz-studio.com';
$config['crlf'] = "\r\n";
$config['newline'] = "\r\n";
