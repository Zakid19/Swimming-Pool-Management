<?php
// app/Http/Controllers/Admin/MemberController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->paginate(10);
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        $validated['member_code'] = $this->generateMemberCode();
        $validated['status']      = 'inactive';

        Member::create($validated);

        return redirect()->route('admin.members.index')
            ->with('success', 'Member berhasil ditambahkan.');
    }

    public function show(Member $member)
    {
        $member->load([
            'payments.package',
            'attendances' => fn($q) => $q->latest()->limit(10),
        ]);

        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:100',
            'phone'  => 'nullable|string|max:20',
            'email'  => 'nullable|email|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        $member->update($validated);

        return redirect()->route('admin.members.index')
            ->with('success', 'Member berhasil diupdate.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('admin.members.index')
            ->with('success', 'Member berhasil dihapus.');
    }

    private function generateMemberCode(): string
    {
        do {
            $code = 'SPM-' . strtoupper(Str::random(6));
        } while (Member::where('member_code', $code)->exists());

        return $code;
    }


    // Tambah method baru di bawah destroy()
    // public function showQr(Member $member)
    // {
    //     $qrCode = QrCode::format('svg')
    //         ->size(300)
    //         ->errorCorrection('H')
    //         ->generate($member->member_code);

    //     return view('admin.members.qr', compact('member', 'qrCode'));
    // }
}
