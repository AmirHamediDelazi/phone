@extends('master')
@section('title','لیست دسته بندی')
@section('main')
    <div class="row justify-content-center">
        <div class="col-md-8 col-10">
            <div class="jumbotron jum-table snow-container">
                <canvas id="snow-canvas"></canvas>
                <table class="table table-primary table-striped table-bordered table-responsive-sm">
                    <thead>
                    <tr>
                        <th style="width: 10px">ردیف</th>
                        <th>عنوان</th>
                        <th>حذف</th>
                        <th style="width: 40px">ویرایش</th>
                    </tr>
                    </thead>
                    <tbody>

                    @foreach ($categories as $c => $category)
                        <tr>
                            <td>{{$categories->firstItem() + $c}}</td>
                            <td>{{$category->title}}</td>
                            <td>
                                <form role="form" method="post"
                                      action="{{route('categories.destroy', ['category' => $category->id])}}">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="bg-transparent border-transparent">
                                        <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="{{route('categories.edit', ['category' => $category->id])}}">
                                    <i style="font-size: 30px;" class="fa-solid fa-pen-nib"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
