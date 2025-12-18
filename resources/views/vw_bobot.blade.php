<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="apple-touch-icon" sizes="76x76" href="../logo.png">
    <link rel="icon" type="image/png" href="../logo.png">
    <title>Bobot</title>
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
    <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link id="pagestyle" href="../assets/css/material-dashboard.css?v=3.2.0" rel="stylesheet" />

    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../plugins/bs-stepper/css/bs-stepper.min.css">
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
    <link rel="stylesheet" href="../plugins/sweetalert2/sweetalert2.min.css">
    <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="../plugins/datatables-fixedcolumns/css/fixedColumns.bootstrap4.min.css">
</head>

<body class="g-sidenav-show  bg-gray-100">
    <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2  bg-white py-2"
        id="sidenav-main" style="height: calc(110vh - 32px); overflow-y: auto;">
        <div class="sidenav-header">
            <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
                aria-hidden="true" id="iconSidenav"></i>
            <a class="navbar-brand px-4 py-3 m-0" href="/dashboard">
                <img src="../logo.png" class="navbar-brand-img" width="32" height="26" alt="main_logo">
                <span class="ms-1 text-sm text-dark">{{ session('nama') }}</span>
            </a>
        </div>
        <hr class="horizontal dark mt-0 mb-2">
        <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main"
            style="height: calc(100% - 120px); overflow-y: auto;">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-dark" href="../dashboard">
                        <i class="material-symbols-rounded opacity-5">dashboard</i>
                        <span class="nav-link-text ms-1">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="../statistik">
                        <i class="material-symbols-rounded opacity-5">bar_chart</i>
                        <span class="nav-link-text ms-1">Statistik</span>
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">Data Master
                    </h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link active bg-gradient-blue text-white" href="../bobot">
                        <i class="material-symbols-rounded opacity-5">adjust</i>
                        <span class="nav-link-text ms-1">Bobot</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="../divisi">
                        <i class="material-symbols-rounded opacity-5">groups</i>
                        <span class="nav-link-text ms-1">Divisi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="../karyawan">
                        <i class="material-symbols-rounded opacity-5">people</i>
                        <span class="nav-link-text ms-1">Karyawan</span>
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">Menu
                    </h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="../penilaian">
                        <i class="material-symbols-rounded opacity-5">assignment</i>
                        <span class="nav-link-text ms-1">Penilaian</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="../periode">
                        <i class="material-symbols-rounded opacity-5">date_range</i>
                        <span class="nav-link-text ms-1">Periode</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="../user">
                        <i class="material-symbols-rounded opacity-5">person</i>
                        <span class="nav-link-text ms-1">User</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="../profile">
                        <i class="material-symbols-rounded opacity-5">account_circle</i>
                        <span class="nav-link-text ms-1">Profile</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <!-- Navbar -->
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl" id="navbarBlur"
            data-scroll="true">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a>
                        </li>
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Bobot</li>
                    </ol>
                </nav>
                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                    <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                        <div class="input-group input-group-outline">
                        </div>
                    </div>
                    <ul class="navbar-nav d-flex align-items-center  justify-content-end">
                        <li class="nav-item d-xl-none pe-3 d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                                <div class="sidenav-toggler-inner">
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                </div>
                            </a>
                        </li>
                        <!-- <li class="nav-item dropdown pe-3 d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body p-0" id="dropdownMenuButton"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="material-symbols-rounded">notifications</i>
                            </a>
                            <ul class="dropdown-menu  dropdown-menu-end  px-2 py-3 me-sm-n4"
                                aria-labelledby="dropdownMenuButton">

                            </ul>
                        </li> -->
                        <li class="nav-item d-flex align-items-center">
                            <a href="../logout" class="nav-link text-body font-weight-bold px-0">
                                <i class="material-symbols-rounded">logout</i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- End Navbar -->
        <div class="container-fluid py-2">

            <div class="container-fluid py-2">
                <div class="card card-default" id="card-form" style="display: none;">
                    <div class="card-header">
                        <h3 class="card-title" id="title_card"></h3>

                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse" id="collapse-button">
                                <i class="fas fa-minus" id="collapse-icon"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="row" style="display: none;">
                            <div class="col-md-6" id="col-level">
                                <div class="form-group" id="form-level">
                                    <label for="exampleInputFile">File input</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" accept=".xls,.xlsx" class="custom-file-input"
                                                id="file_excel">
                                            <label class="custom-file-label" for="exampleInputFile">Choose
                                                file</label>
                                        </div>
                                        <div class="input-group-append">
                                            <span class="input-group-text">Upload</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6" id="col-level">
                                <div class="form-group" id="form-level">
                                    <label for="level-input" id="label-level">Level</label>
                                    <input type="text" class="form-control" id="level-input" style="width: 100%;" />
                                </div>
                            </div>
                        </div>
                        <!-- /.row -->

                        <h5 id="kehadiran-title">Kehadiran</h5>
                        <div class="row" id="row-kehadiran">
                            <div class="col-12 col-sm-6" id="col-bobot-kehadiran">
                                <div class="form-group" id="form-bobot-kehadiran">
                                    <label for="bobot-kehadiran" id="label-bobot-kehadiran">Bobot
                                        Kehadiran</label>
                                    <input type="number" class="form-control" id="bobot-kehadiran"
                                        style="width: 100%;" />
                                    <input type="hidden" id="id_update">
                                </div>
                            </div>
                            <div class="col-12 col-sm-6" id="col-kehadiran-details">
                                <div class="form-group" id="form-sakit">
                                    <label for="sakit-input" id="label-sakit">Sakit</label>
                                    <input type="number" class="form-control" id="sakit-input" style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-terlambat">
                                    <label for="terlambat-input" id="label-terlambat">Terlambat</label>
                                    <input type="number" class="form-control" id="terlambat-input"
                                        style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-izin">
                                    <label for="izin-input" id="label-izin">Izin</label>
                                    <input type="number" class="form-control" id="izin-input" style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-alfa">
                                    <label for="alfa-input" id="label-alfa">Alfa</label>
                                    <input type="number" class="form-control" id="alfa-input" style="width: 100%;" />
                                </div>
                            </div>
                        </div>

                        <h5 id="kedisiplinan-title">Kedisiplinan</h5>
                        <div class="row" id="row-kedisiplinan">
                            <div class="col-12 col-sm-6" id="col-bobot-kedisiplinan">
                                <div class="form-group" id="form-bobot-kedisiplinan">
                                    <label for="bobot-kedisiplinan" id="label-bobot-kedisiplinan">Bobot
                                        Kedisiplinan</label>
                                    <input type="number" class="form-control" id="bobot-kedisiplinan"
                                        style="width: 100%;" />
                                </div>
                            </div>
                            <div class="col-12 col-sm-6" id="col-sp">
                                <div class="form-group" id="form-sp1">
                                    <label for="sp1-input" id="label-sp1">Surat Peringatan 1</label>
                                    <input type="number" class="form-control" id="sp1-input" style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-sp2">
                                    <label for="sp2-input" id="label-sp2">Surat Peringatan 2</label>
                                    <input type="number" class="form-control" id="sp2-input" style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-sp3">
                                    <label for="sp3-input" id="label-sp3">Surat Peringatan 3</label>
                                    <input type="number" class="form-control" id="sp3-input" style="width: 100%;" />
                                </div>
                            </div>
                        </div>

                        <h5 id="kompetensi-title">Kompetensi</h5>
                        <div class="row" id="row-kompetensi">
                            <div class="col-12 col-sm-6" id="col-bobot-kompetensi">
                                <div class="form-group" id="form-bobot-kompetensi">
                                    <label for="bobot-kompetensi" id="label-bobot-kompetensi">Bobot
                                        Kompetensi</label>
                                    <input type="number" class="form-control" id="bobot-kompetensi"
                                        style="width: 100%;" />
                                </div>
                            </div>
                            <div class="col-12 col-sm-6" id="col-kompetensi-details">
                                <div class="form-group" id="form-elearning">
                                    <label for="elearning-input" id="label-elearning">E-Learning</label>
                                    <input type="number" class="form-control" id="elearning-input"
                                        style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-implementasi">
                                    <label for="implementasi-input" id="label-implementasi">Training</label>
                                    <input type="number" class="form-control" id="implementasi-input"
                                        style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-konten">
                                    <label for="konten-input" id="label-konten">Kontent</label>
                                    <input type="number" class="form-control" id="konten-input" style="width: 100%;" />
                                </div>
                            </div>
                        </div>

                        <h5 id="kpi-title">KPI</h5>
                        <div class="row" id="row-kpi">
                            <div class="col-12 col-sm-6" id="col-bobot-kpi">
                                <div class="form-group" id="form-bobot-kpi">
                                    <label for="bobot-kpi" id="label-bobot-kpi">Bobot KPI</label>
                                    <input type="number" class="form-control" id="bobot-kpi" style="width: 100%;" />
                                </div>
                            </div>
                            <div class="col-12 col-sm-6" id="col-kpi-details">
                                <div class="form-group" id="form-target-produksi">
                                    <label for="pemenuhan-target-produksi" id="label-target-produksi">Target
                                        Produksi</label>
                                    <input type="number" class="form-control" id="pemenuhan-target-produksi"
                                        style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-plan-vs-real">
                                    <label for="plan-vs-real-input" id="label-plan-vs-real">Value
                                        Stok
                                        NOK</label>
                                    <input type="number" class="form-control" id="plan-vs-real-input"
                                        style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-komplain">
                                    <label for="komplain-input" id="label-komplain">Komplain</label>
                                    <input type="number" class="form-control" id="komplain-input"
                                        style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-temuan-audit">
                                    <label for="ketepatan-waktu" id="label-temuan-audit">Closing Oracle</label>
                                    <input type="number" class="form-control" id="ketepatan-waktu"
                                        style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-yield">
                                    <label for="yield-produksi" id="label-yield">Yield</label>
                                    <input type="number" class="form-control" id="yield-produksi"
                                        style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-biaya">
                                    <label for="biaya-rp-per-kg" id="label-biaya">Rp/Kg</label>
                                    <input type="number" class="form-control" id="biaya-rp-per-kg"
                                        style="width: 100%;" />
                                </div>

                                <div class="form-group" id="form-efisiensi">
                                    <label for="efisiensi-teknik" id="label-efisiensi">Nilai 5R</label>
                                    <input type="number" class="form-control" id="nilai5r" style="width: 100%;" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="col">
                            <button type="button" class="btn btn-primary" onclick="validateForm()"
                                id="button_f"></button>
                            <button type="button" class="btn btn-danger" onclick="batal()">BATAL</button>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card my-4">
                            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                                <div
                                    class="bg-gradient-blue shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center">
                                    <h6 class="text-white text-capitalize ps-3">Data Bobot</h6>
                                    <div class="d-flex">
                                        <button class="btn btn-info float-sm-right  mr-2" type="button"
                                            onclick="jalan()">EXPORT <a id="downloadLink" href="./export-bobot"
                                                download="nama_file" style="display:none;">Unduh File</a></button>

                                        <button class="btn btn-success mr-3" type="button"
                                            onclick="show()">TAMBAH</button>
                                        <a href="../FormatBobot.xlsx" download="contoh.xlsx" style="display: none;">
                                            <button class="btn btn-info" type="button">EXAMPLE</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example1"
                                        class="table table-bordered table-striped table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    No
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder"
                                                    style="width: 100px !important;">
                                                    Aksi</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Level</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Sakit</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Terlambat</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Izin</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Alfa</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Bobot Kehadiran</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">SP
                                                    1</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">SP
                                                    2</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">SP
                                                    3</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Bobot Kedisiplinan</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    E-Learning</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Training</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Konten</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Bobot Kompetensi</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Target Produksi</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Komplain</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Value Stock NOK</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Closing Oracle</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Yield</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Rp/Kg</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Nilai 5R</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder">
                                                    Bobot KPI</th>
                                            </tr>

                                        </thead>
                                        <tbody id="data_row"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <footer class="footer py-4">
                    <div class="container-fluid">
                        <div class="row align-items-center justify-content-lg-between">
                            <div class="col-lg-12 mb-lg-0 mb-4">
                                <div class="copyright text-center text-sm text-muted text-lg-start">
                                    E-Raport © <script>
                                    document.write(new Date().getFullYear())
                                    </script>,
                                    <a href="/dashboard" class="font-weight-bold">PT. CBA
                                        Chemical Industry</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </main>

    <div id="loading" class="loading">
        <div class="spinner"></div> <!-- Spinner -->
        Loading...
    </div>

    <!-- Github buttons -->
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="../assets/js/material-dashboard.min.js?v=3.2.0"></script>
    <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
        var options = {
            damping: '0.5'
        }
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
    </script>

    <script src="../plugins/sweetalert2/sweetalert2.min.js"></script>
    <script src="../plugins/jquery/jquery.min.js"></script>
    <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../plugins/select2/js/select2.full.min.js"></script>
    <script src="../plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
    <script src="../plugins/moment/moment.min.js"></script>
    <script src="../plugins/inputmask/jquery.inputmask.min.js"></script>
    <script src="../plugins/bs-stepper/js/bs-stepper.min.js"></script>
    <script src="../dist/js/adminlte.min.js"></script>
    <script src="../plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="../plugins/datatables-fixedcolumns/js/dataTables.fixedColumns.min.js"></script>
    <script src="../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
    <script src="../dist/menu/bobot.js"></script>
</body>

</html>