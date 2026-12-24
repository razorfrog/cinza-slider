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

// Loading, motion and Tab order (since 2.6.0).
(function() {
    var Flickity = window.Flickity;
    if ( !Flickity || !Flickity.createMethods ) {
        return;
    }
    var proto = Flickity.prototype;

    function isCinza(slider) {
        return slider.element.classList.contains('cinza-slider');
    }

    // Photos: Flickity's own check asks for the plain src of every image that is still loading,
    // so with srcset or <picture> a slow connection fetched each slide twice, once in the size
    // the browser picked and once at full size. Listen to the image itself instead.
    var libraryImagesLoaded = proto.imagesLoaded;
    proto.imagesLoaded = function() {
        if ( !isCinza(this) ) {
            return libraryImagesLoaded && libraryImagesLoaded.apply(this, arguments);
        }
        if ( !this.options.imagesLoaded ) {
            return;
        }
        var slider = this;

        function resized(image) {
            if ( !slider.isActive ) {
                return;
            }
            var cell = slider.getParentCell(image);
            slider.cellSizeChange(cell && cell.element);
            if ( !slider.options.freeScroll ) {
                slider.positionSliderAtSelected();
            }
        }

        Array.prototype.forEach.call(slider.slider.querySelectorAll('img'), function(image) {
            if ( image.complete && image.naturalWidth ) {
                setTimeout(function() { resized(image); });
                return;
            }
            function done() {
                image.removeEventListener('load', done);
                image.removeEventListener('error', done);
                resized(image);
            }
            image.addEventListener('load', done);
            image.addEventListener('error', done);
        });
    };

    // Visitors who ask their system for less motion: slides change at once instead of sliding
    // or fading (WCAG 2.3.3). With both numbers at 1, Flickity lands on its first step.
    var lessMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');

    // Tab order: only links in the slides that show can be reached. This follows every slide
    // change, autoplay included (WCAG 2.1.1); before, it was updated on clicks and key presses only.
    var LINKS = '.slider-cell-content-inner a, a.slider-cell-link';

    function setLinks(slider) {
        slider.cells.forEach(function(cell) {
            var shown = cell.element.classList.contains('is-selected');
            Array.prototype.forEach.call(cell.element.querySelectorAll(LINKS), function(link) {
                link.setAttribute('tabindex', shown ? '0' : '-1');
            });
        });
    }

    function initialize(slider) {
        if ( !slider || slider._cinzaMotion || !isCinza(slider) ) {
            return;
        }
        slider._cinzaMotion = true;

        if ( lessMotion && lessMotion.matches ) {
            slider.options.selectedAttraction = 1;
            slider.options.friction = 1;
        }

        ['activate', 'select', 'cellChange'].forEach(function(type) {
            slider.on(type, function() { setLinks(slider); });
        });
        // A watchCSS slider that switches off shows every slide, so every link counts.
        slider.on('deactivate', function() {
            Array.prototype.forEach.call(slider.element.querySelectorAll(LINKS), function(link) {
                link.removeAttribute('tabindex');
            });
        });
        if ( slider.isActive ) {
            setLinks(slider);
        }
    }

    proto._createCinzaMotion = function() { initialize(this); };
    Flickity.createMethods.push('_createCinzaMotion');

    // Sliders that started before this script ran (scripts delayed by a cache plugin).
    jQuery(function($) {
        $('.cinza-slider').each(function() {
            initialize(Flickity.data(this));
        });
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

    // Each dot can be tapped in an area up to 24 by 24 pixels (WCAG 2.5.8, since 2.6.0), but
    // never wider than the distance to the next dot, so neighbors don't cover each other.
    function setTapArea(slider) {
        var dots = slider.pageDots.dots;
        if ( dots.length < 2 ) {
            return;
        }
        var first = dots[0].getBoundingClientRect();
        var second = dots[1].getBoundingClientRect();
        var gap = Math.max(Math.abs(second.left - first.left), Math.abs(second.top - first.top));
        if ( gap ) {
            slider.pageDots.holder.style.setProperty('--cinza-dot-tap', Math.min(24, gap) + 'px');
        }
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
        ['activate', 'cellChange', 'resize'].forEach(function(type) {
            slider.on(type, function() { setTapArea(slider); });
        });
        if ( slider.isActive ) {
            refresh(slider);
            setTapArea(slider);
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
});
