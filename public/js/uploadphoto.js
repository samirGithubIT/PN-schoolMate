function uploadPhoto(id) {

	var photouploadId = 'photoupload' + id;
	var photoupload = document.getElementById(photouploadId);
	var request = new XMLHttpRequest();

	photoupload.addEventListener('submit', function(e){
		e.preventDefault();
		var formdata = new FormData(photoupload);

		request.open('post', '/single/upload');
		request.addEventListener('load', transferComplete);
		request.send(formdata);
	});

}	

function transferComplete(data) {

	response = JSON.parse(data.target.responseText);
	if(response.success == true) {
		$('#' + response.academicinfo_id).attr('src', response.db_path);
		$('.success_msg').show().delay(10000).fadeOut();
	} else {
		$('.error_msg_b').show().delay(10000).fadeOut();
	}

}	