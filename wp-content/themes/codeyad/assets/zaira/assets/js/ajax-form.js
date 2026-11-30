
jQuery(function ($) {

    $('#contact-form').on('submit', function (e) {

        e.preventDefault();

        const form = $(this);
        const button = form.find('button[type="submit"]');
        const messageBox = form.find('.form-message');

        const originalText = button.text();

        $.ajax({
            url: cyContactAjax.ajax_url,
            type: 'POST',
            dataType: 'json',

            data: form.serialize() + '&action=cy_submit_message',

            beforeSend: function () {

                button.prop('disabled', true);
                button.text('در حال ارسال...');

                messageBox
                    .removeClass('success error')
                    .text('');
            },

            success: function (response) {

                if (response.success) {

                    messageBox
                        .removeClass('error')
                        .addClass('success')
                        .text(response.data.message);

                    form[0].reset();

                } else {

                    messageBox
                        .removeClass('success')
                        .addClass('error')
                        .text(response.data.message);
                }
            },

            error: function (xhr) {

                const response = xhr.responseJSON;

                const errorMessage = response?.data?.message
                    || 'خطایی در ارسال اطلاعات رخ داد.';

                messageBox
                    .removeClass('success')
                    .addClass('error')
                    .text(errorMessage);
            },

            complete: function () {

                button.prop('disabled', false);
                button.text(originalText);
            }
        });

    });

});
