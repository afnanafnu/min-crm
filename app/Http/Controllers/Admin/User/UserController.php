<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use App\Repositories\admin\User\UserRepository;

class UserController extends Controller
{
    protected $users;

    public function __construct(UserRepository $users)
    {
        $this->users = $users;
    }

    public function index()
    {
        return view('admin.users.listUser');
    }

    // Datatable AJAX
    public function table(Request $request)
    {
        $query = $this->users->getForDataTable([
            'search' => $request->search,
            'status' => $request->status,
            'role'   => $request->role,
            'date_from' => $request->date_from,
            'date_to'   => $request->date_to,
        ]);

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('created_at', function ($user) {
                return $user->created_at->format('d M Y');
            })
            ->addColumn('action', function ($user) {
                return view('admin.users.columns._actions', compact('user'))->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return response()->json(['success' => true]);
    }

    public function edit($id)
    {
        return response()->json(User::findOrFail($id));
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'    => 'required',
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $request->id
        ]);

        User::where('id', $request->id)->update([
            'name'  => $request->name,
            'email' => $request->email
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request)
    {
        User::where('id', $request->id)->delete();
        return response()->json(['success' => true]);
    }
}
