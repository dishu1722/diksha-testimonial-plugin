/**
 * Testimonial Grid block — editor script.
 * Registers the block in the Gutenberg editor and renders a live server-side
 * preview using ServerSideRender, since this is a dynamic (PHP-rendered) block.
 */

import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { __ } from '@wordpress/i18n';

import './style.css';
import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: ( { attributes, setAttributes } ) => {
		const blockProps = useBlockProps();
		const { count } = attributes;

		return (
			<div { ...blockProps }>
				<InspectorControls>
					<PanelBody title={ __( 'Testimonial Settings', 'diksha-testimonials' ) }>
						<RangeControl
							label={ __( 'Number of testimonials', 'diksha-testimonials' ) }
							value={ count }
							onChange={ ( value ) => setAttributes( { count: value } ) }
							min={ 1 }
							max={ 12 }
						/>
					</PanelBody>
				</InspectorControls>

				<ServerSideRender
					block={ metadata.name }
					attributes={ attributes }
				/>
			</div>
		);
	},

	// Dynamic block: no static save markup, PHP render_callback handles output.
	save: () => null,
} );
