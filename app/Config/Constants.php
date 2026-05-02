<?php

/*
 * JongoHub – Application Constants
 * Also loads CI4 system constants (EXIT_*, ENVIRONMENT constants etc.)
 */

// Load CI4 system constants first
if (defined('SYSTEMPATH') && is_file(SYSTEMPATH . 'Config/Constants.php')) {
    require_once SYSTEMPATH . 'Config/Constants.php';
}

// Fallback: define critical constants manually if system constants not loaded yet
defined('APP_NAMESPACE')  || define('APP_NAMESPACE',  'App');
defined('EXIT_SUCCESS')   || define('EXIT_SUCCESS',   0);
defined('EXIT_ERROR')     || define('EXIT_ERROR',     1);
defined('EXIT_CONFIG')    || define('EXIT_CONFIG',    3);
defined('EXIT_UNKNOWN_FILE') || define('EXIT_UNKNOWN_FILE', 4);
defined('EXIT_UNKNOWN_CLASS') || define('EXIT_UNKNOWN_CLASS', 5);
defined('EXIT_UNKNOWN_METHOD') || define('EXIT_UNKNOWN_METHOD', 6);
defined('EXIT_USER_INPUT') || define('EXIT_USER_INPUT', 7);
defined('EXIT_DATABASE')  || define('EXIT_DATABASE',  8);
defined('EXIT__AUTO_MIN') || define('EXIT__AUTO_MIN', 9);
defined('EXIT__AUTO_MAX') || define('EXIT__AUTO_MAX', 125);

defined('APP_NAME')    || define('APP_NAME',    'JongoHub');
defined('APP_VERSION') || define('APP_VERSION', '1.0.0');

// Roles
defined('ROLE_ADMIN') || define('ROLE_ADMIN', 'admin');
defined('ROLE_USER')  || define('ROLE_USER',  'user');

// Audit actions
defined('AUDIT_CREATE')     || define('AUDIT_CREATE',     'CREATE');
defined('AUDIT_UPDATE')     || define('AUDIT_UPDATE',     'UPDATE');
defined('AUDIT_DELETE')     || define('AUDIT_DELETE',     'DELETE');
defined('AUDIT_LOGIN')      || define('AUDIT_LOGIN',      'LOGIN');
defined('AUDIT_LOGOUT')     || define('AUDIT_LOGOUT',     'LOGOUT');
defined('AUDIT_LOGIN_FAIL') || define('AUDIT_LOGIN_FAIL', 'LOGIN_FAIL');
