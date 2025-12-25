<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\Product;
use App\Models\Sales;
use App\Models\State;
use App\Models\Units;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Constraint\Count;

class Authentication extends Controller
{
    public function login()
    {
        return view('backend.pages.auth.login');
    }

    public function loginPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')
                ->with('success', 'Login successful.');
        }

        return back()->with('error', 'Invalid email or password.'); // fail response
    }

    public function register()
    {
        return view('backend.pages.auth.register');
    }

    public function registerPost(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'c_password' => 'required|same:password',
        ]);

        $data = $request->all();
        $data['password'] = Hash::make($request->password);
        User::create($data);

        return redirect()->route('login')->with('success', 'Registration successful. Please log in.');
    }

    public function adminDashboard()
    {
        $totalProduct = Product::select('status', 1)->count();
        $totalUnits = Units::select('status', 1)->count();
        $totalSales = Sales::select('status', 1)->count();
        $totalUsers = User::select('status', 1)->count();
        return view('backend.pages.dashboard', compact('totalProduct', 'totalUnits', 'totalSales', 'totalUsers'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
    public function profile()
    {
        $user = Auth::user();
        $countries = Country::all();
        return view('backend.pages.auth.profile', compact('user', 'countries'));
    }
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'nullable|email|unique:users,email,' . $user->id,
            'image'    => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
            'mobile'   => 'nullable|string|max:15',
            'current_password' => 'required_with:password',
            'password'         => 'nullable|min:6|confirmed',
            'country'         => 'nullable|exists:countries,id',
            'state'         => 'nullable|exists:states,id',
            'city'         => 'nullable|exists:cities,id',
            'address'         => 'nullable|string|max:500',
            'pincode'      => 'nullable|string|max:10',
        ]);

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->with(['error' => 'Current password is incorrect']);
            }

            $user->password = Hash::make($request->password);
        }

        $country_name = Country::where('id', $request->country)->value('name');
        $state_name = State::where('id', $request->state)->value('name');
        $city_name = City::where('id', $request->city)->value('name');
        $user->name   = $request->name;
        $user->email  = $request->email;
        $user->mobile = $request->mobile;
        $user->country = $request->country;
        $user->state = $request->state;
        $user->city = $request->city;
        $user->country_name = $country_name;
        $user->state_name = $state_name;
        $user->city_name = $city_name;
        $user->address = $request->address;
        $user->pincode = $request->pincode;


        if ($request->hasFile('image')) {
            $image      = $request->file('image');
            $imageName  = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('uploads/profile/'), $imageName);

            if ($user->image && file_exists(public_path('uploads/profile/' . $user->image))) {
                unlink(public_path('uploads/profile/' . $user->image));
            }

            $user->image = $imageName;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
    public function getStates($countryId)
    {
        return State::where('country_id', $countryId)->get();
    }

    public function getCities($stateId)
    {
        return City::where('state_id', $stateId)->get();
    }
}
