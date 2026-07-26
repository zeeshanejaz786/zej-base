/**
 * Accessible small-screen navigation.
 */
( function () {
	'use strict';

	const navigation = document.querySelector( '.primary-navigation' );

	if ( ! navigation ) {
		return;
	}

	const toggle = navigation.querySelector( '.primary-navigation__toggle' );
	const menu = navigation.querySelector( '.primary-navigation__list' );

	if ( ! toggle || ! menu ) {
		return;
	}

	const mobile = window.matchMedia( '(max-width: 48rem)' );

	document.documentElement.classList.add( 'zej-js' );
	toggle.hidden = false;

	const setState = ( expanded ) => {
		toggle.setAttribute( 'aria-expanded', String( expanded ) );
		menu.hidden = ! expanded;
	};

	const syncToViewport = () => {
		if ( mobile.matches ) {
			setState( false );
			return;
		}

		setState( true );
	};

	toggle.addEventListener( 'click', () => {
		const expanded = toggle.getAttribute( 'aria-expanded' ) === 'true';
		setState( ! expanded );
	} );

	if ( typeof mobile.addEventListener === 'function' ) {
		mobile.addEventListener( 'change', syncToViewport );
	} else {
		mobile.addListener( syncToViewport );
	}

	syncToViewport();
}() );
