<?php include 'partials/header.php';
?>
    <div class="main-content py-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mt-2">
                    <header class="py-2">
                        <h3>Data User</h3>
                        <div class="text-end">
                            <button id="btnAdd" class="btn btn-primary">Tambah User</button>
                        </div>
                    </header>
                    <table class="table table-bordered" id="tabel_user">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Password</th>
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
    <div class="modal" role="dialog" id="userModal" tabIndex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" >
            <div class="modal-header">
                <h5 class="modal-title">Data User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <form action="" id="userForm">
                    <input type="hidden" name="userId" id="userId">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="saveBtn">Simpan</button>
                <button type="button" class="btn btn-info" id="updateBtn">Update</button>
            </div>
            </div>
    </div>
</div>
    </div>

    <script>
        $(document).ready(function() {
            $('#tabel_user').dataTable();
            tampilData();

            $('#btnAdd').click(function() {
                $('#userModal').modal('show');
                $('#userForm')[0].reset();
                $('#userId').val('');
                $('#saveBtn').show();
                $('#updateBtn').hide();
            });

            $('#saveBtn').click(function (e) {
                e.preventDefault();
                $.ajax({
                    url: 'user/add.php',
                    type: 'POST',
                    data: $('#userForm').serialize(),
                    success: function(res) {
                        $('#userModal').modal('hide');
                        tampilData();
                        toastr.success('Data berhasil ditambahkan');
                    },
                    error: function() {
                        toastr.error('Data gagal disimpan');
                    }
                });
            });

            $('#updateBtn').click(function (e) {
                e.preventDefault();
                $.ajax({
                    url: 'user/edit.php',
                    type: 'POST',
                    data: $('#userForm').serialize(),
                    success: function(res) {
                        $('#userModal').modal('hide');
                        tampilData();
                        toastr.success('Data berhasil diperbarui');
                    },
                    error: function() {
                        toastr.error('Data gagal diperbarui');
                    }
                });
            });

            $(document).on('click', '.editBtn', function() {
                isiFormEdit($(this));
            });

            function isiFormEdit(tombol) {
                $('#userId').val(tombol.data('id'));
                $('#username').val(tombol.data('username'));
                $('#password').val(tombol.data('password'));
                $('#saveBtn').hide();
                $('#updateBtn').show();
                $('#userModal').modal('show');
            }

            $(document).on('click', '.deleteBtn', function() {
                var id = $(this).data('id');
                $.ajax({
                    url: 'user/delete.php',
                    type: 'GET',
                    data: { user_id: id },
                    success: function() {
                        tampilData();
                        toastr.success('Data berhasil dihapus');
                    }
                });
            });

            function tampilData() {
                $.ajax({
                    url: 'user/read.php',
                    type: 'GET',
                    success: function(data) {
                        $('#tabel_user tbody').html(data);
                    }
                })
            }

        })
    </script>
    <?php include 'partials/footer.php';
?>
