@extends('student.admitcard.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Admitcard Generate</h4>
        </div>

        <div class='div-type-a'>
        	<p>Admit Cards are successfully generated!</p>
            
            {{ Form::open(['route' => 'pdf.admit.generate', 'method' => 'post']) }}
        		{{ Form::hidden('master_content', $master_content) }}
                {{ Form::hidden('exam_id', $exam_id) }}
                {{ Form::hidden('classe_id', $classe_id) }}
        		{{ Form::submit('Download', ['class' => 'btn btn-primary']) }}
        	{{ Form::close() }}
        </div>	

	</div> <!-- end pnl -->

@stop