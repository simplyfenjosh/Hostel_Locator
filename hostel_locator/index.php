<?php
include('db_connect.php');
// Logic for filtering and safe numeric hygiene
$max_price = isset($_GET['budget']) && is_numeric($_GET['budget']) ? (int) $_GET['budget'] : 2000000;
$query = "SELECT * FROM hostels WHERE price_per_semester <= $max_price ORDER BY price_per_semester ASC";
$result = mysqli_query($conn, $query);
if (!$result) {
  die("Database query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hostel Locator</title>
  <link rel="stylesheet" href="styles.css" />
</head>

<body>
  <div class="container">
    <header>
      <h1>STUDENT ACCOMODATION LOCATOR</h1>
      <p>Find the best hostels near campus within your budget</p>
    </header>
    <section class="search-section">
      <form class="search" method="GET">
        <input type="number" name="budget" placeholder="Enter your max budget (e.g. 1000000)" value="<?php echo $max_price; ?>">
        <button type="submit">Filter Hostels</button>
      </form>
    </section>
    <div class="hostel-grid">
      <?php
      if (mysqli_num_rows($result) > 0): ?> <?php while ($row = mysqli_fetch_assoc($result)):
                                            ?>
          <div class="card">
            <div class="card-img">Hostel Image</div>
            <div class="card-body">
              <h3><?php echo $row['name']; ?></h3>
              <p class="price">UGX <?php echo number_format($row['price_per_semester']); ?></p>
              <p><span class="tag"><?php echo $row['distance_km']; ?>km from gate</span></p>
              <p><strong>Contact:</strong><?php echo $row['contact_info']; ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No hostels found within that budget. Try a higher amount!</p>
      <?php endif; ?>
    </div>
  </div>
</body>

</html>