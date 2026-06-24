@extends('account.layouts.default')
@section('content')
	<div class='pnl pnl-white'>
		<p>

		</p>
		{{-- <h5 style="text-align: right;color: green;">Showing {{$category_all->getFrom()}} to  {{$category_all->getTo()}} of {{$category_all->getTotal()}}</h5> --}}
        
        <p>Expenses Details:</p>
        <table class='table table-bordered'>
			<tr>
				<th>SL</th>
				<th>Chart of account</th>
				<th>Particulars</th>
				<th>Amount</th>
			</tr>
			<?php
            $i=1;
            $total=0;	
			?>
			@foreach($expenses_details as $expenses_detail)
				<tr>
					<td>{{$i++}}</td>
					<td>{{ $expenses_detail->coa->name }}</td>
					<td>{{ $expenses_detail->particulars_des }}</td>
                    <td>{{ $expenses_detail->amount }}</td>
                    <?php
                    $total+=$expenses_detail->amount;	
                    ?>
				</tr>
            @endforeach
                <tr>
                    <td colspan="3" style="text-align:center">Total</td>
                    <td>{{$total}}</td>
                </tr>

		</table>	

    </div>

        {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}
@stop