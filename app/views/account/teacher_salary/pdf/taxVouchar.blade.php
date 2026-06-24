

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Meritlist</title>

<style>

body {font-family: 'FreeSerif',sans-serif; font-size:18px;}
table{
border-collapse:collapse;
width:100%;
}
table,td{
    border:1px solid;
    text-align:center;
}
td{
    padding:5px;
}
.instructions{
    padding:5px;
    border:1px solid;
}

.top_table{
    border: none;
}
.top_table tr td{
    border: none;
    text-align: left;
}

.top_bottom_table{
    border: none;
}

.top_bottom_table tr td{
    border: none;
    text-align: left;
    padding: 2px;

}

</style>
</head>

<body>
    <div>
    {{--  <p style="text-align:center; font-size:50px;margin-bottom:0px">ভাউচার</p>  --}}

    {{--  <hr>  --}}
    <table class="top_table">
        <tr>
            <td>প্রতিষ্ঠানের নামঃ </td>
            <td colspan="5" style="border-bottom:1px dotted">মধ্যপাড়া গ্রানাইট মাইন স্কুল</td>
        </tr>
        <tr>
            <td>ডাকঘরঃ</td>
            <td style="border-bottom:1px dotted">মধ্যপাড়া</td>
            <td>উপজেলাঃ</td>
            <td style="border-bottom:1px dotted">পার্বতীপুর</td>
            <td>জেলাঃ</td>
            <td style="border-bottom:1px dotted">দিনাজপুর</td>
        </tr>
        <tr>
            <td colspan="3">ভাউচার নং- </td>
            <td colspan="3" style="text-align: right">তারিখঃ <span style="border-bottom:1px dotted">{{$date}}</span></td>
        </tr>
    </table>

    <p style="text-align: center; font-size:40px; margin:0; padding:0">ভাউচার</p>

    <table class="top_bottom_table">
        <tr>
            <td style="width: 20%">খাতঃ </td>
            <td style="width: 80%; text-align: left; border-bottom:1px dotted"></td>
        </tr>
        
        <tr>
            <td style="width: 20%">প্রাপকঃ</td>
            <td style="width: 80%; text-align: left; border-bottom:1px dotted"></td>
        </tr>
        <tr>
            <td style="width: 20%">ঠিকানাঃ</td>
            <td style="width: 80%; text-align: left; border-bottom:1px dotted"></td>
        </tr>
    </table>
    <hr>

    <div >
        {{--  <p style="text-align:center; font-size:50px;margin-bottom:0px">ভাউচার</p>  --}}
    
    
        <div>
        IT: বেতন-ভাতা সংক্রান্ত : {{$date_text}}<br>
        উপ-কর কমিশনার, দিনাজপুর, বৈতনিক সার্কেল-৭, কোড : ১-১১৪১-০০৬৫-০১১১<br> 
        শিক্ষক/কর্মচারীগণের বিবিধ বেতন ভাতা হিসাব। মধ্যপাড়া গ্রানাইট মাইন স্কুল, দিনাজপুর।    
        </div>
        <br>
        <table>
            <tr>
                <td ‍style="text-align:center">বিবরণ</td>
                <td ‍style="text-align:center">টাকা</td>
            </tr>
            <tr style="height:100px">
                <td style="text-align:left;border-bottom:0px">বেতন-ভাতা হতে কর্তনকৃত আয়কর: {{$date_text}}</td>
                <td style="text-align:right;border-bottom:0px;padding-left:3px">{{$tax}}</td>
            </tr>
            
            <tr>
                <td style="text-align:left">
                    
                    
                    চেক নং - {{$check_no}}<br>
                    টাকা - {{$tax}}<br>
                    তাং- {{$date}}
                    <br><br>
                            
                </td>
                <td style="text-align:right">
                    
                </td>
            </tr>
            <tr>
                <td style="text-align:left">
                
                মোটঃ
                </td>
                <td style="text-align:right">{{$total}}</td>
            </tr>
        </table>
        কথায়ঃ <span>{{$total_in_word}}</span>
        
        </div>
    <br><br><br><br>
    <hr>
    <br><br>
    <table class="top_table" style="border-collapse: separate;">
        <tr>
            <td style="border-bottom:1px solid">সম্পূর্ণ টাকা বুঝে পেলাম</td>
            <td style="border-bottom:1px solid">প্রধান শিক্ষক</td>
            <td style="border-bottom:1px solid">সদস্য, এসএমসি</td>
            <td style="border-bottom:1px solid">অনুমোদিত সভাপতি, এসএমসি</td>
        </tr>

    </table>
</body>
</html>