<?php
	/**
	 * Plugin Name: Clever Comparison Chart
	 * Description: Clever Trial Assessment - Senior WordPress Dev
	 * Author: <a href="https://alexrupp.me/">Alex Rupp</a>
	 * Version: 1.0.0
	 */

	if(!defined("ABSPATH")) {
		exit;
	}

	add_action("init", function() { 
		include __DIR__ . "/comparison-chart-main.php";

		register_block_type(__DIR__ . "/blocks/chart");
		register_block_type(__DIR__ . "/blocks/chart-row");

		wp_enqueue_script("comparison-chart", plugins_url("", __FILE__) . "/js/chart.js");
	});