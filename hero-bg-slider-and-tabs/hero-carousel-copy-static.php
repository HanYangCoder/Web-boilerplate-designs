<?php
	$slides = array(
		array(
			'category'   => 'Latest Thinking',
			'tab_label'  => 'Workforce',
			'heading'    => 'How global mobility can build a strategic AI foundation',
			'subheading' => 'Learn how workforce mobility functions can use GenAI and agents to see short-term wins and long-term evolution.',
			'bg_type'	 => 'video',
			'bg_image'   => '/wp-content/uploads/2026/04/home-banner-poster.webp',
			'bg_video'	 => '/wp-content/uploads/2026/04/home-banner.mp4',
		),
		array(
			'category'   => 'Latest Thinking',
			'tab_label'  => 'AI',
			'heading'    => 'Unlocking the next wave of AI-driven transformation',
			'subheading' => 'Explore how enterprises are embedding AI across functions to drive measurable outcomes at scale.',
			'bg_type'	 => 'image',
			'bg_image'   => '/wp-content/uploads/2026/04/hero-carousel-2.webp',
		),
		array(
			'category'   => 'Latest Thinking',
			'tab_label'  => 'Risk',
			'heading'    => 'Managing risk in an era of rapid technological change',
			'subheading' => 'Discover how leading organisations are building resilient risk frameworks amid digital disruption.',
			'bg_type'	 => 'image',
			'bg_image'   => '/wp-content/uploads/2026/04/hero-carousel-3.webp',
		),
		array(
			'category'   => 'Latest Thinking',
			'tab_label'  => 'Private Equity',
			'heading'    => 'Private equity in the age of intelligent automation',
			'subheading' => 'See how PE firms are leveraging data and AI to accelerate value creation across their portfolios.',
			'bg_type'	 => 'image',
			'bg_image'   => '/wp-content/uploads/2026/04/hero-carousel-4.webp',
		),
	);

	$autoplay       = ( $atts['autoplay'] === 'true' ) ? 'true' : 'false';
	$autoplay_speed = intval( $atts['autoplay_speed'] );
?>
	<div class="hc-wrapper"
		 id="heroCarousel"
		 data-autoplay="<?php echo esc_attr( $autoplay ); ?>"
		 data-speed="<?php echo esc_attr( $autoplay_speed ); ?>"
		 tabindex="0"
		 aria-roledescription="carousel"
		 aria-label="Featured articles">

		<!-- ---- Slides ---- -->
		<div class="hc-track" aria-live="polite">
			<?php foreach ( $slides as $index => $slide ) : ?>
				<div class="hc-slide <?php echo $index === 0 ? 'hc-slide--active' : ''; ?>"
					role="group"
					aria-roledescription="slide"
					aria-label="Slide <?php echo $index + 1; ?> of <?php echo count( $slides ); ?>">

					<?php if ( $slide['bg_type'] === 'video' && !empty($slide['bg_video']) ) : ?>
						<video class="hc-bg-video"
							autoplay
							muted
							loop
							playsinline
							preload="auto"
       						poster="<?php echo esc_url( $slide['bg_image'] ); ?>">
							<source src="<?php echo esc_url( $slide['bg_video'] ); ?>" type="video/mp4">
						</video>
					<?php else : ?>
						<div class="hc-bg-image"
							style="background-image: url('<?php echo esc_url( $slide['bg_image'] ); ?>');">
						</div>
					<?php endif; ?>

					<div class="hc-overlay"></div>

					<div class="hc-content">
						<span class="hc-category"><?php echo esc_html( $slide['category'] ); ?></span>
						<h2 class="hc-heading"><?php echo esc_html( $slide['heading'] ); ?></h2>
						<p class="hc-subheading">
							<span class="hc-subheading-bar" aria-hidden="true"></span>
							<?php echo esc_html( $slide['subheading'] ); ?>
						</p>
					</div>
					
				</div>
			<?php endforeach; ?>
		</div>

		<!-- ---- Bottom Bar ---- -->
		<div class="hc-bar">

			<!-- Tab controls — bottom left -->
			<nav class="hc-tabs" role="tablist" aria-label="Go to slide">
				<?php foreach ( $slides as $index => $slide ) : ?>
				<button class="hc-tab <?php echo $index === 0 ? 'hc-tab--active' : ''; ?>"
						role="tab"
						data-index="<?php echo esc_attr( $index ); ?>"
						aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"
						aria-label="<?php echo esc_attr( $slide['tab_label'] ); ?>">
					<?php echo esc_html( $slide['tab_label'] ); ?>
				</button>
				<?php endforeach; ?>
			</nav>

			<!-- Arrow + play/pause — bottom right -->
			<div class="hc-controls">
				<button class="hc-btn hc-btn--prev" aria-label="Previous slide">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M73.4 297.4C60.9 309.9 60.9 330.2 73.4 342.7L233.4 502.7C245.9 515.2 266.2 515.2 278.7 502.7C291.2 490.2 291.2 469.9 278.7 457.4L173.3 352L544 352C561.7 352 576 337.7 576 320C576 302.3 561.7 288 544 288L173.3 288L278.7 182.6C291.2 170.1 291.2 149.8 278.7 137.3C266.2 124.8 245.9 124.8 233.4 137.3L73.4 297.3z"/></svg>
				</button>
				<button class="hc-btn hc-btn--next" aria-label="Next slide">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M566.6 342.6C579.1 330.1 579.1 309.8 566.6 297.3L406.6 137.3C394.1 124.8 373.8 124.8 361.3 137.3C348.8 149.8 348.8 170.1 361.3 182.6L466.7 288L96 288C78.3 288 64 302.3 64 320C64 337.7 78.3 352 96 352L466.7 352L361.3 457.4C348.8 469.9 348.8 490.2 361.3 502.7C373.8 515.2 394.1 515.2 406.6 502.7L566.6 342.7z"/></svg>
				</button>
				<button class="hc-btn hc-btn--playpause" aria-label="Pause autoplay" aria-pressed="false">
					<!-- Pause icon (visible while playing) -->
					<svg class="hc-icon-pause" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
						<rect x="5"    y="4" width="3.5" height="12" rx="1" fill="currentColor"/>
						<rect x="11.5" y="4" width="3.5" height="12" rx="1" fill="currentColor"/>
					</svg>
					<!-- Play icon (visible while paused) -->
					<svg class="hc-icon-play" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="display:none;">
						<path d="M6 4.5L15.5 10L6 15.5V4.5Z" fill="currentColor"/>
					</svg>
				</button>
			</div>

		</div><!-- /.hc-bar -->

	</div><!-- /.hc-wrapper -->
