<?php
    function register_resource() {
        register_nav_menus(
            array(
                'main-menu' =>__( 'Main menu' ),
                'footer-menu' =>__( 'Footer menu' )
            )
        );
    }
    add_action( 'init', 'register_resource' );

    function add_class_to_li( $classes, $item, $args ) {

        $classes[] = 'nav-item';
        return $classes;
    }
    add_filter( 'nav_menu_css_class' , 'add_class_to_li' , 10, 4 );


    function add_class_to_anchors( $atts ) {
        $atts['class'] = 'nav-link';
        return $atts;
    }
    add_filter( 'nav_menu_link_attributes', 'add_class_to_anchors', 10 );


    function load_my_scripts() {
        if (!is_admin()) {
            wp_enqueue_style( 'style', get_stylesheet_uri() );
            wp_deregister_script( 'jquery' );
            wp_register_script('jquery', 'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js');
            wp_enqueue_script('jquery');
            wp_register_script('aos', 'https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js');
            wp_enqueue_script('aos');
            wp_register_style('aos-style', 'https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css');
            wp_enqueue_style('aos-style');
            wp_register_script('myscript', get_stylesheet_directory_uri().'/assets/js/main.js', array('jquery'), '1.0', true );
            wp_enqueue_script('myscript');
            wp_register_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js');
            wp_enqueue_script('bootstrap');
            wp_register_style('bootstrap-style', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
            wp_enqueue_style('bootstrap-style');
            wp_register_script('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js');
            wp_enqueue_script('font-awesome');
            wp_register_style('font-awesome-style', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css');
            wp_enqueue_style('font-awesome-style');
        }
    }

    add_action('init', 'load_my_scripts');

    function my_login_logo() { ?>
        <style type="text/css">
            #login h1 a, .login h1 a {
                background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/assets/img/logos/PPG-Tours-Logo-black.png);
            height: 375px;
            width: 316px;
            background-size: 316px 155px;
            background-repeat: no-repeat;
            background-position: center;
        }
        </style>
    <?php }
    add_action( 'login_enqueue_scripts', 'my_login_logo' );

?>