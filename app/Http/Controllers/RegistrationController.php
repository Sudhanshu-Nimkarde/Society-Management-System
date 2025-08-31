<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Complaints;
use Illuminate\Support\Facades\Auth;



class RegistrationController extends Controller
{
    public function register()
    {
        return view("resRegistration");
    }

    public function storeResident(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'address' => 'required',
            'contact' => 'required',
            'password' => 'required|min:5'
        ]);

        $resident = new User();
        $resident->name = $request->name;
        $resident->email = $request->email;
        $resident->address = $request->address;
        $resident->contact = $request->contact;
        $resident->password = $request->password;
        $resident->save();

        return redirect()->back()->with('success','Resident Registered Successfully..!!');
    }

    public function login()
    {
        return view("login");
    }

    public function residentAuth(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if($validator->passes())
        {
            if(Auth::attempt($credentials))
            {
                return redirect()->route('res-profile');
            }
            else
            {
                return redirect()->back()->with('error', 'LogIn Failed'); 
            }
        }
        else
        {
            return redirect()->back()->withErrors($validator);
        }
    }

    public function resProfile()
    {    
        $id = Auth::user()->id;
        $resident = User::find($id);
        return view('resProfile', ['resident'=> $resident]);    
    }

    public function resComplaints()
    {
        return view("resComplaint");
    }

    public function storeComplaints(Request $request)
    {
    
    $request->validate([
        'complaint' => 'required|string|max:255',
        'complaint_type' => 'required|string|max:255',
        'description' => 'required|string',
        'date' => 'required|date',
    ]);

    Complaints::create([
        'complaint' => $request->complaint,
        'complaint_type' => $request->complaint_type,
        'user_id' => auth()->id(),
        'date' => $request->date,
        'description' => $request->description,
        'status' => 'Pending',
    ]);

    return redirect()->back()->with('success', 'Complaint registered successfully.');
    }

    public function myComplaints()
    {
        $complaints = Complaints::where('user_id', auth()->id())->get();
        return view('myComplaints', ['complaints' => $complaints]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }


    

}
