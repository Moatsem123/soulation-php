<?php
session_start();

$products = [
    ["id" => 1, "name" => "Laptop", "description" => "15 inch", "price" => 800, "category" => "Electronics"],
    ["id" => 2, "name" => "Book", "description" => "PHP Basics", "price" => 25, "category" => "Education"]
];

$errors = [];
$old = ["name" => "", "description" => "", "price" => "", "category" => ""];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old["name"] = isset($_POST["name"]) ? trim($_POST["name"]) : "";
    $old["description"] = isset($_POST["description"]) ? trim($_POST["description"]) : "";
    $old["price"] = isset($_POST["price"]) ? trim($_POST["price"]) : "";
    $old["category"] = isset($_POST["category"]) ? trim($_POST["category"]) : "";

    if ($old["name"] === "") $errors["name"] = "Name is required";
    if ($old["description"] === "") $errors["description"] = "Description is required";
    if ($old["price"] === "" || !is_numeric($old["price"]) || $old["price"] <= 0) $errors["price"] = "Price must be a positive number";
    if ($old["category"] === "") $errors["category"] = "Choose a category";

    if (empty($errors)) {
        $maxId = 0;
        foreach ($products as $p) {
            if ($p["id"] > $maxId) $maxId = $p["id"];
        }
        $newId = $maxId + 1;

        $products[] = [
            "id" => $newId,
            "name" => htmlspecialchars($old["name"]),
            "description" => htmlspecialchars($old["description"]),
            "price" => (float)$old["price"],
            "category" => htmlspecialchars($old["category"])
        ];

        $success = "Product added successfully";
        $old = ["name" => "", "description" => "", "price" => "", "category" => ""];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product Inventory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">
        <h1 class="mb-4">Product Inventory</h1>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">Please fix the errors below</div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-5">
                <form method="post" class="card card-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input name="name" type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($old['name']) ?>">
                        <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= $errors['name'] ?></div><?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" rows="3"><?= htmlspecialchars($old['description']) ?></textarea>
                        <?php if (isset($errors['description'])): ?><div class="invalid-feedback"><?= $errors['description'] ?></div><?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input name="price" type="text" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($old['price']) ?>">
                        <?php if (isset($errors['price'])): ?><div class="invalid-feedback"><?= $errors['price'] ?></div><?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <?php $cats = ["Electronics", "Education", "Clothing", "Food"]; ?>
                        <select name="category" class="form-select <?= isset($errors['category']) ? 'is-invalid' : '' ?>">
                            <option value="">Choose...</option>
                            <?php foreach ($cats as $c): ?>
                                <option value="<?= $c ?>" <?= ($old['category'] === $c ? 'selected' : '') ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['category'])): ?><div class="invalid-feedback"><?= $errors['category'] ?></div><?php endif; ?>
                    </div>

                    <button class="btn btn-primary w-100">Add Product</button>
                </form>
            </div>

            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">Products</div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th style="width:70px">ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th style="width:120px">Price</th>
                                    <th style="width:140px">Category</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td><?= $p["id"] ?></td>
                                        <td><?= $p["name"] ?></td>
                                        <td><?= $p["description"] ?></td>
                                        <td>$<?= number_format((float)$p["price"], 2) ?></td>
                                        <td><?= $p["category"] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>