<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Models\Condition;
use App\Models\MessRoom;
use App\Models\MessOccupant;
use App\Models\AtkItem;
use App\Models\AtkTransaction;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    // Laporan 1: Inventaris Kendaraan
    public function kendaraan(Request $request)
    {
        $query = Vehicle::with(['category', 'condition', 'department']);
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('police_number', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhere('hull_number', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('kondisi')) {
             if(is_numeric($request->kondisi)) {
                 $query->where('condition_id', $request->kondisi);
             } else {
                 $query->whereHas('condition', fn($q) => $q->where('name', $request->kondisi));
             }
        } elseif ($request->filled('condition_id')) {
            $query->where('condition_id', $request->condition_id);
        }

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']);
        }
        
        $data = $query->orderBy('police_number')->get();
        $totalNilai = $data->sum('nilai_aset');
        
        $conditions = Condition::all();
        $categories = VehicleCategory::all();

        return view('laporan.kendaraan', compact('data', 'totalNilai', 'conditions', 'categories'));
    }

    public function kendaraanPdf(Request $request)
    {
        $query = Vehicle::with(['category', 'condition', 'department']);
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                 $q->where('police_number', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhere('hull_number', 'like', "%{$search}%");
            });
        }
        if ($request->filled('kondisi')) {
             if(is_numeric($request->kondisi)) {
                 $query->where('condition_id', $request->kondisi);
             } else {
                 $query->whereHas('condition', fn($q) => $q->where('name', $request->kondisi));
             }
        } elseif ($request->filled('condition_id')) {
            $query->where('condition_id', $request->condition_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']);
        }
        
        $data = $query->orderBy('police_number')->get();
        $totalNilai = $data->sum('nilai_aset');
        $settings = $this->getSettings();
        
        $pdf = Pdf::loadView('laporan.pdf.kendaraan', compact('data', 'totalNilai', 'settings'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('laporan_kendaraan_' . date('Ymd_His') . '.pdf');
    }

    // Laporan 2: Pengelolaan Mess
    public function mess(Request $request)
    {
        $roomQuery = MessRoom::with(['kategori', 'activeOccupants']);
        $occupantQuery = MessOccupant::with('room')->where('status', 'active');

        if ($request->filled('search')) {
            $search = $request->search;
            $roomQuery->where('no_kamar', 'like', "%{$search}%");
            $occupantQuery->where('employee_name', 'like', "%{$search}%");
        }
        if ($request->filled('from') && $request->filled('to')) {
            $roomQuery->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']);
             $occupantQuery->whereBetween('entry_date', [$request->from, $request->to]);
        }

        $rooms = $roomQuery->get();
        $occupants = $occupantQuery->get();
        
        $totalRooms = MessRoom::count();
        $occupiedRooms = MessRoom::where('status', 'terisi')->count();
        $maintenanceRooms = 0;
        
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;
        
        return view('laporan.mess', compact('rooms', 'occupants', 'totalRooms', 'occupiedRooms', 'maintenanceRooms', 'occupancyRate'));
    }

    public function messPdf(Request $request)
    {
        $roomQuery = MessRoom::with(['kategori', 'activeOccupants']);
        $occupantQuery = MessOccupant::with('room')->where('status', 'active');

        if ($request->filled('search')) {
            $search = $request->search;
             $roomQuery->where('no_kamar', 'like', "%{$search}%");
            $occupantQuery->where('employee_name', 'like', "%{$search}%");
        }
        if ($request->filled('from') && $request->filled('to')) {
            $roomQuery->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']);
            $occupantQuery->whereBetween('entry_date', [$request->from, $request->to]);
        }

        $rooms = $roomQuery->get();
        $occupants = $occupantQuery->get();
        
        $totalRooms = MessRoom::count();
        $occupiedRooms = MessRoom::where('status', 'terisi')->count();
        $maintenanceRooms = 0;

        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;
        $settings = $this->getSettings();
        
        $pdf = Pdf::loadView('laporan.pdf.mess', compact('rooms', 'occupants', 'totalRooms', 'occupiedRooms', 'maintenanceRooms', 'occupancyRate', 'settings'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('laporan_mess_' . date('Ymd_His') . '.pdf');
    }

    // Laporan 3: Stok ATK
    public function atk(Request $request)
    {
        $query = AtkItem::with('kategori');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%");
        }
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }
        if ($request->filled('status') && $request->status == 'low') {
            $query->whereColumn('stok', '<=', 'min_stok');
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']);
        }
        
        $data = $query->orderBy('nama')->get();
        $totalItems = $data->count();
        $lowStock = $data->filter(fn($i) => $i->stok <= $i->min_stok)->count();
        $totalValue = $data->sum(fn($i) => $i->stok * $i->harga_satuan);
        
        return view('laporan.atk', compact('data', 'totalItems', 'lowStock', 'totalValue'));
    }

    public function atkPdf(Request $request)
    {
        $query = AtkItem::with('kategori');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%");
        }
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }
        if ($request->filled('status') && $request->status == 'low') {
            $query->whereColumn('stok', '<=', 'min_stok');
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']);
        }
        
        $data = $query->orderBy('nama')->get();
        $totalItems = $data->count();
        $lowStock = $data->filter(fn($i) => $i->stok <= $i->min_stok)->count();
        $totalValue = $data->sum(fn($i) => $i->stok * $i->harga_satuan);
        $settings = $this->getSettings();
        
        $pdf = Pdf::loadView('laporan.pdf.atk', compact('data', 'totalItems', 'lowStock', 'totalValue', 'settings'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('laporan_atk_' . date('Ymd_His') . '.pdf');
    }

    // Laporan 4: Nilai Aset Total
    public function nilaiAset(Request $request)
    {
        $kendaraanQuery = Vehicle::query();
        $atkQuery = AtkItem::query();
        
        if ($request->filled('from') && $request->filled('to')) {
            $kendaraanQuery->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']);
            $atkQuery->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']);
        }

        $kendaraan = $kendaraanQuery->selectRaw('COUNT(*) as jumlah, SUM(nilai_aset) as total')->first();
        $atk = $atkQuery->selectRaw('COUNT(*) as jumlah, SUM(stok * harga_satuan) as total')->first();
        $mess = MessRoom::count();
        
        $grandTotal = ($kendaraan->total ?? 0) + ($atk->total ?? 0);
        
         $byKategoriKendaraan = Vehicle::select('category_id', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(nilai_aset) as total'))
            ->when($request->filled('from'), fn($q) => $q->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']))
            ->with('category')->groupBy('category_id')->get(); // Changed to category
            
        $byKategoriAtk = AtkItem::select('kategori_id', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(stok * harga_satuan) as total'))
             ->when($request->filled('from'), fn($q) => $q->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']))
            ->with('kategori')->groupBy('kategori_id')->get();
        
        return view('laporan.nilai-aset', compact('kendaraan', 'atk', 'mess', 'grandTotal', 'byKategoriKendaraan', 'byKategoriAtk'));
    }

    public function nilaiAsetPdf(Request $request)
    {
        $kendaraanQuery = Vehicle::query();
        $atkQuery = AtkItem::query();
        
        if ($request->filled('from') && $request->filled('to')) {
            $kendaraanQuery->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']);
            $atkQuery->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']);
        }

        $kendaraan = $kendaraanQuery->selectRaw('COUNT(*) as jumlah, SUM(nilai_aset) as total')->first();
        $atk = $atkQuery->selectRaw('COUNT(*) as jumlah, SUM(stok * harga_satuan) as total')->first();
        $mess = MessRoom::count();
        
        $grandTotal = ($kendaraan->total ?? 0) + ($atk->total ?? 0);
        
        $byKategoriKendaraan = Vehicle::select('category_id', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(nilai_aset) as total'))
             ->when($request->filled('from'), fn($q) => $q->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']))
            ->with('category')->groupBy('category_id')->get(); // Changed to category
            
        $byKategoriAtk = AtkItem::select('kategori_id', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(stok * harga_satuan) as total'))
             ->when($request->filled('from'), fn($q) => $q->whereBetween('created_at', [$request->from . ' 00:00:00', $request->to . ' 23:59:59']))
            ->with('kategori')->groupBy('kategori_id')->get();
        $settings = $this->getSettings();
        
        $pdf = Pdf::loadView('laporan.pdf.nilai-aset', compact('kendaraan', 'atk', 'mess', 'grandTotal', 'byKategoriKendaraan', 'byKategoriAtk', 'settings'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('laporan_nilai_aset_' . date('Ymd_His') . '.pdf');
    }

    // Laporan 5: Mutasi/History
    public function mutasi(Request $request)
    {
        $query = AtkTransaction::with(['item', 'user']);
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('item', fn($q) => $q->where('nama', 'like', "%{$search}%"))
                  ->orWhere('peminjam', 'like', "%{$search}%");
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal', [$request->from, $request->to]);
        }
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        
        $data = $query->orderBy('tanggal', 'desc')->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        
        $summary = AtkTransaction::selectRaw('tipe, COUNT(*) as jumlah, SUM(jumlah) as total_qty')
            ->when($request->filled('from') && $request->filled('to'), fn($q) => $q->whereBetween('tanggal', [$request->from, $request->to]))
            ->groupBy('tipe')->get()->keyBy('tipe');
        
        return view('laporan.mutasi', compact('data', 'summary'));
    }

    public function mutasiPdf(Request $request)
    {
        $query = AtkTransaction::with(['item', 'user']);
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('item', fn($q) => $q->where('nama', 'like', "%{$search}%"))
                  ->orWhere('peminjam', 'like', "%{$search}%");
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal', [$request->from, $request->to]);
        }
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        
        $data = $query->orderBy('tanggal', 'desc')->orderBy('created_at', 'desc')->get();
        
        $summary = AtkTransaction::selectRaw('tipe, COUNT(*) as jumlah, SUM(jumlah) as total_qty')
            ->when($request->filled('from') && $request->filled('to'), fn($q) => $q->whereBetween('tanggal', [$request->from, $request->to]))
            ->groupBy('tipe')->get()->keyBy('tipe');
        $settings = $this->getSettings();
        
        $pdf = Pdf::loadView('laporan.pdf.mutasi', compact('data', 'summary', 'settings'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('laporan_mutasi_' . date('Ymd_His') . '.pdf');
    }

    private function getSettings(): array
    {
        $logoPath = Setting::get('logo_path');
        $ttdPath = Setting::get('ttd_image');
        
        $logoBase64 = '';
        if ($logoPath && file_exists(storage_path('app/public/' . $logoPath))) {
            $type = pathinfo(storage_path('app/public/' . $logoPath), PATHINFO_EXTENSION);
            $data = file_get_contents(storage_path('app/public/' . $logoPath));
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $ttdBase64 = '';
        if ($ttdPath && file_exists(storage_path('app/public/' . $ttdPath))) {
            $type = pathinfo(storage_path('app/public/' . $ttdPath), PATHINFO_EXTENSION);
            $data = file_get_contents(storage_path('app/public/' . $ttdPath));
            $ttdBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        return [
            'company_name' => Setting::get('company_name', 'PT. Cipta Kridatama'),
            'company_address' => Setting::get('company_address', ''),
            'company_phone' => Setting::get('company_phone', ''),
            'company_email' => Setting::get('company_email', ''),
            'logo_base64' => $logoBase64,
            
            // Signature Settings
            'ttd_city' => Setting::get('ttd_city', 'Jakarta'),
            'ttd_jabatan' => Setting::get('ttd_jabatan', 'Manager GA'),
            'ttd_nama' => Setting::get('ttd_nama', 'Admin'),
            'ttd_nip' => Setting::get('ttd_nip', ''),
            'ttd_image_base64' => $ttdBase64,
        ];
    }
}
