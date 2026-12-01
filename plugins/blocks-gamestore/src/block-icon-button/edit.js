import { MediaUploadCheck, MediaUpload, useBlockProps } from '@wordpress/block-editor';
import { capturePhoto, Icon } from '@wordpress/icons';
import { useState, useEffect, createElement } from '@wordpress/element';

// TODO: Чет херня. Подумать, может можно сделать лучше. Если, что вынести в отдельные утилиты.
function svgToReactElement(svgElement) {
    if (!svgElement) return null;

    const tagName = svgElement.tagName.toLowerCase();
    const attributes = {};
    
    // Копируем все атрибуты
    Array.from(svgElement.attributes).forEach(attr => {
        let attrName = attr.name;
        
        // Преобразуем атрибуты в camelCase для React
        if (attrName === 'class') attrName = 'className';
        if (attrName.includes('-')) {
            attrName = attrName.replace(/-([a-z])/g, (g) => g[1].toUpperCase());
        }
        
        attributes[attrName] = attr.value;
    });

    // Рекурсивно обрабатываем дочерние элементы
    const children = Array.from(svgElement.childNodes).map((child, index) => {
        if (child.nodeType === Node.ELEMENT_NODE) {
            return svgToReactElement(child);
        } else if (child.nodeType === Node.TEXT_NODE && child.textContent.trim()) {
            return child.textContent;
        }
        return null;
    }).filter(Boolean);

    return createElement(tagName, { ...attributes, key: Math.random() }, ...children);
}

export default function Edit({attributes, setAttributes}) {
	const {iconUrl, iconId} = attributes;
	const [loadIcon, setLoadIcon] = useState(null);

	// TODO: как будто бы можно упросить и написать лучше
	useEffect(() => {
		if(iconUrl && iconUrl.endsWith('.svg')) {
			fetch(iconUrl)
				.then(response => response.text())
				.then(svgText => {
					const parser = new DOMParser();
					const svgDoc = parser.parseFromString(svgText, 'image/svg+xml')
					const svgElement = svgDoc.documentElement;

					const test = svgToReactElement(svgElement);

					setLoadIcon(test);
				})
		}
	}, [iconUrl])

	const onIconSelect = (media) => {
		const { url, alt,  id } = media;
		setAttributes({url, alt,  id})
	}

	return (
		<MediaUploadCheck>
			<MediaUpload
				onSelect={onIconSelect}
				allowedType={['svg']}
				value={iconId}
				render={({open}) => (
					<div {...useBlockProps({ className: 'btn-icon btn-icon_admin' })} onClick={open}>
						<span>
							{(iconId && loadIcon) ? (
									<Icon icon={loadIcon} />
							) : (
									<Icon icon={capturePhoto} />
							)}
						</span>
					</div>
				)}
			/>
		</MediaUploadCheck>		
	)
}