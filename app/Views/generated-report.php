<?php

require_once __DIR__.'/../../config/init.php';

use App\Utils\Utilities;
use App\Utils\PdfCreator;

$start_date = Utilities::sanitize($start);
$end_date = isset($end) ? Utilities::sanitize($end) : null;
$total_sales = 0;

if (isset($start_date) && isset($end_date)) {
  $title = Utilities::formatDate($start_date, "M d")."-".Utilities::formatDate($end_date, "M d, Y")." Sales Report";

  $helper->query("SELECT DATE(date_created) AS created_date, SUM(paid_amount) AS sales FROM `orders` WHERE `order_status` NOT IN ('Declined', 'Cancelled') AND `date_created` BETWEEN ? AND ? GROUP BY `created_date`", [$start_date, $end_date]);
} else {
  $title = Utilities::formatDate($start_date, "M d, Y")." Sales Report";
  $helper->query("SELECT * FROM `orders` WHERE `order_status` NOT IN ('Declined', 'Cancelled') AND `date_created` LIKE ?", ["%".$start_date."%"]);
}

$orders = $helper->fetchAll();

$pdf = new PdfCreator("P", "A4");

$pdf->pdf->SetTitle($title);
$pdf->setHeaderFooter(false);
$pdf->pdf->SetMargins(25, 20, 25);

$pdf->pdf->AddPage();
$pdf->pdf->SetFont('Courier', 'B', 16);
$pdf->write(25, 17, "Paliza Tailoring", false, false);
$pdf->pdf->SetFont('Courier', '', 12);
$pdf->write(25, 24, $title, false, false);

if (isset($start_date) && isset($end_date)) {
  $table = '
    <table cellpadding="5" style="text-align: center;border-collapse: collapse">
    <tr>
      <th style="background-color: #020202;color: #ffffff;text-transform: uppercase;letter-spacing: 1px;padding: 8px 0;font-weight: 500"><b>Date</b></th>
      <th style="background-color: #020202;color: #ffffff;text-transform: uppercase;letter-spacing: 1px;padding: 8px 0;font-weight: 500"><b>Sales</b></th>
    </tr>
    <tbody>
  ';

  foreach ($orders as $order) {
    $total_sales += $order->sales;
  
    $table .= '
      <tr>
        <td border="0.1" class="cell-padding" style="letter-spacing: 1px;">'.Utilities::formatDate($order->created_date, "M d, Y").'</td>
        <td border="0.1" class="cell-padding" style="letter-spacing: 1px;">P'.number_format($order->sales, 2).'</td>
      </tr>
    ';
  }

  $table .= '
      <tr>
        <td style="letter-spacing: 1px;padding: 16px 0;"></td>
      </tr>
      <tr>
      <td style="background-color: #020202;color: #ffffff;text-transform: uppercase;letter-spacing: 1px;padding: 8px 0"><b>Total Sales</b></td>
      <td border="0.1" style="text-align: right;letter-spacing: 1px;padding: 8px 0;">P'.number_format($total_sales, 2).'</td>
    </tr>
  ';
} else {
  $table = '
    <table cellpadding="5" style="text-align: center;border-collapse: collapse">
    <tr>
      <th style="background-color: #020202;color: #ffffff;text-transform: uppercase;letter-spacing: 1px;padding: 8px 0;font-weight: 500"><b>Package Type</b></th>
      <th style="background-color: #020202;color: #ffffff;text-transform: uppercase;letter-spacing: 1px;padding: 8px 0;font-weight: 500"><b>Quantity</b></th>
      <th style="background-color: #020202;color: #ffffff;text-transform: uppercase;letter-spacing: 1px;padding: 8px 0;font-weight: 500"><b>Sales</b></th>
    </tr>
    <tbody>
  ';

  foreach ($orders as $order) {
    $total_sales += $order->paid_amount;
  
    $table .= '
      <tr>
        <td border="0.1" class="cell-padding" style="letter-spacing: 1px;">'.$order->package_type.'</td>
        <td border="0.1" class="cell-padding" style="letter-spacing: 1px;">'.$order->quantity.'</td>
        <td border="0.1" class="cell-padding" style="letter-spacing: 1px;">P'.number_format($order->paid_amount, 2).'</td>
      </tr>
    ';
  }

  $table .= '
      <tr>
        <td colspan="3" style="letter-spacing: 1px;padding: 16px 0;"></td>
      </tr>
      <tr>
      <td colspan="1" style="background-color: #020202;color: #ffffff;text-transform: uppercase;letter-spacing: 1px;padding: 8px 0"><b>Total Sales</b></td>
      <td colspan="2" border="0.1" style="text-align: right;letter-spacing: 1px;padding: 8px 0;">P'.number_format($total_sales, 2).'</td>
    </tr>
  ';
}

$table .= '
    </tbody>
  </table>
';

$pdf->pdf->SetXY(25, 35);
$pdf->pdf->SetFont('Courier', '', 10);
$pdf->pdf->writeHTML($table, true, false, true, false, '');

$pdf->generatePdfFile($title, "I");