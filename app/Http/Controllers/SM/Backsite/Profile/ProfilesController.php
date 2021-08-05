<?php

namespace App\Http\Controllers\SM\Backsite\Profile;

use App\Http\Controllers\Controller;

use App\Http\Requests\UpdateAccountRequest;
use App\Http\Requests\UpdateSecurityRequest;
use App\Http\Requests\UploadPhotoProfileRequest;

use App\Http\Requests\UserManagement\detailUsers\UpdateDetailUserRequest;

use App\User;
use App\Models\UserManagement\DetailUsers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Auth;
use File;
use Hash;

class ProfilesController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = User::findOrFail(Auth::user()->id);
        $detail_user = DetailUsers::where('users_id', Auth::user()->id)->first();

        return view('pages.backsite.profile.index', compact('user', 'detail_user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return abort(404);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return abort(404);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return abort(404);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        return abort(404);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return abort(404);
    }


    // custom
    public function updateAccount(UpdateAccountRequest $request, UpdateDetailUserRequest $request_detail_user, $id)
    {
        // update to users
        $data = $request->all();
        $user = User::where('id', $id)->first();
        $user->update($data);

        $data = $request_detail_user->all();

        // set mobile phone
        $data['mobile_phone'] = str_replace(' ', '', $data['mobile_phone']);
        $data['mobile_phone'] = str_replace('_', '', $data['mobile_phone']);

        $item = DetailUsers::where('users_id', $user['id'])->first();
        $item->update($data);

        alert()->success('Success Message','Update account has been success');
        return redirect()->route('backsite.profiles.index');
    }

    public function updateSecurity(UpdateSecurityRequest $request, User $user, $id)
    {
        $data = $request->all();

        $item = User::findOrFail($id);

        if (Hash::check($data['current_password'], auth()->user()->password)) {
            $data['password'] = Hash::make($data['password']);
            $item->update($data);

            alert()->success('Success Message','Update password has been success');
            return redirect()->route('backsite.profiles.index');
        }else{
            alert()->warning('Information Message','Your password was not found, please enter your correct password');
            return back();
        }
    }

    public function uploadPhotoProfile(UploadPhotoProfileRequest $request, DetailUsers $detail_users, $id)
    {
        // first checking old photo to delete from storage
        $get_item = DetailUsers::where('users_id', $id)->first();

        $position_string = strpos($get_item['photo'], 'assets');
        $get_item = substr($get_item['photo'], $position_string);

        $data = $get_item;
        $data = 'storage/'.$get_item;
        
        if (File::exists($data)) {
            File::delete($data);
        }else{
            $get_item = str_replace("storage/","", $data);
            File::delete('storage/app/public/'.$get_item);
        }
        
        // second get all request & set new path to request field path
        $data = $request->all();
        $data['photo'] = $request->file('photo')->store(
            'assets/photo-profile', 'public'
        );
        
        // third get first record as id user and update path
        $item = DetailUsers::where('users_id', $id)->first();
        $item->update($data);

        alert()->success('Success Message','Update profile picture has been success');
        return redirect()->route('backsite.profiles.index');
    }

    public function resetPhotoProfile(DetailUsers $detail_users, $id)
    {
        // first checking old photo to delete from storage
        $get_item = DetailUsers::where('users_id', $id)->first();
        $ids = $get_item['id'];

        $position_string = strpos($get_item['photo'], 'assets');
        $get_item = substr($get_item['photo'], $position_string);

        $data = 'storage/'.$get_item;
        if (File::exists($data)) {
            File::delete($data);
        }else{
            File::delete('storage/app/public/'.$get_item);
        }

        // second update value to null string
        $data = DetailUsers::find($ids);
        $data->photo = '';
        $data->save();

        alert()->success('Success Message','Reset profile picture has been success');
        return redirect()->route('backsite.profiles.index');
    }

}
