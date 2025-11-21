<?php
include 'config.php';

// --- Dashboard Filter ---
$dash_start = isset($_POST['dash_start']) ? $_POST['dash_start'] : '';
$dash_end = isset($_POST['dash_end']) ? $_POST['dash_end'] : '';
$dash_filter_sql = ($dash_start && $dash_end) ? "WHERE date_added BETWEEN '$dash_start 00:00:00' AND '$dash_end 23:59:59'" : '';

// --- Inventory Filter ---
$inv_start = isset($_POST['inv_start']) ? $_POST['inv_start'] : '';
$inv_end = isset($_POST['inv_end']) ? $_POST['inv_end'] : '';
$inv_filter_sql = ($inv_start && $inv_end) ? "WHERE date_added BETWEEN '$inv_start 00:00:00' AND '$inv_end 23:59:59'" : '';

// --- Add Product ---
if(isset($_POST['add_product'])){
    $name = $_POST['product_name'];
    $qty = $_POST['quantity'];
    $purchase = $_POST['purchase_price'];
    $sell = $_POST['selling_price'];
    $conn->query("INSERT INTO products (product_name, quantity, purchase_price, selling_price) 
                 VALUES ('$name','$qty','$purchase','$sell')");
    header("Location: index.php"); exit;
}

// --- Edit Product ---
if(isset($_POST['edit_product'])){
    $id = $_POST['id'];
    $name = $_POST['product_name'];
    $qty = $_POST['quantity'];
    $purchase = $_POST['purchase_price'];
    $sell = $_POST['selling_price'];
    $conn->query("UPDATE products SET product_name='$name', quantity='$qty', purchase_price='$purchase', selling_price='$sell' WHERE id=$id");
    header("Location: index.php"); exit;
}

// --- Delete Product ---
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM sales WHERE product_id=$id");
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: index.php"); exit;
}

// --- Dashboard Data ---
$res = $conn->query("SELECT SUM(quantity*purchase_price) as total_inventory FROM products $dash_filter_sql");
$total_inventory = $res ? $res->fetch_assoc()['total_inventory'] : 0;

$sales_filter_sql = ($dash_start && $dash_end) ? "WHERE date_sold BETWEEN '$dash_start 00:00:00' AND '$dash_end 23:59:59'" : '';
$res = $conn->query("SELECT SUM(total) as total_sales FROM sales $sales_filter_sql");
$total_sales = $res ? $res->fetch_assoc()['total_sales'] : 0;

$res = $conn->query("SELECT SUM(s.quantity * p.purchase_price) as total_cost
                     FROM sales s
                     JOIN products p ON s.product_id=p.id
                     $sales_filter_sql");
$total_cost = $res ? $res->fetch_assoc()['total_cost'] : 0;

$profit = $total_sales - $total_cost;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventory Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">

    <div class="mb-3 text-end">
        <a href="sales.php" class="btn btn-primary">Go to Sales</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <h1 class="mb-4">Inventory Dashboard</h1>

    <!-- Dashboard Filter -->
    <div class="card mb-4">
        <div class="card-header">Filter Dashboard by Date</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <input type="date" class="form-control" name="dash_start" value="<?php echo $dash_start; ?>" required>
                </div>
                <div class="col-md-4">
                    <input type="date" class="form-control" name="dash_end" value="<?php echo $dash_end; ?>" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Filter Dashboard</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body">
                    <h5 class="card-title">Total Inventory Value</h5>
                    <p class="card-text fs-3 fw-bold"><?php echo '₱ '.number_format($total_inventory,2); ?></p>
                </div>
                <div class="card-footer">
                    <small>Inventory added in selected date</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body">
                    <h5 class="card-title">Total Sales</h5>
                    <p class="card-text fs-3 fw-bold"><?php echo '₱ '.number_format($total_sales,2); ?></p>
                </div>
                <div class="card-footer">
                    <small>Sales in selected date</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-warning h-100">
                <div class="card-body">
                    <h5 class="card-title">Profit</h5>
                    <p class="card-text fs-3 fw-bold"><?php echo '₱ '.number_format($profit,2); ?></p>
                </div>
                <div class="card-footer">
                    <small>Profit in selected date</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Product -->
    <div class="card mb-4">
        <div class="card-header">Add Product</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <input type="text" class="form-control" name="product_name" placeholder="Product Name" required>
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control" name="quantity" placeholder="Quantity" required>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" class="form-control" name="purchase_price" placeholder="Purchase Price" required>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" class="form-control" name="selling_price" placeholder="Selling Price" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-success w-100" name="add_product">Add Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Inventory Filter -->
    <div class="card mb-4">
        <div class="card-header">Filter Inventory by Date</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <input type="date" class="form-control" name="inv_start" value="<?php echo $inv_start; ?>" required>
                </div>
                <div class="col-md-4">
                    <input type="date" class="form-control" name="inv_end" value="<?php echo $inv_end; ?>" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Filter Inventory</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="card mb-4">
        <div class="card-header">Inventory List</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Purchase Price</th>
                        <th>Selling Price</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $res = $conn->query("SELECT * FROM products $inv_filter_sql ORDER BY id DESC");
                while($row = $res->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo number_format($row['purchase_price'],2); ?></td>
                    <td><?php echo number_format($row['selling_price'],2); ?></td>
                    <td><?php echo $row['date_added']; ?></td>
                    <td>
                        <button type="button" class="btn btn-primary btn-sm mb-1"
                        onclick="openEditModal('<?php echo $row['id']; ?>',
                                               '<?php echo $row['product_name']; ?>',
                                               '<?php echo $row['quantity']; ?>',
                                               '<?php echo $row['purchase_price']; ?>',
                                               '<?php echo $row['selling_price']; ?>')">
                            Edit
                        </button>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete product?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="edit_id">
        <div class="mb-3">
          <label>Product Name</label>
          <input type="text" class="form-control" name="product_name" id="edit_name" required>
        </div>
        <div class="mb-3">
          <label>Quantity</label>
          <input type="number" class="form-control" name="quantity" id="edit_quantity" required>
        </div>
        <div class="mb-3">
          <label>Purchase Price</label>
          <input type="number" step="0.01" class="form-control" name="purchase_price" id="edit_purchase" required>
        </div>
        <div class="mb-3">
          <label>Selling Price</label>
          <input type="number" step="0.01" class="form-control" name="selling_price" id="edit_sell" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" name="edit_product">Save Changes</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openEditModal(id, name, quantity, purchase, sell) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_quantity').value = quantity;
    document.getElementById('edit_purchase').value = purchase;
    document.getElementById('edit_sell').value = sell;
    var myModal = new bootstrap.Modal(document.getElementById('editModal'));
    myModal.show();
}
</script>

</body>
</html>
