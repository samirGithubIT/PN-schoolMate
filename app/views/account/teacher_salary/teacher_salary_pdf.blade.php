<html>
    <head>
    <meta http-equiv="Content-Type" content="text/html;"/>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>Salary details PDF</title>
        <?php $url = asset('fonts/SolaimanLipi.ttf') ?>
        <style>

           /* @font-face {
                font-family: 'myfonts';
                src: url('/fonts/SolaimanLipi.ttf') format('truetype');
            

            }*/
      
            table{
                border-collapse: collapse;
                font-size:14px;
                text-align:center;
            }
            table th,td{
                padding:5px;
            }
            table, th, td
            {
                border: 1px solid;
            }

            
            /* @font-face {
                font-family: "kalpurush";
                font-style: normal;
                font-weight: normal;
                src: url('/fonts/SolaimanLipi.ttf') format('truetype');
            }*/
        
        </style>
    </head>
    <body>
        <?php
            $school = School::find(Session::get('school_id'));
        ?>
        <table style="border:0px; width:80%; margin:0 auto">
            <tbody>
                <tr>
                    <td rowspan="2" style="border:0;">
                        <img src="{{$school->logo}}" width="100px"  height="auto" />
                    </td>
                    <td style="border:0; font-size:24px;text-align:center">{{$school->name}}</td>
                </tr>
                <tr>
                    <td style="border:0; font-size:20px;text-align:center">{{$school->address}}</td>
                </tr>
            </tbody>
        </table>
        <hr>
       <h3 style="text-align:center">Details of {{$account_salary_generate->month}}, {{$account_salary_generate->year}} Salaries and allowances of regular teachers and ‍employees</h3>
        <table class="table" style="width:100%">
            <thead>
                <tr>
                    <th>SL.</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Account Number</th>
                    <th>Total</th>
                    <th>Comments</th>
                </tr>
            </thead>
                <?php 
                $i=1;
                //$total=0;
                $total=0;
                ?>
            <tbody>
                @foreach ($account_salary_generate_details as $account_salary_generate_detail)
                <tr>
                    <td>{{$i++}}</td>
                    <td>{{$account_salary_generate_detail->emp->full_name}}</td>
                    <td>{{$account_salary_generate_detail->emp->designationName->name}}</td>
                    <td>{{$account_salary_generate_detail->emp->account_number}}</td>
                    <td>{{$account_salary_generate_detail->salary_amount}}</td>
                    <td></td>
                    <?php $total+=$account_salary_generate_detail->salary_amount;?>
                    
                </tr>
                
                @endforeach
                <tr>
                    <td colspan="4" style="text-align:right">
                    Total:
                    </td>
                    <td>{{$total}} tk.</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        <?php
            $digit = new NumberFormatter("en", NumberFormatter::SPELLOUT);
            echo '<b>In Word: </b>'.$digit->format($total).' taka only.';
        ?>
         
        


    </body>
</html>