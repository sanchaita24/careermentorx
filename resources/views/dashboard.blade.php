<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/logo.png">
    @vite(['resources/css/sidebar.css','resources/css/header.css'])
    <title>Dashbord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- font awsome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- DataTable -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <style>
    :root {
        --primary-gradient: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);
        --glass-bg: rgba(255, 255, 255, 0.9);
        --sidebar-width: 260px;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #f0f2f5;
        overflow: overlay;
    }

    /* Responsive Sidebar Logic */
    .admin-wrapper {
        display: flex;
        width: 100%;
    }



    .main-content {
        margin-left: var(--sidebar-width);
        padding: 30px;
        width: calc(100% - var(--sidebar-width));
        transition: all 0.3s;
        background-color: #f8fafc;
        min-height: 100vh;
    }

    /* Glass Cards */
    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        /* margin-bottom: 24px; */
        transition: transform 0.2s;
        position: relative;
        z-index: 2;
        background: white;
        border-radius: 12px;
        border: 1px solid #edf2f7;
        overflow: hidden;
    }

    .glass-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    /* SEO Friendly Tables */
    /* .custom-table thead {
        background: #f8fafc;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
    } */

    .dataTables_wrapper thead th {
        position: relative;
        z-index: 1;
    }

    /* Mobile View Fixes */
    @media (max-width: 992px) {
        .sidebar {
            margin-left: calc(-1 * var(--sidebar-width));
        }

        .sidebar.active {
            margin-left: 0;
        }

        .main-content {
            width: 100%;
            margin-left: 0;
        }

        .main-content.active {
            margin-left: var(--sidebar-width);
        }
    }
    </style>
</head>

<body>
    @include('imp.header')
    @include('imp.sidebar')


    <div class="admin-wrapper">


        <main class="main-content">
            <div class="container-fluid">
                <header class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-0">System Analytics</h1>
                        <small class="text-muted">Real-time overview of SkillMentor</small>
                    </div>

                </header>

                <div class="row">
                    <div class="col-xl-4 col-md-3">
                        <div class="glass-card p-4">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-muted small fw-bold text-uppercase">Total Revenue</p>
                                    <h2 class="fw-bold">₹2.4L</h2>
                                    <span class="text-success small"><i class="fas fa-arrow-up"></i> 12%</span>
                                </div>
                                <div class="stat-icon bg-primary text-white shadow"><i class="fas fa-wallet"></i></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-3">
                        <div class="glass-card p-4">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-muted small fw-bold text-uppercase">New Mentors</p>
                                    <h2 class="fw-bold">48</h2>
                                    <span class="text-primary small">Pending: 5</span>
                                </div>
                                <div class="stat-icon bg-success text-white shadow"><i class="fas fa-user-tie"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-3">
                        <div class="glass-card p-4">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-muted small fw-bold text-uppercase">New Candidates</p>
                                    <h2 class="fw-bold">48</h2>
                                    <span class="text-primary small">Pending: 5</span>
                                </div>
                                <div class="stat-icon bg-success text-white shadow"><i class="fas fa-user-tie"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="glass-card">
                            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0">Recent Registration</h5>
                            </div>
                            <div class="table-responsive p-0">
                                <table id="registrationTable" class="table custom-table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">User code</th>
                                            <th>User Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Date</th>
                                            <th class="text-center ms-4">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(isset($userTableData))
                                        @foreach($userTableData as $userData)

                                        <tr class="align-middle">

                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-circle bg-light p-2 me-3 text-center"
                                                        style="width: 40px">{{strtoupper(substr($userData->name,0,1))}}
                                                    </div>

                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <div class="fw-bold">{{$userData->name}}</div>

                                                </div>
                                            </td>
                                            <td>
                                                <div class="small text-muted">{{$userData->email}}</div>
                                            </td>
                                            <td><span
                                                    class="badge bg-info-subtle text-info border border-info-subtle">{{$userData->role}}</span>
                                            </td>

                                            <td>{{ date('d-m-Y',strtotime($userData->created_at))}}</td>
                                            <td class="text-end pe-4">
                                                <button class="btn btn-sm btn-success shadow-sm me-1"><i
                                                        class="fas fa-edit"></i></button>
                                                <button class="btn btn-sm btn-danger shadow-sm"><i
                                                        class="fas fa-trash"></i></button>
                                                <button
                                                    class="btn btn-sm btn-warning shadow-sm block-user text-light"><i
                                                        class="fas fa-ban"></i></button>
                                            </td>
                                        </tr>

                                        @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

    </div>



    <script>
    // Add logic to toggle sidebar on mobile
    </script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- DataTable Script -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </script>


    <script>
    $(document).ready(function() {
        $('#registrationTable').DataTable({
            "lengthMenu": [5, 10, 25, 50],
            "pageLength": 5,
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "language": {
                "search": "_INPUT_",
                "searchPlaceholder": "Search users...",
                "paginate": {
                    "previous": "<i class='fas fa-angle-left'></i>",
                    "next": "<i class='fas fa-angle-right'></i>"
                }
            },

            "dom": '<"d-flex justify-content-between align-items-center p-3"lf>rt<"d-flex justify-content-between align-items-center p-3"<"d-flex align-items-center"i><"d-flex justify-content-end"p>>'
        });
    });
    </script>
</body>

</html>