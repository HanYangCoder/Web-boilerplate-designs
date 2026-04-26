jQuery(document).ready(function ($) {

	// =================== Home Hero Carousel scripts ===================
    var $c   = $('#heroCarousel');
    // if (!$c.length) return;

    if ($c.length) {

        var $slides  = $c.find('.hc-slide');
        var $tabs    = $c.find('.hc-tab');
        var $prev    = $c.find('.hc-btn--prev');
        var $next    = $c.find('.hc-btn--next');
        var $pp      = $c.find('.hc-btn--playpause');
        var $iPause  = $pp.find('.hc-icon-pause');
        var $iPlay   = $pp.find('.hc-icon-play');

        var total    = $slides.length;
        var cur      = 0;
        var speed    = parseInt($c.data('speed'), 10) || 5000;
        var playing  = ($c.data('autoplay') === true || $c.data('autoplay') === 'true');
        var timer    = null;

        /* ---- Navigate to a specific slide ---- */
        function goTo(idx) {
            if (idx < 0)      idx = total - 1;
            if (idx >= total) idx = 0;

            $slides.eq(cur).removeClass('hc-slide--active');
            $tabs.eq(cur).removeClass('hc-tab--active').attr('aria-selected', 'false');

            cur = idx;

            $slides.eq(cur).addClass('hc-slide--active');
            $tabs.eq(cur).addClass('hc-tab--active').attr('aria-selected', 'true');

			// Pause all videos
			$c.find('.hc-bg-video').each(function () {
				this.pause();
				this.currentTime = 0;
			});

			// Play active slide video
			var $activeVideo = $slides.eq(cur).find('.hc-bg-video');
			if ($activeVideo.length) {
				$activeVideo[0].play();
			}
        }

        /* ---- Autoplay helpers ---- */
        function startTimer() {
            clearInterval(timer);
            timer = setInterval(function() { goTo(cur + 1); }, speed);
        }

        function stopTimer() { clearInterval(timer); }

        function setPlaying(state) {
            playing = state;
            if (playing) {
                startTimer();
                $iPause.show(); $iPlay.hide();
                $pp.attr('aria-label', 'Pause autoplay').attr('aria-pressed', 'false');
            } else {
                stopTimer();
                $iPause.hide(); $iPlay.show();
                $pp.attr('aria-label', 'Resume autoplay').attr('aria-pressed', 'true');
            }
        }

        /* ---- Event bindings ---- */

        // Tab clicks
        $tabs.on('click', function() {
            goTo(parseInt($(this).data('index'), 10));
            if (playing) startTimer();   // reset interval on manual nav
        });

        // Arrow buttons
        $prev.on('click', function() { goTo(cur - 1); if (playing) startTimer(); });
        $next.on('click', function() { goTo(cur + 1); if (playing) startTimer(); });

        // Play / Pause toggle
        $pp.on('click', function() { setPlaying(!playing); });

        // Keyboard arrows
        $c.on('keydown', function(e) {
            if (e.key === 'ArrowLeft')  { goTo(cur - 1); if (playing) startTimer(); }
            if (e.key === 'ArrowRight') { goTo(cur + 1); if (playing) startTimer(); }
        });

        // Touch swipe
        var swipeStartX = 0;
        $c[0].addEventListener('touchstart', function(e) {
            swipeStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        $c[0].addEventListener('touchend', function(e) {
            var diff = swipeStartX - e.changedTouches[0].screenX;
            if (Math.abs(diff) > 40) {
                goTo(diff > 0 ? cur + 1 : cur - 1);
                if (playing) startTimer();
            }
        }, { passive: true });

        // Pause on hover (accessibility / usability best practice)
        $c.on('mouseenter', function() { if (playing) stopTimer(); });
        $c.on('mouseleave', function() { if (playing) startTimer(); });

        // Focus pause
        $c.on('focusin',  function() { if (playing) stopTimer(); });
        $c.on('focusout', function() { if (playing) startTimer(); });

        /* ---- Boot ---- */
        setPlaying(playing);
		
		// play video on first slide if exists
		var $firstVideo = $slides.eq(0).find('.hc-bg-video');
		if ($firstVideo.length) {
			$firstVideo[0].play();
		}
    }
});