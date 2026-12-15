<?php

if(!file_exists( __DIR__."/connect.php") ){
	if(file_exists("install.php")){
		header('Location: install.php');
	} elseif(file_exists("../install.php")) {
		header('Location: ../install.php');
	}
	exit('CloudArcade not installed yet.');
}

require("connect.php");
require("includes/version.php");

// Errors must not be printed on a live site: a stack trace can leak database
// credentials and server paths. Enable them only for local debugging with
// CLOUDARCADE_DEBUG=1 in the web server environment.
$ca_debug = (getenv('CLOUDARCADE_DEBUG') === '1');
ini_set('display_errors', $ca_debug ? '1' : '0');
ini_set('display_startup_errors', $ca_debug ? '1' : '0');
error_reporting(E_ALL);

function handleException( $exception ) {
	error_log( 'CloudArcade: ' . $exception->getMessage() . ' in ' . $exception->getFile() . ':' . $exception->getLine() );
	if(getenv('CLOUDARCADE_DEBUG') === '1'){
		echo $exception;
	} else {
		http_response_code(500);
		echo 'Something went wrong. Please try again later.';
	}
}

set_exception_handler( 'handleException' );

?>
