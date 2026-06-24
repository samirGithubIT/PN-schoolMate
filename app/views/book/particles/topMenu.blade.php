<ul class='nav nav-pills'>
	<li><a href="{{ URL::route('student.admission.index') }}"><i class='fa fa-graduation-cap'></i><br>Student</a></li>
	<li><a href="{{ URL::route('hrm.department.index') }}"><i class='fa fa-group'></i><br>HRM</a></li>
	<li><a href="{{ URL::route('attendance.dailypresent.index') }}"><i class='fa fa-calendar'></i><br>Attendance</a></li>
	<li><a href="{{ URL::route('exam.mark.index') }}"><i class='fa fa-list-alt'></i><br>Exam</a></li>
	<li><a href="{{ URL::route('studentfee.paymentitle.index') }}"><i class='fa fa-files-o'></i><br>Student Fee</a></li>	
	<li><a href="{{ URL::route('notice.index') }}"><i class='fa fa-table'></i><br>Notice Board</a></li>
	<li><a href="{{ URL::route('syllabus.index') }}"><i class='fa fa-book'></i><br>Syllabus</a></li>
	<li><a href="{{ URL::route('book.index') }}" class='active'><i class='fa fa-book'></i><br>Book</a></li>
	<li><a href="{{ URL::route('library.material.index') }}"><i class='fa fa-institution'></i><br>Library</a><li>
	<li><a href="{{ URL::route('inventory.inventory_item.index') }}"><i class='fa fa-cube'></i><br>Inventory</a></li>
	<li><a href="{{ URL::route('messaging.smstemplate.index') }}"><i class='fa fa-envelope'></i><br>Messaging</a></li>
	<li><a href="{{ URL::route('setting.class.index') }}"><i class='fa fa-cog'></i><br>Settings</a></li>
</ul>