#!/usr/bin/env php
<?php
/**
 * Version consistency tool.
 *
 * The repository version is defined by the root `VERSION` file only.
 * This tool reads that file and verifies (or, with --write, synchronizes)
 * every managed version declaration.
 *
 * Usage:
 *   php tools/version-sync.php            # check only (default, CI mode)
 *   php tools/version-sync.php --write    # apply the version to managed files
 *
 * @package AdminKit
 */

declare(strict_types=1);

require __DIR__ . '/version-sync-lib.php';
require __DIR__ . '/version-sync-declarations.php';

$root         = dirname( __DIR__ );
$version_file = $root . '/VERSION';

if ( ! is_file( $version_file ) ) {
	fwrite( STDERR, "ERROR: VERSION file not found at {$version_file}\n" );
	exit( 2 );
}

$raw_version = (string) file_get_contents( $version_file );

// The file is the single human-edited source: exactly one LF-terminated line,
// UTF-8 without BOM, and a plain MAJOR.MINOR.PATCH value without leading zeros.
if ( ! preg_match( '/\A(?:0|[1-9][0-9]*)\.(?:0|[1-9][0-9]*)\.(?:0|[1-9][0-9]*)\n\z/', $raw_version ) ) {
	fwrite( STDERR, "ERROR: VERSION must contain exactly one LF-terminated MAJOR.MINOR.PATCH line (UTF-8, no BOM, no leading zeros), got: " . var_export( $raw_version, true ) . "\n" );
	exit( 2 );
}

$version    = substr( $raw_version, 0, -1 );
$write_mode = in_array( '--write', $argv, true );
$errors     = array();
$updated    = array();

admin_kit_sync_declarations( $root, $version, $write_mode, $errors, $updated );

if ( $write_mode ) {
	foreach ( $updated as $path ) {
		echo '[UPDATED] ' . str_replace( $root . DIRECTORY_SEPARATOR, '', $path ) . PHP_EOL;
	}

	if ( empty( $errors ) ) {
		echo "Version {$version} synchronized; " . count( $updated ) . ' file(s) updated.' . PHP_EOL;
		exit( 0 );
	}

	foreach ( $errors as $error ) {
		echo '[ERROR] ' . $error . PHP_EOL;
	}
	exit( 1 );
}

if ( empty( $errors ) ) {
	echo "All managed version declarations match VERSION={$version}." . PHP_EOL;
	exit( 0 );
}

foreach ( $errors as $error ) {
	echo '[FAIL] ' . $error . PHP_EOL;
}
echo 'Version consistency check failed: ' . count( $errors ) . ' mismatch(es). Run `php tools/version-sync.php --write`.' . PHP_EOL;
exit( 1 );
