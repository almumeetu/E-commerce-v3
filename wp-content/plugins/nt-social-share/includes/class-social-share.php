<?php
class NT_Social_Share {

    public function init() {
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles_and_scripts' ) );
        add_action( 'woocommerce_share', array( $this, 'display_social_share_buttons' ), 20 );
        add_action( 'wp_head', array( $this, 'add_open_graph_meta_tags' ) );
    
        // Register the shortcode for use everywhere
        add_shortcode( 'nt_social_share', array( $this, 'render_social_share' ) );
    }

    public function enqueue_styles_and_scripts() {
        wp_enqueue_style( 'wc-social-share-style', plugin_dir_url( __FILE__ ) . '/social-share.css' );
    }

    public function display_social_share_buttons() {
        echo $this->generate_social_share_html();
    }

    public function render_social_share() {
        return $this->generate_social_share_html();
    }

    private function generate_social_share_html() {
        global $post;
    
        if ( ! $post ) {
            return ''; // No post available
        }
    
        $post_type = get_post_type( $post->ID );
    
        if ( 'product' === $post_type ) {
            $product = wc_get_product( $post->ID );
            if ( ! $product ) {
                return '';
            }
    
            $share_url   = esc_url( get_permalink( $product->get_id() ) );
            $share_title = rawurlencode( $product->get_name() );
            $share_image = wp_get_attachment_url( $product->get_image_id() );
        } else {
            // For regular posts and pages
            $share_url   = esc_url( get_permalink( $post->ID ) );
            $share_title = rawurlencode( get_the_title( $post->ID ) );
            $share_image = get_the_post_thumbnail_url( $post->ID, 'full' );
    
            // Ensure a fallback image
            if ( ! $share_image ) {
                $share_image = esc_url( get_template_directory_uri() . '/default-share.jpg' ); // Change this to a default image path
            }
        }
    
        ob_start();
        ?>
        <div class="p__key-value">
            <label>Share:</label>
            <div class="p__social-icon">
                <nav>
                    <ul>
                        <li><a href="https://www.facebook.com/sharer.php?u=<?php echo $share_url; ?>" target="_blank" rel="noopener"><i class="ri-facebook-circle-fill"></i></a></li>
                        <li><a href="https://www.instagram.com/" target="_blank" rel="noopener"><i class="ri-instagram-line"></i></a></li>
                        <li><a href="https://twitter.com/share?url=<?php echo $share_url; ?>&text=<?php echo $share_title; ?>" target="_blank" rel="noopener"><i class="ri-twitter-x-line"></i></a></li>
                        <li><a href="https://pinterest.com/pin/create/button/?url=<?php echo $share_url; ?>&media=<?php echo esc_url( $share_image ); ?>&description=<?php echo $share_title; ?>" target="_blank" rel="noopener"><i class="ri-pinterest-fill"></i></a></li>
                    </ul>
                </nav>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    

    public function add_open_graph_meta_tags() {
        global $post;
    
        if ( ! $post ) {
            return;
        }
    
        $post_type = get_post_type( $post->ID );
        $og_type   = ( $post_type === 'product' ) ? 'product' : 'article';
    
        $og_url   = esc_url( get_permalink( $post->ID ) );
        $og_title = esc_attr( get_the_title( $post->ID ) );
        $og_desc  = esc_attr( get_bloginfo( 'description' ) );
    
        $og_image = get_the_post_thumbnail_url( $post->ID, 'full' );
        if ( ! $og_image ) {
            $og_image = esc_url( get_template_directory_uri() . '/default-share.jpg' ); // Fallback image
        }
    
        echo '<meta property="og:title" content="' . $og_title . '" />';
        echo '<meta property="og:description" content="' . $og_desc . '" />';
        echo '<meta property="og:image" content="' . $og_image . '" />';
        echo '<meta property="og:url" content="' . $og_url . '" />';
        echo '<meta property="og:type" content="' . $og_type . '" />';
    }
    
}


