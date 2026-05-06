<?php

//BASIC SHORTCODE
function msr_test_shortcodes()
{

    $db_value = get_option('msr_default_shortcode_txt');
    if (!empty($db_value)) {
        return $db_value;
    } else {
        return 'This is test short Codes';
    }
}
add_shortcode('msr_test', 'msr_test_shortcodes');
add_shortcode('MSR_TEST', 'msr_test_shortcodes');

//ENCLAUSING SHORTCODE
function msr_enclosing_shortcodes($atts = array(), $content = null)
{
    $html = '<a href="http://localhost/wordpress_custom_plugin/e-commerce-website-project/">';
    $html .= do_shortcode($content);
    $html .= '</a>';
    return $html;
}
add_shortcode('msr_test_enclose', 'msr_enclosing_shortcodes');
add_shortcode('MSR_TEST_ENCLOSE', 'msr_enclosing_shortcodes');

//SHORTCODE with parameters
function msr_parameter_shortcodes($atts = array())
{
    $a = shortcode_atts(array(
        'label' => 'Button Lable',
        'link' => 'http://localhost/wordpress_custom_plugin/e-commerce-website-project/',
    ), $atts);
    $html = '<a href="' . $a['link'] . '">';
    $html .= $a['label'];
    $html .= '</a>';
    return $html;
}
add_shortcode('msr_test_param', 'msr_parameter_shortcodes');
add_shortcode('MSR_TEST_PARAM', 'msr_parameter_shortcodes');


// Usage example:
// [msr_test_param attr="value"]



/**
 * Project Meta Information
 */

function msr_project_meta_shortcode($atts)
{
    $attrs = shortcode_atts(array(
        'id' => get_the_ID(),
    ), $atts, 'PROJECT_META');

    //sanitize 'id' to make sure it is numeric
    $post_id = intval($attrs['id']);

    //validation that provided POST ID is actually exist
    if (!get_post_status($post_id)) {
        return 'Invalid Post Id';
    }

    $project_url = get_post_meta($post_id, 'project_url', true);
    $project_completion = get_post_meta($post_id, 'project_completion_time', true);
    $project_cost = get_post_meta($post_id, 'project_time', true);

    $html = '<div class="project-meta">';
    $html .= '<span><a href="' . esc_url($project_url) . '" target="__blank">Visit Project</a></span>';
    $html .= '<span>' . esc_html($project_completion) . '</span>';
    $html .= '<span>' . esc_html($project_cost) . '</span>';
    $html .= '</div>';

    return $html;
}
add_shortcode('PROJECT_META', 'msr_project_meta_shortcode');
add_shortcode('project_meta', 'msr_project_meta_shortcode');


function msr_post_voting_buttons_shortcode($atts)
{

    $attrs = shortcode_atts(array(
        'like' => 'Like',
        'dislike' => 'Dislike'
    ), $atts);

    $post_id = get_the_ID();
    $user_id = get_current_user_id();

    $html = '<div class="msr-voting-buttons">';
    $html .= sprintf(
        '<button class="msr-like" data-post-id="%s" data-user-id="%s">%s</button>',
        esc_attr($post_id),
        esc_attr($user_id),
        esc_html($attrs['like'])
    );
    $html .= sprintf(
        '<button class="msr-dislike" data-post-id="%s" data-user-id="%s">%s</button>',
        esc_attr($post_id),
        esc_attr($user_id),
        esc_html($attrs['dislike'])
    );
    $html .= '</div>';

    return $html;
}
add_shortcode('voting_buttons', 'msr_post_voting_buttons_shortcode');
// add_shortcode('VOTING_BUTTONS', 'msr_post_voting_buttons_shortcode');

add_filter('the_excerpt', 'do_shortcode');
add_filter('widget_text', 'do_shortcode');
add_filter('the_content', 'do_shortcode');

// Usage example:
// [msr_post_voting_buttons attr="value"]

/**
 *
 */

function msr_public_api_shortcut($atts){

    // $user= isset($atts['user']) ? sanitize_text_field($atts['user']): '';
    $url = 'https://api.github.com/users/JoeDoe';

    // if(empty($user)){
    //     return 'Please enter a username';
    // }
    $response = wp_remote_get($url, [
        'timeout' => 30,
        'headers' => [
            'User-Agent' => 'WordPress'
        ]
    ]);
    $res_code=wp_remote_retrieve_response_code($response);
    if($res_code!=200){
        return 'API error'.$res_code;
    }
    $body=wp_remote_retrieve_body($response);
    $data=json_decode($body);
    if(!$data){
        return 'invalid response';
    }
    $avatar   = esc_url($data->avatar_url);
    $name     = esc_html($data->name ?: $data->login);
    $username = esc_html($data->login);
    $bio      = esc_html($data->bio ?: 'No bio available');
    $repos    = intval($data->public_repos);
    $followers = intval($data->followers);
    $following = intval($data->following);
    $profile  = esc_url($data->html_url);

    // HTML Card
    $html  = '<div class="msr-github-card">';
    $html .= '<img src="' . $avatar . '" alt="' . $username . '">';
    $html .= '<h3>' . $name . '</h3>';
    $html .= '<p class="username">@' . $username . '</p>';
    $html .= '<p class="bio">' . $bio . '</p>';

    $html .= '<div class="stats">';
    $html .= '<span>Repos: ' . $repos . '</span>';
    $html .= '<span>Followers: ' . $followers . '</span>';
    $html .= '<span>Following: ' . $following . '</span>';
    $html .= '</div>';

    $html .= '<a href="' . $profile . '" target="_blank">View Profile</a>';
    $html .= '</div>';

    return $html;
}
add_shortcode('msr_github_api','msr_public_api_shortcut');