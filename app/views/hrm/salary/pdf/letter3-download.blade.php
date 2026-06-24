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
.container{
    background-image: url("{{ asset('img/bg.jpg') }}");
    background-repeat: no-repeat;
    background-size: cover;
    width: 100%;
    height: 100%;
    padding: 155px 30px 29px 110px;


}

</style>
</head>

<body>
<div class="container">

<table style="border:0; margin-top:10px">
    <tr>
        <td style="border:0;text-align:left">:এমজিএমসিএল/শিঃমাঃবেঃ/{{$tax_no}}</td>
        <td style="border:0;text-align:right">{{$date}} খ্রিঃ</td>
    </tr>
</table>

<br>

<p>
ব্যবস্থাপক<br>
সোনালী ব্যাংক লিমিটেড<br>
মধ্যপাড়া কঠিন শিলা প্রকল্প শাখা<br>
মধ্যপাড়া, পার্বতীপুর, দিনাজপুর।

</p>

<p>বিষয়ঃ শিক্ষক/ কর্মচারীগণের <span>{{$date_with_text}}</span> মাসের বেতন-ভাতা খাতে বিবিধ সঞ্চয়ী হিসাবে তহবিল স্থানান্তর প্রসঙ্গে।</p>


<p style="text-align: justify">মহোদয়,<br>
মধ্যপাড়া গ্রানাইট মাইন স্কুলের সঞ্চয়ী হিসাব নম্বরঃ ১৮৩০৯৩৪০০১৩৭১ হতে <span>{{$amount}}</span>
টাকা মাত্র ডেবিট করে সংযুক্ত তালিকা অনুযায়ী শিক্ষকগণের নামের পার্শ্বে 
 বর্ণিত সঞ্চয়ী হিসাব নম্বরসমূহের বিপরীতে প্রদর্শিত টাকা &nbsp;&nbsp;&nbsp;<span>{{$date}}</span> তারিখে স্থানান্তরের 
 ব্যবস্থা গ্রহণের জন্য অনুরোধ করা হল। এ জন্য চেক নং-<span>{{$check_no}}</span> , তাং- <span>&nbsp;&nbsp;&nbsp;{{$date}}</span> এ পত্রের সাথে 
 সংযুক্ত করা হল।</p>

<br>
<p>ধন্যবাদান্তে-</p>

<table style="border:0;">
    <tr>
        <td style="border:0;text-align:center">{{$dgm_name}} </td>
        <td style="border:0;text-align:center">{{$gm_name}} </td>
    </tr>
    <tr>
        <td style="border:0;text-align:center">{{$dgm_designation}}, এমজিএমসিএল</td>
        <td style="border:0;text-align:center">{{$gm_designation}}, এমজিএমসিএল</td>
    </tr>
    <tr>
        <td style="border:0;text-align:center">ও সদস্য, স্কুল ম্যানেজিং কমিটি</td>
        <td style="border:0;text-align:center">ও সদস্য, স্কুল ম্যানেজিং কমিটি</td>
    </tr>
</table>
<br>
<p>
সংযুক্তিঃ<br>
১। শিক্ষক/ কর্মচারীগণের <span>{{$date_with_text}}</span> মাসের বেতন-ভাতা এর বিবরণী।<br>
২। বর্ণিত চেক - ১ টি।
</p>


<div>
অনুলিপিঃ<br>
১। অফিস কপি।
</div>
</div>
</body>
</html>