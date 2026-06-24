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

            var dept_content = $('#dept_content').empty();

            $('<option/>', {
                value:'',
                text:'Select department'
            }).appendTo(dept_content); 

            var exam_content = $('#exam_content').empty();            

            $('<option/>', {
                value:'',
                text:'Select exam'
            }).appendTo(exam_content);               

        }          

        if(classe_id != '') {
            $.get('filterload/'+$(this).val(), function(response) {
                if(response.success)
                {

                    $('.loaderImage').hide();

                    var dept_content = $('#dept_content').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select department'
                    }).appendTo(dept_content);    

                    $.each(response.departments, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(dept_content);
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

    $('#dept_content').on('change', function() {

        $('.loaderImage').show();        

        if($(this).val() != '') {
            $.get('filterload-b/'+$('#classe_id').val()+'/'+$(this).val(), function(response) {
                if(response.success)
                {

                    $('.loaderImage').hide();

                    var section_content = $('#section_content').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select section'
                    }).appendTo(section_content);  

                    var totalSections = 0;

                    for(var noOfSections in response.sections) {
                        ++totalSections;
                    }                      

                    $.each(response.sections, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(section_content);
                    });

                    if(totalSections > 1) {
                        $('<option/>', {
                            value:'',
                            text:'All sections'
                        }).appendTo(section_content);
                    }
                    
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