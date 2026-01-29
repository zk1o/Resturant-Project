<?php
// ربط قاعدة البيانات
require_once "db.php";

// إضافة طبق جديد
if (isset($_POST['add_dish'])) {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);

    if ($name !== "" && $category !== "" && $price !== "") {
        $stmt = $conn->prepare("INSERT INTO dishes (name, category, price, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $name, $category, $price, $description);
        $stmt->execute();
        $stmt->close();
    }
    // نرجع لنفس الصفحة عشان ما يعيد الإرسال
    header("Location: dashboard.php");
    exit;
}

// حذف طبق
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM dishes WHERE id = $id");
    header("Location: dashboard.php");
    exit;
}

// بحث عن طبق
$search = "";
$where = "";
if (isset($_GET['search']) && $_GET['search'] !== "") {
    $search = trim($_GET['search']);
    $safe = $conn->real_escape_string($search);
    $where = "WHERE name LIKE '%$safe%'";
}

$result = $conn->query("SELECT * FROM dishes $where ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - ByteBite</title>
    <link rel="stylesheet" href="assets/css2/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css2/style1.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.html">ByteBite</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.html">Home Site</a></li>
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4 mb-5">

    <h1 class="mb-4">Admin Dashboard - Menu Management</h1>

    <!-- Form لإضافة طبق جديد -->
    <div class="card mb-4">
        <div class="card-header">
            Add New Dish
        </div>
        <div class="card-body">
            <form method="post" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Dish Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="">Choose...</option>
                        <option value="Main">Main</option>
                        <option value="Salad">Salad</option>
                        <option value="Drink">Drink</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Price (SAR)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>

                <div class="col-12">
                    <button type="submit" name="add_dish" class="btn btn-success">Add Dish</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Form للبحث -->
    <form method="get" class="row mb-3">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Search by name..." value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Search</button>
        </div>
        <div class="col-md-2">
            <a href="dashboard.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <!-- جدول عرض الأطباق -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price (SAR)</th>
                    <th>Description</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['category']); ?></td>
                            <td><?php echo $row['price']; ?></td>
                            <td><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>
                            <td>
                                <a href="dashboard.php?delete=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this dish?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No dishes found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="assets/jjs/bootstrap.bundle.min.js"></script>
</body>
</html>
