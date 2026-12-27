/* The preview of the button follows the fields. */
( function () {
	const preview = document.querySelector( '.eatsallover-preview' );
	if ( ! preview ) {
		return;
	}
	const button = preview.querySelector( '.eatsallover-button' );
	const label = document.getElementById( 'eatsallover-label' );
	const side = document.getElementById( 'eatsallover-side' );
	const color = document.getElementById( 'eatsallover-color' );

	// Same rule as eatsallover_text_color() in includes/settings.php.
	const textColor = function ( hex ) {
		const light = [ 1, 3, 5 ].map( function ( at ) {
			const channel = parseInt( hex.slice( at, at + 2 ), 16 ) / 255;
			return channel <= 0.04045 ? channel / 12.92 : Math.pow( ( channel + 0.055 ) / 1.055, 2.4 );
		} );
		return 0.2126 * light[ 0 ] + 0.7152 * light[ 1 ] + 0.0722 * light[ 2 ] > 0.179 ? '#000000' : '#ffffff';
	};

	const update = function () {
		button.textContent = label.value.trim() || button.dataset.default;
		button.style.setProperty( '--eatsallover-bg', color.value );
		button.style.setProperty( '--eatsallover-text', textColor( color.value ) );
		preview.classList.toggle( 'is-left', side.value === 'left' );
		preview.classList.toggle( 'is-right', side.value !== 'left' );
	};
	[ label, side, color ].forEach( function ( field ) {
		field.addEventListener( 'input', update );
	} );
} )();
