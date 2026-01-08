<?php
// Include database connection if needed, but populate_table.php handles it
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Akses Admin - .ARDstudio</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,300;0,400;0,700;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- My Style -->
    <link rel="stylesheet" href="../css/admin.css" />
  </head>

  <body>
    <!-- Admin Section start -->
    <section id="admin" class="admin">
      <h2><span>Admin</span> Panel</h2>
      <p><center>Kelola data gear fotografi dan videografi</center></p>

      <div class="admin-content">
        <button onclick="openCreateModal()" class="btn">Tambah Gear</button>

        <table class="gear-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama Gear</th>
              <th>Merk</th>
              <th>Sewa 4 Jam</th>
              <th>Sewa 6 Jam</th>
              <th>Sewa 12 Jam</th>
              <th>Sewa 24 Jam</th>
              <th>Jaminan</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php include '../php/populate_table.php'; ?>
          </tbody>
        </table>
      </div>
    </section>
    <!-- Admin Section end -->

    <!-- Selesai Link -->
    <div class="selesai-container">
      <a href="index.html" class="btn btn-selesai">Selesai</a>
    </div>

    <!-- Create Modal start -->
    <div id="create-modal" class="modal">
      <div class="modal-content">
        <span class="close-icon" onclick="closeCreateModal()">&times;</span>
        <h2>Tambah Gear Baru</h2>
        <form id="create-form-modal" action="../php/create_gear.php" method="POST">
          <div class="form-group">
            <label for="modal-nama-gear">Nama Gear:</label>
            <input type="text" id="modal-nama-gear" name="nama-gear" required />
          </div>
          <div class="form-group">
            <label for="modal-merk">Merk:</label>
            <input type="text" id="modal-merk" name="merk" required />
          </div>
          <div class="form-group">
            <label for="modal-harga-4jam">Harga Sewa 4 Jam:</label>
            <div style="display: flex; align-items: center;">
              <span>Rp</span>
              <input type="number" id="modal-harga-4jam" name="harga-4jam" required />
            </div>
          </div>
          <div class="form-group">
            <label for="modal-harga-6jam">Harga Sewa 6 Jam:</label>
            <div style="display: flex; align-items: center;">
              <span>Rp</span>
              <input type="number" id="modal-harga-6jam" name="harga-6jam" required />
            </div>
          </div>
          <div class="form-group">
            <label for="modal-harga-12jam">Harga Sewa 12 Jam:</label>
            <div style="display: flex; align-items: center;">
              <span>Rp</span>
              <input type="number" id="modal-harga-12jam" name="harga-12jam" required />
            </div>
          </div>
          <div class="form-group">
            <label for="modal-harga-24jam">Harga Sewa 24 Jam:</label>
            <div style="display: flex; align-items: center;">
              <span>Rp</span>
              <input type="number" id="modal-harga-24jam" name="harga-24jam" required />
            </div>
          </div>
          <div class="form-group">
            <label for="modal-jaminan">Jaminan:</label>
            <input type="text" id="modal-jaminan" name="jaminan" pattern="[A-Za-z\s]+" title="Hanya huruf dan spasi yang diperbolehkan" required />
          </div>
          <div class="form-group">
            <label for="modal-status">Status:</label>
            <input type="text" id="modal-status" name="status" required />
          </div>
          <button type="submit" class="btn">Tambah Gear</button>
        </form>
      </div>
    </div>
    <!-- Create Modal end -->

    <!-- Edit Modal start -->
    <div id="edit-modal" class="modal">
      <div class="modal-content">
        <span class="close-icon" onclick="closeEditModal()">&times;</span>
        <h2>Edit Gear</h2>
        <form id="edit-form" action="../php/update_gear.php" method="POST">
          <input type="hidden" id="edit-id" name="id" />
          <div class="form-group">
            <label for="edit-nama-gear">Nama Gear:</label>
            <input type="text" id="edit-nama-gear" name="nama-gear" required />
          </div>
          <div class="form-group">
            <label for="edit-merk">Merk:</label>
            <input type="text" id="edit-merk" name="merk" required />
          </div>
          <div class="form-group">
            <label for="edit-harga-4jam">Harga Sewa 4 Jam:</label>
            <input
              type="text"
              id="edit-harga-4jam"
              name="harga-4jam"
              placeholder="Rp 20.000"
              required
            />
          </div>
          <div class="form-group">
            <label for="edit-harga-6jam">Harga Sewa 6 Jam:</label>
            <input
              type="text"
              id="edit-harga-6jam"
              name="harga-6jam"
              placeholder="Rp 20.000"
              required
            />
          </div>
          <div class="form-group">
            <label for="edit-harga-12jam">Harga Sewa 12 Jam:</label>
            <input
              type="text"
              id="edit-harga-12jam"
              name="harga-12jam"
              placeholder="Rp 20.000"
              required
            />
          </div>
          <div class="form-group">
            <label for="edit-harga-24jam">Harga Sewa 24 Jam:</label>
            <input
              type="text"
              id="edit-harga-24jam"
              name="harga-24jam"
              placeholder="Rp 20.000"
              required
            />
          </div>
          <div class="form-group">
            <label for="edit-jaminan">Jaminan:</label>
            <input type="text" id="edit-jaminan" name="jaminan" pattern="[A-Za-z\s]+" title="Hanya huruf dan spasi yang diperbolehkan" required />
          </div>
          <div class="form-group">
            <label for="edit-status">Status:</label>
            <input type="text" id="edit-status" name="status" required />
          </div>
          <button type="submit" class="btn">Update Gear</button>
        </form>
      </div>
    </div>
    <!-- Edit Modal end -->

    <!-- Feather Icons -->
    <script>
      function formatPrice(price) {
        return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
      }

      function openCreateModal() {
        document.getElementById("create-modal").style.display = "block";
      }

      function closeCreateModal() {
        document.getElementById("create-modal").style.display = "none";
      }

      function editGear(id) {
        fetch("../php/get_gear.php?id=" + id)
          .then((response) => {
            if (!response.ok) {
              throw new Error('Network response was not ok');
            }
            return response.json();
          })
          .then((data) => {
            if (data.length > 0) {
              const gear = data[0];
              document.getElementById("edit-id").value = gear.id;
              document.getElementById("edit-nama-gear").value = gear.nama_gear;
              document.getElementById("edit-merk").value = gear.merk;
              document.getElementById("edit-harga-4jam").value =
                gear.harga_4jam;
              document.getElementById("edit-harga-6jam").value =
                gear.harga_6jam;
              document.getElementById("edit-harga-12jam").value =
                gear.harga_12jam;
              document.getElementById("edit-harga-24jam").value =
                gear.harga_24jam;
              document.getElementById("edit-jaminan").value = gear.jaminan;
              document.getElementById("edit-status").value = gear.status;
              document.getElementById("edit-modal").style.display = "block";
            } else {
              alert("Data gear tidak ditemukan.");
            }
          })
          .catch((error) => {
            console.error('Error fetching gear data:', error);
            alert("Gagal memuat data gear untuk edit.");
          });
      }

      function deleteGear(id) {
        if (confirm("Apakah Anda yakin ingin menghapus gear ini?")) {
          window.location.href = "../php/delete_gear.php?id=" + id;
        }
      }

      function closeEditModal() {
        document.getElementById("edit-modal").style.display = "none";
      }

      feather.replace();
    </script>
  </body>
</html>
