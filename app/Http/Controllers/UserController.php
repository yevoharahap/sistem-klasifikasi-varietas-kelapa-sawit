<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | LIST USER
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {

        $search = $request->search;

        $users = User::when($search, function ($query) use ($search) {

                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");

            })

            ->latest()

            ->paginate(10);

        return view('user.index', compact('users'));

    }



    /*
    |--------------------------------------------------------------------------
    | FORM CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {

        return view('user.create');

    }



    /*
    |--------------------------------------------------------------------------
    | STORE USER
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {

        $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users',

            'password' => 'required|min:6'

        ]);



        User::create([

            'name' => $request->name,

            'email' => $request->email,

            'password' => Hash::make($request->password)

        ]);



        return redirect()

            ->route('user.index')

            ->with('success', 'User berhasil ditambahkan');

    }



    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {

        $user = User::findOrFail($id);

        return view('user.edit', compact('user'));

    }



    /*
    |--------------------------------------------------------------------------
    | UPDATE USER
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {

        $user = User::findOrFail($id);



        $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users,email,' . $user->id,

        ]);



        $data = [

            'name' => $request->name,

            'email' => $request->email,

        ];



        if ($request->password) {

            $data['password'] = Hash::make($request->password);
        }



        $user->update($data);



        return redirect()

            ->route('user.index')

            ->with('success', 'User berhasil diupdate');

    }



    /*
    |--------------------------------------------------------------------------
    | DELETE USER
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {

        $user = User::findOrFail($id);

        $user->delete();



        return redirect()

            ->route('user.index')

            ->with('success', 'User berhasil dihapus');

    }

}