/* Makes each menu as tall as it is: its page says its height, so the frame never scrolls. */
( function () {
	window.addEventListener( 'message', function ( event ) {
		if ( ! event.data || event.data.type !== 'eats:height' ) {
			return;
		}
		const height = Number( event.data.height );
		if ( ! ( height > 0 && height < 100000 ) ) {
			return;
		}
		document.querySelectorAll( 'iframe.eatsallover-menu' ).forEach( function ( frame ) {
			// Only the frame that speaks, whatever its address: a shop may have moved to its own domain.
			if ( frame.contentWindow === event.source ) {
				frame.style.height = Math.ceil( height ) + 'px';
			}
		} );
	} );
} )();
