@extends('auth.master')

@section('title','ثبت نام')
@section('main')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="login-box">
                    <div class="login-logo">
                        <h2 class="text-white">ثبت نام</h2>
                    </div>
                    <!-- /.login-logo -->
                    <div class="card custom-shadow">
                        <div class="card-body login-card-body">
                            <p class="login-box-msg">فرم زیر را تکمیل و گزینه ثبت نام را بزنید</p>
                            <form method="post" action="{{ route('register') }}">
                                @csrf
                                <div class="input-group mb-3">
                                    <input type="text" name="name" id="name" class="form-control" placeholder="نام کاربری">
                                    <div class="input-group-append">
                                        <span class="fa fa-envelope input-group-text"></span>
                                    </div>
                                    @error('name')
                                        <span class="text-danger text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="input-group mb-3">
                                    <input type="email" name="email" id="email" class="form-control" placeholder="ایمیل">
                                    <div class="input-group-append">
                                        <span class="fa fa-envelope input-group-text"></span>
                                    </div>
                                    @error('email')
                                        <span class="text-danger text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="input-group mb-3">
                                    <input type="password" name="password" id="password" class="form-control" placeholder="رمز عبور">
                                    <div class="input-group-append">
                                        <span class="fa fa-lock input-group-text"></span>
                                    </div>
                                    @error('password')
                                    <span class="text-danger text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="input-group mb-3">
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="تکرار رمز عبور">
                                    <div class="input-group-append">
                                        <span class="fa fa-lock input-group-text"></span>
                                    </div>
                                    @error('password_confirmation')
                                    <span class="text-danger text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary mt-3 btn-block btn-flat rounded-pill">ثبت نام</button>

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
                        </div>
                        <!-- /.login-card-body -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
