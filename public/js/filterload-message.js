$(document).ready(function() {

    $('#smstemplate').on('change', function() {

        $('.loaderImage').show();

        var smstemplate = $(this).val();

        if(smstemplate == '') {

            $('.loaderImage').hide();

            $('#message').val('');

        }          

        if(smstemplate != '') {
            $.get('filterload-message/'+$(this).val(), function(response) {
                if(response.success)
                {

                    $('.loaderImage').hide();

                    $('#message').val(response.message);

                }
            }, 'json'); 
        }

    });

}); 