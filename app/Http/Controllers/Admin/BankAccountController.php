<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BankAccountController extends Controller
{
    /**
     * Menampilkan daftar rekening dengan fitur Search.
     */
    public function index(Request $request)
    {
        $query = BankAccount::latest();

        // Logika Pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('bank_name', 'like', "%{$search}%")
                  ->orWhere('account_number', 'like', "%{$search}%")
                  ->orWhere('account_holder', 'like', "%{$search}%");
            });
        }

        $banks = $query->paginate(10);
        
        return view('admin.banks.index', compact('banks'));
    }

    // ... method create, store, edit, update, destroy TETAP SAMA (tidak perlu diubah) ...
    // Pastikan Anda menyalin method index di atas dan mengganti yang lama.
    
    public function create()
    {
        return view('admin.banks.create');
    }

    public function store(Request $request)
    {
        // ... (kode store lama) ...
        $request->validate([
            'bank_name'      => 'required|string|max:255',
            'account_number' => 'required|numeric',
            'account_holder' => 'required|string|max:255',
            'logo'           => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('bank-logos', 'public');
        }

        BankAccount::create($data);

        return redirect()->route('admin.banks.index')
            ->with('success', 'Rekening bank berhasil ditambahkan');
    }

    public function edit($id)
    {
        $bank = BankAccount::findOrFail($id);
        return view('admin.banks.edit', compact('bank'));
    }

    public function update(Request $request, $id)
    {
        // ... (kode update lama) ...
        $bank = BankAccount::findOrFail($id);

        $request->validate([
            'bank_name'      => 'required|string|max:255',
            'account_number' => 'required|numeric',
            'account_holder' => 'required|string|max:255',
            'logo'           => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('logo')) {
            if ($bank->logo && Storage::disk('public')->exists($bank->logo)) {
                Storage::disk('public')->delete($bank->logo);
            }
            $data['logo'] = $request->file('logo')->store('bank-logos', 'public');
        }

        $bank->update($data);

        return redirect()->route('admin.banks.index')
            ->with('success', 'Data rekening berhasil diperbarui');
    }

    public function destroy($id)
    {
        // ... (kode destroy lama) ...
        $bank = BankAccount::findOrFail($id);
        
        if ($bank->logo && Storage::disk('public')->exists($bank->logo)) {
            Storage::disk('public')->delete($bank->logo);
        }

        $bank->delete();

        return redirect()->route('admin.banks.index')
            ->with('success', 'Rekening bank berhasil dihapus');
    }
}