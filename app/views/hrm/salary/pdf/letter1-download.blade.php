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
    background-image: url("{{ asset('img/letter_bg.jpg') }}");
    background-repeat: no-repeat;
    background-size: cover;
    width: 100%;
    height: 100%;
    padding: 135px 77px 29px 125px;


}



</style>
</head>

<body>
<div class="container">
{{-- <p style="text-align:right;font-size:30px">মধ্যপাড়া গ্রানাইট মাইন স্কুল</p> --}}
<p>বিষয়ঃ {{$date}} মাসের শিক্ষক/ কর্মচারীরগণের বেতন-ভাতা প্রদান প্রসঙ্গে</p>
<p style="text-align:justify">
মধ্যপাড়া গ্রানাইট মাইন স্কুলে কর্মরত
<span> ১</span> জন প্রধান শিক্ষক, <span>{{$teacher}}</span>
জন সহকারী শিক্ষক ও <span>{{$employee}}</span>
জন অফিস সহকারী এর <span>{{$date}}</span>
মাসের বেতন-ভাতাদির অর্থ নিম্নে বর্ণিত সংযুক্ত ছক
মোতাবেক পরিশোধ করা যেতে পারে (বিবরণী সংযুক্ত
 )। বর্ণিত পরিশোধযোগ্য টাকা হতে রাষ্ট্রীয় 
 কোষাগারে জমা করার জন্য প্রযোজ্য ক্ষেত্রে আয়কর
 কর্তন করে অবশিষ্ট টাকা স্কুলের সঞ্চয়ী
 হিসাব নম্বর ১৮৩০৯৩৪০০১৩৭১ হতে স্থানান্তরপূর্বক
 কর্মচারী ও শিক্ষকগণের স্ব-স্ব হিসাব নম্বরে 
 সংযুক্ত তালিকা মোতাবেক তাদের নামের পাশ্বে বর্ণিত
 অংকে প্রদান করা যেতে পারে এবং কর্তনকৃত আয়কর
 বাবদ <span>{{$tax_text}}</span> টাকার চেক উপ-কর কমিশনার
 , দিনাজপুর-এর অনুকূলে প্রদান করে সোনালী ব্যাংক মধ্যপাড়া কঠিন শিলা
 প্রকল্প শাখা, দিনাজপুর হতে টিআরএ গ্রহণপূর্বক তা আয়কর চালানের সাথে
 সংযুক্ত করে সোনালী ব্যাংক, ফুলবাড়ি শাখায় ১-১১৪১-০০৬৫-০১১১ নং আয়কর কোড
 এ জমা করা যেতে পারে । এ বেতন বিলের সাথে 
<span>{{$date}}</span> মাসের শিক্ষক/ কর্মচারীগণের হাজিরাপত্র সংযুক্ত করা হলো।

 <p>

 <table>
    <tr>
        <td>বিবরণ<br> বেতন-ভাতাঃ {{$date}}</td>
        <td>সংখ্যা</td>
        <td>মোট বেতন-ভাতা</td>
        <td>আয়কর হিসাবে জমা</td>
        <td>শিক্ষকগণের স্ব-স্ব হিসাবে জমা</td>
    </tr>
    <tr>
        <td>শিক্ষক ও কর্মচারী</td>
        <td>{{$total_employee}}</td>
        <td>{{$salary}}</td>
        <td>{{$tax}}</td>
        <td>{{$deposit}}</td>
    </tr>
    <tr>
        <td>মোটঃ</td>
        <td>{{$total_employee}}</td>
        <td>{{$salary}}</td>
        <td>{{$tax}}</td>
        <td>{{$deposit}}</td>
    </tr>
 </table>
  ‍<span>কথায়ঃ শিক্ষকগণের স্ব-স্ব হিসাবে জমাঃ {{$in_word}} </span>
  <p>
  এমতাবস্থায়, কর্তনকৃত আয়কর বাদে বেতন ভাতা প্রদানের জন্য একটি চেকে <span>{{$deposit}}</span> টাকা এবং কর্তনকৃত আয়কর জমা করার জন্য অপর একটি চেকে
 <span>{{$tax}}</span> টাকা অর্থাৎ দুটি চেকে সর্বমোট: <span>{{$salary}}</span> টাকা ব্যয়ের সদয় অনুমোদন দেওয়া যেতে পারে। সদয় অবগতি অনুমোদনের জন্য সবিনয়ে পেশকৃত।
  </p>
  <p class="instructions">
  <span>বিশেষ জ্ঞাতব্যঃ</span> <br>
  {{$instructions}}
  </p>
    <br>
  <table style="border:none">
    <tr>
        <td style="border:none; width:31.33%; padding:0;">
        (মোঃ আখতারুজ্জামান সরকার)<br>
        প্রধান শিক্ষক<br>
        মধ্যপাড়া গ্রানাইট মাইন স্কুল
        </td>
        <td style="border:none; width:34.33%; padding:0;"></td>
        <td style="border:none; width:34.33%; padding:0;"></td>
    </tr>
    <tr>
        <td style="border:none; padding:0;"></td>
        <td style="border:none; padding:0;">
        {{$deputy_manager}} এমজিএমসিএল<br>
        ও সদস্য, স্কুল ম্যানেজিং কমিটি।
        </td>
        <td style="border:none; padding:0;"></td>
    </tr>
    <tr>
        <td style="border:none; padding:0;"></td>
        <td style="border:none; padding:0;"></td>
        <td style="border:none; padding:0;">
        {{$manager}} এমজিএমসিএল<br>
        ও সভাপতি, স্কুল ম্যানেজিং কমিটি।
        </td>
    </tr>
  </table>
</div>

</body>
</html>