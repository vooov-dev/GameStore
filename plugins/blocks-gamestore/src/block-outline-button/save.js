import { __ } from '@wordpress/i18n';
import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function Save({ attributes }) {
	const { text, href } = attributes;
	
	return (
		<a {...useBlockProps.save({ href, className: 'outline-btn' })}>
			<RichText.Content value={text} />
		</a>
	);
}
