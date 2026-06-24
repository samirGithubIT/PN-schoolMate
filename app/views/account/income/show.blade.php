@extends('account.layouts.default')
@section('content')
	<div class='pnl pnl-white'>
		<p>

		</p>
		{{-- <h5 style="text-align: right;color: green;">Showing {{$category_all->getFrom()}} to  {{$category_all->getTo()}} of {{$category_all->getTotal()}}</h5> --}}
        
        <p>Income Details:</p>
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
			@foreach($income_details as $income_detail)
				<tr>
					<td>{{$i++}}</td>
					<td>{{ $income_detail->coa->name }}</td>
					<td>{{ $income_detail->particulars_des }}</td>
                    <td>{{ $income_detail->amount }}</td>
                    <?php
                    $total+=$income_detail->amount;	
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