<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <span class="brand-link brand-text font-weight-light">پنل مدیریت</span>

    <!-- Sidebar -->
    <div class="sidebar">
        <div style="direction: rtl">
            <!-- Sidebar user panel (optional) -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="{{Vite::asset('resources/img/dragon.png')}}" class="img-circle elevation-2"
                         alt="User Image">
                </div>
                <div class="info my-auto">
                    <a href="/" class="d-block">دفترچه تلفن</a>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">
                    <!-- Add icons to the links using the .nav-icon class
                         with font-awesome or any other icon font library -->
                    <li class="nav-item has-treeview menu-open">
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('categories.create') }}" class="nav-link {{ request()->routeIs('categories.create') ? 'bg-primary' : '' }}">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>ثبت دسته بندی</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.index') ? 'bg-primary' : '' }}">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>لیست دسته بندی</p>
                                </a>
                            </li>

                        </ul>
                    </li>
                    <li class="nav-item has-treeview menu-open">
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('members.create') }}" class="nav-link {{ request()->routeIs('members.create') ? 'bg-primary' : '' }}">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>ثبت مخاطب</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('members.index') }}" class="nav-link {{ request()->routeIs('members.index') ? 'bg-primary' : '' }}">
                                    <i class="fa-solid fa-gauge nav-icon"></i>
                                    <p>لیست مخاطبین</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="/logout" class="nav-link">
                            <i class="nav-icon fa-solid fa-gauge text-info"></i>
                            <p>
                                خروج
                            </p>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
    </div>
    <!-- /.sidebar -->
</aside>
