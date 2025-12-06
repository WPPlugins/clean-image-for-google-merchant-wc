jQuery(function($){
    var gm_frame;

    $('#cigmwc_image_select').on('click', function(e){
        e.preventDefault();

        if (gm_frame) {
            gm_frame.open();
            return;
        }

        gm_frame = wp.media({
            title: 'Select a clean image for Google Merchant',
            button: { text: 'Use this image' },
            multiple: false
        });

        gm_frame.on('select', function(){
            var attachment = gm_frame.state().get('selection').first().toJSON();
            $('#cigmwc_image_id').val(attachment.id);
            $('#cigmwc_image_url').val(attachment.url);
            $('#cigmwc-gm-image-field .cigmwc-thumb').html(
                '<img src="' + attachment.url + '" style="max-width:120px;height:auto;" />'
            );
        });

        gm_frame.open();
    });

    $('#cigmwc_image_remove').on('click', function(e){
        e.preventDefault();
        $('#cigmwc_image_id').val('');
        $('#cigmwc_image_url').val('');
        $('#cigmwc-gm-image-field .cigmwc-thumb').html('');
    });
});
