<?php
/**
 * actions
 */

function msr_footer_text(){
    echo 'Copyrights &copy; 2026. MSR Plugin';
}
add_action('wp_footer','msr_footer_text',20);
function msr_meta_info(){
    if (is_singular('post')) {
        $title=get_the_title();
        $description=get_the_excerpt();
    echo '<meta property="og:title" content="'.$title.'" />';
    echo '<meta property="og:description" content="'.$description.'" />';
    }
}
add_action('wp_head', 'msr_meta_info', 999);

/**
 * filters
 */

function msr_post_title($title){
    if(is_singular()){
        return '😎' . $title;
    }
    return '😉' . $title;
}
add_filter('the_title','msr_post_title');

function msr_post_content($title)
{
    $text='<h1>OverView</h1>';
    if (is_singular('post')) {
        return do_shortcode($text.$title);
    }
    return $text.$title;
}
add_filter('the_content', 'msr_post_content');

function msr_excerpt_length($excerpt){
    return 10;
}
add_filter('excerpt_length','msr_excerpt_length',999);

?>