<?php

if ( ! class_exists( 'WP_CLI' ) ) {
	return;
}

$fincli_export_autoloader = __DIR__ . '/vendor/autoload.php';
if ( file_exists( $fincli_export_autoloader ) ) {
	require_once $fincli_export_autoloader;
}

WP_CLI::add_command( 'export', 'Export_Command' );
