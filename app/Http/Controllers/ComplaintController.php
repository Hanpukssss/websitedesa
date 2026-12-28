<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kontak' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:255'],
            'pesan' => ['nullable', 'string'],
        ]);

        Complaint::create([
            'name' => $validated['nama'],
            'contact' => $validated['kontak'],
            'service_type' => $validated['jenis'],
            'message' => $validated['pesan'] ?? null,
        ]);

        return redirect()->route('home')->withFragment('layanan')->with('complaint_success', 'Pengaduan berhasil dikirim.');
    }
}
