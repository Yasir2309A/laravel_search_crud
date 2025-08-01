<?php

namespace App\Http\Controllers;

use App\Models\crud;
use Illuminate\Http\Request;

class CrudController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('Admin.form');
    }

    public function showdata()
    {
        $data = crud::paginate(2);
        return view('Admin.table',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    { 
      $validatedData = $request->validate([
      'name'     => 'required|string|max:255',
      'email'    => 'required|email|unique:cruds,email',
      'phone'    => 'nullable|digits_between:10,15',
      'password' => 'required|string|min:6',
      'gender'   => 'required|in:Male,Female,Other',
       ], [
    'email.unique' => 'This email address is already registered.',
]);


        $insert = new crud();
        $insert->name = $request->name;
        $insert->email = $request->email;
        $insert->phone = $request->phone;
        $insert->password = $request->password;
        $insert->gender = $request->gender;
        $insert->save();

       return redirect()->route('Admin.table')->with('success', 'Login successful!');

    }

    
    public function loginform()
    {
       return view('Admin.login');
    }

    public function login(Request $request)
    {      
    // Validate input
    $request->validate([   
        
        'email'    => 'required|email',
        'password' => 'required|string',
        
    ]);

    // User ko database se fetch karo
    $user = crud::where('email', $request->email)->first();

    // User check karo
    if ($user && $user->password === $request->password) {
        // ✅ Session set karo
        session([
                 'user_id' => $user->id,
                 'user_name' => $user->name,
                 'user_email' => $user->email,
        ]);

        return redirect()->route('Admin.table')->with('success', 'Login successful!');
    }

    return back()->with('error', 'Invalid email or password!');
}

  public function logout()
  {
    session()->flush();
     return redirect()->route('Admin.login')->with('success', 'Logout successful!');
  }

  public function search(Request $request)
  {
     $search = $request->input('search');
     $data = crud::where('email','like','%' .$search. '%')->get();
     $data_n = crud::where('name','like','%' .$search. '%')->get();
     return view('Admin.table',compact('data','data_n','search'));
  }
    /**
     * Display the specified resource.
     */
    public function show(crud $crud)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $edt = crud::find($id);
        return View('Admin.update',compact('edt'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
          $validatedData = $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'phone'    => 'nullable|digits_between:10,15',
        'password' => 'required|string|min:6',
        'gender'   => 'required|in:Male,Female,Other',
    ]);

      $upd = crud::find($id);
      $upd->name = $request->name;
      $upd->email = $request->email;
      $upd->phone = $request->phone;
      $upd->password = $request->password;
      $upd->gender =  $request->gender;
      $upd->update();
      
      return redirect()->route('Admin.table')->with('success', 'Data Update successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $dlt = crud::find($id);
        $dlt->delete();
       return redirect()->route('Admin.table')->with('success', 'Data deleted successfully!');

    }


}
