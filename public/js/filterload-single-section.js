$(document).ready(function() {

    $('#classeId').on('change', function() {

        $('.loaderImage').show();        

        var classeId = $(this).val();

        var section_content = $('#section_content').empty();

        $('<option/>', {
            value:'',
            text:'Select section'
        }).appendTo(section_content); 

        if(classeId == '') {

            $('.loaderImage').hide();            

            var deptId = $('#deptId').empty();

            $('<option/>', {
                value:'',
                text:'Select department'
            }).appendTo(deptId); 

            var exam_content = $('#exam_content').empty();            

            $('<option/>', {
                value:'',
                text:'Select exam'
            }).appendTo(exam_content);               

        }          

        if(classeId != '') {
            $.get('filterload/'+$(this).val(), function(response) {
                if(response.success)
                {

                    $('.loaderImage').hide();

                    var deptId = $('#deptId').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select department'
                    }).appendTo(deptId);    

                    $.each(response.departments, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(deptId);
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

    $('#deptId').on('change', function() {

        $('.loaderImage').show();        

        if($(this).val() != '') {
            $.get('filterload-b/'+$('#classeId').val()+'/'+$(this).val(), function(response) {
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