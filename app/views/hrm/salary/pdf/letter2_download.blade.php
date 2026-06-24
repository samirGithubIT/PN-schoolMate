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
        <td style="border:0;text-align:left">:এমজিএমসিএল/আয়কর/{{$tax_no}}</td>
        <td style="border:0;text-align:right">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{$date}} খ্রিঃ</td>
    </tr>
</table>

<br>
<p>

ব্যবস্থাপক<br>
সোনালী ব্যাংক<br>
মধ্যপাড়া কঠিন শিলা প্রকল্প শাখা<br>
মধ্যপাড়া, পার্বতীপুর, দিনাজপুর।

</p>

    <p>বিষয়ঃ সরকারি কোষাগারে বেতন হতে কর্তনকৃত <span>{{$date_with_text}}</span> মাসের আয়করের টাকা জমা প্রসঙ্গে।</p>
    <p>মহোদয়,<br>বেতন হতে কর্তনকৃত আয়করের টাকা 
    সরকারি কোষাগারে জমা প্রদানের নিমিত্তে আপনার ব্যাংকে 
    রক্ষিত সঞ্চয়ী হিসাব নম্বর ১৮৩০৯৩৪০০১৩৭১ এর বিপরীতে 
    একটি চেক ইস্যু করা হল।</p>

    <p>উক্ত চেকের টাকা আয়কর খাত কোড নং- ১/১১৪১/০০৬৫/০১১১ এ জমা প্রদানের নিমিত্তে সোনালী ব্যাংক, ফুলবাড়ী শাখা, দিনাজপুর বরাবর TRA ইস্যুপূর্বক প্রয়োজনীয় ব্যবস্থা গ্রহণের জন্য অনুরোধ জানান হল।</p>

    <p>ধন্যবাদান্তে-</p>

    <p>

    (মোঃ আখতারুজ্জামান সরকার)<br>
    প্রধান শিক্ষক<br>
    মধ্যপাড়া গ্রানাইট মাইন স্কুল।

    </p>

    <span>সংযুক্তিঃ</span>
    <table>
        <tr>
            <td>ক্রমিক নং</td>
            <td>চেক নম্বর</td>
            <td>তারিখ</td>
            <td>টাকা</td>
        </tr>
        <tr>
            <td>১</td>
            <td>{{$check_no}}</td>
            <td>{{$date}}</td>
            <td>{{$tax}}</td>
        </tr>
    </table>

    <div>
    অনুলিপিঃ<br>
    ১। <span>{{$manager}}</span> এমজিএমসিএল ও<br>
    সভাপতি, স্কুল ম্যানেজিং কমিটি। <br>
    ২। অফিস কপি।
    </div>
</div>
</body>
</html>