<?php
/**
 * Shared file and pattern helpers for the version consistency tool.
 *
 * @package AdminKit
 */

declare(strict_types=1);

/**
 * Apply named-group patterns to one file and optionally rewrite them.
 *
 * Expected named groups: prefix, version, optional suffix.
 *
 * @param string $path     Absolute file path.
 * @param array  $patterns List of array( pattern, limit ).
 * @param string $version  Expected version.
 * @param bool   $write    Whether to write changes.
 * @param array  $errors   Error collector.
 * @param array  $updated  Updated-file collector.
 * @param bool   $required Whether at least one pattern must match.
 * @return void
 */
function admin_kit_apply_patterns( string $path, array $patterns, string $version, bool $write, array &$errors, array &$updated, bool $required = false ): void {
	if ( ! is_file( $path ) ) {
		$errors[] = "missing file: {$path}";
		return;
	}

	$content = (string) file_get_contents( $path );
	$changed = false;
	$matched = false;

	foreach ( $patterns as $pattern_spec ) {
		$pattern = $pattern_spec[0];
		$limit   = isset( $pattern_spec[1] ) ? (int) $pattern_spec[1] : -1;

		$result = @preg_match_all( $pattern, $content, $matches, PREG_OFFSET_CAPTURE );

		if ( false === $result ) {
			fwrite( STDERR, "ERROR: invalid pattern for {$path}: {$pattern}\n" );
			$errors[] = "invalid pattern for {$path}";
			continue;
		}

		if ( 0 === $result ) {
			continue;
		}

		$matched = true;

		foreach ( $matches['version'] as $match ) {
			$found  = $match[0];
			$offset = $match[1];

			if ( $found === $version ) {
				continue;
			}

			$line = substr_count( substr( $content, 0, $offset ), "\n" ) + 1;

			if ( ! $write ) {
				$errors[] = "{$path}:{$line}: found {$found}, expected {$version}";
			}
		}

		if ( $write ) {
			$replaced = preg_replace_callback(
				$pattern,
				static function ( $m ) use ( $version ) {
					return $m['prefix'] . $version . ( isset( $m['suffix'] ) ? $m['suffix'] : '' );
				},
				$content,
				$limit
			);

			if ( is_string( $replaced ) && $replaced !== $content ) {
				$content = $replaced;
				$changed = true;
			}
		}
	}

	if ( $required && ! $matched ) {
		$errors[] = "{$path}: missing required @version annotation";
		return;
	}

	if ( $changed && ! in_array( $path, $updated, true ) ) {
		if ( false === file_put_contents( $path, $content, LOCK_EX ) ) {
			$errors[] = "cannot write: {$path}";
			return;
		}
		$updated[] = $path;
	}
}

/**
 * Collect files below a directory.
 *
 * @param string $directory Absolute directory.
 * @param array  $extensions File extensions without dot.
 * @return string[]
 */
function admin_kit_collect_files( string $directory, array $extensions ): array {
	$files = array();

	if ( ! is_dir( $directory ) ) {
		return $files;
	}

	$filter = new RecursiveCallbackFilterIterator(
		new RecursiveDirectoryIterator( $directory, FilesystemIterator::SKIP_DOTS ),
		static function ( $current ) {
			if ( $current->isDir() ) {
				return ! in_array( $current->getFilename(), array( 'vendor', 'node_modules', 'tmp' ), true );
			}

			return true;
		}
	);

	foreach ( new RecursiveIteratorIterator( $filter ) as $file ) {
		if ( ! $file->isFile() ) {
			continue;
		}

		$path = $file->getPathname();

		if ( false !== strpos( $path, DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR ) ) {
			continue;
		}

		if ( in_array( strtolower( $file->getExtension() ), $extensions, true ) ) {
			$files[] = $path;
		}
	}

	sort( $files );

	return $files;
}
