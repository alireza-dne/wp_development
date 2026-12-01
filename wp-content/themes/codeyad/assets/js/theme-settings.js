
jQuery(function ($) {

    'use strict';

    // انتخاب لوگو از کتابخانه رسانه وردپرس
    let mediaFrame;

    $('#cy-select-logo').on('click', function (e) {

        e.preventDefault();

        if (mediaFrame) {
            mediaFrame.open();
            return;
        }

        mediaFrame = wp.media({
            title: 'انتخاب لوگوی قالب',
            button: {
                text: 'انتخاب این لوگو'
            },
            multiple: false,
            library: {
                type: 'image'
            }
        });

        mediaFrame.on('select', function () {

            const attachment = mediaFrame
                .state()
                .get('selection')
                .first()
                .toJSON();

            $('#cy-theme-logo-id').val(attachment.id);

            const image = $('<img>', {
                src: attachment.url,
                alt: 'لوگوی قالب'
            }).css({
                maxWidth: '250px',
                maxHeight: '150px',
                objectFit: 'contain'
            });

            $('#cy-theme-logo-preview')
                .empty()
                .append(image);

        });

        mediaFrame.open();

    });


    // حذف لوگوی انتخاب شده
    $('#cy-remove-logo').on('click', function () {

        $('#cy-theme-logo-id').val(0);

        $('#cy-theme-logo-preview')
            .html('<span>هنوز لوگویی انتخاب نشده است.</span>');

    });


    // افزودن شبکه اجتماعی جدید
    $('#cy-add-social').on('click', function () {

        const container = $('#cy-social-rows');

        const template = $('#cy-social-row-template').html();

        let index = parseInt(
            container.attr('data-next-index'),
            10
        ) || 0;

        const newRow = template.replace(/__INDEX__/g, index);

        container.append(newRow);

        container.attr('data-next-index', index + 1);

    });


    // حذف شبکه اجتماعی
    $(document).on('click', '.cy-remove-social', function () {

        $(this).closest('.cy-social-row').remove();

    });

});
