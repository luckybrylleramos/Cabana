/**
 * Cabana Real Estate Theme - Admin JavaScript
 *
 * @package Cabana_Real_Estate
 */

(function ($) {
    'use strict';

    /**
     * Property Gallery Image Upload
     */
    $(document).ready(function () {
        let mediaUploader;

        $('#cabana-add-gallery-images').on('click', function (e) {
            e.preventDefault();

            // Create a fresh frame each time so 'select' always fires
            mediaUploader = wp.media({
                title: 'Add Property Gallery Images',
                button: { text: 'Add Images' },
                multiple: true
            });

            // When images are selected, append previews and update hidden input
            mediaUploader.on('select', function () {
                const attachments = mediaUploader.state().get('selection').toJSON();
                const imageIds = [];

                attachments.forEach(function (attachment) {
                    // avoid duplicates in preview
                    if ($('#cabana-gallery-preview').find('[data-id="' + attachment.id + '"]').length === 0) {
                        imageIds.push(attachment.id);
                        const thumb = (attachment.sizes && attachment.sizes.thumbnail)
                            ? attachment.sizes.thumbnail.url
                            : attachment.url;
                        $('#cabana-gallery-preview').append(
                            '<div class="gallery-thumb-wrap" style="display:inline-block; position:relative; margin:5px;">' +
                                '<img src="' + thumb + '" style="max-width:80px; height:80px; object-fit:cover; display:block; cursor:pointer;" class="gallery-thumb" data-id="' + attachment.id + '">' +
                                '<span class="gallery-thumb-remove" data-id="' + attachment.id + '" style="position:absolute;top:0;right:0;background:#cc0000;color:#fff;cursor:pointer;font-size:12px;line-height:16px;padding:0 4px;">&times;</span>' +
                            '</div>'
                        );
                    }
                });

                // Merge new ids into the hidden input (skip dupes)
                if (imageIds.length) {
                    const currentIds = $('#_property_gallery').val();
                    const existing = currentIds ? currentIds.split(',').map(Number) : [];
                    const merged = existing.concat(imageIds.filter(id => !existing.includes(id)));
                    $('#_property_gallery').val(merged.join(','));
                }
            });

            mediaUploader.open();
        });

        // Remove gallery image on × click
        $(document).on('click', '.gallery-thumb-remove', function () {
            const imageId = $(this).data('id').toString();
            const currentIds = $('#_property_gallery').val().split(',').filter(Boolean);
            const updatedIds = currentIds.filter(id => id !== imageId);
            $('#_property_gallery').val(updatedIds.join(','));
            $(this).closest('.gallery-thumb-wrap').remove();
        });

        // Legacy click-to-remove on the img itself (backwards compat)
        $(document).on('click', '.gallery-thumb', function () {
            if ($(this).siblings('.gallery-thumb-remove').length === 0) {
                if (confirm('Remove this image from gallery?')) {
                    const imageId = $(this).data('id').toString();
                    const currentIds = $('#_property_gallery').val().split(',').filter(Boolean);
                    const updatedIds = currentIds.filter(id => id !== imageId);
                    $('#_property_gallery').val(updatedIds.join(','));
                    $(this).remove();
                }
            }
        });
    });

})(jQuery);

