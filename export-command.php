<?php

if ( ! class_exists( 'WP_CLI' ) ) {
	return;
}

$fpcli_export_autoloader = __DIR__ . '/vendor/autoload.php';
if ( file_exists( $fpcli_export_autoloader ) ) {
	require_once $fpcli_export_autoloader;
}

WP_CLI::add_command( 'export', 'Export_Command' );
