@extends('master')
@section('title','ویرایش دسته بندی')
@section('main')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="jumbotron jum-table snow-container">
                <canvas id="snow-canvas"></canvas>
                <form role="form" method="post"
                      action="{{route('categories.update', ['category' => $category->id])}}">
                    @csrf
                    @method('put')
                    <h4>ویرایش دسته</h4>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="title">عنوان دسته</label>
                            <input type="text" name="title" class="form-control" id="title"
                                   value="{{$category->title}}"
                                   placeholder="نام دسته را وارد کنید" {{--required--}}>
                        </div>
                        @error('title')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <button name="editCategory" type="submit" class="btn btn-primary">ویرایش</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
