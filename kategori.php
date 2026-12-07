<?php include 'partials/header.php';
?>
    <div class="main-content py-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mt-2">
                    <header class="py-2">
                        <h3>Data Kategori</h3>
                        <div class="text-end">
                            <button id="btnAdd" class="btn btn-primary">Tambah Kategori</button>
                        </div>
                    </header>
                    <table class="table table-bordered" id="tabel_kategori">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <div class="modal" role="dialog" id="kategoriModal" tabIndex="-1" aria-labelledby="kategoriModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" >
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kategori</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" id="kategoriForm">
                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" class="form-control" id="nama_kategori" name="nama_kategori">
                </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="saveBtn">Simpan</button>
            </div>
            </div>
    </div>
</div>
    </div>

    <script>
        $(document).ready(function() {
            tampilData();

            $('#btnAdd').click(function() {
                $('#kategoriModal').modal('show');
                $('#kategoriForm')[0].reset();
            });

            $('#saveBtn').click(function (e) {
                e.preventDefault();
                $.ajax({
                    url: 'kategori/add.php',
                    type: 'POST',
                    data: $('#kategoriForm').serialize(),
                    success: function(res) {
                        $('#kategoriModal').modal('hide');
                        tampilData();
                        toastr.success('Data berhasil ditambahkan');
                    },
                    error: function() {
                        toastr.error('Data gagal disimpan');
                    }
                });
            });

            $(document).on('click', '.btn-sm-deleteBtn', function() {
                var id = $(this).data('id');
                $.ajax({
                    url: 'kategori/delete.php',
                    type: 'GET',
                    data: { kategori_id: id },
                    success: function(res) {
                        tampilData();
                        toastr.success('Data berhasil dihapus');
                    },
                    error: function() {
                        toastr.error('Data gagal dihapus');
                    }
                });
            });

            function tampilData() {
                $.ajax({
                    url: 'kategori/read.php',
                    type: 'GET',
                    success: function(data) {
                        if ($.fn.dataTable.isDataTable('#tabel_kategori')) {
                            $('#tabel_kategori').DataTable().destroy();
                        }
                        $('#tabel_kategori tbody').html(data);
                        $('#tabel_kategori').dataTable();
                    }
                })
            }

        })
    </script>
    <?php include 'partials/footer.php';
?>
