$(document).ready(function() {

    $('#class_id').on('change', function() {

        $('.loaderImage').show();        

        var class_id = $(this).val();

        var section_content = $('#section_content').empty();

        $('<option/>', {
            value:'',
            text:'Select section'
        }).appendTo(section_content); 

        if(class_id == '') {

            $('.loaderImage').hide();            

            var deptContent = $('#deptContent').empty();

            $('<option/>', {
                value:'',
                text:'Select department'
            }).appendTo(deptContent); 

            var exam_content = $('#exam_content').empty();            

            $('<option/>', {
                value:'',
                text:'Select exam'
            }).appendTo(exam_content);               

        }          

        if(class_id != '') {
            $.get('filterload/'+$(this).val(), function(response) {
                if(response.success)
                {

                    $('.loaderImage').hide();

                    var deptContent = $('#deptContent').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select department'
                    }).appendTo(deptContent);    

                    $.each(response.departments, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(deptContent);
                    });

                    var exam_content = $('#exam_content').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select exam'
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

                    if(totalExams > 10) {
                        $('<option/>', {
                            value:0,
                            text:'All exams'
                        }).appendTo(exam_content); 
                    }                                   

                }
            }, 'json'); 
        }

    });

    $('#deptContent').on('change', function() {

        $('.loaderImage').show();        

        if($(this).val() != '') {
            $.get('filterload-b/'+$('#class_id').val()+'/'+$(this).val(), function(response) {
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

                    if(totalSections > 10) {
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