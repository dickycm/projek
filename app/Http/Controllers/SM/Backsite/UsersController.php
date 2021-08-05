<?php

namespace App\Http\Controllers\SM\Backsite;

use App\Http\Controllers\Controller;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

use App\Http\Requests\UserManagement\detailUsers\StoreDetailUserRequest;
use App\Http\Requests\UserManagement\detailUsers\UpdateDetailUserRequest;

use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Gate;
use File;
use Hash;
use App\Role;
use App\User;
use App\Models\UserManagement\DetailUsers;

use Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class UsersController extends Controller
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
        abort_if(Gate::denies('user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $users = User::whereHas('detail_users', function ($query) { return $query->where('application_types_id', 2); })
                    ->paginate(100);
        $roles = Role::all()->pluck('title', 'id');

        return view('pages.backsite.user-management.users.index', compact('users', 'roles'));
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
    public function store(StoreUserRequest $request, StoreDetailUserRequest $request_detail_user)
    {
        $data = $request->all();

        // hash password
        $data['password'] = Hash::make('Admin@12345');

        // save to user
        $user = User::create($data);
        $ids = $user['id'];

        // save to role
        $user->roles()->sync($request->input('roles', []));

        // get request for detail user
        $data_detail_users = $request_detail_user->all();

        // set application types
        $data_detail_users['application_types_id'] = 2;

        // set mobile phone
        $data_detail_users['mobile_phone'] = str_replace(' ', '', $data_detail_users['mobile_phone']);
        $data_detail_users['mobile_phone'] = str_replace('_', '', $data_detail_users['mobile_phone']);

        // set detail users
        $data_detail_users['users_id'] = $user->id;

        // save to detail users
        $request_detail_user = DetailUsers::create($data_detail_users);

        alert()->success('Success Message','Save data has been success');
        return redirect()->route('backsite.users.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        abort_if(Gate::denies('user_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user->load('roles');

        return view('pages.backsite.user-management.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        abort_if(Gate::denies('user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $roles = Role::where('id', '<>', 3)->pluck('title', 'id');
        $user->load('roles');

        return view('pages.backsite.user-management.users.edit', compact('roles', 'user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->all();

        $user->update($data);
        $user->roles()->sync($request->input('roles', []));

        // get request for detail user

        // set mobile phone
        $data['mobile_phone'] = str_replace(' ', '', $data['mobile_phone']);
        $data['mobile_phone'] = str_replace('_', '', $data['mobile_phone']);

        // set detail users
        $user = DetailUsers::findOrFail($user->id);
        $user->mobile_phone = $data['mobile_phone'];
        $user->information = $data['information'];
        $user->save();

        alert()->success('Success Message','Update data has been success');
        return redirect()->route('backsite.users.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // checking photo for deleting photo from storadge
        $photo_profile = DetailUsers::where('users_id', $user->id)->first();

        if ($photo_profile->photo != "") {
            $data = 'storage/' . $photo_profile->photo;
            if (File::exists($data)) {
                File::delete($data);
            } else {
                File::delete('storage/app/public/' . $photo_profile->photo);
            }
        }

        // delete users
        $user->forceDelete();

        // delete detail users
        DetailUsers::where('users_id', $user->id)->forceDelete();

        alert()->success('Success Message','Delete data has been success');
        return back();
    }
    
}
