<?php
/**
 * Lint every public PHP source file without requiring WordPress bootstrap.
 *
 * @package ZEJ_Base
 */

$root = dirname( __DIR__ );
$iterator = new RecursiveIteratorIterator(
	new RecursiveDirectoryIterator(
		$root,
		FilesystemIterator::SKIP_DOTS
	)
);
$failed = false;

foreach ( $iterator as $file ) {
	if ( 'php' !== strtolower( $file->getExtension() ) ) {
		continue;
	}

	if ( false !== strpos( $file->getPathname(), DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR ) ) {
		continue;
	}

	$command = escapeshellarg( PHP_BINARY ) . ' -l ' . escapeshellarg( $file->getPathname() );
	passthru( $command, $exit_code );

	if ( 0 !== $exit_code ) {
		$failed = true;
	}
}

exit( $failed ? 1 : 0 );
