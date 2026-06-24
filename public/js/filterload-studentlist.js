$(document).ready(function() {

    $('#classe_id').on('change', function() {

        $('.loaderImage').show();

        var classe_id = $(this).val();

        var section_content = $('#section_content').empty();

        $('<option/>', {
            value:'',
            text:'Select section'
        }).appendTo(section_content);   

        if(classe_id == '') {

            $('.loaderImage').hide();

            var department_content = $('#department_content').empty();

            $('<option/>', {
                value:'',
                text:'Select department'
            }).appendTo(department_content); 

             var exam_content = $('#exam_content').empty();            

            $('<option/>', {
                value:'',
                text:'Select Exam'
            }).appendTo(exam_content); 
            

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

                     var exam_content = $('#exam_content').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select Exam'
                    }).appendTo(exam_content); 

                    var totalExams = 0;

                    for(var noOfExams in response.exams) {
                        ++totalExams;
                    }    

                    $.each(response.exams, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(exam_content);
                    });   

                    if(totalExams > 1) {
                        $('<option/>', {
                            value:0,
                            text:'All exams'
                        }).appendTo(exam_content); 
                    }          
 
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

        }         

    });     

}); 