@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Generate Salary</h4>
        </div>

		<div class='search-filter'>
			<form class="form-horizontal form-type-a" action="{{route('hrm.salary.store')}}" method="post">
			<input type="hidden" name="_token" value="{{ csrf_token() }}">
				<div class="form-group">
                  <div class="col-md-2 col-sm-2 col-xs-12">
				  	<select class="form-control" name="year" required="required">
                      <option value="">Select Year</option>
                      <option value="2020">2020</option>
                      <option value="2021">2021</option>
                      <option value="2022">2022</option>
                      <option value="2023">2023</option>
                      <option value="2024">2024</option>
                      <option value="2025">2025</option>
                     
                    </select>
                  </div>
                  <div class="col-md-2 col-sm-2 col-xs-12">
                    <select class="form-control" name="month" required="required">
                      <option value="">Select Month</option>
                      <option value="January">January</option>
                      <option value="February">February</option>
                      <option value="March">March</option>
                      <option value="April">April</option>
                      <option value="May">May</option>
                      <option value="June">June</option>
                      <option value="July">July</option>
                      <option value="August">August</option>
                      <option value="September">September</option>
                      <option value="October">October</option>
                      <option value="November">November</option>
                      <option value="December">December</option>
                    </select>
                  </div>



                  
                  

                  
                  <div class="col-md-2 col-sm-2 col-xs-12">
                    <input type="date" class="form-control" name="date" required="required" placeholder="Enter Date">
                  </div>

                  <div class="col-md-2 col-sm-2 col-xs-12">
		            <button type="submit" class="btn btn-primary">Generate Salary</button>
		          </div>
                </div>
			

			</form>
		</div> <!-- end serach-filter -->

		<br /><br /><br />		

		<table class="table table-bordered">
			<tbody>
				<tr>
					<th>SL. No.</th>
					<th>Salary Month</th>
					<th>Generation Date</th>
					<th>Total Amount</th>
					<th>View</th>
					<th colspan="1">Download</th>
					{{-- <th>Edit</th> --}}
					<th>Delete</th>
				</tr>
				<?php $i = 1; ?>
				@if(isset($salaries))
				@foreach ($salaries as $item)
				
				<tr class="">
					<td>{{$i}}</td>
					<td>{{$item->month}}, {{$item->year}}</td>
					<td>{{$item->date}}</td>
					<td>{{$item->total_amount}}</td>
					<td><a href="{{ URL::route('hrm.salary.show', ['salary_id'=>$item->id]) }}" class="edt"><i class="fa fa-eye"></i></a></td>	
					<td><a href="{{ URL::route('hrm.salary.download', ['salary_id'=>$item->id]) }}" title="salary sheet details" class="edt"><i class="fa fa-download"></i></a></td>	
					
					{{-- <td><a href="{{asset('pdf/letter.pdf')}}" download title="letter" class="edt"><i class="fa fa-download"></i></a></td>	
					<td><a href="{{asset('pdf/letter2.pdf')}}" download title="letter2" class="edt"><i class="fa fa-download"></i></a></td>	
					<td><a href="{{asset('pdf/letter3.pdf')}}" download title="letter3" class="edt"><i class="fa fa-download"></i></a></td>	 --}}
					{{-- <td><a href="{{URL::route('hrm.salary.letter1',$item->id)}}" title="letter1" class="edt"><i class="fa fa-download"></i></a></td>	
					<td><a href="{{URL::route('hrm.salary.letter2',$item->id)}}" title="letter2" class="edt"><i class="fa fa-download"></i></a></td>	
					<td><a href="{{URL::route('hrm.salary.letter3',$item->id)}}" title="letter3" class="edt"><i class="fa fa-download"></i></a></td> --}}	
					{{-- <td><a href="{{ URL::route('hrm.employee.edit', $item->id) }}" class="edt"><i class="fa fa-pencil"></i></a></td>	 --}}
					<td>
						<form class="delete" action="{{ route('hrm.salary.destroy', ['id'=>$item->id])}}" method="post">
							<input type="hidden" name="_token" value="{{ csrf_token() }}">
						
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						</form>
					</td>
				</tr>
				<?php $i++; ?>
				@endforeach
				@endif

			</tbody>
		</table>
	</div> <!-- end pnl -->
@stop