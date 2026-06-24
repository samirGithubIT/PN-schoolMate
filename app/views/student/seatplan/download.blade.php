<html>
<head>
<title>seat plan</title>

<style>
    *{
        box-sizing: border-box;
        margin:0;
        padding:0;
    }

body {font-size-adjust:none;}
table{
border-collapse:collapse;
width:100%;


}
table,td{
    border:1px solid;
    text-align:center;
    
}
.main-table tr td{
    font-size: 30px !important;
}
td{
    padding:5px;
}

.top_table{
    border: none;
}
.top_table tr td{
    border: none;
    text-align: left;
    padding: 2px;
    font-size: 30px !important;
}

p{
    margin:0;
    padding:0;
}

html{
    font-size:12px;
}


</style>
</head>

<body>

<table style="width: 100%; table-layout: fixed; border-collapse: separate; border-spacing: 25px 30px; " cellpadding="0" cellspacing="0">
    <tbody>
        @foreach($academic_infos->chunk(2) as $chunk)

            <tr style="page-break-inside: avoid;">

                @foreach($chunk as $academic_info)

                    <?php
                        $photo_path = '';
                        if (isset($academic_info->student->photo->photo)):
                            $photo_path = ltrim($academic_info->student->photo->photo, '/');
                        endif;
                    ?>

                    <td style="width: 50%; vertical-align: top; padding: 15px;">

                        <div style="border: 2px solid #000; padding: 25px 20px; min-height: 160px; box-sizing: border-box; background: #fff;">
                            
                            <div style="text-align: center; border:none; font-weight: bold; font-size: 20px; padding-bottom: 12px; margin-bottom: 15px; border-bottom: 1.5px solid #000;">
                                {{$exam_name}} - {{$academic_year}}
                            </div>

                            <table style="width: 100%; border-collapse: collapse; border:none; margin-top:15px;" cellpadding="0" cellspacing="0">
                                <tr>

                                    <td style="width: 75px; vertical-align: top; padding: 0; text-align: left; border:none;">
                                        <div style="width: 65px; height: 80px;">
                                            @if(!empty($photo_path))
                                                <img src="{{ $photo_path }}" style="width: 65px; height: 80px; border: 1.5px solid #333; object-fit: cover;" alt="Photo">
                                            @else
                                                <div style="width: 65px; height: 80px; border: 1.5px solid #333; background: #eee;"></div>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <td style="vertical-align: top; padding-left: 15px; text-align: left; border:none;">
                                        <div style="line-height: 28px; font-size: 14px;">
                                            <p style="margin: 0 0 10px 0; color: #000;">
                                                <span style="font-weight: bold;">Name:</span> {{$academic_info->student->name}}
                                            </p>
                                            <p style="margin: 0 0 10px 0; color: #000;">
                                                <span style="font-weight: bold;">Class:</span> {{$academic_info->classe->name}}
                                            </p>
                                            <p style="margin: 0 0 10px 0; color: #000;">
                                                <span style="font-weight: bold;">Section:</span> {{$academic_info->section->name}}
                                            </p>
                                            <p style="margin: 0; color: #000;">
                                                <span style="font-weight: bold;">Roll:</span> {{$academic_info->roll}}
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            
                        </div>
                    </td>
                @endforeach

                @if(count($chunk) == 1)
                    <td style="width: 50%; padding: 0;"></td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>
	
</body>
</html>