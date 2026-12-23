<?php

defined( 'ABSPATH' ) || exit;
	
add_action( 'init', 'cslider_shortcodes_init' );
function cslider_shortcodes_init() {
	add_shortcode( 'cinzaslider', 'cslider_shortcode' ); // Main
	add_shortcode( 'cinza_slider', 'cslider_shortcode' ); // Fallback
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// Slider shortcode
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
function cslider_shortcode( $atts = [], $content = null, $tag = 'cinzaslider' ) {

	// Enqueue scripts
    wp_enqueue_script('flickity');
    wp_enqueue_script('cslider-frontend');
	wp_enqueue_style('flickity');
    wp_enqueue_style('animate');
    wp_enqueue_style('cslider-frontend');
	
    // Normalize attribute keys, lowercase
    $atts = array_change_key_case( (array) $atts, CASE_LOWER );
 
    // Override default attributes with user attributes
    $cslider_atts = shortcode_atts(
        array(
            'id' => 'Empty',
        ), $atts, $tag
    );
	$slider_id = intval( $cslider_atts['id'] );
    $cslider_options = get_post_meta($slider_id, '_cslider_options', true);

	// Shortcode validation
    if ( $slider_id == 'Empty' || !is_int($slider_id) ||  empty($cslider_options) ) {
	    return "<p class='cslider-error'>ERROR: Please enter a valid Cinza Slider ID.</p>";
    } else if ( get_post_status_object( get_post_status($slider_id) )->label == 'Draft' ) {
	    return "<p class='cslider-error'>ERROR: This Cinza Slider is not published yet.</p>";
    }
    
    // Get setting values with validation
	$cslider_minHeight = isset($cslider_options['cslider_minHeight']) ? esc_attr($cslider_options['cslider_minHeight']) : '300';
	$cslider_maxHeight = isset($cslider_options['cslider_maxHeight']) ? esc_attr($cslider_options['cslider_maxHeight']) : '500';
	$cslider_fullWidth = isset($cslider_options['cslider_fullWidth']) ? esc_attr($cslider_options['cslider_fullWidth']) : '0';
	$cslider_setGallerySize = isset($cslider_options['cslider_setGallerySize']) ? esc_attr($cslider_options['cslider_setGallerySize']) : '1';
	$cslider_adaptiveHeight = isset($cslider_options['cslider_adaptiveHeight']) ? esc_attr($cslider_options['cslider_adaptiveHeight']) : '1';
	
	$cslider_prevNextButtons = isset($cslider_options['cslider_prevNextButtons']) ? esc_attr($cslider_options['cslider_prevNextButtons']) : '1';
	$cslider_pageDots = isset($cslider_options['cslider_pageDots']) ? esc_attr($cslider_options['cslider_pageDots']) : '1';
	// Since 2.1.0 the Play/Pause button shows on every autoplaying slider unless it is
	// explicitly hidden (WCAG 2.2.2). The old opt-in setting, cslider_playPauseButton, is ignored.
	$cslider_playPauseButton = ! ( isset($cslider_options['cslider_hidePlayPause']) && '1' === (string) $cslider_options['cslider_hidePlayPause'] );
	$cslider_draggable = isset($cslider_options['cslider_draggable']) ? esc_attr($cslider_options['cslider_draggable']) : '1';
	$cslider_hash = isset($cslider_options['cslider_hash']) ? esc_attr($cslider_options['cslider_hash']) : '0';
	$cslider_mfAccessibility = isset($cslider_options['cslider_mfAccessibility']) ? esc_attr($cslider_options['cslider_mfAccessibility']) : '0';
	$cslider_rfAccessibility = isset($cslider_options['cslider_rfAccessibility']) ? esc_attr($cslider_options['cslider_rfAccessibility']) : '0';
	
	$cslider_animation = isset($cslider_options['cslider_animation']) ? esc_attr($cslider_options['cslider_animation']) : 'slide';
	$cslider_autoPlay = isset($cslider_options['cslider_autoPlay']) ? esc_attr($cslider_options['cslider_autoPlay']) : '0';
	$cslider_pauseAutoPlayOnHover = isset($cslider_options['cslider_pauseAutoPlayOnHover']) ? esc_attr($cslider_options['cslider_pauseAutoPlayOnHover']) : '1';
	$cslider_wrapAround = isset($cslider_options['cslider_wrapAround']) ? esc_attr($cslider_options['cslider_wrapAround']) : '1';
	$cslider_freeScroll = isset($cslider_options['cslider_freeScroll']) ? esc_attr($cslider_options['cslider_freeScroll']) : '0';
	
	$cslider_groupCells = isset($cslider_options['cslider_groupCells']) ? esc_attr($cslider_options['cslider_groupCells']) : '1';
	$cslider_cellAlign = isset($cslider_options['cslider_cellAlign']) ? esc_attr($cslider_options['cslider_cellAlign']) : 'left';
	$cslider_imgFit = isset($cslider_options['cslider_imgFit']) ? esc_attr($cslider_options['cslider_imgFit']) : 'cover';
	$cslider_resize = isset($cslider_options['cslider_resize']) ? esc_attr($cslider_options['cslider_resize']) : '1';
	$cslider_contain = isset($cslider_options['cslider_contain']) ? esc_attr($cslider_options['cslider_contain']) : '1';
	$cslider_percentPosition = isset($cslider_options['cslider_percentPosition']) ? esc_attr($cslider_options['cslider_percentPosition']) : '1';
	
	$cslider_lazyLoad = isset($cslider_options['cslider_lazyLoad']) ? esc_attr($cslider_options['cslider_lazyLoad']) : '0';
	$cslider_watchCSS = isset($cslider_options['cslider_watchCSS']) ? esc_attr($cslider_options['cslider_watchCSS']) : '0';
	$cslider_dragThreshold = isset($cslider_options['cslider_dragThreshold']) ? esc_attr($cslider_options['cslider_dragThreshold']) : '3';
	$cslider_selectedAttraction = isset($cslider_options['cslider_selectedAttraction']) ? esc_attr($cslider_options['cslider_selectedAttraction']) : '0.025';
	$cslider_friction = isset($cslider_options['cslider_friction']) ? esc_attr($cslider_options['cslider_friction']) : '0.28';
	$cslider_freeScrollFriction = isset($cslider_options['cslider_freeScrollFriction']) ? esc_attr($cslider_options['cslider_freeScrollFriction']) : '0.075';

    // Query: _cslider_options
    $options = ' \'{ ';

        // Query validations
        if (intval($cslider_autoPlay) > 0) {
            $valid_autoPlay = '"autoPlay": '. $cslider_autoPlay .','; 
        } else {
            $valid_autoPlay = '"autoPlay": false,'; 
        }

        if ($cslider_animation == "fade") {
            wp_enqueue_style('flickity-fade');
            wp_enqueue_script('flickity-fade');
            $valid_fade = '"fade": true,'; 
        } else {
            $valid_fade = '';
        }
        
        if (boolval($cslider_hash)) {
            wp_enqueue_script('flickity-hash');
        }

        // Behavior
        $options .= '"draggable": ' . (boolval($cslider_draggable) ? "true" : "false") . ',';
        $options .= '"hash": ' . (boolval($cslider_hash) ? "true" : "false") . ',';
        $options .= '"freeScroll": ' . (boolval($cslider_freeScroll) ? "true" : "false") . ',';
        $options .= '"wrapAround": ' . (boolval($cslider_wrapAround) ? "true" : "false") . ',';
        $options .= '"groupCells": ' . $cslider_groupCells . ',';
        $options .= $valid_autoPlay;
        $options .= $valid_fade;
        $options .= '"pauseAutoPlayOnHover": ' . (boolval($cslider_pauseAutoPlayOnHover) ? "true" : "false") . ',';
        $options .= '"adaptiveHeight": ' . (boolval($cslider_adaptiveHeight) ? "true" : "false") . ',';
        $options .= '"watchCSS": ' . (boolval($cslider_watchCSS) ? "true" : "false") . ',';
        $options .= '"dragThreshold": "' . $cslider_dragThreshold . '",';
        $options .= '"selectedAttraction": "' . $cslider_selectedAttraction . '",';
        $options .= '"friction": "' . $cslider_friction . '",';
        $options .= '"freeScrollFriction": "' . $cslider_freeScrollFriction . '",';
        
        // Images
        $options .= '"imagesLoaded": "true",';
		// A number makes Flickity also load that many slides on each side of the selected one, so
		// cells that show beside it (several cells per view, groupCells) aren't empty boxes.
		$options .= '"lazyLoad": ' . (boolval($cslider_lazyLoad) ? "2" : "false") . ',';

        // Setup
        $options .= '"cellSelector": ".slider-cell",';
        $options .= '"initialIndex": 0,';
        $options .= '"setGallerySize": ' . (boolval($cslider_setGallerySize) ? "true" : "false") . ',';
        $options .= '"resize": ' . (boolval($cslider_resize) ? "true" : "false") . ',';

        // Cell
        $options .= '"cellAlign": "' . $cslider_cellAlign . '",';
        $options .= '"contain": ' . (boolval($cslider_contain) ? "true" : "false") . ',';
        $options .= '"percentPosition": ' . (boolval($cslider_percentPosition) ? "true" : "false") . ',';

        // UI
        $options .= '"prevNextButtons": ' . (boolval($cslider_prevNextButtons) ? "true" : "false") . ',';
        $options .= '"pageDots": ' . (boolval($cslider_pageDots) ? "true" : "false") . ',';
        $options .= '"accessibility": ' . (boolval($cslider_mfAccessibility) ? "true" : "false");

    $options .= ' }\' ';

    // Query: _cslider_static
    $cslider_static = get_post_meta($slider_id, '_cslider_static', true);
    $static = "";
    if(!empty($cslider_static['cslider_static_content'])) {
        $static .=  '<div class="static-cell">
			        	<div class="slider-cell-content">
			        		<div class="slider-cell-content-inner">
			        			'. $cslider_static['cslider_static_content'] .'
			        		</div>
			        	</div>
			        </div>';
    }

    // Query: _cslider_fields
    $cslider_fields = get_post_meta($slider_id, '_cslider_fields', true);

    // The tallest the slide images can be drawn, from the height settings (0 = no limit
    // set). With object-fit: cover, a short wide screen can still need a wide image.
    if (!boolval($cslider_setGallerySize) && !boolval($cslider_adaptiveHeight)) {
        $cslider_fixed_height = intval($cslider_minHeight);
    } else {
        $cslider_fixed_height = intval($cslider_maxHeight);
    }
    $slides = '';
    $slide_total = is_array($cslider_fields) ? count($cslider_fields) : 0;
    $slide_number = 0;
    foreach ( $cslider_fields as $field ) {
        $slide_number++;
        $layer_link_target = '';
        if($field['cslider_link_target'] == 'new') {
            $layer_link_target = 'target="_blank"';
        }

        $layer_img = '';
        $img_alt = '';

        if(!empty($field['cslider_img_id'])) {

			$img_id = intval($field['cslider_img_id']);
			$img_url = wp_get_attachment_image_url($img_id, 'full');
			$img_alt = get_post_meta($img_id, '_wp_attachment_image_alt', true);

			// Responsive images (2.4.0): give the browser the smaller sizes WordPress
			// made for this image, so phones don't download the full-size file.
			// Only when the plugin can tell how wide the image is drawn: an image with
			// object-fit: cover in a box whose height comes from the site's own CSS (a
			// full-screen hero, say) is cropped from the sides on a phone and drawn much
			// wider than the screen, and a smaller copy would look blurry there.
			$img_srcset = false;
			if ($img_url && cslider_srcset_safe($cslider_imgFit, $cslider_fixed_height, $slider_id, $img_id)) {
				$img_srcset = wp_get_attachment_image_srcset($img_id, 'full');
			}
			$img_sizes  = $img_srcset ? cslider_image_sizes($img_id, $cslider_imgFit, boolval($cslider_fullWidth), $cslider_fixed_height) : '';
			$img_meta   = wp_get_attachment_metadata($img_id);
			$img_dims   = '';
			if (is_array($img_meta) && !empty($img_meta['width']) && !empty($img_meta['height'])) {
				$img_dims = " width='" . intval($img_meta['width']) . "' height='" . intval($img_meta['height']) . "'";
			}
			$is_first_slide = (1 === $slide_number);

            if(boolval($cslider_lazyLoad) && !$is_first_slide) {
	            // Flickity loads these when their slide comes up (data-flickity-lazyload-src/-srcset).
	            $layer_img = "<img class='slider-cell-image cs-lazyLoad-on'" . $img_dims
	                . ( $img_srcset ? " data-flickity-lazyload-src='" . esc_attr( $img_url ) . "' data-flickity-lazyload-srcset='" . esc_attr( $img_srcset ) . "' sizes='" . esc_attr( $img_sizes ) . "'" : " data-flickity-lazyload='" . esc_attr( $img_url ) . "'" )
	                . " alt='" . esc_attr( $img_alt ) . "' />";
            } else {
	            // The first slide is usually the page's largest image (LCP): load it
	            // first and right away. Later slides load at low priority, after it.
	            // Not loading="lazy": Flickity's imagesLoaded check then fetches the
	            // plain src of a not-yet-loaded image, so on sites that serve WebP
	            // through <picture> (ShortPixel and the like) browsers downloaded each
	            // later slide twice, once as JPG and once as WebP (2.4.1).
	            $load_attrs = $is_first_slide ? " fetchpriority='high' loading='eager'" : " fetchpriority='low'";
	            $lazy_class = boolval($cslider_lazyLoad) ? 'cs-lazyLoad-on' : 'cs-lazyLoad-off';
	            $layer_img = "<img class='slider-cell-image " . $lazy_class . "' src='" . esc_attr( $img_url ) . "'"
	                . ( $img_srcset ? " srcset='" . esc_attr( $img_srcset ) . "' sizes='" . esc_attr( $img_sizes ) . "'" : '' )
	                . $img_dims . $load_attrs . " alt='" . esc_attr( $img_alt ) . "' />";
            }
        }

        $layer_link = '';
        if(!empty($field['cslider_link'])) {
            // The link covers the whole slide and has no text of its own, so name it after
            // the slide's text, or its image's alt text, or its position (WCAG 2.4.4, 4.1.2).
            $link_name = '';
            if(!empty($field['cslider_content'])) {
                $link_name = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($field['cslider_content'])));
            }
            if('' === $link_name) {
                $link_name = trim((string) $img_alt);
            }
            if('' === $link_name) {
                /* translators: 1: slide number, 2: number of slides. */
                $link_name = sprintf(__('Slide %1$d of %2$d', 'cinza-slider'), $slide_number, $slide_total);
            }
            if(function_exists('mb_strlen') && mb_strlen($link_name) > 120) {
                $link_name = rtrim(mb_substr($link_name, 0, 117)) . '…';
            }
            if('' !== $layer_link_target) {
                $link_name .= ' ' . __('(opens in a new tab)', 'cinza-slider');
            }
            $layer_link .= '<a href="'. esc_url( $field['cslider_link'] ) .'" '. $layer_link_target .' class="slider-cell-link" aria-label="'. esc_attr( $link_name ) .'"></a>';
        }

        $layer_content = '';
        if(!empty($field['cslider_content'])) {
            // cslider_slide_content lets a site change a slide's text before it prints (since 2.4.1),
            // for example to run its own shortcodes in it.
            $slide_content = apply_filters( 'cslider_slide_content', $field['cslider_content'], $slider_id, $field );
            $layer_content = '<div class="slider-cell-content"><div class="slider-cell-content-inner">'. $slide_content .'</div>'. $layer_link .'</div>';
        } else {
            $layer_content = '<div class="slider-cell-content">'. $layer_link .'</div>';
        }

		$existing_cell_id = '';
		if(isset($field['cslider_cell_id'])) {
			$existing_cell_id = $field['cslider_cell_id'];	
		}
        /* translators: 1: slide number, 2: number of slides. */
        $slide_label = sprintf(__('%1$d of %2$d', 'cinza-slider'), $slide_number, $slide_total);
        $slides .=  '<div id="'. esc_attr( $existing_cell_id ) .'" class="slider-cell" role="group" aria-roledescription="'. esc_attr__('slide', 'cinza-slider') .'" aria-label="'. esc_attr( $slide_label ) .'">' . $layer_img . $layer_content . '</div>';
    }

    // Dynamic style 
    $slider_classes = '';
    $ds_minHeight = intval($cslider_minHeight);
    $ds_maxHeight = intval($cslider_maxHeight);

    // Until the slider starts, a watchCSS slider is held at a fixed height.
    // Other sliders show their first slide instead (see cinza-slider-pending
    // below), so the space is already right and the page doesn't jump.
    $ds_tempHeight = boolval( $cslider_watchCSS ) ? "height: ". ( ($ds_minHeight + $ds_maxHeight) / 2) ."px; /* Temporary while it loads, removed with jQuery */" : "";

    // A watchCSS slider stays hidden until it starts, then fades in. Other
    // sliders show their first slide right away: hiding it and fading it in
    // made browsers count the main image as painted only after the fade,
    // which slowed Largest Contentful Paint by several seconds on phones.
    $ds_tempHide = boolval( $cslider_watchCSS ) ? "opacity: 0;" : "";
    $ds_fadeIn   = boolval( $cslider_watchCSS ) ? " animate__animated animate__fadeIn" : "";

    $style = "<style>";
    $style .=  ".cinza-slider-".$slider_id." {
                    ". $ds_tempHeight ."
                    ". $ds_tempHide ."
                    overflow: hidden; /* Temporary while it loads, removed with jQuery */
                }
                
                .cinza-slider-".$slider_id." .slider-cell .slider-cell-image {
                    object-fit: ". $cslider_imgFit .";
                }";

    $dynamic_minHeight = 'auto';
    $dynamic_maxHeight = 'auto';
    if ($ds_minHeight > 0) {$dynamic_minHeight = $ds_minHeight ."px";}
    if ($ds_maxHeight> 0) {$dynamic_maxHeight = $ds_maxHeight ."px";}
    
    if (boolval($cslider_setGallerySize)==false && boolval($cslider_adaptiveHeight)==false) {
	    // setGallerySize OFF + adaptiveHeight OFF
	    $style .=  ".cinza-slider-".$slider_id.", 
	                .cinza-slider-".$slider_id." .flickity-viewport, 
	                .cinza-slider-".$slider_id." .slider-cell, 
	                .cinza-slider-".$slider_id." .slider-cell .slider-cell-image {
	                    min-height: ". $dynamic_minHeight .";
	                    max-height: ". $dynamic_minHeight .";
	                }";	    
    } else if (boolval($cslider_setGallerySize)==false && boolval($cslider_adaptiveHeight)==true) {
	    // setGallerySize OFF + adaptiveHeight ON
	    $style .=  ".cinza-slider-".$slider_id.", 
	                .cinza-slider-".$slider_id." .flickity-viewport, 
	                .cinza-slider-".$slider_id." .slider-cell, 
	                .cinza-slider-".$slider_id." .slider-cell .slider-cell-image {
	                    min-height: ". $dynamic_maxHeight .";
	                    max-height: ". $dynamic_maxHeight .";
	                }";	
    } else {
	    // setGallerySize ON + adaptiveHeight OFF
	    // setGallerySize ON + adaptiveHeight ON
	    $style .=  ".cinza-slider-".$slider_id.", 
	                .cinza-slider-".$slider_id." .flickity-viewport, 
	                .cinza-slider-".$slider_id." .slider-cell, 
	                .cinza-slider-".$slider_id." .slider-cell .slider-cell-image {
	                    min-height: ". $dynamic_minHeight .";
	                    max-height: ". $dynamic_maxHeight .";
	                }";	
    }

    if (boolval($cslider_fullWidth)) {
        $style .=  ".cinza-slider-".$slider_id." {
                        width: 100vw !important;
                        max-width: 100vw !important;
                        position: relative;
                        left: 50%;
                        right: 50%;
                        margin-left: -50vw !important;
                        margin-right: -50vw !important;
                    }";
    }

    if(!empty($cslider_static['cslider_static_overlay'])) {

	    $cslider_static_gradient = isset($cslider_static['cslider_static_gradient']) ? esc_attr($cslider_static['cslider_static_gradient']) : '0';
	    if (boolval($cslider_static_gradient)) {
		    $cslider_static_overlay = "background: -moz-". $cslider_static['cslider_static_overlay'] .";";
		    $cslider_static_overlay .= "background: -webkit-". $cslider_static['cslider_static_overlay'] .";";
		    $cslider_static_overlay .= "background: ". $cslider_static['cslider_static_overlay'] .";";   
	    } else {
		    $cslider_static_overlay = "background: ". $cslider_static['cslider_static_overlay'] .";";   
	    }
	    
        $style .=  ".cinza-slider-".$slider_id." .slider-cell:after {
                        content: '';
                        position: absolute;
                        display: block;
                        top: 0;
                        bottom: 0;
                        width: 100%;
                        height: 100%;
                        z-index: 1;
                        ". $cslider_static_overlay ."
                    }";
    }
    
    if (boolval($cslider_rfAccessibility)) {
	    // Since 2.1.0 this option only changes which controls take keyboard focus (see
	    // frontend-script.js). It no longer hides focus outlines (WCAG 2.4.7); the rings
	    // in frontend-style.css apply to every slider.
	    $slider_classes .= "rfAccessibility";
    }
    
    $style .= "</style>";

    // Play/Pause shows on every autoplaying slider unless hidden in its settings (WCAG 2.2.2).
    $play_pause_attributes = '';
    if ($cslider_playPauseButton && intval($cslider_autoPlay) > 0) {
        wp_enqueue_script('cslider-play-pause');
        $play_pause_attributes = ' data-cinza-play-pause="true"'
            . ' data-cinza-pause-label="' . esc_attr__('Pause slideshow', 'cinza-slider') . '"'
            . ' data-cinza-play-label="' . esc_attr__('Play slideshow', 'cinza-slider') . '"';
    }

    // Names for the dots, which frontend-script.js turns into buttons (WCAG 4.1.2).
    $dot_attribute = '';
    if (boolval($cslider_pageDots)) {
        /* translators: 1: slide number, 2: number of slides. */
        $dot_attribute = ' data-cinza-dot-label="' . esc_attr__('Go to slide %1$d of %2$d', 'cinza-slider') . '"';
    }

    // Output
    // Name the slider as a carousel region for screen readers (WCAG 4.1.2).
    // Admin titles are often internal ("Home Hero v4"), so every slider is
    // called "Slideshow"; the cinza_slider_label filter can change it per slider.
    $slider_title = trim( wp_strip_all_tags( (string) apply_filters( 'cinza_slider_label', __('Slideshow', 'cinza-slider'), $slider_id ) ) );
    if ( '' === $slider_title ) {
        $slider_title = __('Slideshow', 'cinza-slider');
    }
    $region_attributes = ' role="region" aria-roledescription="'. esc_attr__('carousel', 'cinza-slider') .'" aria-label="'. esc_attr( $slider_title ) .'"';

    // Until Flickity starts, show only the first slide so the page doesn't
    // jump when the slides collapse into one (layout shift, Core Web Vitals).
    // Not with watchCSS, where CSS may leave the slider off on purpose.
    if ( ! boolval( $cslider_watchCSS ) ) {
        $slider_classes .= ' cinza-slider-pending';
    }

    // The slider's CSS goes before its markup, so the slider is drawn at its final size and place from the start.
    $o = $style . '<div class="cinza-slider cinza-slider-'.$slider_id.' '.$slider_classes. $ds_fadeIn .'"'. $region_attributes .' data-flickity='. $options . $play_pause_attributes . $dot_attribute .'>'. $static . $slides .'</div>';
    return $o;
}

/**
 * The sizes attribute for a slide image (2.4.0).
 *
 * A slider is at most as wide as the screen (100vw for a full-width slider, otherwise
 * also no wider than the image itself). With object-fit: cover and a set height, a
 * narrow screen crops a wide image from the sides, so the image is drawn wider than the
 * screen: at least its height times its aspect ratio. max() picks the larger of the two;
 * a browser that can't read it ignores sizes and assumes 100vw, which is what it did
 * before srcset was added.
 */
function cslider_image_sizes( $img_id, $img_fit, $full_width, $fixed_height ) {
    $meta  = wp_get_attachment_metadata( $img_id );
    $width = ( is_array( $meta ) && ! empty( $meta['width'] ) ) ? intval( $meta['width'] ) : 0;
    $base  = $full_width ? '100vw' : ( $width ? 'min(100vw, ' . $width . 'px)' : '100vw' );

    if ( 'cover' === $img_fit && $fixed_height > 0 && $width && ! empty( $meta['height'] ) ) {
        $cover_width = (int) ceil( $fixed_height * $width / intval( $meta['height'] ) );
        $sizes = 'max(' . $base . ', ' . $cover_width . 'px)';
    } else {
        $sizes = $base;
    }

    /**
     * Filters the sizes attribute of a Cinza Slider slide image.
     *
     * @param string $sizes  The sizes attribute.
     * @param int    $img_id The image's attachment ID.
     */
    return apply_filters( 'cslider_image_sizes', $sizes, $img_id );
}

/**
 * Whether a slide image can safely get srcset and sizes (2.4.0).
 *
 * With object-fit contain, fill or scale-down the image is drawn no wider than its box,
 * which is at most as wide as the screen, so the browser can pick a smaller copy. With
 * cover (the default) the image is drawn at least as wide as its box's height times the
 * image's aspect ratio; the plugin only knows that height when the slider's own height
 * settings set it. Heights set in the theme or in Additional CSS are invisible here, so
 * those sliders keep the full-size image unless a site opts in with the filter.
 */
function cslider_srcset_safe( $img_fit, $fixed_height, $slider_id, $img_id ) {
    $safe = in_array( $img_fit, array( 'contain', 'fill', 'scale-down' ), true )
        || ( 'cover' === $img_fit && $fixed_height > 0 );

    /**
     * Filters whether a Cinza Slider slide image gets srcset and sizes.
     *
     * Return true for a slider whose drawn image width the cslider_image_sizes filter
     * describes correctly.
     *
     * @param bool $safe      Whether srcset is used.
     * @param int  $slider_id The slider's post ID.
     * @param int  $img_id    The image's attachment ID.
     */
    return (bool) apply_filters( 'cslider_use_srcset', $safe, $slider_id, $img_id );
}
