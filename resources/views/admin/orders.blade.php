@extends('layouts.app')

@section('title', 'Admin Orders — Herbal Sips')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-[80px] py-[44px]">
        <h1 class="text-[32px] font-normal text-ink mb-6">Orders</h1>
        @include('admin.nav')

        <div class="bg-white border border-sage-border rounded-[4px] overflow-x-auto">
            <table class="w-full text-[14px]">
                <tr class="text-left border-b border-sage-border bg-sage/40 text-[11px] uppercase tracking-[0.7px] text-muted">
                    <th class="p-4">#</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Total</th>
                    <th class="p-4">Payment</th>
                    <th class="p-4">Status</th>
                </tr>
                @foreach($orders as $o)
                    <tr class="border-b border-sage-border last:border-b-0">
                        <td class="p-4 text-ink font-medium">{{ $o->id }}</td>
                        <td class="p-4">
                            <div class="text-ink">{{ $o->user->name }}</div>
                            <div class="text-[12px] text-muted">{{ $o->phone }}, {{ $o->address }}</div>
                        </td>
                        <td class="p-4 text-ink">Rs.{{ number_format($o->total, 0) }}</td>
                        <td class="p-4 text-muted">{{ strtoupper($o->payment_method) }} / {{ ucfirst($o->payment_status) }}</td>
                        <td class="p-4">
                            <form method="POST" action="/admin/orders/{{ $o->id }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="h-[36px] border border-sage-input rounded-[4px] px-2 text-[13px] bg-white">
                                    @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                                        <option @selected($o->status == $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                                <button class="text-[13px] text-forest font-medium hover:underline">Save</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    </section>
@endsection
