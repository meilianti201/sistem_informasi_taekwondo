<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use App\Services\Admin\UserManagementService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function __construct(private UserManagementService $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = User::with('athlete');

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('role', function (User $u) {
                    $map = [
                        'admin' => 'Admin',
                        'pelatih' => 'Pelatih',
                        'atlet' => 'Atlet',
                        'orang_tua' => 'Orang Tua',
                    ];
                    $label = $map[$u->role] ?? $u->role;
                    return '<span class="badge bg-secondary">' . e($label) . '</span>';
                })
                ->addColumn('status', function (User $u) {
                    if ($u->role === 'atlet') {
                        if ($u->athlete && $u->athlete->is_active) {
                            return '<span class="badge bg-success">Aktif</span>';
                        }
                        return '<span class="badge bg-danger">Tidak Aktif</span>';
                    }
                    return '<span class="text-muted">-</span>';
                })
                ->addColumn('actions', function (User $u) {
                    $editUrl = route('admin.users.edit', $u);
                    $deleteUrl = route('admin.users.destroy', $u);
                    $toggleStatusUrl = route('admin.users.toggle-status', $u);
                    return view('admin.users.partials.actions', compact('u', 'editUrl', 'deleteUrl', 'toggleStatusUrl'))->render();
                })
                ->rawColumns(['role', 'status', 'actions'])
                ->make(true);
        }

        return view('admin.users.index');
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $user = $this->service->create($request->validated());
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->service->update($user, $request->validated());
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $this->service->delete($user);
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function toggleStatus(User $user)
    {
        $this->service->toggleStatus($user);
        return redirect()->route('admin.users.index')->with('success', 'Status pengguna berhasil diubah.');
    }
}
