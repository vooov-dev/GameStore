<?php
// This file is generated. Do not modify it manually.
return array(
	'block-icon-button-group' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'blocks-gamestore/icon-btn-group',
		'version' => '0.0.1',
		'title' => 'Icon Buttons',
		'category' => 'game-store',
		'icon' => 'button',
		'description' => 'A custom icon buttons block for the Game Store theme.',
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
	)
);
