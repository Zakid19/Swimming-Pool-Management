<?php
// app/Http/Controllers/Admin/PaymentController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $paymentService) {}

    // -------------------------------------------------------
    // INDEX — list semua payment
    // -------------------------------------------------------
    public function index(Request $request)
    {
        $query = Payment::with(['member', 'package'])->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment_status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Search member
        if ($request->filled('search')) {
            $query->whereHas('member', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('member_code', 'like', "%{$request->search}%");
            });
        }

        $payments = $query->paginate(15)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    // -------------------------------------------------------
    // CREATE — form beli paket
    // -------------------------------------------------------
    // app/Http/Controllers/Admin/PaymentController.php
    // Ganti method create()

    public function create(Request $request)
    {
        $members  = Member::orderBy('name')->get();
        $packages = Package::active()->orderBy('name')->get();

        // Pre-select member jika dari halaman member
        $selectedMember = $request->filled('member_id')
            ? Member::find($request->member_id)
            : null;

        // Data carry quota — pindah dari blade ke controller
        $carryablePayments = Payment::with('package')
            ->where('status', 'active')
            ->where('quota_remaining', '>', 0)
            ->where('carry_quota_used', false)
            ->get()
            ->groupBy('member_id')
            ->map(fn($payments) => $payments->map(fn($p) => [
                'id'              => $p->id,
                'quota_remaining' => $p->quota_remaining,
                'package_name'    => $p->package->name,
            ]))
            ->toArray();

        return view('admin.payments.create', compact(
            'members',
            'packages',
            'selectedMember',
            'carryablePayments'
        ));
    }
    // -------------------------------------------------------
    // STORE — simpan payment baru
    // -------------------------------------------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id'    => 'required|exists:members,id',
            'package_id'   => 'required|exists:packages,id',
            'amount_paid'  => 'required|numeric|min:0',
            'notes'        => 'nullable|string|max:500',
            'carry_from'   => 'nullable|exists:payments,id',
        ]);

        $member  = Member::findOrFail($validated['member_id']);
        $package = Package::findOrFail($validated['package_id']);

        // Validasi amount tidak melebihi harga paket
        if ($validated['amount_paid'] > $package->price) {
            return back()
                ->withInput()
                ->with('error', 'Jumlah bayar tidak boleh melebihi harga paket.');
        }

        // Buat payment baru
        $newPayment = $this->paymentService->createPayment(
            member: $member,
            package: $package,
            amountPaid: (float) $validated['amount_paid'],
            notes: $validated['notes'] ?? null,
        );

        // Carry quota dari payment lama (opsional)
        if (!empty($validated['carry_from'])) {
            $oldPayment = Payment::find($validated['carry_from']);

            if ($oldPayment && $oldPayment->member_id === $member->id) {
                $carried = $this->paymentService->carryQuota($oldPayment, $newPayment);

                if (!$carried) {
                    session()->flash('warning', 'Carry quota gagal: quota lama sudah habis atau sudah pernah di-carry.');
                } else {
                    session()->flash('info', "Carry quota berhasil ditambahkan ke paket baru.");
                }
            }
        }

        return redirect()->route('admin.payments.show', $newPayment)
            ->with('success', 'Pembelian paket berhasil disimpan.');
    }

    // -------------------------------------------------------
    // SHOW — detail satu payment
    // -------------------------------------------------------
    public function show(Payment $payment)
    {
        $payment->load(['member', 'package', 'attendances' => function ($q) {
            $q->latest()->limit(20);
        }]);

        return view('admin.payments.show', compact('payment'));
    }

    // -------------------------------------------------------
    // ADD PAYMENT FORM — form tambah bayar (partial → lunas)
    // -------------------------------------------------------
    public function addPaymentForm(Payment $payment)
    {
        if ($payment->isFullyPaid()) {
            return redirect()->route('admin.payments.show', $payment)
                ->with('error', 'Pembayaran sudah lunas.');
        }

        $payment->load(['member', 'package']);

        return view('admin.payments.add-payment', compact('payment'));
    }

    // -------------------------------------------------------
    // ADD PAYMENT STORE — simpan tambah bayar
    // -------------------------------------------------------
    public function addPaymentStore(Request $request, Payment $payment)
    {
        if ($payment->isFullyPaid()) {
            return redirect()->route('admin.payments.show', $payment)
                ->with('error', 'Pembayaran sudah lunas.');
        }

        $sisa = $payment->remainingBill();

        $validated = $request->validate([
            'amount' => "required|numeric|min:1|max:{$sisa}",
        ], [
            'amount.max' => "Jumlah bayar tidak boleh melebihi sisa tagihan (Rp " . number_format($sisa, 0, ',', '.') . ").",
        ]);

        $this->paymentService->addPayment($payment, (float) $validated['amount']);

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    // -------------------------------------------------------
    // CARRY QUOTA — pindah sisa quota ke payment aktif
    // -------------------------------------------------------
    public function carryQuota(Request $request, Payment $payment)
    {
        $request->validate([
            'target_payment_id' => 'required|exists:payments,id',
        ]);

        $targetPayment = Payment::findOrFail($request->target_payment_id);

        // Pastikan milik member yang sama
        if ($targetPayment->member_id !== $payment->member_id) {
            return back()->with('error', 'Payment tidak valid.');
        }

        $carried = $this->paymentService->carryQuota($payment, $targetPayment);

        if (!$carried) {
            return back()->with('error', 'Carry quota gagal: quota habis atau sudah pernah digunakan.');
        }

        return redirect()->route('admin.payments.show', $targetPayment)
            ->with('success', 'Carry quota berhasil dipindahkan.');
    }
}
