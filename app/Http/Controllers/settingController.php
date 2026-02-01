<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\App;
use Barryvdh\DomPDF\Facade as PDF; // Ensure DomPDF Facade is being used

class settingController extends Controller
{
    //
    public function settings(){
        $admin=User::all();
        return view('settings',['admin'=>$admin]);
    }
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8',
        'role' => 'required|string|in:user,admin', // Validate role field
    ]);

    $user = new User();
    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->password = bcrypt($validated['password']);
    $user->role = $validated['role']; // Assign the role
    $user->save();

    return redirect()->back()->with('success', ucfirst($user->role) . ' added successfully!');
}

    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('settings', compact('admin'));
    }

    public function update(Request $request,string $id){
         $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8',
        'role' => 'required|string|in:user,admin', // Validate role field
    ]);


        $admin=User::find($id);
        $admin->name = $validated['name'];
        $admin->email = $validated['email'];
        $admin->password = bcrypt($validated['password']);
        $admin->role = $validated['role']; // Assign the role
        $admin->save();
        return view('settings',compact('admin'));
    }
    public function report(){
        return view('reports');
    }
    public function popup(){
        return view('popup');
    }
    public function AtRiskStudent()
    {
        // Fetch the data from the URL
        $name='Petram Future';
        $pdf=App::make('dompdf.wrapper');
        $pdf->loadView('atRisk',compact('name'));
        return $pdf->stream('Tourism'.time().'.pdf');
    }
    public function atRisk(){
        return view('atRisk');
    }
    public function high_score_students(){
        return view('high_score_students');
    }
}
