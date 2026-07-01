jQuery(document).ready(function ($) {

    /**
     * -----------------------------------------------------------------------------
     * [1] COMMON UTILITIES & GLOBAL CONTEXTS
     * -----------------------------------------------------------------------------
     */
    const urlParams = new URLSearchParams(window.location.search);
    const postType = urlParams.get('post_type');
    const globalNonce = (typeof tahefobu_footer_condition_nonce !== 'undefined') ? tahefobu_footer_condition_nonce.nonce : '';

    /**
     * -----------------------------------------------------------------------------
     * [2] LAYOUT MODALS: INTERFACES VISIBILITY PIPELINES
     * -----------------------------------------------------------------------------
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

    // Class-based universal dismiss listener for Creation Modals
    $(document).on('click', '.tahefobu-header-cancel-button', function (e) {
        e.preventDefault();
        $('#tahefobu-header-template-popup, #tahefobu-footer-template-popup').fadeOut();
    });

    // Class-based universal dismiss listener for Condition Modals
    $(document).on('click', '#tahefobu-cancel-condition-edit, #tahefobu-cancel-footer-condition-edit', function (e) {
        e.preventDefault();
        $('#tahefobu-conditions-modal, #tahefobu-footer-conditions-modal').fadeOut();
    });


    /**
     * -----------------------------------------------------------------------------
     * [3] CREATE TEMPLATE ROUTINE (CLASS-BASED PIPELINE)
     * -----------------------------------------------------------------------------
     */
    
    // Class-based Header Create Handler
    $(document).on('click', '[id^="tahefobu-create-header"], #tahefobu-create-template', function (e) {
        e.preventDefault();
        const $button = $(this);
        const title = $('#tahefobu-header-template-title').val() || $('#tahefobu-template-title').val() || '';
        const displayTargets = $('#tahefobu_header_display_targets').val() || $('#tahefobu_display_targets').val() || [];

        if (!title.trim()) {
            alert('Please enter a template name.');
            return;
        }

        $button.prop('disabled', true).text('Creating...');

        $.post(ajaxurl, {
            action: 'tahefobu_create_header_template',
            title: title.trim(),
            display_targets: displayTargets,
            _ajax_nonce: globalNonce
        }, function (response) {
            if (response.success && (response.data.edit_link || response.data.edit_url)) {
                window.location.href = response.data.edit_link || response.data.edit_url;
            } else {
                alert(response.data.message || 'Error creating header.');
                $button.prop('disabled', false).text('Create');
            }
        });
    });

    // Class-based Footer Create Handler
    $(document).on('click', '#tahefobu-create-footer-template', function (e) {
        e.preventDefault();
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
            _ajax_nonce: globalNonce
        }, function (response) {
            if (response.success && (response.data.edit_url || response.data.edit_link)) {
                window.location.href = response.data.edit_url || response.data.edit_link;
            } else {
                alert(response.data.message || 'Error creating footer.');
                $button.prop('disabled', false).text('Create');
            }
        });
    });


    /**
     * -----------------------------------------------------------------------------
     * [4] DISPLAY CONDITIONS: INITIALIZATION PIPELINE
     * -----------------------------------------------------------------------------
     */

    // Display Conditions Interface Initialization: Header
    $(document).on('click', '.tahefobu-edit-conditions-button', function () {
        const postId = $(this).data('post-id');
        const conditions = $(this).data('conditions');
        
        $('#tahefobu_conditions_post_id').val(postId);
        if (conditions) {
            $('#tahefobu_edit_display_targets').val(conditions.display_targets || []);
        }
        $('#tahefobu-conditions-modal').fadeIn();
    });

    // Display Conditions Interface Initialization: Footer
    $(document).on('click', '.tahefobu-footer-edit-conditions-button', function () {
        const postId = $(this).data('post-id');
        $('#tahefobu_footer_conditions_post_id').val(postId);
        
        $.post(ajaxurl, {
            action: 'tahefobu_get_footer_conditions_popup',
            post_id: postId,
            _ajax_nonce: globalNonce
        }, function (response) {
            if (response.success) {
                $('#tahefobu_footer_edit_display_targets').val(response.data.targets || response.data.display_targets || []);
                $('#tahefobu-footer-conditions-modal').fadeIn();
            }
        });
    });


    /**
     * -----------------------------------------------------------------------------
     * [5] DISPLAY CONDITIONS: DATABASE PERSISTENCE PIPELINE
     * -----------------------------------------------------------------------------
     */

    // Condition Safe-saving Pipeline: Header
    $('#tahefobu-save-condition-edit').on('click', function () {
        const $button = $(this);
        const postId = $('#tahefobu_conditions_post_id').val();
        const displayTargets = $('#tahefobu_edit_display_targets').val() || [];

        $button.prop('disabled', true).text('Saving...');

        $.post(ajaxurl, {
            action: 'tahefobu_save_header_conditions',
            post_id: postId,
            display_targets: displayTargets,
            _ajax_nonce: globalNonce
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
            } else {
                alert('Error saving header conditions.');
                $button.prop('disabled', false).text('Update');
            }
        });
    });

    // Condition Safe-saving Pipeline: Footer
    $('#tahefobu-save-footer-condition-edit').on('click', function () {
        const $button = $(this);
        const postId = $('#tahefobu_footer_conditions_post_id').val();
        const displayTargets = $('#tahefobu_footer_edit_display_targets').val() || [];

        $button.prop('disabled', true).text('Saving...');

        $.post(ajaxurl, {
            action: 'tahefobu_save_footer_conditions',
            post_id: postId,
            display_targets: displayTargets,
            _ajax_nonce: globalNonce
        }, function (response) {
            if (response.success) {
                $('#tahefobu-footer-conditions-modal').fadeOut();
                location.reload();
            } else {
                alert('Error saving footer conditions.');
                $button.prop('disabled', false).text('Update');
            }
        });
    });

});