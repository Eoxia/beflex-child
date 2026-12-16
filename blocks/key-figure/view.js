/**
 * Key figure block: count up to the value when the block scrolls into view.
 *
 * Plain JavaScript module, no build and no jQuery. The page already shows
 * the final value: without JavaScript, or when the visitor prefers reduced
 * motion, nothing changes.
 */

const DURATION = 1200;

const blocks = document.querySelectorAll( '.wp-block-beflex-child-key-figure[data-value]' );
const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

/**
 * Animate the number of one block from 0 to its value.
 *
 * @param {HTMLElement} block Block element.
 */
function countUp( block ) {
	const output = block.querySelector( '.wp-block-beflex-child-key-figure__value' );
	const target = parseInt( block.dataset.value, 10 );
	const format = new Intl.NumberFormat( document.documentElement.lang || undefined );
	const start = performance.now();

	const step = ( now ) => {
		const progress = Math.min( ( now - start ) / DURATION, 1 );
		// Ease out: fast at first, slow at the end.
		const eased = 1 - Math.pow( 1 - progress, 3 );
		output.textContent = format.format( Math.round( target * eased ) );
		if ( progress < 1 ) {
			window.requestAnimationFrame( step );
		}
	};

	window.requestAnimationFrame( step );
}

if ( blocks.length && ! reduceMotion && 'IntersectionObserver' in window ) {
	const observer = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					observer.unobserve( entry.target );
					countUp( entry.target );
				}
			} );
		},
		{ threshold: 0.5 }
	);

	blocks.forEach( ( block ) => observer.observe( block ) );
}
