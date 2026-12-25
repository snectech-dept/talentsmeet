<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | SNEC Talents Meet 2026</title>

    <!-- âœ… Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/1-01.png') }}">
    <!-- âœ… Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- âœ… Custom Dashboard Styles -->
    <link href="{{ asset('assets/css/dashboard.css') }}" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />

    @if(Auth::check() && in_array(Auth::user()->role, ['student', 'institution']))
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=Goudy+Bookletter+1911&family=Sorts+Mill+Goudy&family=Josefin+Sans:wght@600;700&family=Open+Sans:wght@600;700&display=swap"
            rel="stylesheet">
        <link href="{{ asset('assets/css/dashboard-storybook.css') }}" rel="stylesheet">
    @endif

</head>

<body class="{{ Auth::check() && in_array(Auth::user()->role, ['student', 'institution']) ? 'story-portal' : '' }}">
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div>
            <div class="brand">SNEC TalentsMeet'26</div>
            <!-- User Info -->
            <div class="user-sidebar text-center my-3 p-2">
                <i class="fas fa-user-circle fa-2x mb-1"></i>
                <div class="fw-bold">{{ Auth::user()->name }}</div>
            </div>

            <nav>
                <!-- Common Menus -->
                <a href="{{ route(Auth::user()->role . '.dashboard') }}"
                    class="{{ request()->routeIs(Auth::user()->role . '.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home me-2"></i> Dashboard
                </a>



                <!-- Role Based -->
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="fas fa-user me-2"></i> Profile
                    </a>

                    <a href="{{ route('admin.institutions.index') }}"
                        class="{{ request()->routeIs('admin.institutions.*') ? 'active' : '' }}">
                        <i class="fas fa-university me-2"></i> Institutions
                    </a>

                    <a href="{{ route('admin.streams.index') }}"
                        class="{{ request()->routeIs('admin.streams.*') ? 'active' : '' }}">
                        <i class="fas fa-stream me-2"></i> Streams
                    </a>

                    <a href="{{ route('admin.students.index') }}"
                        class="{{ request()->is('admin/students*') ? 'active' : '' }}">
                        <i class="fas fa-users me-2"></i> Students
                    </a>

                    <a href="{{ route('admin.judges.index') }}"
                        class="{{ request()->is('admin/judges*') ? 'active' : '' }}">
                        <i class="fas fa-gavel me-2"></i> Judges
                    </a>

                    <a href="{{ route('admin.coordinators.index') }}"
                        class="{{ request()->is('admin/coordinators*') ? 'active' : '' }}">
                        <i class="fas fa-hands-helping me-2"></i> Coordinators
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                        class="{{ request()->is('admin/categories*') ? 'active' : '' }}">
                        <i class="fas fa-tags me-2"></i> Sections
                    </a>

                    <div class="sidebar-dropdown {{ request()->is('admin/events*') ? 'open' : '' }}">
                        <a href="#" class="dropdown-toggle {{ request()->is('admin/events*') ? 'active' : '' }}">
                            <i class="fas fa-calendar-days me-2"></i> Events
                        </a>
                        <ul class="submenu">
                            <li>
                                <a href="{{ route('admin.events.index') }}"
                                    class="{{ request()->routeIs('admin.events.index') ? 'active' : '' }}">
                                    <i class="fas fa-list me-2"></i> Events List
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.events.printAll') }}"
                                    class="{{ request()->routeIs('admin.events.printAll') ? 'active' : '' }}">
                                    <i class="fas fa-print me-2"></i> Print All Events
                                </a>
                            </li>
                        </ul>
                    </div>

                    <a href="{{ route('admin.points.index') }}"
                        class="{{ request()->is('admin/points*') ? 'active' : '' }}">
                        <i class="fas fa-trophy me-2"></i> Categories
                    </a>
                    <a href="{{ route('admin.participants.index') }}"
                        class="{{ request()->is('admin/participants*') ? 'active' : '' }}">
                        <i class="fas fa-users me-2"></i> Participants
                    </a>
                    {{-- Results Dropdown --}}
                    <div class="sidebar-dropdown {{ request()->is('admin/results*') ? 'open' : '' }}">
                        <a href="#" class="dropdown-toggle {{ request()->is('admin/results*') ? 'active' : '' }}">
                            <i class="fas fa-medal me-2"></i> Results
                        </a>
                        <ul class="submenu">
                            <li>
                                <a href="{{ route('admin.results.index') }}"
                                    class="{{ request()->routeIs('admin.results.index') ? 'active' : '' }}">
                                    <i class="fas fa-calendar-days me-2"></i> Event Wise Results
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.results.view') }}"
                                    class="{{ request()->routeIs('admin.results.view') ? 'active' : '' }}">
                                    <i class="fas fa-eye me-2"></i> View Results
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.results.posters.index') }}"
                                    class="{{ request()->routeIs('admin.results.posters.*') ? 'active' : '' }}">
                                    <i class="fas fa-image me-2"></i> Result Posters
                                </a>
                            </li>
                        </ul>
                    </div>
                    <a href="{{ route('admin.leaderboard') }}"
                        class="nav-link {{ request()->routeIs('admin.leaderboard') ? 'active' : '' }}">
                        <i class="fas fa-trophy me-2"></i> Leaderboard
                    </a>

                    <a href="{{ route('admin.galleries.index') }}"
                        class="{{ request()->is('admin/galleries*') ? 'active' : '' }}">
                        <i class="fas fa-images me-2"></i> Gallery
                    </a>

                    <a href="{{ route('admin.videos.index') }}"
                        class="{{ request()->is('admin/videos*') ? 'active' : '' }}">
                        <i class="fas fa-video me-2"></i> Videos
                    </a>

                    <a href="{{ route('admin.faqs.index') }}" class="{{ request()->is('admin/faqs*') ? 'active' : '' }}">
                        <i class="fas fa-question-circle me-2"></i> FAQ
                    </a>

                    <a href="{{ route('admin.contact_messages.index') }}"
                        class="{{ request()->is('admin/contact_messages*') ? 'active' : '' }}">
                        <i class="fas fa-envelope me-2"></i> Messages
                    </a>

                    <a href="{{ route('admin.settings.index') }}"
                        class="{{ request()->is('admin/settings*') ? 'active' : '' }}">
                        <i class="fas fa-cogs me-2"></i>Website Settings
                    </a>




                @elseif(Auth::user()->role === 'institution')
                    <a href="{{ route('institution.profile.edit') }}"
                        class="{{ request()->is('institution/profile') ? 'active' : '' }}">
                        <i class="fas fa-user me-2"></i> Profile
                    </a>
                    <a href="{{ route('institution.students.index') }}"
                        class="{{ request()->is('institution/students*') ? 'active' : '' }}">
                        <i class="fas fa-users me-2"></i> Manage Students
                    </a>

                    <div class="sidebar-dropdown {{ request()->is('institution/events*') ? 'open' : '' }}">
                        <a href="#" class="dropdown-toggle {{ request()->is('institution/events*') ? 'active' : '' }}">
                            <i class="fas fa-calendar-days me-2"></i> Events
                        </a>
                        <ul class="submenu">
                            <li>
                                <a href="{{ route('institution.events.index') }}"
                                    class="{{ request()->routeIs('institution.events.index') ? 'active' : '' }}">
                                    <i class="fas fa-list me-2"></i> Events List
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('institution.events.printAll') }}"
                                    class="{{ request()->routeIs('institution.events.printAll') ? 'active' : '' }}">
                                    <i class="fas fa-print me-2"></i> Print All Events
                                </a>
                            </li>
                        </ul>
                    </div>

                    <a href="{{ route('institution.events.participations') }}"
                        class="{{ request()->is('institution/participations*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check me-2"></i> Event Participations
                    </a>

                    {{-- Results Parent Menu --}}
                    <div class="sidebar-dropdown {{ request()->is('institution/results*') ? 'open' : '' }}">
                        <a href="#" class="dropdown-toggle {{ request()->is('institution/results*') ? 'active' : '' }}">
                            <i class="fas fa-trophy me-2"></i> Results
                        </a>
                        <ul class="submenu">
                            <li>
                                <a href="{{ route('institution.results.index') }}"
                                    class="{{ request()->routeIs('institution.results.index') ? 'active' : '' }}">
                                    <i class="fas fa-eye me-2"></i> View Results
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('institution.results.institution') }}"
                                    class="{{ request()->is('institution/results/institution*') ? 'active' : '' }}">
                                    <i class="fas fa-user-check me-2"></i> Our Results
                                </a>
                            </li>
                        </ul>
                    </div>
                    {{-- Leaderboard --}}
                    <a href="{{ route('institution.leaderboard') }}"
                        class="nav-link {{ request()->routeIs('institution.leaderboard') ? 'active' : '' }}">
                        <i class="fas fa-trophy me-2"></i> Leaderboard
                    </a>

                @elseif(Auth::user()->role === 'student')
                    <a href="{{ route('student.profile.edit') }}"
                        class="{{ request()->is('student/profile') ? 'active' : '' }}">
                        <i class="fas fa-user me-2"></i> Profile
                    </a>
                    <div class="sidebar-dropdown {{ request()->is('student/events*') ? 'open' : '' }}">
                        <a href="#" class="dropdown-toggle {{ request()->is('student/events*') ? 'active' : '' }}">
                            <i class="fas fa-calendar-days me-2"></i> Events
                        </a>
                        <ul class="submenu">
                            <li>
                                <a href="{{ route('student.events.index') }}"
                                    class="{{ request()->routeIs('student.events.index') ? 'active' : '' }}">
                                    <i class="fas fa-list me-2"></i> Events List
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('student.events.printAll') }}"
                                    class="{{ request()->routeIs('student.events.printAll') ? 'active' : '' }}">
                                    <i class="fas fa-print me-2"></i> Print All Events
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('student.events.my') }}"
                                    class="{{ request()->routeIs('student.events.my') ? 'active' : '' }}">
                                    <i class="fas fa-list-check me-2"></i> My Events
                                </a>
                            </li>
                        </ul>
                    </div>
                    {{-- Results Dropdown --}}
                    <div class="sidebar-dropdown {{ request()->is('student/results*') ? 'open' : '' }}">
                        <a href="#" class="dropdown-toggle {{ request()->is('student/results*') ? 'active' : '' }}">
                            <i class="fas fa-trophy me-2"></i> Results
                        </a>
                        <ul class="submenu">
                            <li>
                                <a href="{{ route('student.results.index') }}"
                                    class="{{ request()->routeIs('student.results.index') ? 'active' : '' }}">
                                    <i class="fas fa-calendar-days me-2"></i> Event Wise Results
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('student.results.my-results') }}"
                                    class="{{ request()->routeIs('student.results.my-results') ? 'active' : '' }}">
                                    <i class="fas fa-eye me-2"></i> My Results
                                </a>
                            </li>
                        </ul>
                    </div>
                    <a href="{{ route('student.leaderboard') }}"
                        class="nav-link {{ request()->routeIs('student.leaderboard') ? 'active' : '' }}">
                        <i class="fas fa-trophy me-2"></i> Leaderboard
                    </a>


                @elseif(Auth::user()->role === 'judge')
                    <a href="{{ route('judge.profile.edit') }}"
                        class="{{ request()->is('judge/profile') ? 'active' : '' }}">
                        <i class="fas fa-user me-2"></i> Profile
                    </a>
                    <a href="{{ route('judge.events.index') }}"
                        class="{{ request()->is('judge/events*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check me-2"></i> My Events
                    </a>

                @elseif(Auth::user()->role === 'coordinator')
                    <a href="{{ route('coordinator.profile.edit') }}"
                        class="{{ request()->is('coordinator/profile*') ? 'active' : '' }}">
                        <i class="fas fa-user me-2"></i> Profile
                    </a>
                    <a href="{{ route('coordinator.events.index') }}"
                        class="{{ request()->is('coordinator/events*') && !request()->routeIs('coordinator.events.scan') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check me-2"></i> My Events
                    </a>
                    <a href="{{ route('coordinator.scan.index') }}"
                        class="{{ request()->routeIs('coordinator.scan.index', 'coordinator.events.scan') ? 'active' : '' }}">
                        <i class="fas fa-qrcode me-2"></i> Scan &amp; Slot
                    </a>
                @endif

            </nav>

        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
        </form>
    </aside>

    <!-- Main -->
    <div class="main">
        <header class="header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <i class="fas fa-bars menu-toggle" onclick="toggleSidebar()"></i>
                <h1 class="mb-0">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                @if(Auth::check())
                    <div class="d-none d-md-flex flex-column text-end">
                        <span class="fw-semibold text-dark">{{ Auth::user()->name }}</span>
                        <small class="text-muted text-capitalize">{{ Auth::user()->role }}</small>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit"
                            class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1 shadow-sm px-3 py-1 rounded-pill">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                @endif
                <div class="header-logo">
                    <img src="{{ asset('assets/images/1-01.png') }}" alt="Logo" height="60">
                </div>
            </div>
        </header>

        <main>
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const dropdowns = document.querySelectorAll('.sidebar-dropdown');

            dropdowns.forEach(function (dropdown) {
                const toggle = dropdown.querySelector('.dropdown-toggle');

                toggle.addEventListener('click', function (e) {
                    e.preventDefault();
                    dropdown.classList.toggle('open');
                });

                // Auto-open if child has active
                if (dropdown.querySelector('.submenu .active')) {
                    dropdown.classList.add('open');
                }
            });


        });

    </script>

    @stack('scripts')
    @yield('scripts')

</body>

</html>