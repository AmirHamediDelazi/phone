@extends('master')
@section('title','لیست مخاطبین')
@section('main')
    <div class="row justify-content-center">
        <div class="col-md-auto col-10">
            <div class="jumbotron jum-table snow-container">
                <canvas id="snow-canvas"></canvas>

                <table class="table table-primary table-striped table-bordered table-responsive-sm">
                    <thead>
                    <tr>
                        <th style="width: 10px">ردیف</th>
                        <th>عنوان دسته</th>
                        <th>نام</th>
                        <th>نام خانوادگی</th>
                        <th>شماره تماس</th>
                        <th>تلفن ثایت</th>
                        <th>آدرس</th>
                        <th>تصویر</th>
                        <th>حذف</th>
                        <th style="width: 40px">ویرایش</th>
                    </tr>
                    </thead>
                    <tbody>

                    @foreach ($members as $m => $member)
                        <tr>
                            <td>{{$members->firstItem() + $m}}</td>
                            <td>{{$member->category->title}}</td>
                            <td>{{$member->first_name}}</td>
                            <td>{{$member->last_name}}</td>
                            <td>{{$member->mobile}}</td>
                            <td>{{$member->phone}}</td>
                            <td>
                                <a class="btn btn-primary"
                                   href="{{route('members.show',['member' => $member->id])}}">
                                    نمایش
                                </a>
                            </td>
                            <td><img style="width : 100%; height : 40px;" src="{{asset(env('MEMBER_UPLOAD_IMAGE_PATH') . $member->image)}}" alt="عکس پروفایل"></td>
                            <td>
                                <form role="form" method="post"
                                      action="{{route('members.destroy', ['member' => $member->id])}}">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="bg-transparent border-transparent">
                                        <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="{{route('members.edit', ['member' => $member->id])}}">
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
