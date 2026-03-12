<?php
	/**
	 * Basic utility class.
	 * Here mostly to keep render_callback values clean
	 */

	namespace CleverTrial;

	use function defined;
	use function file_exists;

	if(!defined("ABSPATH")) {
		exit;
	}

	class Chart {
		/**
		 * Callback handler to render the main Chart block
		 * 
		 * @param array $block
		 * @return void
		 */
		public static function renderChart(array $block = []): void  {
			if(file_exists(__DIR__ . "/templates/template-chart.php")) {
				include __DIR__ . "/templates/template-chart.php";
			} else {
				echo "<p>Template 'template-chart' not found</p>";
			}
		}

		/**
		 * Callback handler to render a Chart Row item
		 * 
		 * @param array $block
		 * @return void
		 */
		public static function renderChartRow(array $block = []): void  {
			if(file_exists(__DIR__ . "/templates/template-chart-row.php")) {
				include __DIR__ . "/templates/template-chart-row.php";
			} else {
				echo "<p>Template 'template-chart-row' not found</p>";
			}
		}
	}
?>