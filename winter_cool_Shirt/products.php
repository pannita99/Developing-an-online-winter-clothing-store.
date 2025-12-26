<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<h2>สินค้าทั้งหมด</h2>

<?php
$result = mysqli_query($conn,"SELECT * FROM products");
while($row=mysqli_fetch_assoc($result)){
?>
<div class="card">
<img src="uploads/<?php echo $row['image']; ?>" width="200">
<h4><?php echo $row['name']; ?></h4>
<p><?php echo $row['price']; ?> บาท</p>
<a href="product_detail.php?id=<?php echo $row['product_id']; ?>"><button>ดูรายละเอียด</button></a>
</div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
