@extends('layouts.app')

@section('title', 'Admin Users — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-[44px]">
        <h1 class="text-[32px] font-normal text-ink mb-6">Users</h1>
        @include('admin.nav')

        <div class="bg-white border border-sage-border rounded-[4px] overflow-x-auto">
            <table class="w-full text-[14px]">
                <tr class="text-left border-b border-sage-border bg-sage/40 text-[11px] uppercase tracking-[0.7px] text-muted">
                    <th class="p-4">Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Phone</th>
                    <th class="p-4">Role</th>
                </tr>
                @foreach($users as $u)
                    <tr class="border-b border-sage-border last:border-b-0">
                        <td class="p-4 text-ink font-medium">{{ $u->name }}</td>
                        <td class="p-4 text-muted">{{ $u->email }}</td>
                        <td class="p-4 text-muted">{{ $u->phone ?: '—' }}</td>
                        <td class="p-4">
                            <span class="text-[12px] px-2.5 py-1 rounded-[4px] {{ $u->is_admin ? 'bg-forest text-white' : 'bg-sage text-ink' }}">
                                {{ $u->is_admin ? 'Admin' : 'Customer' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
        <div class="mt-6">{{ $users->links() }}</div>
    </section>
@endsection
