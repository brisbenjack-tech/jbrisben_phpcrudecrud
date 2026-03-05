<html>
<head>
  <title>Northland Analytics PHP/MySQL Test Page</title>
</head>

<body>

  <h1>Northland Analytics PHP/MySQL Test Page</h1>

  <p>Database Records Found</p>

  <p>
    <a href="https://www.php.net/manual/en/book.mysqli.php">
      For more information on connecting PHP to MySQL click here
    </a>
  </p>

  <?php
    // connect to MySQL
    $conn = new mysqli('localhost', 'jbrisben', 'abc123', 'employees');

    // check connection
    if ($conn->connect_error) {
      die("MySQL Connection Failed: " . $conn->connect_error);
    }

    echo "MySQL Connection Succeeded<br><br>";

    // query (first, last, hire date)
    $sql = "SELECT first_name, last_name, hire_date
            FROM employees
            WHERE last_name = 'Weedman'
            LIMIT 30";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "Employee: " . $row["first_name"] . " " . $row["last_name"] . " " . $row["hire_date"] . "<br>";
      }
    } else {
      echo "0 records found<br>";
    }

    $conn->close();
  ?>

</body>
</html>
