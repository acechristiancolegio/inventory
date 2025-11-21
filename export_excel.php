<?php
include 'config.php';

$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];

$sql = "SELECT s.*, p.product_name, p.purchase_price, 
        (s.total - s.quantity * p.purchase_price) AS profit
        FROM sales s
        JOIN products p ON s.product_id=p.id
        WHERE date_sold BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
        ORDER BY s.id DESC";
$result = $conn->query($sql);

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=sales_report_{$start_date}_to_{$end_date}.xls");

echo "Product\tQuantity Sold\tSelling Price\tTotal\tPurchase Price\tProfit\tDate Sold\n";

$total_sales = 0;
$total_cost = 0;
$total_profit = 0;

while($row = $result->fetch_assoc()){
    echo $row['product_name'] . "\t" 
         . $row['quantity'] . "\t" 
         . $row['selling_price'] . "\t" 
         . $row['total'] . "\t" 
         . $row['purchase_price'] . "\t"
         . $row['profit'] . "\t" 
         . $row['date_sold'] . "\n";
         
    $total_sales += $row['total'];
    $total_cost += $row['quantity'] * $row['purchase_price'];
    $total_profit += $row['profit'];
}

// Grand Totals
echo "\nGrand Total\t\t\t$total_sales\t$total_cost\t$total_profit\t\n";
?>
