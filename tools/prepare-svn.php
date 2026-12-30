<?php
/** Prepare a local SVN upload preview. This never connects to SVN or publishes. */
require dirname( __DIR__ ) . '/tests/check-release.php';

$destination = $argv[1] ?? $root . '/dist/svn';
if ( file_exists( $destination ) || file_exists( $destination . '.manifest.json' ) ) {
	throw new RuntimeException( 'Choose a new destination; existing previews are never overwritten.' );
}
if ( ! preg_match( '/^[0-9]+\.[0-9]+\.[0-9]+$/', $version ) ) {
	throw new RuntimeException( 'A directory release needs a numeric stable version.' );
}

function stage_plugin( $target ) {
	$argv = array( __FILE__, $target );
	require __DIR__ . '/build-plugin.php';
}
stage_plugin( $destination . '/trunk' );
stage_plugin( $destination . '/tags/' . $version );
if ( ! mkdir( $destination . '/assets', 0777, true ) ) {
	throw new RuntimeException( 'Cannot create directory artwork folder.' );
}
foreach ( $directory_assets as $file ) {
	$target = $destination . '/assets/' . basename( $file );
	if ( ! copy( $file, $target ) || hash_file( 'sha256', $file ) !== hash_file( 'sha256', $target ) ) {
		throw new RuntimeException( 'Artwork copy failed: ' . $file );
	}
}
$manifest = array();
foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $destination, FilesystemIterator::SKIP_DOTS ) ) as $file ) {
	if ( $file->isFile() ) {
		$manifest[ str_replace( '\\', '/', substr( $file->getPathname(), strlen( $destination ) + 1 ) ) ] = hash_file( 'sha256', $file->getPathname() );
	}
}
ksort( $manifest );
if ( false === file_put_contents( $destination . '.manifest.json', json_encode( $manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR ) . PHP_EOL ) ) {
	throw new RuntimeException( 'Cannot save preview hashes.' );
}
echo 'PASS: Local SVN preview for ' . $version . ' at ' . $destination . '; ' . count( $manifest ) . ' files. Nothing uploaded.' . PHP_EOL;
