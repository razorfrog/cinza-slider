// Keyboard focus rings: some browsers (Arc, Safari) match :focus-visible after mouse clicks
// or on page load, so the plugin's rings only show while <html> has .cinza-keyboard, added on a
// key press and removed on any mouse or touch press. Registered before the page is ready so the
// first key press counts.
(function() {
    var root = document.documentElement;
    document.addEventListener('keydown', function(event) {
        if ( event.metaKey || event.ctrlKey || event.altKey ) {
            return;
        }
        root.classList.add('cinza-keyboard');
    }, true);
    ['pointerdown', 'mousedown', 'touchstart'].forEach(function(type) {
        document.addEventListener(type, function() {
            root.classList.remove('cinza-keyboard');
        }, { capture: true, passive: true });
    });
})();

// Page dots as real buttons (since 2.5.0, WCAG 2.1.1 and 4.1.2). Flickity 2 makes each dot a
// plain list item, which a keyboard can't reach. Each one gets a button inside it that covers
// the same area, so CSS written for .dot keeps working.
(function() {
    var Flickity = window.Flickity;
    if ( !Flickity || !Flickity.createMethods ) {
        return;
    }

    function dotLabel(slider, number, total) {
        var label = slider.element.getAttribute('data-cinza-dot-label') || 'Go to slide %1$d of %2$d';
        return label.replace('%1$d', number).replace('%2$d', total);
    }

    function refresh(slider) {
        var dots = slider.pageDots.dots;
        var skipTab = slider.element.classList.contains('rfAccessibility') && slider.options.prevNextButtons;

        dots.forEach(function(dot, index) {
            var button = dot.querySelector('.cinza-slider-dot');
            if ( !button ) {
                button = document.createElement('button');
                button.type = 'button';
                button.className = 'cinza-slider-dot';
                if ( skipTab ) {
                    // rfAccessibility: Tab goes to the arrows, and to the dots only without arrows.
                    button.tabIndex = -1;
                }
                dot.appendChild(button);
            }
            button.setAttribute('aria-label', dotLabel(slider, index + 1, dots.length));
            if ( index === slider.selectedIndex ) {
                button.setAttribute('aria-current', 'true');
            } else {
                button.removeAttribute('aria-current');
            }
            // Flickity names the list item; the name and state belong on the button.
            dot.removeAttribute('aria-label');
            dot.removeAttribute('aria-current');
        });
    }

    function initialize(slider) {
        if ( !slider || !slider.pageDots || !slider.pageDots.holder || slider._cinzaDots ||
            !slider.element.classList.contains('cinza-slider') ) {
            return;
        }
        slider._cinzaDots = true;

        // Flickity handles clicks on the list item only, so pass on the ones on its button.
        slider.pageDots.holder.addEventListener('click', function(event) {
            if ( !event.target.classList.contains('cinza-slider-dot') ) {
                return;
            }
            var index = slider.pageDots.dots.indexOf(event.target.parentNode);
            if ( index !== -1 ) {
                slider.uiChange();
                slider.select(index);
            }
        });

        // Flickity adds, removes and marks dots on these events, before these listeners run.
        ['activate', 'select', 'cellChange', 'resize'].forEach(function(type) {
            slider.on(type, function() { refresh(slider); });
        });
        if ( slider.isActive ) {
            refresh(slider);
        }
    }

    Flickity.prototype._createCinzaDots = function() { initialize(this); };
    Flickity.createMethods.push('_createCinzaDots');

    // Sliders that started before this script ran (scripts delayed by a cache plugin).
    jQuery(function($) {
        $('.cinza-slider').each(function() {
            initialize(Flickity.data(this));
        });
    });
})();

jQuery(document).ready(function($) {

	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // Set height on load
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    
    $(".cinza-slider").css({ 'height' : 'auto', 'overflow' : 'visible', 'opacity' : '1' });

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // Fix: Flickity stops autoPlay permanently on any click/tap (via its internal pointerDown
    // listener), regardless of the pauseAutoPlayOnHover setting. For non-draggable sliders, that
    // listener only serves to pause on click/hover, so remove it when pauseAutoPlayOnHover is off.
    //
    // Flickity's own data-flickity auto-init also runs on DOMContentLoaded, via a listener
    // registered separately from jQuery's ready callback. Whichever registers first wins, so this
    // check can otherwise run before Flickity has instantiated the sliders (window.Flickity.data()
    // still undefined) on slower devices/connections. Deferring to the next tick lets that init
    // finish first regardless of listener order.
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    setTimeout(function() {
        $(".cinza-slider[data-flickity]").each(function() {
            var flkty = window.Flickity && window.Flickity.data(this);

            if ( flkty && flkty.options.autoPlay && !flkty.options.pauseAutoPlayOnHover && !flkty.options.draggable ) {
                flkty.off('pointerDown', window.Flickity.prototype.stopPlayer);
            }

            if ( !flkty || !flkty.options.autoPlay ) {
                return;
            }

            // Visitors who ask their system for less motion get a still slider; the
            // Play button can still start it (WCAG 2.2.2, 2.3.3).
            if ( window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches ) {
                flkty.stopPlayer();
            }

            // Stop autoplay once a keyboard user tabs into the slider, so the slide they are
            // on doesn't move away from them. Mouse clicks and the Play/Pause button itself
            // are left alone.
            this.addEventListener('focusin', function(event) {
                var target = event.target;
                if ( target.closest && target.closest('.cinza-slider-play-pause') ) {
                    return;
                }
                if ( document.documentElement.classList.contains('cinza-keyboard') ) {
                    flkty.stopPlayer();
                }
            });
        });
    }, 0);

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // Accessibility improvements
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    
	// With rfAccessibility on, Tab goes to the arrows. Without arrows it goes to the dots
	// (see "Page dots as real buttons" above).
	$('.cinza-slider.rfAccessibility .flickity-prev-next-button').attr('tabindex', 0).addClass('focusable');

    // We want to ignore the link from cells that are not active
	$(".slider-cell:not(.is-selected) .slider-cell-content-inner a").attr('tabindex', -1);
	$(".slider-cell:not(.is-selected) a.slider-cell-link").attr('tabindex', -1);
	$(".slider-cell.is-selected .slider-cell-content-inner a").attr('tabindex', 0);
	$(".slider-cell.is-selected a.slider-cell-link").attr('tabindex', 0);
					
	$(".cinza-slider *").click(function() {
		$(".slider-cell:not(.is-selected) .slider-cell-content-inner a").attr('tabindex', -1);
		$(".slider-cell:not(.is-selected) a.slider-cell-link").attr('tabindex', -1);
		$(".slider-cell.is-selected .slider-cell-content-inner a").attr('tabindex', 0);
		$(".slider-cell.is-selected a.slider-cell-link").attr('tabindex', 0);
	});
	
	$(".cinza-slider").keydown(function() {
		$(".slider-cell:not(.is-selected) .slider-cell-content-inner a").attr('tabindex', -1);
		$(".slider-cell:not(.is-selected) a.slider-cell-link").attr('tabindex', -1);
		$(".slider-cell.is-selected .slider-cell-content-inner a").attr('tabindex', 0);
		$(".slider-cell.is-selected a.slider-cell-link").attr('tabindex', 0);
	});	


});