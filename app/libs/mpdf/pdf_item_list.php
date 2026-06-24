<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <link href="<?php echo base_url(); ?>assets/css/style.css" rel="stylesheet" media='screen,print'>
</head>
<body>
<div lang="bn" style="font-family: Siyamrupali;">

  <?php
        $this->load->helper('biswas_sales');
        $memo_header_str = memo_header2();
        echo $memo_header_str;
  ?>

<h4>All Item List</h4>
<table class="listTablePrint" style="width:100%;" cellpadding="0px" cellspacing="0px">
   <thead>
    <tr> 
           <th>পণ্যের নাম</th>
           <th>সাপ্লায়ার</th>
           <th>বিক্রয় মূল্য</th>
           <th>পাইকারি মূল্য</th>
           <th>পরিমাণ</th>
           <th>বর্ণনা</th>
     </tr>
  </thead>
  <tbody>
     
     <?php foreach($records as $post) : ?>
      <tr>
          <td><?php echo $post['item_name'].'-'.$post['ekok']; ?></td>
          <td><?php echo $post['company_name']; ?></td>
          <td><?php echo $post['cost_price']; ?></td>
          <td><?php echo $post['paikari']; ?></td>
          <td><?php echo $post['quantity'].'-'.$post['gunti']; ?></td>
          <td><?php echo $post['description']; ?></td>
     </tr><?php endforeach; ?>
  </tbody>
</table>
</div>
</body>
</html>