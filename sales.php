<?php
include 'config.php';

// --- Sell Product ---
if(isset($_POST['sell_product'])){
    $product_id = $_POST['product_id'];
    $sell_qty = $_POST['sell_quantity'];
    $res = $conn->query("SELECT * FROM products WHERE id=$product_id");
    $product = $res->fetch_assoc();
    if($sell_qty <= $product['quantity']){
        $total = $sell_qty * $product['selling_price'];
        $conn->query("INSERT INTO sales (product_id, quantity, selling_price, total, date_sold) VALUES ($product_id,$sell_qty,{$product['selling_price']},$total,NOW())");
        $new_qty = $product['quantity'] - $sell_qty;
        $conn->query("UPDATE products SET quantity=$new_qty WHERE id=$product_id");
        header("Location: sales.php"); exit;
    } else {
        $error_msg = "Not enough stock!";
    }
}

// --- Date Filter ---
$filter_start = isset($_POST['start_date']) ? $_POST['start_date'] : '';
$filter_end = isset($_POST['end_date']) ? $_POST['end_date'] : '';
$date_filter_sql = ($filter_start && $filter_end) ? "WHERE s.date_sold BETWEEN '$filter_start 00:00:00' AND '$filter_end 23:59:59'" : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sales</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="mb-3 text-end">
        <a href="index.php" class="btn btn-secondary">Back to Inventory</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <h1 class="mb-4">Sales</h1>

    <?php if(isset($error_msg)) echo "<div class='alert alert-danger'>$error_msg</div>"; ?>

    <!-- Sell Product Button -->
    <button class="btn btn-success mb-4" data-bs-toggle="modal" data-bs-target="#sellModal">Sell Product</button>

    <!-- Filter Sales by Date -->
    <div class="card mb-4">
        <div class="card-header">Filter Sales by Date</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <input type="date" class="form-control" name="start_date" value="<?php echo $filter_start; ?>" required>
                </div>
                <div class="col-md-4">
                    <input type="date" class="form-control" name="end_date" value="<?php echo $filter_end; ?>" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sales Table -->
    <div class="card mb-4" id="salesTable">
        <div class="card-header">Sales Records</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Quantity Sold</th>
                        <th>Selling Price</th>
                        <th>Subtotal</th>
                        <th>Total</th>
                        <th>Date Sold</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $res = $conn->query("SELECT s.*, p.product_name 
                                     FROM sales s
                                     JOIN products p ON s.product_id=p.id
                                     $date_filter_sql
                                     ORDER BY s.id DESC");
                $grand_total = 0;
                while($sale = $res->fetch_assoc()):
                    $subtotal = $sale['quantity'] * $sale['selling_price'];
                    $grand_total += $subtotal;
                ?>
                    <tr>
                        <td><?php echo $sale['product_name']; ?></td>
                        <td><?php echo $sale['quantity']; ?></td>
                        <td><?php echo number_format($sale['selling_price'],2); ?></td>
                        <td><?php echo number_format($subtotal,2); ?></td>
                        <td><?php echo number_format($sale['total'],2); ?></td>
                        <td><?php echo $sale['date_sold']; ?></td>
                    </tr>
                <?php endwhile; ?>
                    <tr class="table-light fw-bold">
                        <td colspan="3" class="text-end">Grand Total:</td>
                        <td><?php echo number_format($grand_total,2); ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Print Button -->
    <div class="mb-3">
        <button class="btn btn-secondary" onclick="printSales()">Print Sales Report</button>
    </div>
</div>

<!-- Sell Modal -->
<div class="modal fade" id="sellModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Sell Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label>Select Product</label>
          <select class="form-select" name="product_id" required>
            <option value="">Select Product</option>
            <?php
            $res = $conn->query("SELECT * FROM products WHERE quantity>0");
            while($p = $res->fetch_assoc()):
            ?>
            <option value="<?php echo $p['id']; ?>"><?php echo $p['product_name']." (Stock: ".$p['quantity'].")"; ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label>Quantity to Sell</label>
          <input type="number" class="form-control" name="sell_quantity" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success" name="sell_product">Sell</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function printSales() {
    var divToPrint = document.getElementById('salesTable').innerHTML;
    var newWin = window.open('', 'Print-Window');
    newWin.document.open();
    newWin.document.write('<html><head><title>Sales Report</title>');
    newWin.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">');
    newWin.document.write('</head><body onload="window.print()">' + divToPrint + '</body></html>');
    newWin.document.close();
}
</script>
</body>
</html>
