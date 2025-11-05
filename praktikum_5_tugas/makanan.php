<?php
session_start();
if (!isset($_SESSION['username'])) {
  echo "<script>alert('Silakan login terlebih dahulu'); window.location='login.php';</script>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Kuliner</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f2f2f2;
      font-family: Arial, sans-serif;
    }
    form {
      background-color: #fff;
      padding: 2rem;
      margin: 1rem 0;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
    }
    label {
      margin-top: 10px;
      font-weight: 600;
    }
    input[type="text"], input[type="file"] {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ddd;
      border-radius: 4px;
    }
    img {
      width: 80px;
      border-radius: 5px;
    }
    .navbar {
      background-color: #280872;
    }
    .navbar a {
      color: white;
      margin-right: 20px;
    }
    .navbar a:hover {
      text-decoration: underline;
    }
    .btn-success:hover {
      background-color: #004005;
      color: #fff;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg px-4">
    <div class="container-fluid">
      <a class="navbar-brand text-white fw-bold" href="#">Dashboard Aplikasi</a>
      <div class="d-flex align-items-center">
        <a href="index.php" class="nav-link text-white fw-semibold">Dashboard</a>
        <a href="makanan.php" class="nav-link text-white fw-semibold">Makanan Khas</a>
        <a href="logout.php" class="nav-link text-white fw-semibold">Keluar</a>
      </div>
      <span class="text-white ms-3">Hi, <?php echo $_SESSION['username']; ?></span>
    </div>
  </nav>

  <div class="container">
    <h2 class="text-center my-4">Daftar Kuliner Sulawesi Selatan</h2>

    <!-- Form Tambah / Simpan -->
    <form id="food-form">
      <h4 id="form-title">Tambah Makanan Khas</h4>

      <label for="food-name">Nama Makanan:</label>
      <input type="text" id="food-name" name="food-name" placeholder="Masukkan nama makanan...">

      <label for="food-image">Gambar Makanan:</label>
      <input type="file" id="food-image" name="food-image">

      <label for="food-desc">Deskripsi Makanan:</label>
      <input type="text" id="food-desc" name="food-desc" placeholder="Masukkan deskripsi makanan...">

      <button type="submit" class="btn btn-success mt-3" id="submit-btn">Tambah</button>
    </form>

    <!-- Header tabel -->
    <div class="header-table d-flex justify-content-between align-items-center my-3">
      <h3>Data Makanan</h3>
    </div>

    <!-- Tabel -->
    <table id="foodtable" class="table table-bordered table-hover align-middle">
      <thead class="table-success text-center">
        <tr>
          <th>No</th>
          <th>Nama Makanan</th>
          <th>Gambar</th>
          <th>Deskripsi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>Coto Makassar</td>
          <td><img src="Coto.jpg" alt="Coto Makassar"></td>
          <td>Sup daging sapi khas Makassar dengan bumbu rempah.</td>
          <td class="text-center">
            <button class="btn btn-warning btn-sm" onclick="editRow(this)">Edit</button>
            <button class="btn btn-danger btn-sm" onclick="deleteRow(this)">Hapus</button>
          </td>
        </tr>
        <tr>
          <td>2</td>
          <td>Pallubasa</td>
          <td><img src="pallubasa.jpg" alt="Pallubasa"></td>
          <td>Daging sapi dengan kuah gurih dan kelapa sangrai.</td>
          <td class="text-center">
            <button class="btn btn-warning btn-sm" onclick="editRow(this)">Edit</button>
            <button class="btn btn-danger btn-sm" onclick="deleteRow(this)">Hapus</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- JavaScript -->
  <script>
    let editingRow = null;

    const foodForm = document.getElementById('food-form');
    const foodTable = document.getElementById('foodtable').getElementsByTagName('tbody')[0];
    const submitBtn = document.getElementById('submit-btn');
    const formTitle = document.getElementById('form-title');

    // Event submit form
    foodForm.addEventListener('submit', function(e) {
      e.preventDefault();

      const foodName = document.getElementById('food-name').value.trim();
      const foodDesc = document.getElementById('food-desc').value.trim();
      const foodImage = document.getElementById('food-image').files[0];

      if (!foodName || !foodDesc) {
        alert("Nama dan Deskripsi harus diisi!");
        return;
      }

      // Jika sedang mengedit
      if (editingRow) {
        editingRow.cells[1].textContent = foodName;
        editingRow.cells[3].textContent = foodDesc;

        if (foodImage) {
          const reader = new FileReader();
          reader.onload = function(e) {
            editingRow.cells[2].innerHTML = `<img src="${e.target.result}" width="100">`;
          };
          reader.readAsDataURL(foodImage);
        }

        alert("Data berhasil diperbarui!");
        editingRow = null;
        submitBtn.textContent = "Tambah";
        formTitle.textContent = "Tambah Makanan Khas";
        foodForm.reset();
        return;
      }

      // Mode tambah
      if (!foodImage) {
        alert("Silakan pilih gambar makanan!");
        return;
      }

      const newRow = foodTable.insertRow();
      const cellNo = newRow.insertCell(0);
      const cellName = newRow.insertCell(1);
      const cellImage = newRow.insertCell(2);
      const cellDesc = newRow.insertCell(3);
      const cellAction = newRow.insertCell(4);

      cellNo.textContent = foodTable.rows.length;
      cellName.textContent = foodName;

      const reader = new FileReader();
      reader.onload = function(e) {
        cellImage.innerHTML = `<img src="${e.target.result}" width="100">`;
      };
      reader.readAsDataURL(foodImage);

      cellDesc.textContent = foodDesc;
      cellAction.innerHTML = `
        <button class="btn btn-warning btn-sm" onclick="editRow(this)">Edit</button>
        <button class="btn btn-danger btn-sm" onclick="deleteRow(this)">Hapus</button>
      `;

      foodForm.reset();
    });

    // Fungsi Edit
    function editRow(button) {
      editingRow = button.closest('tr');
      const nama = editingRow.cells[1].textContent;
      const deskripsi = editingRow.cells[3].textContent;

      document.getElementById('food-name').value = nama;
      document.getElementById('food-desc').value = deskripsi;
      document.getElementById('food-image').value = '';

      submitBtn.textContent = "Simpan";
      formTitle.textContent = "Edit Data Makanan";
    }

    // Fungsi Hapus
    function deleteRow(button) {
      const row = button.closest('tr');
      const nama = row.cells[1].textContent;

      if (confirm(`Apakah Anda yakin ingin menghapus "${nama}"?`)) {
        row.remove();
        updateRowNumbers();
        alert(`"${nama}" berhasil dihapus.`);
      }
    }

    // Update nomor urut tabel
    function updateRowNumbers() {
      const rows = document.querySelectorAll('#foodtable tbody tr');
      rows.forEach((row, index) => {
        row.cells[0].textContent = index + 1;
      });
    }
  </script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
