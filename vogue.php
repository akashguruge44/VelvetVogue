
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Panel - Clothes Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>

<body>

<div class="container mt-5">
  <h3 class="mb-4">Dashboard</h3>

  <div class="row g-4">
    <!-- Products -->
    <div class="col-md-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center">
          <i class="bi bi-bag-check fs-1 text-success"></i>
          <h5 class="card-title mb-0">Products</h5>
          <h3 class="fw-bold text-dark"><?php echo $productCount; ?></h3>
        </div>
      </div>
    </div>

    <!-- Categories -->
    <div class="col-md-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center">
          <i class="bi bi-tags fs-1 text-primary"></i>
          <h5 class="card-title mb-0">Categories</h5>
          <h3 class="fw-bold text-dark"><?php echo $categoryCount; ?></h3>
        </div>
      </div>
    </div>

    <!-- Orders -->
    <div class="col-md-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center">
          <i class="bi bi-receipt fs-1 text-warning"></i>
          <h5 class="card-title mb-0">Orders</h5>
          <h3 class="fw-bold text-dark"><?php echo $orderCount; ?></h3>
        </div>
      </div>
    </div>

    <!-- Customers -->
    <div class="col-md-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center">
          <i class="bi bi-people fs-1 text-danger"></i>
          <h5 class="card-title mb-0">Customers</h5>
          <h3 class="fw-bold text-dark"><?php echo $customerCount; ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Products Table -->
  <div class="mt-5">
    <h4 class="mb-3">All Products</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-success text-dark">
          <tr>
            <th>#</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM products");
        $i = 1;
        while($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$i}</td>
                  <td>{$row['name']}</td>
                  <td>\${$row['price']}</td>
                  <td>{$row['stock']}</td>
                  <td class='text-center'>
                    <a href='#' class='btn btn-sm btn-warning'>Edit</a>
                    <a href='#' class='btn btn-sm btn-danger'>Delete</a>
                  </td>
                </tr>";
          $i++;
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Categories Table -->
  <div class="mt-5">
    <h4 class="mb-3">All Categories</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-info text-dark">
          <tr>
            <th>#</th>
            <th>Category Name</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM categories");
        $i = 1;
        while($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$i}</td>
                  <td>{$row['name']}</td>
                  <td class='text-center'>
                    <a href='#' class='btn btn-sm btn-warning'>Edit</a>
                    <a href='#' class='btn btn-sm btn-danger'>Delete</a>
                  </td>
                </tr>";
          $i++;
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Orders Table -->
  <div class="mt-5">
    <h4 class="mb-3">All Orders</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-warning text-dark">
          <tr>
            <th>#</th>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT o.id, c.name as customer, o.total, o.status 
                                FROM orders o
                                JOIN customers c ON o.customer_id = c.id");
        $i = 1;
        while($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$i}</td>
                  <td>ORD-{$row['id']}</td>
                  <td>{$row['customer']}</td>
                  <td>\${$row['total']}</td>
                  <td>{$row['status']}</td>
                </tr>";
          $i++;
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Customers Table -->
  <div class="mt-5">
    <h4 class="mb-3">All Customers</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-danger text-dark">
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM customers");
        $i = 1;
        while($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$i}</td>
                  <td>{$row['name']}</td>
                  <td>{$row['email']}</td>
                  <td>{$row['phone']}</td>
                </tr>";
          $i++;
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>