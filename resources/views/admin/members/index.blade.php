{{-- resources/views/admin/members/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Members')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold text-gray-700">Daftar Member</h2>
    <a href="{{ route('admin.members.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
        + Tambah Member
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-4 py-3 text-left">Member Code</th>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Phone</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($members as $member)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-mono text-blue-600">{{ $member->member_code }}</td>
                <td class="px-4 py-3 font-medium">{{ $member->name }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $member->phone ?? '-' }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        {{ $member->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ ucfirst($member->status) }}
                    </span>
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.members.show', $member) }}"
                       class="text-blue-500 hover:underline text-xs">Detail</a>
                    <a href="{{ route('admin.members.edit', $member) }}"
                       class="text-yellow-500 hover:underline text-xs">Edit</a>
                    <form action="{{ route('admin.members.destroy', $member) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus member ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline text-xs">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                    Belum ada member.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="px-4 py-3 border-t">
        {{ $members->links() }}
    </div>
</div>
@endsection
