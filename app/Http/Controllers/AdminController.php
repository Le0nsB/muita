<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Hash;
class AdminController extends Controller

{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $roleFilter = $request->get('role');
        $statusFilter = $request->get('status');
        
        $query = User::query();
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', '%' . $search . '%')
                  ->orWhere('full_name', 'like', '%' . $search . '%')
                  ->orWhere('id', 'like', '%' . $search . '%');
            });
        }
        
        if ($roleFilter) {
            $query->where('role', $roleFilter);
        }
        
        if ($statusFilter === 'active') {
            $query->where('active', true);
        } elseif ($statusFilter === 'inactive') {
            $query->where('active', false);
        }
        
        $totalUsers = User::count();
        $activeUsers = User::where('active', true)->count();
        $adminCount = User::where('role', 'admin')->count();
        $analystCount = User::where('role', 'analyst')->count();
        $inspectorCount = User::where('role', 'inspector')->count();
        $brokerCount = User::where('role', 'broker')->count();
        
        $users = $query->orderBy('created_at', 'desc')->paginate(25)->appends($request->query());
        return view('admin.admin', compact('users', 'search', 'roleFilter', 'statusFilter', 'totalUsers', 'activeUsers', 'adminCount', 'analystCount', 'inspectorCount', 'brokerCount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|alpha_dash|min:3|max:50|unique:users,username',
            'full_name' => 'required|string|min:2|max:100',
            'role' => 'required|in:analyst,admin,inspector,broker',
            'password' => 'required|string|min:8|max:255',
        ], [
            'username.alpha_dash' => 'Username can only contain letters, numbers, dashes and underscores.',
            'username.min' => 'Username must be at least 3 characters.',
            'password.min' => 'Password must be at least 8 characters.',
        ]);
 
        $lastUser = User::where('id', 'like', 'usr-%')->orderBy('id', 'desc')->first();

        if ($lastUser) {
            $lastNumber = (int)substr($lastUser->id, 4);
            $newNumber = $lastNumber + 1 ;
        } else {
            $newNumber = 1; 
        }

        $newId = 'usr-' . str_pad($newNumber, 6, '0', STR_PAD_LEFT);
    
        User::create([
            'id' => $newId, 
            'username' => $request->username,
            'full_name' => $request->full_name,
            'role' => $request->role,
            'active' => true,
            'password' => Hash::make($request->password),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        AuditLog::log('user_created', User::class, $newId, [
            'username' => $request->username,
            'role' => $request->role,
        ]);

        return redirect()->back()->with('success', 'User created successfully!');
    }

    public function edit($id) {
        $user = User::find($id);
        return view("admin.edit", compact("user"));
    }

    public function update(Request $request, $id) {
        $user = User::find($id);
        if (!$user) {
            return redirect()->back()->withErrors('User not found');
        }

        $validated = $request->validate([
            'username' => 'required|string|alpha_dash|min:3|max:50|unique:users,username,' . $user->id,
            'full_name' => 'required|string|min:2|max:100',
            'role' => 'required|in:analyst,admin,inspector,broker',
            'active' => 'nullable|boolean',
        ], [
            'username.alpha_dash' => 'Username can only contain letters, numbers, dashes and underscores.',
            'username.min' => 'Username must be at least 3 characters.',
        ]);

        $oldData = [
            'username' => $user->username,
            'full_name' => $user->full_name,
            'role' => $user->role,
            'active' => $user->active,
        ];

        $user->username = $validated['username'];
        $user->full_name = $validated['full_name'];
        $user->role = $validated['role'];
        $user->active = $request->has('active') ? true : false;

        $user->save();

        AuditLog::log('user_updated', User::class, $user->id, [
            'old' => $oldData,
            'new' => [
                'username' => $user->username,
                'full_name' => $user->full_name,
                'role' => $user->role,
                'active' => $user->active,
            ],
        ]);
        
        return redirect("/admin");
    }

    public function destroy($id) {
        $user = User::find($id);
        $username = $user->username;
        $user->delete();

        AuditLog::log('user_deleted', User::class, $id, [
            'username' => $username,
        ]);

        return redirect("/admin");
    }

    public function auditLogs(Request $request)
    {
        $model = $request->get('model');
        $action = $request->get('action');
        
        $query = AuditLog::with('user')->orderBy('created_at', 'desc');
        
        if ($model) {
            $query->where('model', $model);
        }
        
        if ($action) {
            $query->where('action', $action);
        }
        
        $logs = $query->paginate(50)->appends($request->query());
        
        return view('admin.audit-logs', compact('logs', 'model', 'action'));
    }

}
