<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Benariz_Recent_Posts_Widget extends Widget_Base {

    public function get_name() {
        return 'benariz_recent_posts';
    }

    public function get_title() {
        return __( 'NT Recent Posts', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-post-list';
    }

    public function get_categories() {
        return [ 'nt-elements' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Content', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__( 'Title', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Recent Posts', 'nobo-core' ),
                'placeholder' => esc_html__( 'Enter widget title', 'nobo-core' ),
            ]
        );

        $this->add_control(
            'num_posts',
            [
                'label' => esc_html__( 'Number of Posts', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 10,
                'default' => 3,
            ]
        );

        $this->add_control(
            'post_type',
            [
                'label' => esc_html__( 'Select Post Type', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'recent' => esc_html__( 'Recent Posts', 'nobo-core' ),
                    'popular' => esc_html__( 'Popular Posts', 'nobo-core' ),
                ],
                'default' => 'recent',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $title = $settings['title'];
        $num_posts = $settings['num_posts'];
        $post_type = $settings['post_type'];

        if ( $post_type === 'popular' ) {
            $query_args = [
                'posts_per_page' => $num_posts,
                'post_status' => 'publish',
                'meta_key' => 'views',
                'orderby' => 'meta_value_num',
                'order' => 'DESC',
            ];
        } else {
            $query_args = [
                'posts_per_page' => $num_posts,
                'post_status' => 'publish',
                'orderby' => 'date',
                'order' => 'DESC',
            ];
        }

        $custom_query = new WP_Query( $query_args );

        echo '<div class="blog__recent-post content-wrapper" id="blog__recent-post">';
        echo '<div class="categories__heading"><h3 class="widget-title heading-title">' . esc_html( $title ) . '</h3></div>';
        echo '<ul>';

        if ( $custom_query->have_posts() ) {
            while ( $custom_query->have_posts() ) {
                $custom_query->the_post();

                $post_thumbnail = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' ) : get_template_directory_uri() . '/assets/img/blog/recent_img01.png';
                $post_title = get_the_title();
                $trimmed_title = $this->benariz_trim_title( $post_title, 40 );
                $post_url = get_permalink();
                $post_date = get_the_date( 'd F, Y' );
                $author_name = get_the_author();

            $author_url = esc_url(get_author_posts_url(get_the_author_meta('ID')));
            $author_name = esc_html(get_the_author_meta('display_name'));

            echo '<li class="recent__post-widgets recent__post-ft">
                    <div class="post-recent-wrapper">
                        <div class="recent-img-wrapper">
                            <div class="recent__img">
                                <a href="' . esc_url( $post_url ) . '">
                                    <img src="' . esc_url( $post_thumbnail ) . '" alt="' . esc_attr__( 'Recent image', 'nobo-core' ) . '">
                                </a>
                            </div>
                        </div>
                        <div class="recent-ptw">
                            <div class="recent__content rp_ft">
                                <a href="' . esc_url( $post_url ) . '">
                                    <h6 class="res-post">' . esc_html( $trimmed_title ) . '</h6>
                                </a>
                                <div class="blog__author blog__date_at">
                                    <img src="' . esc_url( get_template_directory_uri() . '/assets/img/blog/blog-icon/Vector.png' ) . '" alt="' . esc_attr__( 'Blog icon', 'nobo-core' ) . '">
                                    <a href="' . esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))) . '">
                                        <span>' . esc_html( $post_date ) . '</span>
                                    </a>
                                    <img class="ml-10" src="' . esc_url( get_template_directory_uri() . '/assets/img/blog/blog-icon/Ellipse.png' ) . '" alt="' . esc_attr__( 'dot', 'nobo-core' ) . '">
                                    <a href="' . $author_url . '">
                                        <span>' . esc_html__( 'By:', 'benariz' ) . ' ' . $author_name . '</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>';
            }
        }
        echo '</ul></div>';
        wp_reset_postdata();
    }
    private function benariz_trim_title( $title, $max_length ) {
        if ( mb_strlen( $title ) > $max_length ) {
            return mb_substr( $title, 0, $max_length ) . '..';
        }
        return $title;
    }
}
$widgets_manager->register(new Benariz_Recent_Posts_Widget());
