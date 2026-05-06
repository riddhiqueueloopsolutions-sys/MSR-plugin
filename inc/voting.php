<?php

function msr_post_voting_callback(){
    global $wpdb;
    $table_votes = $wpdb->prefix . 'post_votes';

    //CSRF protection
    check_ajax_referer('msr_vote_nonce','nonce');

    $postId= isset($_POST['pid']) ? intval($_POST['pid']):0;
    $userId=get_current_user_id();
    $vote_type=isset($_POST['vote_type'])? sanitize_text_field($_POST['vote_type']):'';

    //check if user login status and capability
    if(!is_user_logged_in() || !current_user_can('read')){
        wp_send_json_error(['message'=>esc_html__('You must be logged-in to Vote','msr-plugin')]);
    }

    //check if post status
    if(!get_post_status($postId)){
        wp_send_json_error(['message'=>esc_html__('Invalid Post Id','msr-plugin')]);
    }

    //check vote string
    if(!in_array($vote_type,['like','dislike'],true)){
        wp_send_json_error(['message'=>esc_html__('Invalid Vote Type','msr-plugin')]);
    }

    if(!empty($postId) && !empty($userId)){
        $query=$wpdb->insert(
            $table_votes,array(
                'post_id'=>$postId,
                'user_id'=>$userId,
                'vote_type'=> $vote_type,
            ),
            array('%d','%d','%s')
        );
        if($query){
            wp_send_json_success(['message'=>'Your message has been successfully voted.']);
        }else{
            wp_send_json_error(['message'=>'There was an error'.$wpdb->print_error()]);
        }
    }
}
add_action('wp_ajax_msr_post_voting','msr_post_voting_callback');
add_action('wp_ajax_nopriv_msr_post_voting','msr_post_voting_callback');