<nav class="app-header navbar navbar-expand bg-body shadow-sm">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item"> <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"> <i class="bi bi-list"></i> </a> </li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-center">
                    <!-- Theme Toggle beside User Menu -->
                    <!-- <li class="nav-item">-->
                    <!--    <div class="theme-toggle-btn shadow-sm" id="themeToggler" title="Toggle Light/Dark Mode">-->
                    <!--        <i class="bi bi-moon-stars" id="themeIcon"></i>-->
                    <!--    </div>-->
                    <!--</li> style="font-size: 0.9rem;"-->
                   
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name={{ session('user_name') }}+&background=4f46e5&color=fff" class="user-image rounded-circle shadow-sm" alt="User Image" style="width: 40px;">
                            <div class="d-none d-md-block text-start">
                                <span class="fw-bold d-block" >{{ session('user_name') }} </span>
                                <span class="user-role-label">{{ session('user_role') }}</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
