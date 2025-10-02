<?php

if( !class_exists('My_Custom_Walker_Nav_Menu') ){
    class My_Custom_Walker_Nav_Menu extends Walker_Nav_Menu {
        // function start_lvl(&$output, $depth = 0, $args = null) {
        //     if ($depth === 0) {
        //         $output .= "<div class=\"mega-menu\"><div class=\"mega-menu-content\">\n";
        //     } else {
        //         $output .= "<ul class=\"sub-menu\">\n";
        //     }
            
        // }

        // function end_lvl(&$output, $depth = 0, $args = null) {
        //     if ($depth === 0) {
        //         $output .= "</div></div>\n";
        //     } else {
        //         $output .= "</ul>\n";
        //     }
        // }

        function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
            $classes = empty($item->classes) ? array() : (array) $item->classes;
            $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
        
            $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
            
            $output .= '<li' . $class_names .'>';
            $atts = array();
            $atts['href'] = !empty($item->url) ? $item->url : '';
            $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);

            $attributes = '';
            foreach ($atts as $attr => $value) {
                if (!empty($value)) {
                    $attributes .= ' ' . $attr . '="' . esc_attr($value) . '"';
                }
            }

            $title = apply_filters('the_title', $item->title, $item->ID);
            $icon = '';
            // Example: Add icon based on specific menu item title
            if (strtolower($title) === 'offer') {
                // Add a cart icon for a 'Shop' menu item
                $icon .= '<i class="ri-discount-percent-line"></i>';
            } elseif (strtolower($title) === 'offer') {
                // Add an account icon for 'Account' menu item
                $icon .= '<img src="' . esc_url(get_template_directory_uri() . '/assets/img/icon/offer.png') . '" alt="Offer Icon"> ';
            } 
            $item_output = '<a'. $attributes .'>';
            $item_output .= $icon . $title;


            $enable_mega_menu = get_post_meta($item->ID, '_menu_item_enable_mega_menu', true);
            // Check if the current item has children
            if ($enable_mega_menu) {
                $item_output .= ' <i class="ri-arrow-down-s-line"></i>'; // Add the angle icon
            }

            $item_output .= '</a>';

            // Only append mega menu content at the top level
            if ($depth === 0) {
                $menu_id = get_post_meta($item->ID, '_menu_item_mega_menu_id', true);
                if ($menu_id) {
                    $item_output .= '<div class="menu__items-inner-menu">';
                    $item_output .= display_mega_menu($menu_id, $item->ID);
                    $item_output .= '</div>';
                }
            }

            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
        }

        // function end_el(&$output, $item, $depth = 0, $args = null) {
        //     $output .= "</li>\n";
        // }

        // function display_element($element, &$children_elements, $max_depth, $depth = 0, $args = null, &$output) {
        //     // Check if the element has children
        //     $has_children = !empty($children_elements[$element->ID]);

        //     // Set has_children for the current item
        //     if ($has_children) {
        //         if (is_object($args)) {
        //             $args->has_children = true;
        //         } elseif (is_array($args)) {
        //             $args['has_children'] = true;
        //         }
        //         $element->classes[] = 'has-children'; // Add a class to items with children
        //     }

        //     // Pass the element to the parent class
        //     parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
        // }
    }
}

if( !class_exists('My_Custom_Walker_Category_Menu') ){
    class My_Custom_Walker_Category_Menu extends Walker_Nav_Menu {
        function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
            $classes = empty($item->classes) ? array() : (array) $item->classes;
            $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
            $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
            
            $output .= '<li' . $class_names . '>';
            
            $atts = array();
            $atts['href'] = !empty($item->url) ? $item->url : '';
            $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);
    
            $attributes = '';
            foreach ($atts as $attr => $value) {
                if (!empty($value)) {
                    $attributes .= ' ' . $attr . '="' . esc_attr($value) . '"';
                }
            }
    
            // Retrieve category icon
            $term_id = $item->object_id; // This assumes the menu item is a term (category)
            $icon_id = get_term_meta($term_id, 'icon_id', true);
            $icon_url = $icon_id ? wp_get_attachment_image_url($icon_id, 'thumbnail') : '';
    
            // Prepare icon HTML if available
            $icon_html = $icon_url ? '<img src="' . esc_url($icon_url) . '" alt="' . esc_attr($item->title) . ' Icon" class="category-icon"> ' : '';
    
            $title = apply_filters('the_title', $item->title, $item->ID);
    
            $item_output = '<a' . $attributes . '>';
            $item_output .= $icon_html . $title;
    
            $enable_mega_menu = get_post_meta($item->ID, '_menu_item_enable_mega_menu', true);
            if ($enable_mega_menu) {
                $item_output .= ' <i class="ri-arrow-right-s-line"></i>'; // Add the angle icon if mega menu is enabled
            }
    
            $item_output .= '</a>';
    
            $menu_id = get_post_meta($item->ID, '_menu_item_mega_menu_id', true);
            if ($menu_id) {
                $item_output .= '<div class="submenu__inner-menu">';
                $item_output .= display_mega_menu($menu_id, $item->ID);
                $item_output .= '</div>';
            }
    
            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
        }
    }
    
}
