<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

// class UserController extends Controller
// {
//     // Create
//     public function store(Request $request)
//     {
//         $validator = Validator::make($request->all(), [
//             'name'  => 'required|string',
//             'email' => 'required|email|unique:users,email',
//             'age'   => 'required|integer|min:1',
//         ]);

//         if ($validator->fails()) {
//             return response()->json(['error' => $validator->errors()], 400);
//         }

//         $user = User::create($request->all());
//         return response()->json($user, 201);
//     }

//     // Read all
//     public function index()
//     {
//         return response()->json(User::all());
//     }

//     // Read one
//     public function show($id)
//     {
//         $user = User::find($id);
//         if (!$user) {
//             return response()->json(['error' => 'User not found'], 404);
//         }
//         return response()->json($user);
//     }

//     // Update
//     public function update(Request $request, $id)
//     {
//         $user = User::find($id);
//         if (!$user) {
//             return response()->json(['error' => 'User not found'], 404);
//         }

//         $validator = Validator::make($request->all(), [
//             'name'  => 'sometimes|string',
//             'email' => 'sometimes|email|unique:users,email,' . $id,
//             'age'   => 'sometimes|integer|min:1',
//         ]);

//         if ($validator->fails()) {
//             return response()->json(['error' => $validator->errors()], 400);
//         }

//         $user->update($request->all());
//         return response()->json($user);
//     }

//     // Delete
//     public function destroy($id)
//     {
//         $user = User::find($id);
//         if (!$user) {
//             return response()->json(['error' => 'User not found'], 404);
//         }
//         $user->delete();
//         return response()->json(['message' => 'User deleted']);
//     }
// }

use Illuminate\Support\Facades\Cache;


class UserController extends Controller
{
    public function index()
    {
        // حفظ الكاش لمدة 60 ثانية
        $users = Cache::remember('users_all', 60, function () {
            return User::all();
        });

        return response()->json($users);
        // بداية القياس
    $start = microtime(true);

    // الكود اللي بيجيب البيانات بالكاش
    $users = Cache::remember('users_all', now()->addMinutes(5), function () {
        return User::all();
    });

    // نهاية القياس
    $end = microtime(true);

    // حساب وقت التنفيذ
    $time = $end - $start;

    return response()->json([
        'execution_time' => $time . ' seconds',
        'data' => $users
    ]);
    }
    public function update(Request $request, $id)
{
    $user = User::findOrFail($id);
    $user->update($request->all());

    // مسح الكاش
    Cache::forget('users_all');

    return response()->json($user);
}

public function destroy($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    // مسح الكاش
    Cache::forget('users_all');

    return response()->json(['message' => 'Deleted']);
}



}


