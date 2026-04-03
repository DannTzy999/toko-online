<?php
session_start();
include 'koneksi.php';
include 'header.php';

$search = $_GET['search'] ?? '';
$stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ?");
$like = "%$search%";
$stmt->bind_param("s", $like);
$stmt->execute();
$data = $stmt->get_result();
?>

<form>
<input name="search" placeholder="Cari produk">
</form>

<?php while($row = $data->fetch_assoc()){ ?>
<div>
<h3><?php echo $row['name']; ?></h3>
<p><?php echo $row['price']; ?></p>
<a href="cart.php?id=<?php echo $row['id']; ?>">Tambah</a>
</div>
<?php } ?>

<?php include 'footer.php'; ?>
