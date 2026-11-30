$(function () {
    $('#load-demo').on('click', function () {
        const button = $(this);
        const output = $('#ajax-output');
        button.prop('disabled', true);
        output.text(document.documentElement.lang === 'bn' ? 'নোট আনা হচ্ছে…' : 'Loading local note…');

        $.ajax({
            url: button.data('endpoint'),
            method: 'GET',
            dataType: 'json',
            cache: false
        }).done(function (data) {
            output.attr('data-en', data.note).attr('data-bn', data.note_bn);
            output.text(document.documentElement.lang === 'bn' ? data.note_bn : data.note);
        }).fail(function () {
            const english = 'Could not load the local note. Log in again and retry.';
            const bangla = 'স্থানীয় নোটটি আনা যায়নি। আবার লগ ইন করে চেষ্টা করুন।';
            output.attr('data-en', english).attr('data-bn', bangla);
            output.text(document.documentElement.lang === 'bn' ? bangla : english);
        }).always(function () {
            button.prop('disabled', false);
        });
    });
});
