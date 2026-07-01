jQuery(document).ready(function ($) {

    /**
     * COMMON UTILITIES
     */
    const urlParams = new URLSearchParams(window.location.search);
    const postType = urlParams.get('post_type');

    /**
     * 1. ADD NEW POPUP LOGIC
     */
    const addNewBtn = $('a.page-title-action');
    
    if (addNewBtn.length) {
        addNewBtn.on('click', function (e) {
            if (postType === 'tahefobu_header') {
                e.preventDefault();
                $('#tahefobu-header-template-popup').fadeIn();
            } else if (postType === 'tahefobu_footer') {
                e.preventDefault();
                $('#tahefobu-footer-template-popup').fadeIn();
            }
        });
    }

    // Cancel buttons
    $('#tahefobu-cancel-template').on('click', function () {
        $('#tahefobu-header-template-popup').fadeOut();
    });

    $('#tahefobu-cancel-footer-template').on('click', function () {
        $('#tahefobu-footer-template-popup').fadeOut();
    });

    /**
     * 2. CREATE TEMPLATE (AJAX)
     */
    
    // Header Create
    $('#tahefobu-create-template').on('click', function () {
        const $button = $(this);
        const title = $('#tahefobu-header-template-title').val().trim();
        const displayTargets = $('#tahefobu_display_targets').val() || [];

        if (!title) {
            alert('Please enter a template name.');
            return;
        }

        $button.prop('disabled', true).text('Creating...');

        $.post(ajaxurl, {
            action: 'tahefobu_create_header_template',
            title: title,
            display_targets: displayTargets,
            _ajax_nonce: tahefobu_header_condition_nonce.nonce
        }, function (response) {
            if (response.success && response.data.edit_link) {
                window.location.href = response.data.edit_link;
            } else {
                alert(response.data.message || 'Error creating header.');
                $button.prop('disabled', false).text('Create');
            }
        });
    });

    // Footer Create
    $('#tahefobu-create-footer-template').on('click', function () {
        const $button = $(this);
        const title = $('#tahefobu-footer-template-title').val().trim();
        const displayTargets = $('#tahefobu_footer_display_targets').val() || [];

        if (!title) {
            alert('Please enter a template name.');
            return;
        }

        $button.prop('disabled', true).text('Creating...');

        $.post(ajaxurl, {
            action: 'tahefobu_create_footer_template',
            title: title,
            display_targets: displayTargets,
            _ajax_nonce: tahefobu_footer_condition_nonce.nonce
        }, function (response) {
            if (response.success && response.data.edit_url) {
                window.location.href = response.data.edit_url;
            } else {
                alert(response.data.message || 'Error creating footer.');
                $button.prop('disabled', false).text('Create');
            }
        });
    });

    /**
     * 3. EDIT CONDITIONS LOGIC
     */

    // Header Edit Click
    $(document).on('click', '.tahefobu-edit-conditions-button', function () {
        const postId = $(this).data('post-id');
        const conditions = $(this).data('conditions');
        
        $('#tahefobu_conditions_post_id').val(postId);
        if (conditions) {
            $('#tahefobu_edit_display_targets').val(conditions.display_targets || []);
        }
        $('#tahefobu-conditions-modal').fadeIn();
    });

    // Footer Edit Click
    $(document).on('click', '.tahefobu-footer-edit-conditions-button', function () {
        const postId = $(this).data('post-id');
        $('#tahefobu_footer_conditions_post_id').val(postId);
        
        $.post(ajaxurl, {
            action: 'tahefobu_get_footer_conditions_popup',
            post_id: postId,
            _ajax_nonce: tahefobu_footer_condition_nonce.nonce
        }, function (response) {
            if (response.success) {
                $('#tahefobu_footer_edit_display_targets').val(response.data.targets || []);
                $('#tahefobu-footer-conditions-modal').fadeIn();
            }
        });
    });

    /**
     * 4. SAVE CONDITIONS LOGIC
     */

    // Save Header Conditions
    $('#tahefobu-save-condition-edit').on('click', function () {
        const $button = $(this);
        const postId = $('#tahefobu_conditions_post_id').val();
        const displayTargets = $('#tahefobu_edit_display_targets').val() || [];

        $button.prop('disabled', true).text('Saving...');

        $.post(ajaxurl, {
            action: 'tahefobu_save_header_conditions',
            post_id: postId,
            display_targets: displayTargets,
            _ajax_nonce: tahefobu_header_condition_nonce.nonce
        }, function (response) {
            if (response.success) {
                const $editButton = $('.tahefobu-edit-conditions-button[data-post-id="' + postId + '"]');
                $editButton.data('conditions', { display_targets: displayTargets });
                $editButton.attr('data-conditions', JSON.stringify({ display_targets: displayTargets }));
                
                $button.text('✓ Saved');
                setTimeout(() => {
                    $('#tahefobu-conditions-modal').fadeOut();
                    $button.prop('disabled', false).text('Update');
                }, 800);
            }
        });
    });

    // Save Footer Conditions
    $('#tahefobu-save-footer-condition-edit').on('click', function () {
        const $button = $(this);
        const postId = $('#tahefobu_footer_conditions_post_id').val();
        const displayTargets = $('#tahefobu_footer_edit_display_targets').val() || [];

        $button.prop('disabled', true).text('Saving...');

        $.post(ajaxurl, {
            action: 'tahefobu_save_footer_conditions',
            post_id: postId,
            display_targets: displayTargets,
            _ajax_nonce: tahefobu_footer_condition_nonce.nonce
        }, function (response) {
            if (response.success) {
                $('#tahefobu-footer-conditions-modal').fadeOut();
                location.reload();
            } else {
                alert('Error saving footer conditions');
                $button.prop('disabled', false).text('Update');
            }
        });
    });

    // Close Modals
    $('#tahefobu-cancel-condition-edit').on('click', function () {
        $('#tahefobu-conditions-modal').fadeOut();
    });

    $('#tahefobu-cancel-footer-condition-edit').on('click', function () {
        $('#tahefobu-footer-conditions-modal').fadeOut();
    });

});