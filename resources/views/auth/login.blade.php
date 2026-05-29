@extends('auth.master')

@section('title','ورود')
@section('main')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="login-box">
                <div class="login-logo">
                    <h2 class="text-white">ورود به سایت</h2>
                </div>
                <!-- /.login-logo -->
                <div class="card custom-shadow">
                    <div class="card-body login-card-body">
                        <p class="login-box-msg">فرم زیر را تکمیل کنید و ورود بزنید</p>
                        <form method="post" action="{{ route('login') }}">
                            @csrf
                            <div class="input-group mb-3">
                                <input type="email" name="email" id="email" class="form-control" placeholder="ایمیل">
                                <div class="input-group-append">
                                    <span class="fa fa-envelope input-group-text"></span>
                                </div>
                            </div>
                            <div class="input-group mb-3">
                                <input type="password" name="password" id="password" class="form-control" placeholder="رمز عبور">
                                <div class="input-group-append">
                                    <span class="fa fa-lock input-group-text"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="checkbox icheck">
                                        <label>
                                            <input type="checkbox" name="remember" value="true"> یاد آوری من
                                        </label>
                                    </div>
                                </div>
                                <!-- /.col -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-block btn-flat rounded-pill">ورود</button>
                                </div>
                                <!-- /.col -->
                            </div>
                        </form>

                        {{--<div class="social-auth-links text-center mb-3">
                            <p>- OR -</p>
                            <a href="#" class="btn btn-block btn-primary">
                                <i class="fa fa-facebook mr-2"></i> ورود با اکانت فیسوبک
                            </a>
                            <a href="#" class="btn btn-block btn-danger">
                                <i class="fa fa-google-plus mr-2"></i> ورود با اکانت گوگل
                            </a>
                        </div>--}}
                        <!-- /.social-auth-links -->

                        <p class="my-2">
                            <a href="#">رمز عبورم را فراموش کرده ام.</a>
                        </p>
                        <p class="my-2">
                            <a href="/register" class="text-center">ثبت نام</a>
                        </p>
                    </div>
                    <!-- /.login-card-body -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
