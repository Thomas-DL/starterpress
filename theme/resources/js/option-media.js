jQuery(document).ready(function($) {
    let mediaUploader;

    $('.media-upload-button').on('click', function(e) {
        e.preventDefault();

        // If the media uploader instance exists, reopen it.
        if (mediaUploader) {
            mediaUploader.open();
            return;
        }

        // Create a new media uploader instance.
        mediaUploader = wp.media({
            title: 'Choisir une image',
            button: {
                text: 'Utiliser cette image'
            },
            multiple: false // Set to true to allow multiple files to be selected
        });

        // When an image is selected, run a callback.
        mediaUploader.on('select', function() {
            const attachment = mediaUploader.state().get('selection').first().toJSON();
            const button = $('.media-upload-button');
            const preview = $('.media-preview');
            preview.html(`<img src="${attachment.url}" style="max-width: 256px; height: auto;">`);
            button.prevAll('input[type="hidden"]').val(attachment.id);
            button.next('.media-remove-button').show();
        });

        // Open the uploader dialog.
        mediaUploader.open();
    });

    $('.media-remove-button').on('click', function(e) {
        e.preventDefault();
        const button = $(e.currentTarget);
        button.prevAll('.media-preview').html('');
        button.prevAll('input[type="hidden"]').val('');
        button.hide();
    });
});