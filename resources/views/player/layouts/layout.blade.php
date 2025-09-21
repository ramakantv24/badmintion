<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="">
    <meta name="author" content="">
    <title>@yield('title')</title>
    <!-- Bootstrap core CSS -->
    <link rel="stylesheet" href="{{ asset('public/admin/css/bootstrap.min.css') }}">
    <link href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css"
        integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
    <!-- Custom styles for this site -->
    @yield('css')
    <link href="{{ asset('public/admin/css/custom.css') }}" rel="stylesheet">
    <link href="{{ asset('public/admin/css/responsive.css') }}" rel="stylesheet">
</head>

<body>
    <main role="main" id="DT-dashboard">
        <div id="wrapper">
            <aside id="sidebar-wrapper">
                <div class="sidebar-brand">
                    <a href="{{ asset('player/dashboard') }}">
                        <h2>
                            <img src="{{ asset('public/admin/images/logo.png') }}" alt="" height="30" />
                            <span class="pl-1">Badminton Court</span>
                        </h2>
                    </a>
                </div>
                <ul class="sidebar-nav">
                    <li class="{{ Request::is('player/dashboard') ? 'active' : '' }}"> <a
                            href="{{ url('/player/dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard </a>
                    </li>
                    <li class="{{ Request::is('player/orders') ? 'active' : '' }}"> 
                        <a href="{{ url('/player/orders') }}">
                            <i class="fas fa-list"></i> Orders 
                        </a>
                    </li>
                </ul>
            </aside>
            <div id="navbar-wrapper">
                <nav class="navbar navbar-inverse fixed-top">
                    <div class="container-fluid">
                        <div class="navbar-header"> <a href="#" class="navbar-brand" id="sidebar-toggle"><i
                                    class="fa fa-bars"></i></a>
                        </div>
                        <ul class="custom-navbar-nav">
                            <li><a href=""><i class="far fa-bell"></i> <span class="badge badge-dark">7</span></a>
                            </li>
                            <li><a href=""><i class="far fa-envelope"></i> <span class="badge badge-dark">7</span></a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <img src="http://via.placeholder.com/30x30" class="rounded-circle" alt="User Image">
                                    <span class="admin-txt">{{ Auth::user()->name }}</span>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                    <a class="dropdown-item" href="{{ url('player/profile') }}">My Profile</a>
                                    <a class="dropdown-item" href="{{ url('player/logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                                    <form id="logout-form" action="{{ url('player/logout') }}" method="POST"
                                        class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
                <section class="content-wrapper pt-4">
                    @yield('content')
                </section>
            </div>
        </div>
    </main>
    <!-- Bootstrap core JavaScript
	================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    <script src="{{ asset('public/admin/js/jquery.min.js')}}"></script>
    <script src="{{ asset('public/admin/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('public/admin/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{ asset('public/admin/js/jquery.dataTables.min.js')}}"></script>
    @yield('javascript')
    <script src="{{ asset('public/admin/js/custom.js')}}"></script>
</body>

</html>