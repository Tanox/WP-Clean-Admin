<?php
/**
 * Managed version declaration registry.
 *
 * Historical changelog sections, readme changelog entries, docs version tables
 * and archived snapshots are intentionally excluded: they record the version
 * that was true at the time and must never be rewritten.
 *
 * @package AdminKit
 */

declare(strict_types=1);

/**
 * Check or synchronize every managed version declaration.
 *
 * @param string $root    Repository root.
 * @param string $version Canonical version.
 * @param bool   $write   Whether to rewrite drifted declarations.
 * @param array  $errors  Error collector.
 * @param array  $updated Updated-file collector.
 * @return void
 */
function admin_kit_sync_declarations( string $root, string $version, bool $write, array &$errors, array &$updated ): void {
	$annotation_pattern = array( array( '/(?<prefix>@version\s+)(?<version>[0-9]+\.[0-9]+\.[0-9]+)/', -1 ) );

	// PHP files: every runtime plugin PHP file carries a file-header @version.
	// The bootstrap file is covered by its plugin header `Version:` below, and
	// PHPUnit test files are not shipped, so neither is required to carry @version.
	foreach ( admin_kit_collect_files( $root . '/AdminKit', array( 'php' ) ) as $path ) {
		if ( 'admin-kit.php' === basename( $path ) || preg_match( '~[\\\\/]tests[\\\\/]~', $path ) ) {
			continue;
		}

		admin_kit_apply_patterns( $path, $annotation_pattern, $version, $write, $errors, $updated, true );
	}

	// Front-end assets: layout/CSS/JS header @version.
	foreach ( admin_kit_collect_files( $root . '/AdminKit', array( 'js', 'css' ) ) as $path ) {
		admin_kit_apply_patterns( $path, $annotation_pattern, $version, $write, $errors, $updated, true );
	}

	// Plugin identity declarations.
	admin_kit_apply_patterns(
		$root . '/AdminKit/admin-kit.php',
		array(
			array( '/(?<prefix>\* Version:\s*)(?<version>[0-9]+\.[0-9]+\.[0-9]+)/', -1 ),
			array( "/(?<prefix>define\\(\\s*'ADMIN_KIT_VERSION',\\s*')(?<version>[0-9]+\\.[0-9]+\\.[0-9]+)(?<suffix>'\\s*\\);)/", -1 ),
		),
		$version,
		$write,
		$errors,
		$updated
	);

	admin_kit_apply_patterns(
		$root . '/AdminKit/readme.txt',
		array( array( '/(?<prefix>Stable tag:\s*)(?<version>[0-9]+\.[0-9]+\.[0-9]+)/', -1 ) ),
		$version,
		$write,
		$errors,
		$updated
	);

	// Translation headers.
	foreach ( array_merge( glob( $root . '/AdminKit/languages/*.po' ) ?: array(), glob( $root . '/AdminKit/languages/*.pot' ) ?: array() ) as $path ) {
		admin_kit_apply_patterns(
			$path,
			array( array( '/(?<prefix>Project-Id-Version:\s*Admin Kit\s+)(?<version>[0-9]+\.[0-9]+\.[0-9]+)/', -1 ) ),
			$version,
			$write,
			$errors,
			$updated
		);
	}

	// User-facing entry points.
	admin_kit_apply_patterns(
		$root . '/README.md',
		array(
			array( '/(?<prefix>\*\*版本\s+)(?<version>[0-9]+\.[0-9]+\.[0-9]+)(?<suffix>\*\*)/', -1 ),
			array( '/(?<prefix>\|\s*当前版本\s*\|\s*)(?<version>[0-9]+\.[0-9]+\.[0-9]+)(?<suffix>\s*\|)/', -1 ),
			array( '/(?<prefix>当前版本\s+)(?<version>[0-9]+\.[0-9]+\.[0-9]+)(?<suffix>[，,])/u', -1 ),
		),
		$version,
		$write,
		$errors,
		$updated
	);

	admin_kit_apply_patterns(
		$root . '/README.en.md',
		array(
			array( '/(?<prefix>\*\*Version\s+)(?<version>[0-9]+\.[0-9]+\.[0-9]+)(?<suffix>\*\*)/', -1 ),
			array( '/(?<prefix>\|\s*Current version\s*\|\s*)(?<version>[0-9]+\.[0-9]+\.[0-9]+)(?<suffix>\s*\|)/', -1 ),
			array( '/(?<prefix>version\s+)(?<version>[0-9]+\.[0-9]+\.[0-9]+)(?<suffix>,\s+supporting)/', -1 ),
		),
		$version,
		$write,
		$errors,
		$updated
	);

	// Machine-readable citation and AI retrieval files.
	admin_kit_apply_patterns(
		$root . '/CITATION.cff',
		array( array( '/(?<prefix>version:\s*")(?<version>[0-9]+\.[0-9]+\.[0-9]+)(?<suffix>")/', -1 ) ),
		$version,
		$write,
		$errors,
		$updated
	);

	admin_kit_apply_patterns(
		$root . '/llms.txt',
		array( array( '/(?<prefix>Current version:\s*)(?<version>[0-9]+\.[0-9]+\.[0-9]+)/', -1 ) ),
		$version,
		$write,
		$errors,
		$updated
	);

	// Governance docs.
	admin_kit_apply_patterns(
		$root . '/AGENTS.md',
		array(
			array( '/(?<prefix>\*\*适用基线\*\*：)(?<version>[0-9]+\.[0-9]+\.[0-9]+)/', 1 ),
			array( '/(?<prefix>当前版本 \*\*)(?<version>[0-9]+\.[0-9]+\.[0-9]+)(?<suffix>\*\*)/', 1 ),
		),
		$version,
		$write,
		$errors,
		$updated
	);

	admin_kit_apply_patterns(
		$root . '/.github/CONTRIBUTING.md',
		array(
			array( '/(?<prefix>\*\*适用基线\*\*：)(?<version>[0-9]+\.[0-9]+\.[0-9]+)/', 1 ),
			array( '/(?<prefix>\|\s*插件版本\s*\|\s*`)(?<version>[0-9]+\.[0-9]+\.[0-9]+)(?<suffix>`)/', 1 ),
		),
		$version,
		$write,
		$errors,
		$updated
	);

	// Current-baseline document headers only.
	foreach ( glob( $root . '/docs/*.md' ) ?: array() as $path ) {
		admin_kit_apply_patterns(
			$path,
			array(
				array( '/(?<prefix>>\s*\*\*适用基线\*\*：)(?<version>[0-9]+\.[0-9]+\.[0-9]+)/', 1 ),
				array( '/(?<prefix>>\s*\*\*Applies to(?:\s+baseline)?\*\*:\s*)(?<version>[0-9]+\.[0-9]+\.[0-9]+)/', 1 ),
			),
			$version,
			$write,
			$errors,
			$updated
		);
	}
}
