<nav class="main-header navbar navbar-expand bg-white navbar-light border-bottom">
    <!-- Left navbar links -->
    <ul class="navbar-nav me-3">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#"><i class="fa fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="../" class="nav-link">پیشخوان</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="/logout" class="nav-link">خروج</a>
        </li>
    </ul>
    <ul class="navbar-nav mr-auto">
        <li class="nav-item">
            <p class="nav-link mb-0">
                کاربر
                <span>{{ auth()->user()->name }}</span>
                خوش آمدید
            </p>
        </li>
    </ul>
</nav>
