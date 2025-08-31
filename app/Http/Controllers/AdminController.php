<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Complaints;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function adminDash()
    {
        return view("adminDash");
    }

    public function manageResidents()
    {
        $residents = User::all();
        return view('manageRes', compact('residents'));
    }

    public function deleteResidents($id)
    {
        User::find($id)->delete();
        return redirect()->back()->with('success','Resident Deleted Successfully..!!');
    }

    public function showComplaints()
    {
        $complaints = Complaints::with('user')->get();
        return view('manageComp', ['complaints' => $complaints]);
    }

    
    public function changeStatus($id)
    {
        $complaint = Complaints::findOrFail($id);
        if ($complaint->status === 'Pending') {
            $complaint->status = 'Solved';
            $complaint->save();
        }

        return redirect()->route('manage-complaint')->with('success', 'Complaint status updated successfully.');
    }

    public function editRes($id)
    {
        $data = User::find($id);
        return view('editRes', compact('data'));
    }

    public function updateResident(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'address' => 'required',
            'contact' => 'required',
            'password' => 'required|min:5'
        ]);

        $resident = User::find($id);
        $resident->name = $request->name;
        $resident->email = $request->email;
        $resident->address = $request->address;
        $resident->contact = $request->contact;
        $resident->password = $request->password;
        $resident->save();

        return redirect()->back()->with('success','Resident Updated Successfully..!!');
    }
}





