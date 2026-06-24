$(document).ready(function() {

    $('#classe').on('change', function() {

        $('.loaderImage').show();        

        var classe = $(this).val();

        var subject_content = $('#subject_content').empty();
        var section_content = $('#section_content').empty();

        $('<option/>', {
            value:'',
            text:'Select subject'
        }).appendTo(subject_content); 

        $('<option/>', {
            value:'',
            text:'Select section'
        }).appendTo(section_content);         

        if(classe == '') {

            $('.loaderImage').hide();            

            var department_content = $('#department_content').empty();

            $('<option/>', {
                value:'',
                text:'Select department'
            }).appendTo(department_content); 

            var exam_content = $('#exam_content').empty();

            $('<option/>', {
                value:'',
                text:'Select exam'
            }).appendTo(exam_content);               

        }          

        if(classe != '') {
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

                    var exam_content = $('#exam_content').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select exam'
                    }).appendTo(exam_content);    

                    $.each(response.exams, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(exam_content);
                    });                

                }
            }, 'json'); 
        }

    });

    $('#department_content').on('change', function() {

        $('.loaderImage').show();        

        if($(this).val() != '') {
            $.get('filterload-b/'+$('#classe').val()+'/'+$(this).val(), function(response) {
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

                    var subject_content = $('#subject_content').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select subject'
                    }).appendTo(subject_content);    

                    $.each(response.subjects, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(subject_content);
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

            var subject_content = $('#subject_content').empty();

            $('<option/>', {
                value:'',
                text:'Select subject'
            }).appendTo(subject_content);        
        }         

    });    

});