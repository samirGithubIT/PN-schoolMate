/**
 * Global Ajax Setting
 */
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
}); 

/**
 * Preview image before upload
 */
function readURL(input, previewIndex) {

    if (input.files && input.files[0]) {
        var reader = new FileReader();
        previewIndex = previewIndex + 1;
        var previewId = 'preview' + previewIndex;
        reader.onload = function (e) {
            $('#' + previewId).attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }
}

$('.photo').change(function(){
    var index = $('.photo').index(this);
    readURL(this,index);
});

/**
 * Notification message & Update row
 */
$('.msg').show().delay(15000).fadeOut();
$('.error_msg').show().delay(15000).fadeOut();

setTimeout( function() { 
    $('.update_row').removeClass('update_row'); 
}, 15000 );

/**
 * Confirm Before Delete action taken
 */
$('.delete').click(function(event) {
    event.preventDefault();
    var r = confirm("Are you sure of taking the action?");
    if (r == true)   {  
       $(this).submit();
    }
});

/**
 * Configure DatePicker
 */
$('.datepicker').datepicker( {
    format: 'yyyy-mm-dd',
});

/**
 * Calculate Total Cost
 */
function calTotalCost() {

    var quantity = document.getElementById('quantity');
    var unitPrice = document.getElementById('unit-price');
    var totalCost = document.getElementById('total-cost');

    var quantityValue = quantity.value;
    var unitPriceValue = unitPrice.value;
    var outcomes = quantityValue * unitPriceValue;

    if(quantityValue != '' && unitPriceValue != '') {

        if(isNaN(outcomes)) {
            totalCost.value = '';        
        }
        else {
             totalCost.value = parseFloat(Math.round(outcomes * 100) / 100).toFixed(2);
        }

    }
    else {
        totalCost.value = '';          
    }

}

/**
* Check or Uncheck All
*/
function checkAll(ele) {

    var checkboxes = document.getElementsByTagName('input');
    var selectags = document.getElementsByTagName('select');  

    if (ele.checked) {

        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].type == 'checkbox') {
                checkboxes[i].checked = true;
            }

            if (checkboxes[i].type == 'text') {
                checkboxes[i].readOnly = false;
                checkboxes[i].disabled = false; // Disabled Uncheck Fields
            }     
        }

        for (var j = 0; j < selectags.length; j++) { 
            selectags[j].disabled = false;
        }  

    } else {

        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].type == 'checkbox') {
                checkboxes[i].checked = false;
            }

            if (checkboxes[i].type == 'text') {
                checkboxes[i].readOnly = true;
                checkboxes[i].disabled = true; // Disabled Uncheck Fields
                $(".payslipgenerate").removeAttr('disabled'); // For Payslip Generate
                $(".payslipgenerate").attr("readonly", false);
            }  
        }

        for (var j = 0; j < selectags.length; j++) { 
            selectags[j].disabled = true;
        }  

    }
    $(".igoreElm").removeAttr('disabled'); // For not disable element
    $(".igoreElm").attr("readonly", false);
              
}

function checkboxAll(ele) {

    var checkboxes = document.getElementsByTagName('input');

    if (ele.checked) {

        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].type == 'checkbox') {
                checkboxes[i].checked = true;
            }

            if (checkboxes[i].type == 'text') {
                checkboxes[i].readOnly = false;
            }     
        }
      
    } else {

        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].type == 'checkbox') {
                checkboxes[i].checked = false;
            }

            if (checkboxes[i].type == 'text') {
                checkboxes[i].readOnly = true;
            }  
        }

    }
    
}

/**
 * Checked then remove readonly
 */
$('.action-type-a').on('click', function () {
    if ($(this).prop('checked')) {
        $(this).parent().nextAll().find('input').prop('readOnly', false);
        $(this).parent().nextAll().find('input').prop('disabled', false);
        $(this).parent().nextAll().find('select').prop('disabled', false);        
    } else {
        $(this).parent().nextAll().find('input').prop('readOnly', true);
         $(this).parent().nextAll().find('input').prop('disabled', true);
          $(this).parent().nextAll().find('select').prop('disabled', true);       
    }
});

$('.action-type-a').change(function() {
    if ($(this).prop('checked')) {
        $(this).parent().nextAll().find('input').prop('readOnly', false);
         $(this).parent().nextAll().find('input').prop('disabled', false);
    } else {
        $(this).parent().nextAll().find('input').prop('readOnly', true);
         $(this).parent().nextAll().find('input').prop('disabled', true);
    }
});    

/**
 * Promotion Form
 */
$('#academicyear').on('change', function () {
    $('.academicyear').prop('value', $(this).val()); 
});  

$('#class').on('change', function () {
    $('.class').prop('value', $(this).val()); 
}); 

$('#department').on('change', function () {
    $('.department').prop('value', $(this).val()); 
}); 

$('#shift').on('change', function () {
    $('.shift').prop('value', $(this).val()); 
}); 

$('#section').on('change', function () {
    $('.section').prop('value', $(this).val()); 
}); 

$('#fourthsubject').on('change', function () {
    $('.fourthsubject').prop('value', $(this).val()); 
}); 

/**
 * Module Checked then Sub-Module all checked
 */
$('.module').on('click', function () {
    if ($(this).prop('checked')) {
        $(this).parent().nextAll().find('input').prop('checked', true);
        $(this).parent().nextAll().find('.opacity-cover').css('display', 'none');
    } else {
        $(this).parent().nextAll().find('input').prop('checked', false);
        $(this).parent().nextAll().find('.opacity-cover').css('display', 'block');        
    }
});

/**
 * Toggle compress & uncompress menu
 */
$(document).ready(function() {

    $('#minav').click(function(){

        $('#logo').removeClass('col-xs-4 col-sm-3 col-md-3 col-lg-2');    	
        $('#logo').addClass('col-xs-2 col-sm-2 col-md-1 col-lg-1');

        $('#side-nav').removeClass('col-xs-4 col-sm-3 col-md-3 col-lg-2');      
        $('#side-nav').addClass('col-xs-2 col-sm-2 col-md-1 col-lg-1');  

        $('#left-footer').removeClass('col-xs-4 col-sm-3 col-md-3 col-lg-2');       
        $('#left-footer').addClass('col-xs-2 col-sm-2 col-md-1 col-lg-1');              

        $('#top-nav').removeClass('col-xs-8 col-sm-9 col-md-9 col-lg-10');    	
        $('#top-nav').addClass('col-xs-10 col-sm-10 col-md-11 col-lg-11');

        $('#content').removeClass('col-xs-8 col-sm-9 col-md-9 col-lg-10');   	
        $('#content').addClass('col-xs-10 col-sm-10 col-md-11 col-lg-11');  

        $('#right-footer').removeClass('col-xs-8 col-sm-9 col-md-9 col-lg-10');   	
        $('#right-footer').addClass('col-xs-10 col-sm-10 col-md-11 col-lg-11');  

        $('#side-nav ul.nav li').addClass('custom');
        $('#side-nav ul.nav li a').addClass('custom');
        $('#side-nav ul.nav li a i').addClass('custom');        

        $('#l-link').text('ESM');
        $(this).hide(); 
        $('#maxnav').show();

    });

    $('#maxnav').click(function(){

        $('#logo').removeClass('col-xs-2 col-sm-2 col-md-1 col-lg-1');
        $('#logo').addClass('col-xs-4 col-sm-3 col-md-3 col-lg-2');

        $('#side-nav').removeClass('col-xs-2 col-sm-2 col-md-1 col-lg-1'); 
        $('#side-nav').addClass('col-xs-4 col-sm-3 col-md-3 col-lg-2');

        $('#left-footer').removeClass('col-xs-2 col-sm-2 col-md-1 col-lg-1');  
        $('#left-footer').addClass('col-xs-4 col-sm-3 col-md-3 col-lg-2');       

        $('#top-nav').removeClass('col-xs-10 col-sm-10 col-md-11 col-lg-11');  
        $('#top-nav').addClass('col-xs-8 col-sm-9 col-md-9 col-lg-10');  

        $('#content').removeClass('col-xs-10 col-sm-10 col-md-11 col-lg-11');  
        $('#content').addClass('col-xs-8 col-sm-9 col-md-9 col-lg-10');     

        $('#right-footer').removeClass('col-xs-10 col-sm-10 col-md-11 col-lg-11');  
        $('#right-footer').addClass('col-xs-8 col-sm-9 col-md-9 col-lg-10');

        $('#side-nav ul.nav li').removeClass('custom');
        $('#side-nav ul.nav li a').removeClass('custom');
        $('#side-nav ul.nav li a i').removeClass('custom');        

        $('#l-link').text('Easy SchoolMate');
        $(this).hide(); 
        $('#minav').show();

    });

});
$(document).ready(function() {
try
{
  $('#datatable').DataTable();
}
catch(err)
{
}
  
} );
/**
 * To adjust side-nav height
 */
var mainContent = document.getElementById('main-content');

var mcHeight = mainContent.clientHeight;
if(mcHeight < 550) {
    mcHeight = mcHeight + 100;
}
else {
    mcHeight = mcHeight + 20;    
}
var sideNav = document.getElementById('side-nav');
sideNav.style.minHeight = mcHeight + 'px';

var rightFooter = document.getElementById('right-footer');
var rfHeight = rightFooter.clientHeight;
var leftFooter = document.getElementById('left-footer');
leftFooter.style.minHeight = rfHeight + 'px';