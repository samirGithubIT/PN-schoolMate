<?php

  if($config_merit->classe->meritlist == 1) :
    $based = 'Mark Based';
  elseif($config_merit->classe->meritlist == 2) :
    $based = 'GPA Based';
  else :
    $based = 'Mark Based';
  endif;

  if($config_merit->exam_id != 0) :
    $exam_name = $config_merit->exam->name . " Exam";
  endif;

  if($config_merit->exam_id == 0) :
    $exam_name = "Final Exam";
  endif;

  $school = School::whereId(Session::get('school_id'))->first();
  $logo_path = ltrim($school->logo, '/');
  $school_logo = "<img src='" . $logo_path . "' class='logo'/>";

  $merit_content = "<table border='1' cellspacing='0' cellpadding='5'>";

  $merit_content .= "<caption>". $school_logo . $school->name."<br/>" .
                  "Class:".$config_merit->classe->name.
                  ", Group: " . $config_merit->department->name .
                  ", Section: " . $config_merit->section->name . "<br/>" .
                  $exam_name . " Merit List (" . $based . ") - " . 
                  $config_merit->academic_year . "</caption>";

  $merit_content .= "<tr>
                    <th>Merit</th>
                    <th>Name</th>
                    <th>Roll</th>
                    <th>Total Mark</th>
                    <th>GPA</th>
                    <th>Status</th>
                  </tr>" ;
?>

@extends('exam.layouts.default')

@section('content')

  @include('exam.meritlist.particles.subMenu')

  <div id='section-meritlist-div' class='pnl pnl-white'>

    <table id='section-meritlist' class='table table-bordered input-mark'>

      <caption>
        {{ link_to_route('exam.meritlist.index', '&larr;', ['page' => $page], ['class' => 'back']) }}
        Class <span>{{ $config_merit->classe->name }}</span> 
        Group <span>{{ $config_merit->department->name }}</span> 
        Section <span>{{ $config_merit->section->name }}</span> 
        Exam 
        <span>{{ $exam_name . ' Merit List (' . $based . ') - ' . $config_merit->academic_year }}</span> 
      </caption>

      <tr>
        <th>Merit</th>
        <th>Name</th>
        <th>Roll</th>
        <th>Total Mark</th>
        <th>GPA</th>
        <th>Status</th>
      </tr>

      <?php $position = 0; $counter = 0;?>
      @foreach($merits as $merit)

      <?php $counter++; 
      $guardian = "<p class='guardian'><strong>Guardian</strong></p>";
      $class_teacher = "<p class='class-teacher'><strong>Class Teacher</strong></p>";
      $headmaster = "<p class='headmaster'><strong>" . $school->highest_post . "</strong></p>";
      $powered_by = "<p class='power_by'>Powered by: raj IT Solutions Ltd. (An ISO 9001:2015 Certified Company).</p>";
      ?>
        <tr>
          <td>{{ ++$position }}</td>
          <td style='text-align: left'>{{ $merit->academicinfo->student->name }}</td>
          <td>{{ $merit->academicinfo->roll }}</td>
          <td>{{ round($merit->total_mark) }}</td>
          <td>{{ $merit->gpa }}</td>
          <td>
            @if($merit->pass == 1)
              Pass
            @elseif($merit->pass == 0)
              Fail
            @else   
              -
            @endif
          </td> 
        </tr>

        <?php
          $merit_content .= "<tr><td>" . $position . "</td>" .
                    "<td style='text-align: left'>" . $merit->academicinfo->student->name . "</td>" .
                    "<td>" . $merit->academicinfo->roll . "</td>" .
                    "<td>" . round($merit->total_mark) . "</td>" .
                    "<td>" . $merit->gpa . "</td><td>";

          if($merit->pass == 1) :
            $merit_content .= "Pass";
          elseif($merit->pass == 0) :
            $merit_content .= "Fail";
          else :    
            $merit_content .= "-";
          endif;

          if($counter%32 == 0)
            $merit_content .= "</td></tr></table><div class='page-break'></div><table border='1' cellspacing='0' cellpadding='5'>".$guardian . $class_teacher . $headmaster . $powered_by;
          else
            $merit_content .= "</td></tr>".$guardian . $class_teacher . $headmaster . $powered_by;
        ?>
      @endforeach
    </table>

    <?php $merit_content .= "</table>"; ?>

    {{ Form::open(['route' => 'pdf.meritlist', 'method' => 'post','id' => 'download-merit']) }}
      {{ Form::hidden('merit_content', $merit_content) }}
      {{ Form::submit('Download', ['class' => 'btn btn-primary']) }}
    {{ Form::close() }}

  </div> <!-- end panel -->

@stop