import { __ } from '@wordpress/i18n';
import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';
import './editor.scss';

export default function Edit() {
	const ALLOWED_BLOCKS = [
		'blocks-gamestore/icon-btn-search',
		'blocks-gamestore/icon-btn-theme',
		'blocks-gamestore/icon-btn-cart'
	];

	const TEMPLATE = [
		['blocks-gamestore/icon-btn-search'],
		['blocks-gamestore/icon-btn-theme'],
		['blocks-gamestore/icon-btn-cart']
	];

	return (
		<div {...useBlockProps({
			className: 'btn-icon-group'
		})}>
			<InnerBlocks 
				allowedBlocks={ALLOWED_BLOCKS} 
				template={TEMPLATE}
				templateLock={false}
				/>
		</div>
	);
}
