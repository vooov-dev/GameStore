<?php
// This file is generated. Do not modify it manually.
return array(
	'block-icon-button' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'blocks-gamestore/icon-btn',
		'version' => '0.0.1',
		'title' => 'Icon Button',
		'category' => 'game-store',
		'icon' => 'button',
		'description' => 'A custom icon button block for the Game Store theme.',
		'example' => array(
			
		),
		'attributes' => array(
			'iconUrl' => array(
				'type' => 'string'
			),
			'iconAlt' => array(
				'type' => 'string'
			),
			'iconId' => array(
				'type' => 'number'
			),
			'action' => array(
				'type' => 'string'
			),
			'target' => array(
				'type' => 'string',
				'default' => '_blank'
			)
		),
		'textdomain' => 'blocks-gamestore',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	),
	'block-icon-button-cart' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'blocks-gamestore/icon-btn-cart',
		'version' => '0.0.1',
		'title' => 'Cart Badge',
		'category' => 'game-store',
		'icon' => 'button',
		'description' => 'A custom cart badge block for the Game Store theme.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'blocks-gamestore',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	),
	'block-icon-button-search' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'blocks-gamestore/icon-btn-search',
		'version' => '0.0.1',
		'title' => 'Icon Search',
		'category' => 'game-store',
		'icon' => 'button',
		'description' => 'A custom icon search block for the Game Store theme.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'blocks-gamestore',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	),
	'block-icon-button-theme' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'blocks-gamestore/icon-btn-theme',
		'version' => '0.0.1',
		'title' => 'Theme Toggle',
		'category' => 'game-store',
		'icon' => 'button',
		'description' => 'A custom theme toggle block for the Game Store theme.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'blocks-gamestore',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	),
	'block-outline-button' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'blocks-gamestore/outline-button',
		'version' => '0.0.1',
		'title' => 'Outline Button',
		'category' => 'game-store',
		'icon' => 'button',
		'description' => 'A custom outline button block for the Game Store theme.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'text' => array(
				'type' => 'string',
				'default' => 'Кнопка'
			),
			'href' => array(
				'type' => 'string',
				'default' => '#'
			)
		),
		'textdomain' => 'blocks-gamestore',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	),
	'block-icon-button-group' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'blocks-gamestore/icon-btn-group',
		'version' => '0.0.1',
		'title' => 'Icon Buttons',
		'category' => 'game-store',
		'icon' => 'layout',
		'description' => 'A custom icon buttons block for the Game Store theme.',
		'example' => array(
			
		),
		'supports' => array(
			'align' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'layout' => array(
				'allowSwitching' => true,
				'allowInheriting' => true,
				'default' => array(
					'type' => 'flex',
					'justifyContent' => 'flex-start',
					'orientation' => 'horizontal',
					'flexWrap' => 'wrap'
				)
			)
		),
		'textdomain' => 'blocks-gamestore',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	)
);
