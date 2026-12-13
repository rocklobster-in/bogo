<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_action(
	'wp_abilities_api_categories_init',
	'bogo_abilities_register_categories',
	10, 0
);

function bogo_abilities_register_categories() {
	wp_register_ability_category(
		'm17n',
		array(
			'label' => __( 'Multilingualization', 'bogo' ),
			'description' => __( "Abilities you can use to manage a site with multilingual content.", 'bogo' ),
		)
	);
}
