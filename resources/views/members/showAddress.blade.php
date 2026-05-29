@extends('master')
@section('title','آدرس مخاطب')
@section('main')
    <div class="row justify-content-center">
        <div class="col-10">
            <div class="jumbotron jum-table snow-container">
                <canvas id="snow-canvas"></canvas>

                {{$member->address}}
            </div>
            <a href="{{route('members.index')}}" class="btn btn-primary">بازگشت</a>
        </div>
    </div>
@endsection
