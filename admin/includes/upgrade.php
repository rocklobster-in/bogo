<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_action( 'bogo_upgrade', 'flush_rewrite_rules', 10, 0 );
