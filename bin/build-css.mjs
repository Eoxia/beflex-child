/**
 * Compile the theme SCSS.
 *
 * - assets/scss/style.scss into assets/css/style.css and assets/css/style.min.css.
 * - blocks/<name>/style.scss into blocks/<name>/style.css (minified), the
 *   stylesheet that the block.json of the block loads.
 *
 * Usage:
 *   node bin/build-css.mjs          Build once.
 *   node bin/build-css.mjs --watch  Build, then rebuild on every SCSS change.
 */

import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import * as sass from 'sass';
import postcss from 'postcss';
import autoprefixer from 'autoprefixer';

const root = path.resolve( path.dirname( fileURLToPath( import.meta.url ) ), '..' );
const scssDir = path.join( root, 'assets/scss' );
const cssDir = path.join( root, 'assets/css' );
const blocksDir = path.join( root, 'blocks' );

/**
 * Compile one SCSS file, add vendor prefixes and write the CSS file.
 *
 * @param {string} entry  SCSS file.
 * @param {string} style  Sass output style: "expanded" or "compressed".
 * @param {string} output CSS file.
 */
async function compile( entry, style, output ) {
	const { css } = sass.compile( entry, { style, loadPaths: [ scssDir ] } );
	const result = await postcss( [ autoprefixer( { cascade: false } ) ] ).process( css, { from: undefined } );
	fs.writeFileSync( output, result.css );
}

/**
 * Build every CSS file, and report the error without stopping the watcher.
 */
async function build() {
	try {
		const entry = path.join( scssDir, 'style.scss' );
		await compile( entry, 'expanded', path.join( cssDir, 'style.css' ) );
		await compile( entry, 'compressed', path.join( cssDir, 'style.min.css' ) );

		if ( fs.existsSync( blocksDir ) ) {
			for ( const block of fs.readdirSync( blocksDir ) ) {
				const blockEntry = path.join( blocksDir, block, 'style.scss' );
				if ( fs.existsSync( blockEntry ) ) {
					await compile( blockEntry, 'compressed', path.join( blocksDir, block, 'style.css' ) );
				}
			}
		}

		console.log( `[${ new Date().toLocaleTimeString() }] CSS built.` );
	} catch ( error ) {
		console.error( error.message );
		process.exitCode = 1;
	}
}

await build();

if ( process.argv.includes( '--watch' ) ) {
	let timer;
	console.log( 'Watching assets/scss and blocks for changes...' );
	for ( const dir of [ scssDir, blocksDir ] ) {
		if ( ! fs.existsSync( dir ) ) {
			continue;
		}
		fs.watch( dir, { recursive: true }, ( event, file ) => {
			if ( ! file || ! file.endsWith( '.scss' ) ) {
				return;
			}
			clearTimeout( timer );
			timer = setTimeout( build, 100 );
		} );
	}
}
