<?php
	if(!defined("ABSPATH")) {
		exit;
	}

	/**
	 * We're going organize the company's data and
	 * bypass calling ACF's get_field for basic text-like fields.
	 * This saves us on some overhead. However, we do need it
	 * for complex fields, like images.
	 */
	$company = [
		"name" => htmlspecialchars($block["data"]["company_info_company_name"]),
		"logo" => get_field("company_info_logo") ?? "",
		"year_started" => $block["data"]["company_info_year_started"],
		"market" => $block["data"]["company_info_market"] ?? "",
		"website" => $block["data"]["company_info_website"] ?? "",
		"license" => $block["data"]["company_info_license"] ?? ""
	];

	$price = [
		"type" => $block["data"]["advertised_price_price_type"] ?? "none",
		"amount" => $block["data"]["advertised_price_price_amount"] ?? 0.0
	];

	$meta = [
		"company_id" => $block["data"]["meta_id"] ?? "",
		"request_intro" => (bool)($block["data"]["meta_request_intro"] ?? false),
		"review_link" => $block["data"]["meta_review_link"] ?? "",
		"total_reviews" => $block["data"]["meta_total_reviews"] ?? 0,
		"avg_rating" => $block["data"]["meta_avg_rating"] ?? 0.0
	];

	$hasReviews = !empty($meta["total_reviews"]);
	$hasRating = !empty($meta["avg_rating"]);

	// Drop some links in an array for easier listing down below
	$viewMoreLinks = [
		"Reviews" => $meta["review_link"],
		"Website" => $company["website"]
	]
?>
	<div class="comparison-chart__row" data-name="<?php echo $company["name"]; ?>"  data-rating="<?php echo $meta["avg_rating"]; ?>" data-reviews="<?php echo $meta["total_reviews"]; ?>">
		<div class="comparison-chart__row-name comparison-chart__row-field">
		<?php 
			if(empty(trim($company["logo"]))) {
		?>
			<h4><?php echo $company["name"]; ?></h4>
		<?php
			} else {
		?>
			<img src="<?php echo $company["logo"]; ?>" alt="<?php echo $company["name"]; ?>" aria-label="<?php echo $company["name"]; ?>" loading="lazy" class="comparison-chart__row-name__logo"/>
		<?php
			}
		?>
			<p><?php echo $company["market"]; ?></p>
		</div>
		<div class="comparison-chart__row-price comparison-chart__row-field">
			<p>Price</p>
			<p class="price-value">
			<?php
				// Use match in case more types get added later
				echo match($price["type"]) {
					"fixed_amt" => "$" . number_format((float)$price["amount"], 2, ".", ","),
					"none" => "Not Available",
					"percent" => number_format((float)$price["amount"], 2, ".", "") . "%"
				}
			?>
			</p>
		</div>
		<div class="comparison-chart__row-reviews comparison-chart__row-field">
		<?php 
			/** 
			 * Ratings should only be set if the company has reviews.
			 * Let's catch any data input errors just in case by only
			 * showing the data that has a value.
			 */
			if(($hasReviews || $hasRating) && (!empty($meta["review_link"]))) {
		?>
			<?php
				if($hasRating) {
			?>
			<p class="reviews-ratings">
				&#x272A; <?php echo $meta["avg_rating"]; ?>
				<span class="reviews-ratings__sub">out of 5</span>
			</p>
			<?php
				}

				if($hasReviews) {
			?>
			<p class="reviews-total">
				<?php echo $meta["total_reviews"]; ?>
				<span class="reviews-ratings__sub">reviews</span>
			</p>	
		<?php
				}
			} else {
		?>
			<p>No Reviews Available</p>
		<?php
			}

			/**
			 * The following gets a little messy and I'm not stoked about it
			 * But I'm short on time and want to get something submitted for review
			 */
		?>
		</div>
		<div class="comparison-chart__row-cta comparison-chart__row-field">
		<?php
			if($meta["request_intro"]) {
		?>
			<button class="request-cta primary-btn" data-id="<?php echo $meta["company_id"]; ?>" aria-label="Request an intro">Request Intro</button>
		<?php
				if(!empty($meta["review_link"]) || !empty($meta["website"])) {
		?>
			<button class="btn-viewmore secondary-btn">More Links</button>
			<ul class="request-viewmore_list">
			<?php
				foreach($viewMoreLinks as $label => $URL) {
					if(empty($URL)) {
						continue;
					}
			?>
				<li><a href="<?php echo $URL; ?>" target="_blank" aria-label="<?php echo $label; ?>"><?php echo $label; ?></a></li>
			<?php
				}
			?>
			</ul>
		<?php
				}
			} else {
		?>
			<ul class="request-viewmore_list show">
			<?php
				foreach($viewMoreLinks as $label => $URL) {
					if(empty($URL)) {
						continue;
					}
			?>
				<li><a href="<?php echo $URL; ?>" target="_blank" aria-label="<?php echo $label; ?>"><?php echo $label; ?></a></li>
			<?php
				}
			?>
			</ul>
		<?php
			}
		?>
		</div>
	</div>