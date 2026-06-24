@extends('exam.layouts.default')

@section('content')

  @include('exam.meritlist.particles.subMenu')

  <div class='pnl pnl-white'>

    <p>
	{{-- <a href="{{ URL::route('exam.meritlist.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Generate Merit List</a>
      <a href="{{ URL::route('exam.newmeritlist.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Generate Merit List New</a> --}}
    </p>

    <div class='search-filter'>
      {{ Form::open(['route' => 'exam.meritlist.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

        {{ Form::select('academic_year', $year_lists, NULL, ['class' => 'form-control']) }}

        {{ Form::select('exam_id', $exam_lists, NULL, ['class' => 'form-control']) }}

        {{ Form::select('classe_id', $class_lists, NULL, ['class' => 'form-control']) }}

        {{ Form::select('department_id', $department_lists, NULL, ['class' => 'form-control']) }}

        {{ Form::select('section_id', $section_lists, NULL, ['class' => 'form-control']) }}

        {{ Form::submit('Search', ['class' => 'btn btn-default']) }}

      {{ Form::close() }}
    </div> <!-- end serach-filter -->     

    <table class='table table-bordered'>

      <tr>
        <th>Academic Year</th>  
        <th>Exam</th>           
        <th>Class</th>
        <th>Department</th>
        <th>Section</th>
        <th>Total Student</th>
        <th>Pass</th>
        <th>Fail</th>       
        <th>View</th>
        <th>Delete</th>
      </tr>

      @foreach($config_meritlists as $config_meritlist)

        <tr class="{{ Esm::updatedRow('id', $config_meritlist->id) }}">
          <td>{{ $config_meritlist->academic_year }}</td>
          <td>
            @if($config_meritlist->exam_id != 0)
              {{ $config_meritlist->exam->name }}
            @endif
            
            @if($config_meritlist->exam_id == 0)
              All Exams
            @endif
          </td>         
          <td>{{ $config_meritlist->classe->name }}</td>
          <td>{{ $config_meritlist->department->name }}</td>
          <td>{{ $config_meritlist->section->name }}</td>
          <td>{{ Merit::whereConfigmerit_id($config_meritlist->id)->count() }}</td>
          <td>{{ Merit::whereConfigmerit_id($config_meritlist->id)->wherePass(1)->count() }}</td>
          <td>{{ Merit::whereConfigmerit_id($config_meritlist->id)->wherePass(0)->count() }}</td>
          <td><a href="{{ URL::route('exam.newmeritlist.showold', $config_meritlist->id) }}" class='edt'><i class='fa fa-external-link'></i></a></td>         
          <td>
            {{ Form::open(['route' => ['exam.meritlist.destroy', $config_meritlist->id], 'method' => 'delete', 'class' => 'delete']) }}
              {{ Form::hidden('id', $config_meritlist->id) }}
              <button type='submit' class='del'><i class='fa fa-trash'></i></button>
            {{ Form::close() }}
          </td>
        </tr> 

      @endforeach

    </table>

    <div>
      <nav>
        {{ $config_meritlists->links() }}
      </nav>
    </div>  

  </div> <!-- end panel -->

@stop