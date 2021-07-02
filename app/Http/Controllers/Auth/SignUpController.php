<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Foundation\Auth\RegistersUsers;
use App\Providers\RouteServiceProvider;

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
use App\Models\UserManagement\RoleUser;

use Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SignUpController extends Controller
{
    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return abort(404);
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
    public function store(Request $request, StoreDetailUserRequest $request_detail_user)
    {
        $data = $request->all();

        $data['password'] = Hash::make($data['password']);

        // save to user
        $user = User::create($data);
        $ids = $user['id'];

        // save to role
        $roles = new RoleUser;
        $roles->user_id = $ids;
        $roles->role_id = 3;
        $roles->save();

        // get request for detail user
        $data_detail_users = $request_detail_user->all();

        // create code
        // ------------------------------------------------
        // set date
        $dates = date('ymd');
        // set format code & date
        $code_register = 'MEMBER'.$dates;
        // checking last code employee
        $register_users = DetailUsers::where('code', 'like', '%'.$code_register.'%')->orderBy('code', 'desc')->first();

        if(isset($register_users['code'])){
            // proses change position number
            $number_code = substr($register_users['code'], -4);  // get only number code (S20 05 0001) --> 4 string right
            $number_code = $number_code + 1;
            $number_code = sprintf("%04d", $number_code);  // set month with number code
            
            // proses concat code and number
            $string_code = substr($register_users['code'], 0, -4);  // get only string code (S20 050001) --> 6 string right
            $new_code = $string_code . $number_code;
        }else{
            $new_code = $code_register . '0001';
        }

        // set code
        $data_detail_users['code'] = $new_code;
        // ------------------------------------------------

        // set detail users
        $data_detail_users['users_id'] = $user->id;
        $data_detail_users['type_users_id'] = 2;

        // save to detail users
        $request_detail_user = DetailUsers::create($data_detail_users);

        alert()->success('Success Message','Register has been success');
        return redirect()->route('login');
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
    public function register_member(){

        return view('auth.signup');
    
    }

}
