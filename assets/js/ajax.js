jQuery(document).ready(function ($) {

    $('.msr-like').on('click', function () {
        var post_id = $(this).data('post-id');
        var user_id = $(this).data('user-id');


            // alert("success");
            $.ajax({
                url: msr_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'msr_post_voting',
                    pid: post_id,
                    uid: user_id,
                    vote_type:'like',
                    nonce:msr_ajax.nonce
                },
                success: function (response) {
                    if (response.success) {
                        alert(response.data.message);
                    } else {
                        alert(response.data.message);
                    }
                }
            });

    });

    $('.msr-dislike').on('click', function () {
        var post_id=$(this).data('post_id');
        var user_id=$(this).data('user_id');
            // alert("success");
            $.ajax({
                url: msr_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'msr_post_voting',
                    pid: post_id,
                    uid: user_id,
                    vote_type: 'dislike',
                    nonce:msr_ajax.nonce
                },
                success: function (response) {
                    if (response.success) {
                        alert(response.data.message);
                    } else {
                        alert(response.data.message);
                    }
                }
            });

    });
});