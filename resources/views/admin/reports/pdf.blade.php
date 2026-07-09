<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>DineFlow Marketplace Report</title>

<style>

body{
    font-family: DejaVu Sans, sans-serif;
    color:#334155;
    margin:35px;
    font-size:12px;
    line-height:1.6;
}

/* ================= HEADER ================= */

.header{
    background:#2563eb;
    color:#fff;
    padding:22px;
}

.header h1{
    margin:0;
    font-size:26px;
}

.header p{
    margin-top:6px;
    font-size:13px;
}

.generated{
    margin-top:10px;
    font-size:11px;
}

/* ================= SUMMARY ================= */

.summary{
    width:100%;
    margin-top:25px;
    border-collapse:collapse;
}

.summary td{
    width:25%;
    border:1px solid #dbeafe;
    padding:16px;
    vertical-align:top;
}

.summary-title{
    color:#64748b;
    font-size:11px;
    margin-bottom:8px;
}

.summary-value{
    color:#2563eb;
    font-size:22px;
    font-weight:bold;
}

/* ================= SECTION ================= */

.section-title{
    margin-top:35px;
    margin-bottom:15px;
    font-size:18px;
    font-weight:bold;
    color:#1e293b;
    border-left:5px solid #2563eb;
    padding-left:10px;
}

/* ================= TABLE ================= */

.report-table{
    width:100%;
    border-collapse:collapse;
}

.report-table thead{
    background:#2563eb;
    color:white;
}

.report-table th{
    padding:12px;
    border:1px solid #2563eb;
    text-align:left;
}

.report-table td{
    padding:11px;
    border:1px solid #e2e8f0;
}

.report-table tbody tr:nth-child(even){
    background:#f8fafc;
}

/* ================= STATUS ================= */

.status{
    font-weight:bold;
}

.pending{
    color:#d97706;
}

.processed{
    color:#2563eb;
}

.shipped{
    color:#7c3aed;
}

.delivered{
    color:#16a34a;
}

.cancelled{
    color:#dc2626;
}

/* ================= FOOTER ================= */

.footer{
    margin-top:35px;
    border-top:1px solid #cbd5e1;
    padding-top:12px;
    font-size:11px;
    color:#64748b;
    text-align:right;
}

</style>

</head>

<body>

<!-- HEADER -->

<table width="100%" cellspacing="0" cellpadding="0">

<tr>

<td class="header">

<h1>DINEFLOW MARKETPLACE</h1>

<p>Sales & Marketplace Analytics Report</p>

<div class="generated">

Generated :
{{ now()->format('d F Y • H:i') }}

</div>

</td>

</tr>

</table>


<!-- SUMMARY -->

<table class="summary">

<tr>

<td>

<div class="summary-title">

TOTAL REVENUE

</div>

<div class="summary-value">

Rp {{ number_format($totalRevenue) }}

</div>

</td>

<td>

<div class="summary-title">

COMPLETED ORDERS

</div>

<div class="summary-value">

{{ $completedOrders }}

</div>

</td>

<td>

<div class="summary-title">

PENDING ORDERS

</div>

<div class="summary-value">

{{ $pendingOrders }}

</div>

</td>

<td>

<div class="summary-title">

TOTAL TRANSACTIONS

</div>

<div class="summary-value">

{{ $recentOrders->count() }}

</div>

</td>

</tr>

</table>


<!-- TRANSACTION -->

<div class="section-title">

Recent Transactions

</div>

<table class="report-table">

<thead>

<tr>

<th width="7%">#</th>

<th width="28%">Invoice</th>

<th width="28%">Buyer</th>

<th width="20%">Total</th>

<th width="17%">Status</th>

</tr>

</thead>

<tbody>

@forelse($recentOrders as $order)

<tr>

<td>

{{ $loop->iteration }}

</td>

<td>

{{ $order->invoice_number }}

</td>

<td>

{{ $order->user->name }}

</td>

<td>

Rp {{ number_format($order->total_price) }}

</td>

<td>

<span class="status
@if($order->status=='pending') pending
@elseif($order->status=='processed') processed
@elseif($order->status=='shipped') shipped
@elseif($order->status=='delivered') delivered
@else cancelled
@endif">

{{ ucfirst($order->status) }}

</span>

</td>

</tr>

@empty

<tr>

<td colspan="5" style="text-align:center;padding:20px;">

No transactions available.

</td>

</tr>

@endforelse

</tbody>

</table>


<!-- FOOTER -->

<div class="footer">

DineFlow Marketplace System<br>

This report was generated automatically on

{{ now()->format('d F Y • H:i') }}

</div>

</body>

</html>
