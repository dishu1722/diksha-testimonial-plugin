/**
 * Testimonial carousel — vanilla JS, no dependencies.
 * Uses native scroll-snap; buttons scroll the track and disable
 * themselves at the start/end so it's clear when you've reached the edge.
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var carousels = document.querySelectorAll( '.dtp-carousel' );

		carousels.forEach( function ( carousel ) {
			var track = carousel.querySelector( '.dtp-carousel-track' );
			var prevBtn = carousel.querySelector( '.dtp-carousel-prev' );
			var nextBtn = carousel.querySelector( '.dtp-carousel-next' );

			if ( ! track ) {
				return;
			}

			function scrollByCard( direction ) {
				var card = track.querySelector( '.dtp-testimonial-card' );
				var cardWidth = card ? card.offsetWidth + 20 : 320; // 20px = gap
				track.scrollBy( { left: direction * cardWidth, behavior: 'smooth' } );
			}

			function updateButtonState() {
				var maxScroll = track.scrollWidth - track.clientWidth;

				// Nothing to scroll at all — hide both buttons entirely.
				if ( maxScroll <= 4 ) {
					if ( prevBtn ) prevBtn.style.display = 'none';
					if ( nextBtn ) nextBtn.style.display = 'none';
					return;
				}

				if ( prevBtn ) {
					prevBtn.style.display = '';
					prevBtn.disabled = track.scrollLeft <= 4;
				}
				if ( nextBtn ) {
					nextBtn.style.display = '';
					nextBtn.disabled = track.scrollLeft >= maxScroll - 4;
				}
			}

			if ( prevBtn ) {
				prevBtn.addEventListener( 'click', function () {
					scrollByCard( -1 );
				} );
			}

			if ( nextBtn ) {
				nextBtn.addEventListener( 'click', function () {
					scrollByCard( 1 );
				} );
			}

			track.addEventListener( 'scroll', updateButtonState, { passive: true } );
			window.addEventListener( 'resize', updateButtonState );

			// Run once after layout settles (images/fonts can shift widths).
			window.setTimeout( updateButtonState, 100 );
			updateButtonState();
		} );
	} );
} )();
