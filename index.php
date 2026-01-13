<?php
$file = "data.json";

if(!file_exists($file)){
    file_put_contents($file, "[]");
}

$data = json_decode(file_get_contents($file), true);

if(isset($_GET["subid"])){
    $lead = [
        "time" => date("Y-m-d H:i:s"),
        "subid" => $_GET["subid"] ?? "-",
        "payout" => $_GET["payout"] ?? "0",
        "offer" => $_GET["offer_id"] ?? "-",
        "country" => $_GET["country"] ?? "-",
        "status" => $_GET["status"] ?? "-"
    ];
    $data[] = $lead;
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    echo "OK";
    exit;
}

$totalLeads = count($data);
$totalRevenue = 0;
foreach($data as $d){ $totalRevenue += floatval($d["payout"]); }
?>
<html>
<head>
<title>LosPollos CPA Dashboard</title>
<style>
body{font-family:Arial;background:#0f172a;color:white;text-align:center}
.box{display:inline-block;margin:20px;padding:20px;background:#1e293b;border-radius:10px}
table{width:90%;margin:auto;border-collapse:collapse;margin-top:20px}
th,td{padding:10px;border:1px solid #334155}
th{background:#1e293b}
</style>
</head>
<body>

<h1>📊 LosPollos CPA Dashboard</h1>

<div class="box">
<h2>Total Leads</h2>
<h1><?= $totalLeads ?></h1>
</div>

<div class="box">
<h2>Total Revenue</h2>
<h1>$<?= number_format($totalRevenue,2) ?></h1>
</div>

<table>
<tr>
<th>Time</th>
<th>SubID</th>
<th>Payout</th>
<th>Offer</th>
<th>Country</th>
<th>Status</th>
</tr>

<?php foreach(array_reverse($data) as $d): ?>
<tr>
<td><?= $d["time"] ?></td>
<td><?= $d["subid"] ?></td>
<td>$<?= $d["payout"] ?></td>
<td><?= $d["offer"] ?></td>
<td><?= $d["country"] ?></td>
<td><?= $d["status"] ?></td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
