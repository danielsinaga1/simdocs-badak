<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | {{config('settings.system_title')}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="theme-color" content="#2c3e50">
    <meta name="msapplication-TileColor" content="#2c3e50">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('css/app.css')}}">
    @yield('css')
</head>

<body style="background: #f8fafc; font-family: 'Nunito', sans-serif;">
@if (!Auth::guest())
    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay d-lg-none"></div>

    <!-- Modern Sidebar Layout -->
    <div class="d-flex">
        <!-- Sidebar -->
        <nav id="sidebar" class="sidebar-modern">
            @include('layouts.sidebar')
        </nav>

        <!-- Main Content Area -->
        <div class="main-content flex-grow-1">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
                <div class="container-fluid">
                    <button class="btn btn-outline-primary me-3" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="navbar-brand fw-bold mb-0">
                        <img src="{{asset(config('settings.system_logo'))}}" alt="Logo" style="height:32px;vertical-align:middle;"> {{config('settings.system_title')}}
                    </span>
                    <div class="ms-auto">
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{asset(config('settings.system_logo'))}}" class="rounded-circle me-2" style="height:32px;" alt="User Image" />
                                <span>{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li class="px-3 py-2 text-center">
                                    <img src="{{asset(config('settings.system_logo'))}}" class="rounded-circle mb-2" style="height:48px;" alt="User Image" />
                                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                                    <small class="text-muted">Member since {{ Auth::user()->created_at->format('M. Y') }}</small>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{route('profile.manage')}}"><i class="fa fa-user me-2"></i> Profile</a></li>
                                <li>
                                    <a class="dropdown-item" href="{{ url('/logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa fa-sign-out-alt me-2"></i> Sign out
                                    </a>
                                    <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
                                        {{ csrf_field() }}
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid px-4">
                @yield('content')
            </div>
        </div>
    </div>
@else
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">InfyOm Generator</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarGuest" aria-controls="navbarGuest" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarGuest">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/home') }}">Home</a></li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/register') }}">Register</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        @yield('content')
    </div>
@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Mobile detection
    function isMobile() {
        return $(window).width() <= 992;
    }

    // Sidebar toggle functionality
    $('#sidebarToggle').click(function() {
        if (isMobile()) {
            // Mobile behavior - slide in/out
            $('#sidebar').toggleClass('show');
            $('.sidebar-overlay').toggleClass('show');
            $('body').toggleClass('sidebar-open');
        } else {
            // Desktop behavior - collapse/expand
            $('#sidebar').toggleClass('sidebar-collapsed');
            $('.main-content').toggleClass('sidebar-collapsed');
        }
    });

    // Close sidebar when clicking overlay (mobile)
    $('.sidebar-overlay').click(function() {
        $('#sidebar').removeClass('show');
        $('.sidebar-overlay').removeClass('show');
        $('body').removeClass('sidebar-open');
    });

    // Handle window resize
    $(window).resize(function() {
        if (isMobile()) {
            // Mobile mode
            $('#sidebar').removeClass('sidebar-collapsed show');
            $('.main-content').removeClass('sidebar-collapsed');
            $('.sidebar-overlay').removeClass('show');
            $('body').removeClass('sidebar-open');
        } else {
            // Desktop mode
            $('#sidebar').removeClass('show');
            $('.sidebar-overlay').removeClass('show');
            $('body').removeClass('sidebar-open');
        }
    });

    // Initialize responsive behavior
    if (isMobile()) {
        $('#sidebar').removeClass('sidebar-collapsed');
        $('.main-content').removeClass('sidebar-collapsed');
    }

    // Touch gestures for mobile sidebar
    let startX = 0;
    let currentX = 0;
    let isSwipe = false;

    $(document).on('touchstart', function(e) {
        if (isMobile()) {
            startX = e.touches[0].clientX;
            isSwipe = true;
        }
    });

    $(document).on('touchmove', function(e) {
        if (isMobile() && isSwipe) {
            currentX = e.touches[0].clientX;
        }
    });

    $(document).on('touchend', function(e) {
        if (isMobile() && isSwipe) {
            const diffX = currentX - startX;

            // Swipe right to open sidebar (from left edge)
            if (diffX > 50 && startX < 50 && !$('#sidebar').hasClass('show')) {
                $('#sidebar').addClass('show');
                $('.sidebar-overlay').addClass('show');
                $('body').addClass('sidebar-open');
            }

            // Swipe left to close sidebar
            if (diffX < -50 && $('#sidebar').hasClass('show')) {
                $('#sidebar').removeClass('show');
                $('.sidebar-overlay').removeClass('show');
                $('body').removeClass('sidebar-open');
            }

            isSwipe = false;
        }
    });

    // Prevent body scroll when sidebar is open on mobile
    $('body').on('touchmove', function(e) {
        if (isMobile() && $('body').hasClass('sidebar-open')) {
            e.preventDefault();
        }
    });

    // Enhanced Select2 for mobile
    $('.select2').select2({
        placeholder: 'Pilih opsi...',
        allowClear: true,
        width: '100%',
        dropdownParent: isMobile() ? $('body') : null
    });

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"], [title]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Enhanced DataTable styling
    if ($.fn.DataTable) {
        $('.table').addClass('table-striped table-hover');
    }
});

// Global confirm delete function
function conformDel(btn, event) {
    event.preventDefault();
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        $(btn).closest('form').submit();
    }
    return false;
}
</script>
@yield('scripts')
</body>
</html>
