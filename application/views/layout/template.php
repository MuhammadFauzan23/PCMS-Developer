<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/pcms-futuristic.css') ?>">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.all.min.js"></script>

    <title>PCMS App | <?= $title ?></title>
</head>

<body class="pcms-app">
    <div class="container-fluid pcms-shell">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light pcms-navbar">
            <a class="navbar-brand" href="#">PCMS App</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item active">
                        <a class="btn btn-warning btn-sm mr-2 pcms-nav-link" href="<?= base_url('index.php/Auth/dashboard_general') ?>">Dashboard <span class="sr-only">(current)</span></a>
                    </li>
                    <?php if ($this->session->userdata('role') == 'Production') { ?>
                        <li class="nav-item">
                            <a class="btn btn-warning btn-sm mr-2 pcms-nav-link" href="<?= base_url('index.php/Production/view_dashboard') ?>">Material Request</a>
                        </li>
                    <?php } elseif ($this->session->userdata('role') == 'Warehouse') { ?>
                        <li class="nav-item">
                            <a class="btn btn-warning btn-sm mr-2 pcms-nav-link" href="<?= base_url('index.php/Warehouse/view_dashboard') ?>">Approval Material</a>
                        </li>
                    <?php } ?>
                    <li class="nav-item">
                        <a class="btn btn-warning btn-sm mr-2 pcms-nav-link" href="<?= base_url('index.php/History/history') ?>">View History</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-warning btn-sm mr-2 pcms-nav-link" href="<?= base_url('index.php/History/filter') ?>">Filter</a>
                    </li>
                </ul>
                <div class="form-inline my-2 my-lg-0">
                    <div class="btn-group nav-link">
                        <button type="button" class="btn btn-rounded badge badge-light dropdown-toggle dropdown-icon" data-toggle="dropdown">
                            <span class="pcms-user-avatar" aria-hidden="true"><i class="fas fa-user"></i></span>
                            <span class="ml-3">
                                <?= $this->session->userdata('fullname') ?>
                            </span>
                            <span class="sr-only">Toggle Dropdown</span>
                        </button>
                        <div class="dropdown-menu" role="menu">
                            <a href="<?= base_url('index.php/auth/logout') ?>" class="dropdown-item logout"><span class="fas fa-power-off"></span> Log out</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <!-- End Navbar -->

        <!-- Content -->
        <main class="pcms-page">
            <?= $contents ?>
        </main>
        <!-- End Content -->

    </div>


    <script>
        $(function() {
            $('.tableView').DataTable({
                stateSave: true,
                "searching": true,
                "ordering": true,
                "scrollX": true,
                // fixedColumns: {
                //     left: 4,
                //     right: 1
                // },
                lengthMenu: [
                    [10, 15, -1],
                    ["10", "15", "All"]
                ],
            });
        });
        <?php $pesan = $this->session->flashdata('pesan') ?>
        $(function() {
            <?php if ($pesan) { ?>
                <?php if ($pesan['stts'] != true) { ?>
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Terjadi Kesalahan Proses!',
                        text: '<?= $pesan['msg'] ?>',
                        timer: 1500,
                        showClass: {
                            popup: 'animate__animated animate__fadeInUp'
                        },
                        showConfirmButton: false,
                    })
                <?php } else { ?>
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Proses berhasil!',
                        text: '<?= $pesan['msg'] ?>',
                        timer: 1500,
                        showClass: {
                            popup: 'animate__animated animate__fadeInUp'
                        },
                        showConfirmButton: false,
                    })
            <?php }
            } ?>
        });

        $('.hapus').on('click', function(e) {
            e.preventDefault();
            const url = $(this).attr('href'); //mengambil nilai sesuai id dengan get att href

            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Anda tidak dapat memulihkan data ini!",
                icon: 'warning',
                position: 'center',
                showCancelButton: true,
                confirmButtonColor: '#32CD32',
                cancelButtonColor: '#FF0000',
                confirmButtonText: 'Iya, hapus data!',
                cancelButtonText: 'Tidak',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.location.href = url;
                } else if (result.dismiss) {
                    Swal.fire({
                        title: 'Proses dibatalkan!',
                        text: 'Sekarang data anda aman',
                        icon: 'error',
                        position: 'center',
                        timer: 1400,
                        showClass: {
                            popup: 'animate__animated animate__fadeInUp'
                        },
                        showConfirmButton: false,
                    })
                }
            })

        })

        $('.edit_data').on('click', function(e) {
            e.preventDefault();
            const url = $(this).attr('href'); //mengambil nilai sesuai id dengan get att href
            Swal.fire({
                title: 'Apakah anda ingin mengubah data ini?',
                text: "Tentukan pilihan!",
                icon: 'warning',
                position: 'center',
                showCancelButton: true,
                confirmButtonColor: '#32CD32',
                cancelButtonColor: '#FF0000',
                confirmButtonText: 'Iya',
                cancelButtonText: 'Tidak',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.location.href = url;
                }
            })

        })

        $('.approve').on('click', function(e) {
            e.preventDefault();
            const url = $(this).attr('href'); //mengambil nilai sesuai id dengan get att href

            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Untuk approve data ini!",
                icon: 'warning',
                position: 'center',
                showCancelButton: true,
                confirmButtonColor: '#32CD32',
                cancelButtonColor: '#FF0000',
                confirmButtonText: 'Iya, Lanjutkan proses!',
                cancelButtonText: 'Tidak',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.location.href = url;
                } else if (result.dismiss) {
                    Swal.fire({
                        title: 'Proses dibatalkan!',
                        text: 'Silahkan diproses lebih lanjut',
                        icon: 'error',
                        position: 'center',
                        timer: 1400,
                        showClass: {
                            popup: 'animate__animated animate__fadeInUp'
                        },
                        showConfirmButton: false,
                    })
                }
            })
        })

        // $('.reject').on('click', function(e) {
        //     e.preventDefault();
        //     const url = $(this).attr('href'); //mengambil nilai sesuai id dengan get att href

        //     Swal.fire({
        //         title: 'Apakah anda yakin?',
        //         text: "Untuk approve data ini!",
        //         icon: 'warning',
        //         position: 'center',
        //         showCancelButton: true,
        //         confirmButtonColor: '#32CD32',
        //         cancelButtonColor: '#FF0000',
        //         confirmButtonText: 'Iya, Lanjutkan proses!',
        //         cancelButtonText: 'Tidak',
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             document.location.href = url;
        //         } else if (result.dismiss) {
        //             Swal.fire({
        //                 title: 'Proses dibatalkan!',
        //                 text: 'Silahkan diproses lebih lanjut',
        //                 icon: 'error',
        //                 position: 'center',
        //                 timer: 1400,
        //                 showClass: {
        //                     popup: 'animate__animated animate__fadeInUp'
        //                 },
        //                 showConfirmButton: false,
        //             })
        //         }
        //     })
        // })

        $('.logout').on('click', function(e) {
            e.preventDefault();
            const url = $(this).attr('href'); //mengambil nilai sesuai id dengan get att href
            Swal.fire({
                title: 'Anda yakin ingin keluar?',
                text: 'Tentukan pilihan anda',
                icon: 'warning',
                position: 'center',
                showCancelButton: true,
                confirmButtonColor: '#32CD32',
                cancelButtonColor: '#FF0000',
                confirmButtonText: 'Iya',
                cancelButtonText: 'Tidak',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.location.href = url;
                } else if (result.dismiss) {
                    Swal.fire({
                        title: 'Kembali ke sistem!',
                        text: 'Selamat datang!',
                        icon: 'success',
                        position: 'center',
                        timer: 1400,
                        showClass: {
                            popup: 'animate__animated animate__fadeInUp'
                        },
                        showConfirmButton: false,
                    })
                }
            })

        })

        //Initialize Select2 Elements
        $('.select2').select2()
        $('.search_select').select2()
        $('.select3').select2()
        $('.select4').select2()
    </script>
</body>

</html>