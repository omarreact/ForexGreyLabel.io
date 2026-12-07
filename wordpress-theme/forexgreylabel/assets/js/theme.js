/**
 * ForexGreyLabel front-end behaviour. Runs only on the site, never in the editor, so every block stays
 * plainly editable there: slides stack, the marquee is a scrollable row and the bottom bars sit in place.
 */
( function () {
	var html = document.documentElement;
	var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* Theme toggle: dark by default, light remembered in localStorage. */
	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest && e.target.closest( '[data-theme-toggle]' );
		if ( ! btn ) {
			return;
		}
		html.classList.add( 'fgl-switching' );
		var light = html.classList.toggle( 'is-light' );
		try {
			localStorage.setItem( 'theme', light ? 'light' : 'dark' );
		} catch ( err ) {}
		setTimeout( function () { html.classList.remove( 'fgl-switching' ); }, 350 );
	} );

	/* Hero slider: one slide at a time, dots, arrows, autoplay that pauses on hover or focus. */
	document.querySelectorAll( '.fgl-slider' ).forEach( function ( slider ) {
		var slides = Array.prototype.filter.call( slider.children, function ( el ) {
			return el.classList.contains( 'fgl-slide' );
		} );
		if ( slides.length < 2 ) {
			return;
		}
		var current = 0;
		var timer = null;
		var nav = document.createElement( 'div' );
		nav.className = 'fgl-slider__nav';
		var prev = document.createElement( 'button' );
		prev.type = 'button';
		prev.className = 'fgl-slider__arrow';
		prev.setAttribute( 'aria-label', 'Previous slide' );
		prev.textContent = '←';
		var next = prev.cloneNode();
		next.setAttribute( 'aria-label', 'Next slide' );
		next.textContent = '→';
		var dots = document.createElement( 'div' );
		dots.className = 'fgl-slider__dots';
		slides.forEach( function ( slide, i ) {
			slide.setAttribute( 'role', 'group' );
			slide.setAttribute( 'aria-roledescription', 'slide' );
			slide.setAttribute( 'aria-label', ( i + 1 ) + ' / ' + slides.length );
			var dot = document.createElement( 'button' );
			dot.type = 'button';
			dot.className = 'fgl-slider__dot';
			dot.setAttribute( 'aria-label', 'Go to slide ' + ( i + 1 ) );
			dot.addEventListener( 'click', function () { show( i ); restart(); } );
			dots.appendChild( dot );
		} );
		nav.appendChild( prev );
		nav.appendChild( dots );
		nav.appendChild( next );
		slider.appendChild( nav );
		slider.setAttribute( 'aria-roledescription', 'carousel' );

		function show( i ) {
			current = ( i + slides.length ) % slides.length;
			slides.forEach( function ( s, k ) {
				s.classList.toggle( 'is-active', k === current );
				s.setAttribute( 'aria-hidden', k === current ? 'false' : 'true' );
				if ( 'inert' in s ) {
					s.inert = k !== current;
				}
				dots.children[ k ].setAttribute( 'aria-current', k === current ? 'true' : 'false' );
			} );
		}
		function restart() {
			clearInterval( timer );
			if ( ! reduced ) {
				timer = setInterval( function () { show( current + 1 ); }, 7000 );
			}
		}
		prev.addEventListener( 'click', function () { show( current - 1 ); restart(); } );
		next.addEventListener( 'click', function () { show( current + 1 ); restart(); } );
		slider.addEventListener( 'mouseenter', function () { clearInterval( timer ); } );
		slider.addEventListener( 'mouseleave', restart );
		slider.addEventListener( 'focusin', function () { clearInterval( timer ); } );
		slider.classList.add( 'is-ready' );
		show( 0 );
		restart();
	} );

	/* Logo marquee: duplicate the logos once so the row loops seamlessly. */
	document.querySelectorAll( '.fgl-marquee' ).forEach( function ( box ) {
		var track = box.querySelector( '.fgl-marquee__track' );
		if ( ! track || reduced ) {
			return;
		}
		Array.prototype.slice.call( track.children ).forEach( function ( item ) {
			var copy = item.cloneNode( true );
			copy.setAttribute( 'aria-hidden', 'true' );
			track.appendChild( copy );
		} );
		box.classList.add( 'is-running' );
	} );

	/* Header shadow, mobile quote bar and back-to-top button after scrolling. */
	var header = document.querySelector( '.fgl-header' );
	var bar = document.querySelector( '.fgl-quote-bar' );
	var top = document.querySelector( '.fgl-to-top' );
	var onScroll = function () {
		var y = window.scrollY;
		if ( header ) {
			header.classList.toggle( 'is-scrolled', y > 10 );
		}
		var nearEnd = window.innerHeight + y > document.body.scrollHeight - 200;
		if ( bar ) {
			bar.classList.toggle( 'is-visible', y > window.innerHeight * 0.8 && ! nearEnd );
		}
		if ( top ) {
			top.classList.toggle( 'is-visible', y > 600 );
		}
	};
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	onScroll();
	if ( top ) {
		top.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) {
				e.preventDefault();
				window.scrollTo( { top: 0, behavior: reduced ? 'auto' : 'smooth' } );
			}
		} );
	}

	/* Gentle reveal of section content as it scrolls into view. */
	if ( ! reduced && 'IntersectionObserver' in window ) {
		var targets = document.querySelectorAll( '.fgl-head, .fgl-grid > *, .fgl-split > .wp-block-column, .fgl-timeline__row, .fgl-cta, .fgl-faq-group, .wp-block-table.is-style-fgl-table, .fgl-rows > *' );
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					var el = entry.target;
					el.classList.add( 'is-in' );
					io.unobserve( el );
					setTimeout( function () { // hand hover effects back to the stylesheet
						el.classList.remove( 'fgl-reveal', 'is-in' );
						el.style.transitionDelay = '';
					}, 1300 );
				}
			} );
		}, { rootMargin: '0px 0px -8% 0px' } );
		targets.forEach( function ( el, i ) {
			if ( el.getBoundingClientRect().top < window.innerHeight ) {
				return; // already on screen: no animation, no flash
			}
			el.classList.add( 'fgl-reveal' );
			el.style.transitionDelay = ( ( i % 4 ) * 80 ) + 'ms';
			io.observe( el );
		} );
		html.classList.add( 'fgl-anim' );
	}
}() );
