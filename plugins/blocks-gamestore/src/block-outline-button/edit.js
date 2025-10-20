import { __ } from '@wordpress/i18n';
import { useBlockProps, RichText, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import './editor.scss';

export default function Edit({ attributes, setAttributes }) {
	const { text, href } = attributes;
	
	return (
		<>
			<InspectorControls>
				<PanelBody title={__('Настройки кнопки', 'blocks-gamestore')}>
					<TextControl
						label={__('Текст ссылки', 'blocks-gamestore')}
						value={text}
						onChange={(newText) => setAttributes({ text: newText })}
					/>


					<TextControl
						label={__('URL ссылки', 'blocks-gamestore')}
						value={href}
						onChange={(newHref) => setAttributes({ href: newHref })}
					/>
				</PanelBody>
			</InspectorControls>

			<span {...useBlockProps({ href, className: 'outline-btn' })}>
				<RichText
					value={text}
					onChange={(newText) => setAttributes({ text: newText })}
					placeholder={__('Кнопка', 'blocks-gamestore')}
				/>
			</span>
		</>
	);
}
