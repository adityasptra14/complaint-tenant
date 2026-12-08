<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintLog;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Complaint::with(['unit', 'category', 'tenant', 'technician']);

        if ($user->can('complaints.view_all')) {
            // Admin melihat semua tiket
        } elseif ($user->can('complaints.view_assigned')) {
            $query->where('technician_id', $user->id);
        } elseif ($user->can('complaints.view_own')) {
            $query->where('tenant_id', $user->id);
        } else {
            abort(403, 'Anda tidak memiliki izin melihat tiket keluhan.');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        $complaints = $query->latest()->paginate(10)->withQueryString();

        return view('complaints.index', compact('complaints'));
    }

    public function create()
    {
        $user = auth()->user();
        $categories = ComplaintCategory::orderBy('name')->get();

        $units = $user->can('complaints.view_all')
            ? Unit::with('tenant')->orderBy('unit_code')->get()
            : Unit::where('tenant_id', $user->id)->orderBy('unit_code')->get();

        return view('complaints.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'category_id' => 'required|exists:complaint_categories,id',
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'photo_before' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $unit = Unit::findOrFail($validated['unit_id']);

        if (!$user->can('complaints.view_all') && $unit->tenant_id !== $user->id) {
            abort(403, 'Anda hanya dapat membuat keluhan untuk unit milik sendiri.');
        }

        $photoPath = null;
        if ($request->hasFile('photo_before')) {
            $photoPath = $request->file('photo_before')->store('complaints', 'public');
        }

        $complaint = Complaint::create([
            'ticket_number' => 'TKT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'tenant_id' => $user->can('complaints.view_all') ? ($unit->tenant_id ?? $user->id) : $user->id,
            'unit_id' => $unit->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'open',
            'photo_before' => $photoPath,
        ]);

        ComplaintLog::create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'status_from' => null,
            'status_to' => 'open',
            'notes' => 'Tiket keluhan baru dibuat.',
        ]);

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Tiket keluhan berhasil dibuat dengan nomor ' . $complaint->ticket_number);
    }

    public function show(Complaint $complaint)
    {
        $this->authorizeView($complaint);

        $complaint->load(['unit', 'category', 'tenant', 'technician', 'logs.user']);
        $technicians = User::permission('complaints.update_status')->orderBy('name')->get();
        $allowedStatuses = $this->getAllowedStatuses($complaint);

        return view('complaints.show', compact('complaint', 'technicians', 'allowedStatuses'));
    }


    public function edit(Complaint $complaint)
    {
        $this->authorizeEdit($complaint);

        $user = auth()->user();
        $categories = ComplaintCategory::orderBy('name')->get();
        $units = $user->can('complaints.view_all')
            ? Unit::orderBy('unit_code')->get()
            : Unit::where('tenant_id', $user->id)->orderBy('unit_code')->get();

        return view('complaints.edit', compact('complaint', 'categories', 'units'));
    }

    public function update(Request $request, Complaint $complaint)
    {
        $this->authorizeEdit($complaint);

        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'category_id' => 'required|exists:complaint_categories,id',
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'photo_before' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $unit = Unit::findOrFail($validated['unit_id']);
        if (!auth()->user()->can('complaints.view_all') && $unit->tenant_id !== auth()->id()) {
            abort(403, 'Anda hanya dapat menggunakan unit milik sendiri.');
        }

        if ($request->hasFile('photo_before')) {
            if ($complaint->photo_before) {
                Storage::disk('public')->delete($complaint->photo_before);
            }
            $validated['photo_before'] = $request->file('photo_before')->store('complaints', 'public');
        }

        $complaint->update($validated);

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Detail tiket keluhan berhasil diperbarui.');
    }

    public function assign(Request $request, Complaint $complaint)
    {
        if (!in_array($complaint->status, ['open', 'in_progress'])) {
            return back()->with('error', 'Penugasan teknisi hanya dapat dilakukan pada tiket berstatus Open atau In Progress.');
        }

        $validated = $request->validate([
            'technician_id' => 'required|exists:users,id',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($complaint->status === 'in_progress' && (int) $complaint->technician_id === (int) $validated['technician_id']) {
            return back()->with('error', 'Tiket sudah ditugaskan kepada teknisi tersebut.');
        }

        $oldStatus = $complaint->status;
        $newStatus = 'in_progress';
        $technician = User::findOrFail($validated['technician_id']);

        $complaint->update([
            'technician_id' => $technician->id,
            'status' => $newStatus,
        ]);

        ComplaintLog::create([
            'complaint_id' => $complaint->id,
            'user_id' => auth()->id(),
            'status_from' => $oldStatus,
            'status_to' => $newStatus,
            'notes' => $validated['notes'] ?: 'Ditugaskan kepada teknisi: ' . $technician->name,
        ]);

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Teknisi berhasil ditugaskan.');
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        if ($complaint->status === 'closed') {
            return back()->with('error', 'Tiket yang sudah ditutup (Closed) bersifat final dan tidak dapat diubah lagi.');
        }

        $allowedStatuses = $this->getAllowedStatuses($complaint);
        if (empty($allowedStatuses)) {
            abort(403, 'Anda tidak memiliki izin mengubah status pada tahap ini.');
        }

        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', array_keys($allowedStatuses)),
            'notes' => 'required|string|max:500',
            'photo_after' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $oldStatus = $complaint->status;
        $newStatus = $validated['status'];

        $data = ['status' => $newStatus];

        if ($newStatus === 'resolved') {
            if ($request->hasFile('photo_after')) {
                if ($complaint->photo_after) {
                    Storage::disk('public')->delete($complaint->photo_after);
                }
                $data['photo_after'] = $request->file('photo_after')->store('complaints', 'public');
            }
            $data['resolved_at'] = now();
        } elseif ($newStatus === 'in_progress') {
            // Jika Admin mengembalikan tiket untuk revisi
            $data['resolved_at'] = null;
        }

        $complaint->update($data);

        ComplaintLog::create([
            'complaint_id' => $complaint->id,
            'user_id' => auth()->id(),
            'status_from' => $oldStatus,
            'status_to' => $newStatus,
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Status penanganan keluhan berhasil diperbarui menjadi ' . strtoupper(str_replace('_', ' ', $newStatus)) . '.');
    }

    public function destroy(Complaint $complaint)
    {
        $user = auth()->user();

        if (!$user->can('complaints.view_all') && !($complaint->tenant_id === $user->id && $complaint->status === 'open')) {
            abort(403, 'Tiket hanya dapat dihapus oleh Tenant saat status masih Open.');
        }

        if ($complaint->photo_before) {
            Storage::disk('public')->delete($complaint->photo_before);
        }
        if ($complaint->photo_after) {
            Storage::disk('public')->delete($complaint->photo_after);
        }

        $complaint->delete();

        return redirect()->route('complaints.index')
            ->with('success', 'Tiket keluhan berhasil dihapus.');
    }

    private function getAllowedStatuses(Complaint $complaint): array
    {
        $user = auth()->user();

        if ($complaint->status === 'closed' || !$user->can('complaints.update_status')) {
            return [];
        }

        // Tahap IN PROGRESS -> hanya bisa diselesaikan menjadi RESOLVED
        if ($complaint->status === 'in_progress') {
            if ($user->can('complaints.view_all') || $complaint->technician_id === $user->id) {
                return [
                    'resolved' => 'Resolved (Selesai Diperbaiki)',
                ];
            }
        }

        // Tahap RESOLVED -> hanya Admin yang bisa verifikasi (CLOSED atau revisi ke IN PROGRESS)
        if ($complaint->status === 'resolved' && $user->can('complaints.view_all')) {
            return [
                'closed' => 'Closed (Verifikasi & Tutup Tiket)',
                'in_progress' => 'In Progress (Kembalikan ke Teknisi / Revisi)',
            ];
        }

        return [];
    }

    private function authorizeView(Complaint $complaint): void
    {
        $user = auth()->user();

        if ($user->can('complaints.view_all')) {
            return;
        }
        if ($user->can('complaints.view_assigned') && $complaint->technician_id === $user->id) {
            return;
        }
        if ($user->can('complaints.view_own') && $complaint->tenant_id === $user->id) {
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke tiket keluhan ini.');
    }

    private function authorizeEdit(Complaint $complaint): void
    {
        if ($complaint->status === 'closed') {
            abort(403, 'Tiket yang sudah ditutup (Closed) tidak dapat diedit lagi.');
        }

        $user = auth()->user();

        if ($user->can('complaints.view_all')) {
            return;
        }
        if ($complaint->tenant_id === $user->id && $complaint->status === 'open') {
            return;
        }

        abort(403, 'Tiket hanya dapat diubah saat status masih Open.');
    }
}
