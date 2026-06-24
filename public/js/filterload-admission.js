$(document).ready(function() {

    $('#classe_id').on('change', function() {

        $('.loaderImage').show();

        var classe_id = $(this).val();

        var section_content = $('#section_content').empty();

        $('<option/>', {
            value:'',
            text:'Select section'
        }).appendTo(section_content);   

        var shift_content = $('#shift_content').empty();            

        $('<option/>', {
            value:'',
            text:'Select shift'
        }).appendTo(shift_content);         

        var fourth_subject = $('#fourth_subject').empty();

        $('<option/>', {
            value:'',
            text:'Select fourth subject'
        }).appendTo(fourth_subject);         

        if(classe_id == '') {

            $('.loaderImage').hide();

            var department_content = $('#department_content').empty();

            $('<option/>', {
                value:'',
                text:'Select department'
            }).appendTo(department_content); 

        }          

        if(classe_id != '') {
            $.get('filterload/'+$(this).val(), function(response) {
                if(response.success)
                {

                    $('.loaderImage').hide();

                    var department_content = $('#department_content').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select department'
                    }).appendTo(department_content);    

                    $.each(response.departments, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(department_content);
                    });
 
                }
            }, 'json'); 
        }

    });

    $('#department_content').on('change', function() {

         $('.loaderImage').show();

        if($(this).val() != '') {
            $.get('filterload-class-dept/'+$('#classe_id').val()+'/'+$(this).val(), function(response) {
                if(response.success)
                {

                    $('.loaderImage').hide();

                   var section_content = $('#section_content').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select section'
                    }).appendTo(section_content); 

                    $.each(response.sections, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(section_content);
                    });

                    var shift_content = $('#shift_content').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select shift'
                    }).appendTo(shift_content);    

                    $.each(response.shifts, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(shift_content);
                    });                

                    var fourth_subject = $('#fourth_subject').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select fourth subject'
                    }).appendTo(fourth_subject);    

                    $.each(response.subjects, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(fourth_subject);
                    });

                }
            }, 'json');   
        }   

        if($(this).val() == '') {  

            $('.loaderImage').hide();

           var section_content = $('#section_content').empty();

            $('<option/>', {
                value:'',
                text:'Select section'
            }).appendTo(section_content); 

            var shift_content = $('#shift_content').empty();

            $('<option/>', {
                value:'',
                text:'Select shift'
            }).appendTo(shift_content);              

            var fourth_subject = $('#fourth_subject').empty();

            $('<option/>', {
                value:'',
                text:'Select fourth subject'
            }).appendTo(fourth_subject);  

        }         

    });     

}); 