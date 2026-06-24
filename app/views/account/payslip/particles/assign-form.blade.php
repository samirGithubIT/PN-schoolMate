<table class="table">
    <thead>
        <tr>
            <th>Checkbox</th>
            <th>Sector</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        {{ Form::hidden('payslip_id', $payslip->id, ['class' => 'form-control']) }}

        @foreach ($sectors as $sector)
        <?php
            $countSector=AccountPayslipAccountSector::where('account_payslip_id',$payslip->id)->where('account_sector_id',$sector->id)->first();
        ?>
        <tr>
            <td>
                {{ Form::checkbox('sector[]'.$sector->id, $sector->id, count($countSector)>0?true:false)}}
            </td>
            <td>{{$sector->name}}</td>
            <td>
                {{ Form::text('amount_'.$sector->id, isset($countSector->amount)?$countSector->amount:'', ['class' => 'form-control']) }}
            </td>
        </tr>
            
        @endforeach
    
    </tbody>
</table>

<div class='form-group' style="margin-top:20px">
	<div class='col-sm-12'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary pull-right']) }}
	</div>
</div> <!-- end form-group -->   