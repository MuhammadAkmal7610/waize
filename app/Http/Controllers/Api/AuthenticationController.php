<?php
namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;


class AuthenticationController extends Controller
{
    public function register(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'transportType' => 'required|in:Moto,Voiture,Velo,A_pied',
            'city' => 'required|in:Libreville,Port-Gentil,Franceville,Oyem,Moanda',
            'availability' => 'required|in:Plein_temps,Temps_partiel,Week_end,Soir',
            'acceptedCharter' => 'required|accepted',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'transportType' => $request->transportType,
            'city' => $request->city,
            'availability' => $request->availability,
            'acceptedCharter' => (bool) $request->acceptedCharter,
        ]);

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'status' => true,
            'message' => 'Driver registered successfully',
            'user' => $user->makeHidden(['password']),
            'token' => $token
        ], 201);
    }



    public function login(Request $request) {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $credentials = $request->only('email', 'password');

        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid email or password'
                ], 401);
            }
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Could not create token'
            ], 500);
        }

        $user = JWTAuth::user();

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'user' => $user->makeHidden(['password']),
            'token' => $token
        ], 200);
    }



    public function profile() {
        $user = JWTAuth::parseToken()->authenticate();

        return response()->json([
            'status' => true,
            'user' => $user->makeHidden(['password']),
        ]);
    }



    public function update(Request $request) {
        $user = JWTAuth::parseToken()->authenticate();

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'sometimes|string|max:20|unique:users,phone,'.$user->id,
            'transportType' => 'sometimes|in:Moto,Voiture,Velo,A_pied',
            'city' => 'sometimes|in:Libreville,Port-Gentil,Franceville,Oyem,Moanda',
            'availability' => 'sometimes|in:Plein_temps,Temps_partiel,Week_end,Soir',
            'acceptedCharter' => 'sometimes|accepted',
            'password' => 'sometimes|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only([
            'name',
            'email',
            'phone',
            'transportType',
            'city',
            'availability',
            'acceptedCharter',
        ]);

        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Profile updated successfully',
            'user' => $user->makeHidden(['password']),
        ], 200);
    }




    public function image(Request $request) {
        $user = JWTAuth::parseToken()->authenticate();

        $validator = Validator::make($request->all(), [
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        if ($user->profile_image && file_exists(public_path('uploads/drivers/'.$user->profile_image))) {
            unlink(public_path('uploads/drivers/'.$user->profile_image));
        }

        $image = $request->file('profile_image');
        $imageName = time().'_'.$user->id.'.'.$image->getClientOriginalExtension();
        $image->move(public_path('uploads/drivers/'), $imageName);

        $user->profile_image = $imageName;
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Profile image updated successfully',
            'profile_image' => url('uploads/drivers/'.$imageName)
        ], 200);
    }




    public function logout(Request $request) {
        try {
            JWTAuth::parseToken()->invalidate();

            return response()->json([
                'status' => true,
                'message' => 'Logout successful',
            ], 200);

        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to logout, token invalid',
            ], 401);
        }
    }
}