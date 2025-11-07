import { useBlockProps } from '@wordpress/block-editor';

export default function save({ attributes }) {
	const { url, alt } = attributes;
	const blockProps = useBlockProps.save();

	return (
		<div {...blockProps}>
			{url && <img src={url} alt={alt || ''} />}
		</div>
	);
}
