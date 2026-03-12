<?php
	if(!defined("ABSPATH")) {
		exit;
	}

	// Simple hash to ID the block in case there are multiple on the page
	$IDhash = hash("crc32b", $block["id"]);

	// Create an initial layout for the chart
	$template = [
		["clever-trial/comparison-chart-row"]
	];

	$allowedBlocks = ["clever-trial/comparison-chart-row"];
?>
<section class="comparison-chart" data-chart="<?php echo $IDhash; ?>">
	<div class="comparison-chart__sort">
		<label for="chart-order-<?php echo $IDhash; ?>">Sort by:</label>
		<select id="chart-order-<?php echo $IDhash; ?>">
			<option value="default" selected>Default</option>
			<option value="rating">Average Rating</option>
			<option value="reviews">Number of Reviews</option>
		</select>
	</div>
	<InnerBlocks template="<?php echo esc_attr(wp_json_encode($template)); ?>" allowedBlocks="<?php echo esc_attr(wp_json_encode($allowedBlocks)); ?>" orientation="vertical" className="<?php echo $IDhash; ?> comparison-chart__rows"/>
	<div class="comparison-chart__form" id="chart-form-<?php echo $IDhash; ?>">
		<form action="" method="post">
			<button class="btn--form-close form-close" data-form="chart-form-<?php echo $IDhash; ?>">close</button>
			<h3>Request an intro with <span class="chart-form-company">###</span></h3>
			<p><strong>All fields are required.</strong></p>
			<div class="form-rows">
				<div class="form-row form-row__name">
					<label for="intro-name-<?php echo $IDhash; ?>">Your Full Name:</label>
					<input type="text" name="intro-name" id="intro-name-<?php echo $IDhash; ?>" placeholder="Your Full Name" required aria-required="true"/>
				</div>
				<div class="form-row form-row__email">
					<label for="intro-email-<?php echo $IDhash; ?>">Your Email Address:</label>
					<input type="email" name="intro-email" id="intro-email-<?php echo $IDhash; ?>" placeholder="Your Email Address" required aria-required="true"/>
				</div>
				<div class="form-row form-row__buttons">
					<input type="submit" value="Submit" class="primary-btn"/>
					<button class="form-close secondary-btn" data-form="chart-form-<?php echo $IDhash; ?>">Cancel</button>
				</div>
			</div>
			<input type="hidden" value="" class="chart-form-companyid"/>
		</form>
	</div>
</section>