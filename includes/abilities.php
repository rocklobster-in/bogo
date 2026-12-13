<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_action(
	'wp_abilities_api_categories_init',
	'bogo_register_ability_categories',
	10, 0
);

function bogo_register_ability_categories() {
	wp_register_ability_category(
		'm17n',
		array(
			'label' => __( 'Multilingualization', 'bogo' ),
			'description' => __( "Abilities you can use to manage a site with multilingual content.", 'bogo' ),
		)
	);
}

add_action(
	'wp_abilities_api_init',
	'bogo_register_abilities',
	10, 0
);

function bogo_register_abilities() {
	wp_register_ability(
		'bogo/get-available-languages',
		array(
			'label' => __( 'Get Available Languages', 'bogo' ),
			'description' => __( "Returns a collection of languages available on this site. The key is the locale code; the value is the language name, respectively.", 'bogo' ),
			'category' => 'm17n',
			'input_schema' => array(
				'type' => array( 'object', 'null' ),
			),
			'output_schema' => array(
				'type' => 'object',
			),
			'execute_callback' => bogo_available_languages( ... ),
			'permission_callback' => '__return_true',
			'meta' => array(
				'annotations' => array(
					'readonly' => true,
					'destructive' => false,
				),
			),
		)
	);
}
