<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html >
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Order invoice</title>
    <style>

        @font-face {
        font-family: SourceSansPro;
        src: url(SourceSansPro-Regular.ttf);
        }
        .clearfix:after {
        content: "";
        display: table;
        clear: both;
        }

        a {
        color: #0087C3;
        text-decoration: none;
        }

        body {
        position: relative;
        width: 21cm;
        height: 29.7cm;
        margin: 0 auto;
        color: #555555;
        background: #FFFFFF;
        font-family: Arial, sans-serif;
        font-size: 14px;
        font-family: SourceSansPro;
        }

        header {
        padding: 10px 0;
        margin-bottom: 20px;
        border-bottom: 1px solid #AAAAAA;
        }

        #logo {
        float: left;
        margin-top: 8px;
        }

        #logo img {
        height: 70px;
        }

        #company {
        /* float: right; */
        text-align: center;
        }


        #details {
        margin-bottom: 50px;
        }

        #client {
        padding-left: 6px;
        /* border-left: 6px solid #0087C3; */
        float: left;
        }

        #client .to {
        color: #777777;
        }

        h2.name {
        font-size: 1.8em;
        font-weight: bold;
        margin: 0;
        color:black;
        }

        #invoice {
        float: right;
        text-align: right;
        }

        #invoice h1 {
        color: #0087C3;
        font-size: 2.4em;
        line-height: 1em;
        font-weight: normal;
        margin: 0  0 10px 0;
        }

        #invoice .date {
        font-size: 1.1em;
        color: #777777;
        }

        table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
        margin-bottom: 20px;
        }

        table {
          background-image: url('https://dreamwd.a2hosted.com/qparts/images/qparts_logo_table.png');
    background-repeat: no-repeat;
    background-position: center center;
    
    border: 1px solid black;
    min-height: 367px;
    background-color: #f1f4ff;

    }

        table th,
        table td {
        padding: 20px;
        /* background: #EEEEEE; */
        text-align: center;
        border: 1px solid black;
        }

        table th {
        white-space: nowrap;
        font-weight: normal;
        color:white;
        background-color: #2a2a7a;
        color:white;
        font-size: 20px;
        border: 1px solid black;
        }

        table td {
        text-align: right;
        border: 1px solid black;


        }

        table td h3{
        color: #51ABB2;
        font-size: 1.2em;
        font-weight: normal;
        margin: 0 0 0.2em 0;
        }

        table .no {
        color: #FFFFFF;
        font-size: 1.6em;
        /* background: #51ABB2; */
        }

        table .desc {
        text-align: left;
        }

        table .unit {
        /* background: #DDDDDD; */
        }

        table .qty {
        }

        table .total {
        /* background: #51ABB2; */
        /* color: #FFFFFF; */
        }

        table td.unit,
        table td.qty,
        table td.total {
        font-size: 1.2em;
        }

        table tbody tr:last-child td {
        /* border: none; */
        }

        table tfoot td {
        padding: 10px 20px;
        background: #FFFFFF;
        border-bottom: none;
        font-size: 1.2em;
        white-space: nowrap;
        border-top: 1px solid #AAAAAA;
        }

        table tfoot tr:first-child td {
        border-top: none;
        }

        table tfoot tr:last-child td {
        color: #51ABB2;
        font-size: 1.4em;
        border-top: 1px solid #51ABB2;

        }

        table tfoot tr td:first-child {
        border: none;
        }

        #thanks{
        font-size: 2em;
        margin-bottom: 50px;
        }

        #notices{
        padding-left: 6px;
        border-left: 6px solid #0087C3;
        }

        #notices .notice {
        font-size: 1.2em;
        }

        footer {
        color: #777777;
        width: 100%;
        height: 30px;
        position: absolute;
        bottom: 0;
        border-top: 1px solid #AAAAAA;
        padding: 8px 0;
        text-align: center;
        }


    </style>
  </head>
  <body>

    <header class="clearfix">
      <div id="logo">
        <img src="https://dreamwd.a2hosted.com/qparts/images/qparts_logo.png">
      </div>
      <div id="company">
        <h2 class="name" style="font-size: 2.1em;
        font-weight: bold;
        margin: 0;color: #74bac1;
        ">Go Parts Trading Company W.L.L.
        </h2>
           <h2 class="name" style="font-size: 2.1em;
           font-weight: bold;
           margin: 0;">
          شركة ق و بارتس تريد ي نغ ذ. م. م

        </h2>
       
      </div>
      
    </header>
    <main>
      <div id="details" class="clearfix">
        <div id="client">
          <h2 class="name">C.R. NO.: 184663</h2>
          <h2 class="name"> CONTACT : 50605058 </h2>
          <h2 class="name"> LOCATION : QATAR – DOHA </h2>
        </div>
        <div id="invoice">
          <h2 class="name">184663 :.س .ر</h2>
          <h2 class="name">رقم التواصل:50605058</h2>
          <h2 class="name">الموقع:قطر الدوحة</h2>
        </div>
      </div>


      <div>
        <div id="details" class="clearfix" style="border-bottom: 4px dotted black;">
          <div id="client" class="col-2">
            <h2 class="name">Mr/Ms: <span styly="color: grey;
              font-size: 16px;
          }"><?php echo e($order->user->name); ?></span></h2>
          </div>
          
          <div id="invoice">
            <h2 class="name"> السيد/السيدة:</h2>
          </div>
        
        </div>
      </div>
    </div> 
      <table border="0" cellspacing="0" cellpadding="0">
        <thead>
          <tr>
            
            <th class="desc">Description - الوصف </th>

            <th class="qty">Qty<br>
              الكمية </th>
            <th class="unit">Unite Price<br>
              سعر الوحدة</th>
            <th lass="total">total Price<br>
              سعر  الكلي</th>
          </tr>
        </thead>
        <tbody>

            
         <?php $__currentLoopData = $order->order_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order_product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
             
            <tr>
                <td class="desc">
                    <h3><?php echo e($order_product->product->name); ?></h3>
                    <?php echo $order_product->product->description; ?>

                </td>
                <td class="qty"><?php echo e($order_product->quantity); ?></td>

                <td class="unit"><?php echo e(floor($order_product->product_price/$order_product->quantity)); ?></td>
                <td class="total"><?php echo e($order_product->product_price); ?></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


        </tbody>
       
      </table>
      
     
    </main>
    <footer>
      Invoice was created on a computer and is valid without the signature and seal.
    </footer>
  </body>
</html>
<?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\orders\pdf-invoice.blade.php ENDPATH**/ ?>