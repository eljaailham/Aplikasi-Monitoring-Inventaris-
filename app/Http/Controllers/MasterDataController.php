<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VehicleCategory;
use App\Models\MessCategory;
use App\Models\AtkCategory;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Department;
use App\Models\Condition;

class MasterDataController extends Controller
{
    /**
     * Display the master data dashboard.
     */
    public function index()
    {
        $vehicleCategories = VehicleCategory::withCount('vehicles')->get();
        $messCategories = MessCategory::withCount('rooms')->get();
        $atkCategories = AtkCategory::withCount('items')->get();
        $suppliers = Supplier::all();
        $users = User::all();

        $departments = Department::withCount(['vehicles', 'messOccupants'])->get();
        $conditions = Condition::all();

        return view('master-data.index', compact(
            'vehicleCategories',
            'messCategories',
            'atkCategories',
            'suppliers',
            'users',
            'departments',
            'conditions'
        ));
    }

    // ============ Departments ============
    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:departments,name',
            'code' => 'nullable|string|max:10',
            'description' => 'nullable|string',
        ]);

        Department::create($validated);
        return back()->with('success', 'Departemen berhasil ditambahkan.');
    }

    public function updateDepartment(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:departments,name,' . $department->id,
            'code' => 'nullable|string|max:10',
            'description' => 'nullable|string',
        ]);

        $department->update($validated);
        return back()->with('success', 'Departemen berhasil diperbarui.');
    }

    public function destroyDepartment(Department $department)
    {
        if ($department->vehicles()->count() > 0 || $department->messOccupants()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus departemen yang masih digunakan.');
        }

        $department->delete();
        return back()->with('success', 'Departemen berhasil dihapus.');
    }

    // ============ Vehicle Categories ============
    public function storeVehicleCategory(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        VehicleCategory::create($validated);
        return back()->with('success', 'Kategori kendaraan berhasil ditambahkan.');
    }

    public function updateVehicleCategory(Request $request, VehicleCategory $vehicleCategory)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $vehicleCategory->update($validated);
        return back()->with('success', 'Kategori kendaraan berhasil diperbarui.');
    }

    public function destroyVehicleCategory(VehicleCategory $vehicleCategory)
    {
        if ($vehicleCategory->vehicles()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus kategori yang masih memiliki data kendaraan.');
        }
        
        $vehicleCategory->delete();
        return back()->with('success', 'Kategori kendaraan berhasil dihapus.');
    }

    // ============ Mess Categories ============
    public function storeMessCategory(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        MessCategory::create($validated);
        return back()->with('success', 'Kategori mess berhasil ditambahkan.');
    }

    public function updateMessCategory(Request $request, MessCategory $messCategory)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $messCategory->update($validated);
        return back()->with('success', 'Kategori mess berhasil diperbarui.');
    }

    public function destroyMessCategory(MessCategory $messCategory)
    {
        if ($messCategory->rooms()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus kategori yang masih memiliki data kamar.');
        }
        
        $messCategory->delete();
        return back()->with('success', 'Kategori mess berhasil dihapus.');
    }

    // ============ ATK Categories ============
    public function storeAtkCategory(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        AtkCategory::create($validated);
        return back()->with('success', 'Kategori ATK berhasil ditambahkan.');
    }

    public function updateAtkCategory(Request $request, AtkCategory $atkCategory)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $atkCategory->update($validated);
        return back()->with('success', 'Kategori ATK berhasil diperbarui.');
    }

    public function destroyAtkCategory(AtkCategory $atkCategory)
    {
        if ($atkCategory->items()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus kategori yang masih memiliki data item.');
        }
        
        $atkCategory->delete();
        return back()->with('success', 'Kategori ATK berhasil dihapus.');
    }

    // ============ Suppliers ============
    public function storeSupplier(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'kontak' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'email' => 'nullable|email|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        Supplier::create($validated);
        return back()->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function updateSupplier(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'kontak' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'email' => 'nullable|email|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        $supplier->update($validated);
        return back()->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroySupplier(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('success', 'Supplier berhasil dihapus.');
    }

    // ============ Users ============
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,staff',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);
        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,staff',
            'password' => 'nullable|string|min:8',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = bcrypt($validated['password']);
        }

        $user->update($validated);
        return back()->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
