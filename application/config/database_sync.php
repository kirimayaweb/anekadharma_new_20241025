<?php
defined('BASEPATH') or exit('No direct script access allowed');

$sync_url = getenv('ANEKA_DB_SYNC_URL');
$sync_token = getenv('ANEKA_DB_SYNC_TOKEN');

$config['database_sync_url'] = $sync_url !== false && trim($sync_url) !== ''
    ? trim($sync_url)
    : 'https://anekadharma.my.id/index.php/backupdatabasepertabel';
$config['database_sync_token'] = $sync_token !== false ? trim($sync_token) : '';
