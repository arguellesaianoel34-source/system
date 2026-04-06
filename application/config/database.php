<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

$active_group               = 'tvi';
$active_group_audit         = 'audit';
$connect                    = 'online';

if( $connect == 'dev' ) {
    // LOCALHOST
    $host_server            = 'localhost';
    $host_user              = 'root';
    $host_db                = 'tvi_erp';
    $host_pass              = '';

    $audit_server           = 'localhost';
    $audit_user             = 'root';
    $audit_db               = 'tvi_erp_audit';
    $audit_pass             = '';

} else if( $connect == 'online' ) {
    // GoDaddy
    $host_server            = 'localhost';
    $host_user              = 'uub4rmw23inpzxn9_pae_root';
    $host_db                = 'uub4rmw23inpzxn9_tvi_erp';
    $host_pass              = '959@M+U1GOat';

    $audit_server           = 'localhost';
    $audit_user             = 'uub4rmw23inpzxn9_pae_root';
    $audit_db               = 'uub4rmw23inpzxn9_tvi_erp_audit';
    $audit_pass             = '959@M+U1GOat';

} else {
    // PAE SERVER
    $host_server            = '172.20.224.5';
    $host_user              = 'lucky';
    $host_db                = 'pae';
    $host_pass              = 'F4D3R0N88';

    $audit_server           = '172.20.224.5';
    $audit_user             = 'lucky';
    $audit_db               = 'pae_audit';
    $audit_pass             = 'F4D3R0N88';
}



$query_builder = TRUE;

$db[$active_group]['sysmode'] = $active_group;
$db[$active_group]['sysaudit'] = $active_group_audit;


// ###################################################
// ############### ERP LOCAL #########################
// ###################################################
$db['tvi']['hostname'] = $host_server;
$db['tvi']['username'] = $host_user;
$db['tvi']['password'] = $host_pass;
$db['tvi']['database'] = $host_db;
$db['tvi']['port']     = '3306';
$db['tvi']['dbdriver'] = 'mysqli';
$db['tvi']['dbprefix'] = '';
$db['tvi']['pconnect'] = TRUE;
$db['tvi']['db_debug'] = TRUE;
$db['tvi']['cache_on'] = FALSE;
$db['tvi']['cachedir'] = '';
$db['tvi']['char_set'] = 'utf8';
$db['tvi']['dbcollat'] = 'utf8_general_ci';
$db['tvi']['swap_pre'] = '';
$db['tvi']['autoinit'] = TRUE;
$db['tvi']['stricton'] = FALSE;

// ###################################################
// ############### ERP AUDIT LOCAL ###################
// ###################################################
$db['audit']['hostname'] = $audit_server;
$db['audit']['username'] = $audit_user;
$db['audit']['password'] = $audit_pass;
$db['audit']['database'] = $audit_db;
$db['audit']['dbdriver'] = "mysqli";
$db['audit']['dbprefix'] = "";
$db['audit']['pconnect'] = FALSE;
$db['audit']['db_debug'] = TRUE;
$db['audit']['cache_on'] = FALSE;
$db['audit']['cachedir'] = "";
$db['audit']['char_set'] = "utf8";
$db['audit']['dbcollat'] = "utf8_general_ci";
$db['audit']['swap_pre'] = "";
$db['audit']['autoinit'] = TRUE;
$db['audit']['stricton'] = FALSE;