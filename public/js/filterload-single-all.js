$(document).ready(function() {

    $('#classId').on('change', function() {

        $('.loaderImage').show();        

        var classId = $(this).val();

        var section_content = $('#section_content').empty();

        $('<option/>', {
            value:'',
            text:'Select section'
        }).appendTo(section_content); 

        if(classId == '') {

            $('.loaderImage').hide();            

            var deptCont = $('#deptCont').empty();

            $('<option/>', {
                value:'',
                text:'Select department'
            }).appendTo(deptCont); 

            var exam_content = $('#exam_content').empty();            

            $('<option/>', {
                value:'',
                text:'Select exam'
            }).appendTo(exam_content);               

        }          

        if(classId != '') {
            $.get('filterload/'+$(this).val(), function(response) {
                if(response.success)
                {

                    $('.loaderImage').hide();

                    var deptCont = $('#deptCont').empty();

                    $('<option/>', {
                        value:'',
                        text:'Select department'
                    }).appendTo(deptCont);    

                    $.each(response.departments, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(deptCont);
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

    $('#deptCont').on('change', function() {

        $('.loaderImage').show();        

        if($(this).val() != '') {
            $.get('filterload-b/'+$('#classId').val()+'/'+$(this).val(), function(response) {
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