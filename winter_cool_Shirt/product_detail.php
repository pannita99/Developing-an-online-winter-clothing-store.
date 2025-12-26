<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
$id = $_GET['id'];
$p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE product_id=$id"));
?>

<h2><?php echo $p['name']; ?></h2>
<img src="uploads/<?php echo $p['image']; ?>" width="300">
<p><?php echo $p['description']; ?></p>
<p><b>ราคา:</b> <?php echo $p['price']; ?> บาท</p>

<a href="reviews.php?product_id=<?php echo $id; ?>"><button>ดูรีวิวสินค้า</button></a>

<?php include 'includes/footer.php'; ?>
