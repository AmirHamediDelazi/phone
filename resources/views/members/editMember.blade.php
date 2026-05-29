@extends('master')
@section('title','ویرایش مخاطب')
@section('main')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="jumbotron jum-table snow-container">
                <canvas id="snow-canvas"></canvas>

                <form role="form" method="post" action="{{route('members.update', ['member' => $member->id])}}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="category_id">عنوان دسته</label>
                            <select class="form-control" name="category_id" id="category_id">
                                <option value="">انتخاب کنید</option>
                                @foreach($categories as $category)
                                    <option
                                        value="{{$category->id}}"
                                        {{$member->category_id == $category->id ? 'selected' : ''}}>{{$category->title}}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="first_name">نام</label>
                            <input type="text" name="first_name" class="form-control" id="first_name"
                                   placeholder="نام خود را وارد کنید" value="{{$member->first_name}}">
                            @error('first_name')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="last_name">نام خانوادگی</label>
                            <input type="text" name="last_name" class="form-control" id="last_name"
                                   placeholder="نام خانوادگی خود را وارد کنید" value="{{$member->last_name}}">
                            @error('last_name')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="mobile">شماره تماس</label>
                            <input type="text" name="mobile" class="form-control" id="mobile"
                                   placeholder="شماره تماس خود را وارد کنید" value="{{$member->mobile}}">
                            @error('mobile')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="phone">تلفن ثابت</label>
                            <input type="text" name="phone" class="form-control" id="phone"
                                   placeholder="تلفن ثابت را وارد کنید" value="{{$member->phone}}">
                        </div>
                        <div class="form-group">
                            <label for="address">آدرس</label>
                            <textarea name="address" class="form-control" id="address" rows="5">{{$member->address}}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="image">تصویر</label>
                            <input class="form-control" type="file" name="image" id="image">
                            <img style="width: 100px; margin-top: 10px;" src="{{asset('./uploads/' . $member->image)}}" alt="">
                            @error('image')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                    </div>
                    <!-- /.card-body -->

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">ویرایش</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
