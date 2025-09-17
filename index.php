<?php
$products = [
  [
    "id" => 1,
    "name" => "Laptop",
    "description" => "   Modern laptop with 16GB RAM & 512GB SSD",
    "price" => 1200,
    "category" => "Electronics",
  ],
  [
    "id" => 2,
    "name" => "Headphones",
    "description" => " Bluetooth headphones with noise isolation ",
    "price" => 150,
    "category" => "Accessories",
  ]
];
$errors = [];
$submitted = [];





//clean input
function testing($data)
{
  $data = trim($data);
  $data = stripcslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
// check is submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $submitted = $_POST;
  //validation  name
  if (empty($_POST["name"])) {
    $errors['name'] = "The name is required";
  } else {
    $name = testing($_POST["name"]);
    if (!preg_match("/^[a-zA-Z- ' ]+$/", $name)) {
      $errors['name'] = "only latters and speces allowed ";
    }
  }
  //description
  if (empty($_POST["description"])) {
    $errors['description'] = "The description is required";
  } else {
    $description = testing($_POST["description"]);
    if (!preg_match("/^[a-zA-Z-' ]+$/", $description)) {
      $errors['description'] = "only latters and speces allowed ";
    }
  }
  //price
  if (empty($_POST['price'])) {
    $errors['price'] = "Enter a price";
  } else {
    $price = testing($_POST['price']);
    if (!preg_match("/^\d+(\.\d{1,2})?$/", $price)) {
      $errors['price'] = "Enter a valid price, e.g. 1200.50";
    } else {
      $price = (float)$price;
    }
  }
  if (empty($errors)) {
    $newId = count($products) + 1;
    $products[] = [
      "id" => $newId,
      "name" => $name,
      "description" => $description,
      "price" => $price,
      "category" =>  $_POST["category"],
    ];
    $success = "Product added successfully!";
    $submitted = [];
  }
}

?>
<!DOCTYPE html>
<html lang="ar">

<head>
  <meta charset="UTF-8">
  <title> Assignment 2 </title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body class="bg-light">

  <div class="container mt-5">
    <h2 class="text-center text-primary mb-4">Product List</h2>

    <table class="table table-striped table-bordered">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th> Product Name</th>
          <th>description</th>
          <th>price</th>
          <th>State</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $product): ?>
          <tr>
            <td><?= htmlspecialchars($product["id"]) ?></td>
            <td><?= htmlspecialchars($product["name"]) ?></td>
            <td><?= htmlspecialchars($product["description"]) ?></td>
            <td><?= number_format($product["price"], 2) ?></td>
            <td><?= htmlspecialchars($product["category"]) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card shadow-lg mt-5">
    <div class="card-header bg-primary text-white">
      <h3 class="mb-0">Add product</h3>
    </div>
    <div class="card-body">
      <?php if (!empty($success)): ?>
        <div class="alert alert-success">
          <?= $success ?>
        </div>
      <?php endif; ?>

      <form action="" method="POST" class="mt-3">

        <!-- proudct name -->
        <div class="mb-3">
          <div class="mb-3">
            <label class="form-label"> proudct name</label>
            <input type="text" name="name"
              class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
              placeholder="prodct name"
              value="<?= htmlspecialchars($submitted['name'] ?? '') ?>">

          </div>

          <!-- desc -->
          <div class="mb-3">
            <label class="form-label">description</label>
            <textarea name="description"
              class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
              rows="3"
              placeholder="description"><?= htmlspecialchars($submitted['description'] ?? '') ?></textarea>
            <?php if (isset($errors['description'])): ?>
              <div class="invalid-feedback">
                <?= $errors['description'] ?>
              </div>
            <?php endif; ?>

          </div>

          <!-- price -->
          <div class="mb-3">
            <label class="form-label">price</label>
            <input type="text" name="price"
              class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
              placeholder="like: 1200"
              value="<?= htmlspecialchars($submitted['price'] ?? '') ?>">
            <?php if (isset($errors['price'])): ?>
              <div class="invalid-feedback">
                <?= $errors['price'] ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- category -->
          <div class="mb-3">
            <label class="form-label">category</label>
            <select name="category" class="form-select">
              <option value="Electronics">Electronics</option>
              <option value="Accessories">Accessories</option>
              <option value="Clothing">Clothing</option>
            </select>
          </div>

          <!-- btn -->
          <button type="submit" class="btn btn-success w-100">Send</button>

      </form>
    </div>
  </div>
</body>

</html>