<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('pageTitle')</title>
    @yield('headerBlock')
    <link rel="stylesheet" href="{{ URL::asset('css/main.css') }}" />
</head>

<body>
    <div id="wrapper">
        <div id="left">
            <h1>Attendant</h1>
            @php
                $user = Auth::user();
            @endphp

            <nav class="top-nav">
                <div class="nav-link">
                    @if ($user && $user->profile && $user->profile->user_type_id == 1)
                        <a href="/">Home</a>
                    @endif
                    @if ($user && $user->profile && $user->profile->user_type_id == 2)
                        <a href="/dashboardStudent">Home</a>
                    @endif
                    <span>|</span>
                </div>

                <div class="nav-action">
                    <form id="logout-form" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-button">Logout</button>
                    </form>
                </div>
            </nav>


            <!-- <div class="box">
          <h2>Category Manager</h2>
          <ul>
            <li><a href="#">Desktops</a></li>
            <li><a href="#">Laptops</a></li>
            <li><a href="#">Photocopies</a></li>
            <li><a href="#">Printers</a></li>
            <li><a href="#">Accessories</a></li>
          </ul>
        </div> -->



            @if ($user && $user->profile && $user->profile->user_type_id == 1)
                <div class="box">
                    <h2>Dashboard</h2>
                    <ul>
                        <li><a href="/">Dashboard</a></li>
                        {{-- <li><a href="/">Generate Report</a></li> --}}
                    </ul>
                </div>

                <div class="box">
                    <h2>Attendant</h2>
                    <ul>
                        <li><a href="/attendants">List Attendant</a></li>
                        <li><a href="/qr">Create QR Session</a></li>
                    </ul>
                </div>

                <div class="box">
                    <h2>Student Manager</h2>
                    <ul>
                        <li><a href="/students">List Student</a></li>
                        <li><a href="/addStudent">Add Student</a></li>
                    </ul>
                </div>

                <div class="box">
                    <h2>Configuration</h2>
                    <ul>
                        <li><a href="/configuration">Configuration Setting</a></li>
                    </ul>
                </div>

                <div class="box">
                    <h2>Setting</h2>
                    <ul>
                        <li><a href="/profile">Profile Setting</a></li>
                    </ul>
                </div>
            @endif

            @if ($user && $user->profile && $user->profile->user_type_id == 2)
                <div class="box">
                    <h2>Dashboard</h2>
                    <ul>
                        <li><a href="/dashboardStudent">Dashboard</a></li>
                    </ul>
                </div>

                <div class="box">
                    <h2>Attendant</h2>
                    <ul>
                        <li><a href="/scanQR">Scan QR</a></li>
                    </ul>
                </div>

                <div class="box">
                    <h2>Setting</h2>
                    <ul>
                        <li><a href="/profile">Profile Setting</a></li>
                    </ul>
                </div>
            @endif
        </div>

        <div id="right">
            <div id="rightHeader">
                <div id="hamburgerMenu" aria-label="Toggle sidebar" role="button" tabindex="0">
                    <div></div>
                    <div></div>
                    <div></div>
                </div>

                <h1>@yield('rightTitle')</h1>
            </div>

            <!-- Optional toolbar -->
            <!-- <div id="toolbar">@yield('toolbar')</div> -->

            <div id="content">@yield('content')</div>
        </div>
    </div>

    <!-- Overlay for sidebar on small screens -->
    <div id="overlaySidebar"></div>

    <script>
        const hamburgerMenu = document.getElementById('hamburgerMenu');
        const sidebar = document.getElementById('left');
        const overlay = document.getElementById('overlaySidebar');

        function openSidebar() {
            sidebar.classList.add('active');
            overlay.classList.add('active');
        }

        function closeSidebar() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        }

        hamburgerMenu.addEventListener('click', () => {
            if (sidebar.classList.contains('active')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        overlay.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && sidebar.classList.contains('active')) {
                closeSidebar();
            }
        });
    </script>
</body>

</html>
