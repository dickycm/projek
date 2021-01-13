<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserManagement\manageAccount\UpdateManageAccountRequest;

use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Gate;
use File;
use Hash;
use App\User;

use App\Mail\EmailForgotPassword;
use Mail;

use Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ManageAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('auth.check');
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
        return view('auth.reset', compact('id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateManageAccountRequest $request, $id)
    {
        $data = $request->all();
        $data['password'] = Hash::make($data['password']);

        $user = User::where('id', $id)->first();

        if(isset($user)){

            $user = User::find($id);
            $user->password = $data['password']; 
            $user->save();

            alert()->success('Success Message','Password has been changed');
            return redirect()->route('login');
        }else{
            alert()->warning('Information Message','Sorry, Account not found!');
            return back();
        }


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
    public function check(Request $request)
    {
        $data = $request->all();
        
        $user = User::where('email', $data['email'])->first();

        if(isset($user)){
            // email send
            $myEmail = $data['email'];
    
            $details = [
                'title' => 'Perubahan Password Akun Peradi',
                'url' => 'https://client-peradi-new.jicosdev.com/forgot_password/'.$user['id'].'/edit',
            ];
    
            Mail::to($myEmail)->send(new EmailForgotPassword($details));

            alert()->success('Success Message','Email available, Please check your email for change your password');
            return back();
        }else{
            alert()->warning('Information Message','Email not found.');
            return back();
        }

    }
}
