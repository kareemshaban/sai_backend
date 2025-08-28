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
        float: right;
        text-align: right;
        }


        #details {
        margin-bottom: 50px;
        }

        #client {
        padding-left: 6px;
        border-left: 6px solid #0087C3;
        float: left;
        }

        #client .to {
        color: #777777;
        }

        h2.name {
        font-size: 1.4em;
        font-weight: normal;
        margin: 0;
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

        table th,
        table td {
        padding: 20px;
        background: #EEEEEE;
        text-align: center;
        border-bottom: 1px solid #FFFFFF;
        }

        table th {
        white-space: nowrap;
        font-weight: normal;
        }

        table td {
        text-align: right;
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
        background: #51ABB2;
        }

        table .desc {
        text-align: left;
        }

        table .unit {
        background: #DDDDDD;
        }

        table .qty {
        }

        table .total {
        background: #51ABB2;
        color: #FFFFFF;
        }

        table td.unit,
        table td.qty,
        table td.total {
        font-size: 1.2em;
        }

        table tbody tr:last-child td {
        border: none;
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
        <img src="https://dreamwd.a2hosted.com/qparts/dashboard-assets/global_assets/images/qparts_logo.png">
      </div>
      <div id="company">
        <h2 class="name">Qparts company</h2>
        <div><?php echo e(trans('dashboard.qatar').','.trans('dashboard.aldoha')); ?></div>
        <div>+974-509-88700</div>
        <div><a href="mailto:company@example.com">company@example.com</a></div>
      </div>
      </div>
    </header>
    <main>
      <div id="details" class="clearfix">
        <div id="client">
          <div class="to"><?php echo e(trans('dashboard.invoice_to').':'); ?></div>
          <h2 class="name"><?php echo e($order->user->name); ?></h2>
          <div class="phone"><?php echo e($order->user->phone); ?></div>
          <div class="address">
            <?php echo e($order->address->country->city->name.' , '.$order->address->country->name); ?>

            <?php echo e($order->address->street != null ? " ,".$order->address->street : " "); ?>

            <?php echo e($order->address->building != null ? " ,".$order->address->building : " "); ?>

        </div>

        <?php if($order->user->email != null): ?>
          <div class="email"><a href="mailto:<?php echo e($order->user->email); ?>"><?php echo e($order->user->email); ?></a></div>
        <?php endif; ?>

        </div>
        <div id="invoice">
          <h1><?php echo e(trans('dashboard.invoice_title')." #".$order->id); ?> </h1>
          <div class="date"><?php echo e(trans('dashboard.order_date').": ".$order->created_at->toFormattedDateString()); ?></div>
          <div class="payment_type"><?php echo e(trans('dashboard.payment_type').": ".trans('dashboard.'.$order->payment_type->type)); ?></div>
          <div class="payment_statue"><?php echo e(trans('dashboard.payment_statue').": ".trans('dashboard.'.$order->payment_statue)); ?></div>
          <div class="payment_statue"><?php echo e(trans('dashboard.bank_name').": ".trans('dashboard.bank')); ?></div>

        </div>
      </div>
      <table border="0" cellspacing="0" cellpadding="0">
        <thead>
          <tr>
            <th class="no">#</th>
            <th class="desc"><?php echo e(trans('dashboard.product_details')); ?></th>

            <th class="unit"><?php echo e(trans('dashboard.unit_price')); ?></th>
            <th class="qty"><?php echo e(trans('dashboard.quantity')); ?></th>
            <th class="total"><?php echo e(trans('dashboard.total_price')); ?></th>
          </tr>
        </thead>
        <tbody>

            <?php
                $i = 0;
            ?>
         <?php $__currentLoopData = $order->order_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order_product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
             <?php
                $i++;
             ?>
            <tr>
                <td class="no"><?php echo e($i); ?> </td>
                <td class="desc">
                    <h3><?php echo e($order_product->product->name); ?></h3>
                    <?php echo $order_product->product->description; ?>

                </td>

                <td class="unit"><?php echo e(trans('dashboard.qar').' '.floor($order_product->product_price/$order_product->quantity)); ?></td>
                <td class="qty"><?php echo e($order_product->quantity); ?></td>
                <td class="total"><?php echo e(trans('dashboard.qar').' '.$order_product->product_price); ?></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


        </tbody>
        <tfoot>
          <tr>
            <td colspan="2"></td>
            <td colspan="2"><?php echo e(trans('dashboard.subtotal')); ?></td>
            <td><?php echo e(trans('dashboard.qar').' '.$order->products_cost); ?></td>
          </tr>

          <tr>
            <td colspan="2"></td>
            <td colspan="2"><?php echo e(trans('dashboard.delivery_cost')); ?></td>
            <td><?php echo e(trans('dashboard.qar').' '.$order->delivery_cost); ?></td>
          </tr>

          <tr>
            <td colspan="2"></td>
            <td colspan="2"><?php echo e(trans('dashboard.grand_total')); ?></td>
            <td><?php echo e(trans('dashboard.qar').' '.$order->total_price); ?></td>
          </tr>
        </tfoot>
      </table>
      <div id="thanks"><?php echo e(trans('dashboard.thank-you')); ?></div>
      <div id="notices">
        <div>NOTICE:</div>
        <div class="notice">
            <?php echo e(trans('dashboard.thanks_invoice_message')); ?>

        </div>
      </div>
    </main>
    <footer>
      Invoice was created on a computer and is valid without the signature and seal.
    </footer>
  </body>
</html>
<?php /**PATH D:\Sai\sai_backend\sailiveapp\resources\views\market\orders\pdf-invoice2.blade.php ENDPATH**/ ?>