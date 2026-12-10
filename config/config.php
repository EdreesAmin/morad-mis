<?php
define('APP_URL', rtrim(getenv('APP_URL') ?: 'http://localhost/morad-mis', '/'));
define('UPLOAD_DIR', BASE_PATH . '/public/uploads');
define('UPLOAD_URL', APP_URL . '/public/uploads');
define('STORAGE_DIR', BASE_PATH . '/storage');
define('DATA_DIR', BASE_PATH . '/data');

date_default_timezone_set('Asia/Kabul');
ini_set('display_errors', '1');
error_reporting(E_ALL);