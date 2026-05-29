<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberRequest;
use App\Models\Category;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return View
     */
    public function index(): View
    {
        $members = Member::latest()->paginate(10);
        return view('members.listMember', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return View
     */
    public function create()
    {
        $categories = Category::all();
        return view('members.addMember', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     * @return RedirectResponse
     */
    public function store(MemberRequest $request)
    {
        $fileName = Carbon::now()->microsecond . $request->image->getClientOriginalName();
        $request->image->move(public_path(env('MEMBER_UPLOAD_IMAGE_PATH')), $fileName);

        Member::create([
            'category_id' => $request->category_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'mobile' => $request->mobile,
            'phone' => $request->phone,
            'address' => $request->address,
            'image' => $fileName
        ]);

        alert()->success('عمیلات موفق', 'ثبت مخاطب با موفقیت انجام شد');

        return redirect()->route('members.index');
    }

    /**
     * Display the specified resource.
     * @return View
     */
    public function show(Member $member)
    {
        return view('members.showAddress', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     * @return View
     */
    public function edit(Member $member)
    {
        $categories = Category::all();
        return view('members.editMember', compact('member', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     * @return RedirectResponse
     */
    public function update(MemberRequest $request, Member $member)
    {
        $input = $request->all();
        if ($request->has('image')) {
            unlink(public_path(env('MEMBER_UPLOAD_IMAGE_PATH')) . $member->image);
            $fileName = Carbon::now()->microsecond . $request->image->getClientOriginalName();
            $request->image->move(public_path(env('MEMBER_UPLOAD_IMAGE_PATH')), $fileName);
            $input['image'] = $fileName;
        }

        $member->fill($input)->save();

        alert()->success('عمیلات موفق', 'ویرایش مخاطب با موفقیت انجام شد');

        return redirect()->route('members.index');
    }

    /**
     * Remove the specified resource from storage.
     * @return RedirectResponse
     */
    public function destroy(Member $member)
    {
        unlink(public_path(env('MEMBER_UPLOAD_IMAGE_PATH')) . $member->image);
        $member->delete();

        alert()->success('عمیلات موفق', 'حذف مخاطب با موفقیت انجام شد');

        return redirect()->back();
    }
}
