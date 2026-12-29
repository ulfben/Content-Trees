<?php
/** Check the delivery allowlist and WordPress.org readme/artwork before staging. */
require __DIR__ . '/check-metadata.php';

$files = json_decode( file_get_contents( $root . '/tools/plugin-files.json' ), true, 512, JSON_THROW_ON_ERROR );
foreach ( $files as $relative ) {
	if ( preg_match( '~(?:^|/)tags/~i', $relative ) ) {
		throw new RuntimeException( 'WordPress.org rejects nested tags directories in releases: ' . $relative );
	}
}
$expected = array( 'content-trees.php', 'uninstall.php', 'readme.txt' );
foreach ( array( 'archive', 'pages', 'categories', 'tag', 'taxonomy', 'shared' ) as $directory ) {
	foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root . '/' . $directory, FilesystemIterator::SKIP_DOTS ) ) as $file ) {
		if ( $file->isFile() ) {
			$expected[] = str_replace( '\\', '/', substr( $file->getPathname(), strlen( $root ) + 1 ) );
		}
	}
}
sort( $expected );
sort( $files );
if ( $files !== $expected ) {
	throw new RuntimeException( 'Delivery allowlist differs from the runtime tree: ' . json_encode( array_diff( $expected, $files ) ) . ' missing; ' . json_encode( array_diff( $files, $expected ) ) . ' unexpected.' );
}

$readme = file_get_contents( $root . '/readme.txt' );
foreach ( array( 'Requires at least', 'Requires PHP' ) as $field ) {
	if ( ! preg_match( '/^' . preg_quote( $field, '/' ) . ': (\S+)$/m', $readme, $value )
		|| ! preg_match( '/^ \* ' . preg_quote( $field, '/' ) . ': (\S+)$/m', $main, $header_value )
		|| $value[1] !== $header_value[1] ) {
		throw new RuntimeException( 'Readme and plugin requirements differ: ' . $field );
	}
}
if ( ! preg_match( '/^License: GPL-2.0-or-later$/m', $readme )
	|| ! preg_match( '/^Contributors: ulfben$/m', $readme )
	|| ! preg_match( '/^= ' . preg_quote( $version, '/' ) . ' =$/m', $readme ) ) {
	throw new RuntimeException( 'Readme license, contributor or current changelog is missing.' );
}
$sections = preg_split( '/\R\s*\R/', trim( $readme ), 3 );
if ( strlen( $sections[1] ) > 150 ) {
	throw new RuntimeException( 'Readme short description exceeds 150 characters.' );
}
if ( ! preg_match( '/^Tags: (.+)$/m', $readme, $tags ) || count( explode( ',', $tags[1] ) ) > 5 ) {
	throw new RuntimeException( 'Readme must have at most five directory tags.' );
}
if ( ! preg_match( '/^== Screenshots ==\R(.*?)(?=^== |\z)/ms', $readme, $screenshots ) ) {
	throw new RuntimeException( 'Readme screenshot captions are missing.' );
}
preg_match_all( '/^(\d+)\. .+$/m', $screenshots[1], $captions );
$numbers = array_map( 'intval', $captions[1] );
if ( ! $numbers || $numbers !== range( 1, count( $numbers ) ) ) {
	throw new RuntimeException( 'Screenshot captions must be numbered consecutively.' );
}
$found = array();
$directory_assets = glob( $root . '/assets/*' );
foreach ( $directory_assets as $file ) {
	$name = basename( $file );
	if ( ! preg_match( '/^(?:screenshot-([1-9][0-9]*)|banner-(772x250|1544x500)|icon-(128x128|256x256))\.(png|jpg)$/', $name, $asset ) ) {
		throw new RuntimeException( 'Unexpected directory artwork filename: ' . $name );
	}
	$size = getimagesize( $file );
	if ( ! $size || $size['mime'] !== ( substr( $file, -4 ) === '.png' ? 'image/png' : 'image/jpeg' ) ) {
		throw new RuntimeException( 'Artwork encoding differs from its extension: ' . $name );
	}
	$limit = 10 * 1024 * 1024;
	if ( ! empty( $asset[1] ) ) {
		$found[] = (int) $asset[1];
	} else {
		$dimensions = explode( 'x', $asset[2] ?: $asset[3] );
		if ( (int) $dimensions[0] !== $size[0] || (int) $dimensions[1] !== $size[1] ) {
			throw new RuntimeException( 'Artwork dimensions differ from its filename: ' . $name );
		}
		$limit = ( ! empty( $asset[2] ) ? 4 : 1 ) * 1024 * 1024;
	}
	if ( filesize( $file ) > $limit ) {
		throw new RuntimeException( 'Artwork exceeds the WordPress.org size limit: ' . $name );
	}
}
sort( $found );
if ( $found !== $numbers ) {
	throw new RuntimeException( 'Screenshot files and readme captions do not match one-to-one.' );
}
echo 'PASS: ' . count( $files ) . ' runtime files, readme requirements/changelog, and ' . count( $directory_assets ) . ' directory images (' . count( $numbers ) . ' screenshots).' . PHP_EOL;
