/* The blocks in the editor. No build step: this is the source. PHP renders what visitors see (includes/blocks.php). */
( function ( blocks, element, editor, components, data ) {
	const el = element.createElement;
	const mascot = el(
		'svg',
		{ viewBox: '0 0 100 100', width: 24, height: 24 },
		el( 'path', { fillRule: 'evenodd', d: 'M22 100V64c0-7 2-13 6-18h44c4 5 6 11 6 18v36ZM41 54a5 6 0 1 0 .1 0ZM59 54a5 6 0 1 0 .1 0Z' } ),
		el( 'path', { d: 'M37 34C29 34 27 22 35 19 36 11 45 7 50 12c5-5 14-1 15 7 8 3 6 15-2 15v7H37Z' } )
	);

	const notConnected = () =>
		el(
			components.Placeholder,
			{ icon: mascot, label: 'Eats All Over', instructions: data.text.connect },
			data.settingsUrl && el( components.Button, { variant: 'primary', href: data.settingsUrl }, data.text.connectLink )
		);

	blocks.registerBlockType( 'eats-all-over/button', {
		icon: mascot,
		edit( { attributes, setAttributes } ) {
			const props = editor.useBlockProps( { style: { textAlign: attributes.side } } );
			if ( ! data.connected ) {
				return el( 'div', props, notConnected() );
			}
			return el(
				'div',
				props,
				el(
					editor.BlockControls,
					{ group: 'block' },
					el( editor.AlignmentControl, { value: attributes.side, onChange: ( side ) => setAttributes( { side: side || 'left' } ) } )
				),
				el( editor.RichText, {
					tagName: 'span',
					className: 'eatsallover-button',
					style: { '--eatsallover-bg': data.color, '--eatsallover-text': data.textColor },
					value: attributes.text,
					onChange: ( text ) => setAttributes( { text } ),
					placeholder: data.label,
					allowedFormats: [],
					disableLineBreaks: true,
					'aria-label': data.text.textLabel,
				} )
			);
		},
		save: () => null,
	} );

	blocks.registerBlockType( 'eats-all-over/menu', {
		icon: mascot,
		edit() {
			const props = editor.useBlockProps();
			if ( ! data.connected ) {
				return el( 'div', props, notConnected() );
			}
			return el(
				'div',
				props,
				el(
					components.Placeholder,
					{ icon: mascot, label: data.text.menuTitle, instructions: data.text.menuHelp },
					el( components.Button, { variant: 'secondary', href: data.menuUrl, target: '_blank' }, data.text.menuLink )
				)
			);
		},
		save: () => null,
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.eatsalloverBlocks );
