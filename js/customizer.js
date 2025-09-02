/**
 * File customizer.js.
 *
 * Theme Customizer enhancements for a better user experience.
 *
 * Contains handlers to make Theme Customizer preview reload changes asynchronously.
 */

( function( $ ) {
	// Site title and description.
	wp.customize( 'blogname', function( value ) {
		value.bind( function( to ) {
			$( '.site-title a' ).text( to );
		} );
	} );
	wp.customize( 'blogdescription', function( value ) {
		value.bind( function( to ) {
			$( '.site-description' ).text( to );
		} );
	} );

	// Header text color.
	wp.customize( 'header_textcolor', function( value ) {
		value.bind( function( to ) {
			if ( 'blank' === to ) {
				$( '.site-title a, .site-description' ).css( {
					clip: 'rect(1px, 1px, 1px, 1px)',
					position: 'absolute'
				} );
			} else {
				$( '.site-title a, .site-description' ).css( {
					clip: 'auto',
					position: 'relative'
				} );
				$( '.site-title a, .site-description' ).css( {
					color: to
				} );
			}
		} );
	} );

	// Primary color.
	wp.customize( 'demo_theme_primary_color', function( value ) {
		value.bind( function( to ) {
			$( '.site-title:hover, .main-navigation a:hover, .read-more:hover, .widget a:hover, .footer-widget a:hover' ).css( {
				color: to
			} );
			$( '.read-more' ).css( {
				backgroundColor: to
			} );
			$( '.widget-title' ).css( {
				borderBottomColor: to
			} );
			$( '.footer-widget h3' ).css( {
				color: to
			} );
		} );
	} );

	// Secondary color.
	wp.customize( 'demo_theme_secondary_color', function( value ) {
		value.bind( function( to ) {
			$( '.read-more:hover' ).css( {
				backgroundColor: to
			} );
		} );
	} );

	// Container width.
	wp.customize( 'demo_theme_container_width', function( value ) {
		value.bind( function( to ) {
			$( '.container' ).css( {
				maxWidth: to + 'px'
			} );
		} );
	} );

} )( jQuery );
