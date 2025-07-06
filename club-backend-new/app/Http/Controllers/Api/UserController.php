<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function profile(Request $request)
    {
        $user = $request->user();
        $membership = $user->membership;
        $membershipType = $membership ? $membership->membership->type : null;

        // Reset monthly bookings if needed
        $user->resetMonthlyBookingsIfNeeded();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'profile_picture' => $user->profile_picture ? Storage::url($user->profile_picture) : null,
                    'membership_type' => $membershipType,
                    'points' => $user->points,
                    'monthly_bookings' => $user->monthly_bookings,
                    'monthly_booking_limit' => $user->getMonthlyBookingLimit(),
                    'can_make_booking' => $user->canMakeBooking()
                ]
            ]
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            if ($request->hasFile('profile_picture')) {
                if ($user->profile_picture) {
                    Storage::disk('public')->delete($user->profile_picture);
                }

                $file = $request->file('profile_picture');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $profilePicturePath = $file->storeAs('profile_pictures', $fileName, 'public');
                
                $user->profile_picture = $profilePicturePath;
            }

            if ($request->has('name')) {
                $user->name = $request->name;
            }

            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'profile_picture' => $user->profile_picture ? Storage::url($user->profile_picture) : null
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Profile update failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function memberships()
    {
        $memberships = Membership::all();

        return response()->json([
            'success' => true,
            'data' => [
                'memberships' => $memberships
            ]
        ]);
    }

    public function adminDashboard(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->is_admin) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        // Get only users with membership tiers (exclude unassigned)
        $allUsers = User::with(['membership.membership'])->get();

        $tiers = [
            'Silver' => [],
            'Gold' => [],
            'Platinum' => [],
        ];

        $assignedUsers = [];

        foreach ($allUsers as $u) {
            $tierInfo = null;
            $activeMembership = $u->membership;
            
            if ($activeMembership && $activeMembership->membership) {
                $tierInfo = ucfirst($activeMembership->membership->type);
                $tiers[$tierInfo][] = [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                ];

                // Only include users with assigned membership tiers
                $assignedUsers[] = [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'membership_tier' => $tierInfo,
                    'points' => $u->points ?? 0,
                    'created_at' => $u->created_at
                ];
            }
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => $user->is_admin,
            ],
            'assigned_users' => $assignedUsers,
            'users_by_tier' => $tiers,
            'statistics' => [
                'total_assigned_users' => count($assignedUsers),
                'silver_count' => count($tiers['Silver']),
                'gold_count' => count($tiers['Gold']),
                'platinum_count' => count($tiers['Platinum']),
            ]
        ]);
    }

    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->is_admin) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $users = User::all();
        return response()->json(['success' => true, 'data' => $users]);
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();
        if (!$user || !$user->is_admin) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $target = User::find($id);
        if (!$target) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $target]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->is_admin) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'is_admin' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['password'] = bcrypt($data['password']);
        $newUser = User::create($data);

        return response()->json(['success' => true, 'data' => $newUser], 201);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        if (!$user || !$user->is_admin) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $target = User::find($id);
        if (!$target) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:8',
            'is_admin' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }

        $target->update($data);
        return response()->json(['success' => true, 'data' => $target]);
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        if (!$user || !$user->is_admin) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $target = User::find($id);
        if (!$target) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if ($target->id == $user->id) {
            return response()->json(['message' => 'You cannot delete yourself.'], 403);
        }

        $target->delete();
        return response()->json(['success' => true, 'message' => 'User deleted.']);
    }

    public function manageUsers(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->is_admin) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        // Get all users with their membership information
        $allUsers = User::with(['membership.membership'])->get();

        $usersWithTierInfo = [];

        foreach ($allUsers as $u) {
            $tierInfo = null;
            $activeMembership = $u->membership;
            
            if ($activeMembership && $activeMembership->membership) {
                $tierInfo = ucfirst($activeMembership->membership->type);
            }

            $usersWithTierInfo[] = [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'is_admin' => $u->is_admin,
                'membership_tier' => $tierInfo,
                'points' => $u->points ?? 0,
                'monthly_bookings' => $u->monthly_bookings ?? 0,
                'created_at' => $u->created_at,
                'last_login' => $u->updated_at // Approximate last activity
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'users' => $usersWithTierInfo,
                'statistics' => [
                    'total_users' => count($usersWithTierInfo),
                    'assigned_users' => count(array_filter($usersWithTierInfo, function($u) { return $u['membership_tier'] !== null; })),
                    'unassigned_users' => count(array_filter($usersWithTierInfo, function($u) { return $u['membership_tier'] === null; })),
                    'admin_users' => count(array_filter($usersWithTierInfo, function($u) { return $u['is_admin']; }))
                ]
            ]
        ]);
    }
}
