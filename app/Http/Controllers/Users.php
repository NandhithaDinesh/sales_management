<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Users extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = Country::all();
        $users = User::all();
        $roles = Role::where('status', 1)->get();
        return view('backend.pages.users.index', compact('users', 'countries', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|max:255',
            'role'   => 'required',
            'email'  => 'required|email|unique:users,email',
            'mobile' => 'required|digits_between:7,15|unique:users,mobile',
            'password' => 'required',
            'country'         => 'nullable|exists:countries,id',
            'state'         => 'nullable|exists:states,id',
            'city'         => 'nullable|exists:cities,id',
            'address'         => 'nullable|string|max:500',
            'pincode'      => 'nullable|string|max:10',
        ]);


        $data = $request->all();
        $data['password'] = Hash::make($request->password);
        $country_name = Country::where('id', $request->country)->value('name');
        $state_name = State::where('id', $request->state)->value('name');
        $city_name = City::where('id', $request->city)->value('name');
        $data['name']   = $request->name;
        $data['email']  = $request->email;
        $data['mobile'] = $request->mobile;
        $data['country'] = $request->country;
        $data['state'] = $request->state;
        $data['city'] = $request->city;
        $data['country_name'] = $country_name;
        $data['state_name'] = $state_name;
        $data['city_name'] = $city_name;
        $data['address'] = $request->address;
        $data['pincode'] = $request->pincode;
        User::create($data);
        session()->flash('success', 'User created successfully.');
        return redirect()->route('admin.users.index')->with('success', 'user created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $validated = $request->validate([
            'name'   => 'required|max:255',
            'role'   => 'required',
            'email'  => 'required|email|unique:users,email,' . $request->id,
            'mobile' => 'required|digits_between:7,15|unique:users,mobile,' . $request->id,
            'password' => 'required',
            'country'         => 'nullable|exists:countries,id',
            'state'         => 'nullable|exists:states,id',
            'city'         => 'nullable|exists:cities,id',
            'address'         => 'nullable|string|max:500',
            'pincode'      => 'nullable|string|max:10',
            'status' => 'nullable|in:0,1',
        ]);


        $data = $request->all();
        $country_name = Country::where('id', $request->country)->value('name');
        $state_name = State::where('id', $request->state)->value('name');
        $city_name = City::where('id', $request->city)->value('name');
        $data['name']   = $request->name;
        $data['email']  = $request->email;
        $data['mobile'] = $request->mobile;
        $data['country'] = $request->country;
        $data['state'] = $request->state;
        $data['city'] = $request->city;
        $data['country_name'] = $country_name;
        $data['state_name'] = $state_name;
        $data['city_name'] = $city_name;
        $data['address'] = $request->address;
        $data['pincode'] = $request->pincode;
        $unit = User::findOrFail($id);
        $unit->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
