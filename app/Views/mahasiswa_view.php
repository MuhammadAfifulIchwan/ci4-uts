<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa AJAX</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

<h2>Data Mahasiswa</h2>

<form>
    <input type="text" id="nama" placeholder="Nama" required>
    <input type="text" id="prodi" placeholder="Prodi" required>
    <button id="btnSimpan">Simpan</button>
</form>

<br><br>

<table border="1" width="50%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Prodi</th>
        </tr>
    </thead>
    <tbody id="tbody">
    </tbody>
</table>

<script>
$(document).ready(function() {

    loadData();

    function loadData() {
        $.ajax({
            url: "<?= base_url('mahasiswa/getData'); ?>",
            method: "GET",
            dataType: "json",
            success: function(response) {
                let html = "";

                response.forEach(function(row) {
                    html += "<tr>";
                    html += "<td>" + row.id + "</td>";
                    html += "<td>" + row.nama + "</td>";
                    html += "<td>" + row.prodi + "</td>";
                    html += "</tr>";
                });

                $("#tbody").html(html);
            },
            error: function(xhr, status, error) {
                console.log("Error:", error);
            }
        });
    }

    $("#btnSimpan").click(function(e) {
        e.preventDefault();

        let nama = $("#nama").val();
        let prodi = $("#prodi").val();

        $.ajax({
            url: "<?= base_url('mahasiswa/simpan'); ?>",
            method: "POST",
            data: {
                nama: nama,
                prodi: prodi
            },
            success: function(res) {
                alert("Data berhasil disimpan");
                loadData();
            },
            error: function(xhr, status, error) {
                console.log("Error:", error);
            }
        });
    });

});
</script>

</body>
</html>