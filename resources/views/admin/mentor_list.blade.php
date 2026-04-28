<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <meta name="description" content="Admin panel - Manage mentors list">
    <title>Mentor List | Admin</title>

    @vite(['resources/css/sidebar.css','resources/css/header.css'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- font awsome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- DataTable -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <style>
    .main-content {
        margin-left: 210px;
        padding: 30px;
        background: #f8fafc;
        min-height: 100vh;
    }

    .mentor-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #eee;
        transition: 0.3s;
        height: 100%;
    }

    .mentor-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .mentor-img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
    }

    @media (max-width: 992px) {
        .main-content {
            margin-left: 0;
        }
    }
    </style>
</head>

<body>

    @include('imp.header')
    @include('imp.sidebar')

    <div class="main-content">

        <div class="container-fluid">


            <div class="row g-4">

                <div class="col-12">

                    <div class="row mt-5">
                        <div class="col-12">
                            <div class="glass-card">
                                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                                    <h5 class="fw-bold mb-0">Mentor List</h5>
                                </div>
                                <div class="table-responsive p-0">
                                    <table id="MentorTable" class="table custom-table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th class="ps-4">Mentor code</th>
                                                <th>Mentor Name</th>
                                                <th>Email</th>
                                                <th>Role</th>
                                                <th>Date</th>
                                                <th class="text-center ms-4">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(isset($AdminMentorList))
                                            @foreach($AdminMentorList as $mentor)

                                            <tr class="align-middle">

                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <div class="rounded-circle bg-light p-2 me-3 text-center"
                                                            style="width: 40px">
                                                            {{strtoupper(substr($mentor->name,0,1))}}
                                                        </div>

                                                    </div>
                                                </td>
                                                <td>
                                                    <div>
                                                        <div class="fw-bold">{{ucfirst($mentor->name)}}</div>

                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="small text-muted">{{$mentor->email}}</div>
                                                </td>
                                                <td><span
                                                        class="badge bg-info-subtle text-info border border-info-subtle">{{$mentor->role}}</span>
                                                </td>

                                                <td>{{ date('d-m-Y',strtotime($mentor->created_at))}}</td>
                                                <td class="text-end pe-4">
                                                    <a href=""><button class="btn btn-sm btn-success shadow-sm me-1"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    <a href=""><button class="btn btn-sm btn-danger shadow-sm"><i
                                                                class="fas fa-trash"></i></button></a>
                                                    <a href=""><button
                                                            class="btn btn-sm btn-warning shadow-sm block-user text-light"><i
                                                                class="fas fa-ban"></i></button></a>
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


            </div>



        </div>

    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- DataTable Script -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </script>
    <script>
    $(document).ready(function() {
        $('#MentorTable').DataTable({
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
                "searchPlaceholder": "Search Mentor...",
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