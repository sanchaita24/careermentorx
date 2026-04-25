<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    @vite(['resources/css/sidebar.css','resources/css/header.css'])
</head>
<body>

    @include('imp.header')
    @include('imp.sidebar')

    <div class="main-content">
        @yield('content')
    </div>

</body>
</html>