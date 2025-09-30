<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pink Calculator</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #ff9a9e, #fad0c4); /* تدرج بينك لطيف */
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .calculator-card {
      width: 100%;
      max-width: 500px;
      background: #fff0f5; /* لون وردي فاتح */
      border-radius: 20px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
      padding: 30px;
    }
    h1 {
      color: #ff4d88;
      font-weight: bold;
      text-align: center;
    }
    .btn-pink {
      background-color: #ff4d88;
      color: white;
    }
    .btn-pink:hover {
      background-color: #e60073;
      color: white;
    }
    .result {
      font-size: 1.3rem;
      font-weight: bold;
      color: #e60073;
      text-align: center;
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <div class="calculator-card">
    <h1>💖  Calculator 💖</h1>
    <form method="POST" class="mt-4">
      <div class="mb-3">
        <label for="num1" class="form-label">Number 1</label>
        <input type="number" class="form-control" id="num1" name="num1" required>
      </div>

      <div class="mb-3">
        <label for="num2" class="form-label">Number 2</label>
        <input type="number" class="form-control" id="num2" name="num2" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Operation</label><br>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="options" id="Add" value="Add" checked>
          <label class="form-check-label" for="Add">Add ➕</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="options" id="Subtract" value="Subtract">
          <label class="form-check-label" for="Subtract">Subtract ➖</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="options" id="Multiply" value="Multiply">
          <label class="form-check-label" for="Multiply">Multiply ✖️</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="options" id="Divide" value="Divide">
          <label class="form-check-label" for="Divide">Divide ➗</label>
        </div>
      </div>

      <div class="d-flex justify-content-center gap-2">
        <button type="reset" class="btn btn-outline-secondary">Reset</button>
        <button type="submit" class="btn btn-pink">Calculate</button>
      </div>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $num1 = $_POST["num1"];
      $num2 = $_POST["num2"];
      $Operation = $_POST["options"];

      if (is_numeric($num1) && is_numeric($num2)) {
        switch ($Operation) {
          case "Add":
            $result = $num1 + $num2;
            break;
          case "Subtract":
            $result = $num1 - $num2;
            break;
          case "Multiply":
            $result = $num1 * $num2;
            break;
          case "Divide":
            $result = $num2 != 0 ? $num1 / $num2 : "Error: Division by zero";
            break;
          default:
            $result = "Invalid operation";
        }
      } else {
        $result = "Error: Please enter valid numbers";
      }

      echo "<div class='result'>✨ Result: $result ✨</div>";
    }
    ?>
  </div>

</body>
</html>