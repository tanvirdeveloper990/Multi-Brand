@extends('layouts.app')
@section('title', 'Order Success')
@section('content')

<main class="bg-gray-100 min-h-screen py-8 pb-12">
<div class="container mx-auto px-3 md:px-4">
<div class="flex justify-center">
<div class="w-full md:w-8/12 lg:w-7/12">

    {{-- ── Success Message ── --}}
    <div class="bg-white text-center p-4 mb-4 rounded-xl border border-orange-200">
        <div class="inline-flex items-center justify-center rounded-full mb-3 w-14 h-14 bg-orange-50 border-2 border-orange-500">
            <i class="fas fa-check text-orange-600 text-xl"></i>
        </div>
        <h2 class="font-semibold leading-relaxed mb-0 text-sm text-black">
            আপনার অর্ডারটি আমাদের কাছে সফলভাবে পৌঁছেছে, কিছুক্ষনের মধ্যে আমাদের একজন প্রতিনিধি আপনার নাম্বারে কল করবেন
        </h2>
    </div>

    {{-- ── Order Summary ── --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
        <div class="bg-black px-5 py-3 flex items-center gap-2">
            <i class="fas fa-receipt text-orange-500 text-xs"></i>
            <span class="text-[0.72rem] font-bold tracking-widest uppercase text-orange-500">Your Order Details</span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 border-b border-gray-200">
            <div class="p-3 border-r border-gray-200">
                <p class="mb-1 text-[0.72rem] text-gray-500">Invoice ID</p>
                <p class="font-bold mb-0 text-sm text-black">{{ $data->order_id }}</p>
            </div>
            <div class="p-3 border-r border-gray-200">
                <p class="mb-1 text-[0.72rem] text-gray-500">Date</p>
                <p class="font-bold mb-0 text-sm text-black">{{ $data->payment_date }}</p>
            </div>
            <div class="p-3 border-r border-gray-200 border-t md:border-t-0">
                <p class="mb-1 text-[0.72rem] text-gray-500">Phone</p>
                <p class="font-bold mb-0 text-sm text-black">{{ $data->user->phone }}</p>
            </div>
            <div class="p-3 border-t md:border-t-0">
                <p class="mb-1 text-[0.72rem] text-gray-500">Total</p>
                <p class="font-bold mb-0 text-base text-orange-600">{{ currency() }}{{ number_format($data->total,2) }}</p>
            </div>
        </div>

        <div class="p-3 flex items-center gap-2 {{ in_array($data->payment_method, ['bkash','nagad']) ? 'border-b border-gray-200' : '' }}">
            @if($data->payment_method === 'cod')
                <span class="inline-flex items-center justify-center rounded-full flex-shrink-0 w-8 h-8 bg-orange-500 text-black">
                    <i class="fas fa-money-bill-wave text-xs"></i>
                </span>
                <div>
                    <p class="mb-0 text-[0.72rem] text-gray-500">Payment Method</p>
                    <p class="font-semibold mb-0 text-sm text-black">Cash on Delivery</p>
                </div>
            @elseif($data->payment_method === 'bkash')
                <span class="inline-flex items-center justify-center rounded-full font-bold text-white flex-shrink-0 w-8 h-8 text-xs" style="background:#E2136E;">B</span>
                <div>
                    <p class="mb-0 text-[0.72rem] text-gray-500">Payment Method</p>
                    <p class="font-semibold mb-0 text-sm text-black">bKash</p>
                </div>
            @elseif($data->payment_method === 'nagad')
                <span class="inline-flex items-center justify-center rounded-full font-bold text-white flex-shrink-0 w-8 h-8 text-xs" style="background:#F6821F;">N</span>
                <div>
                    <p class="mb-0 text-[0.72rem] text-gray-500">Payment Method</p>
                    <p class="font-semibold mb-0 text-sm text-black">Nagad</p>
                </div>
            @else
                <span class="inline-flex items-center justify-center rounded-full flex-shrink-0 w-8 h-8 bg-orange-500 text-black">
                    <i class="fas fa-credit-card text-xs"></i>
                </span>
                <div>
                    <p class="mb-0 text-[0.72rem] text-gray-500">Payment Method</p>
                    <p class="font-semibold mb-0 text-sm text-black">{{ $data->payment_method }}</p>
                </div>
            @endif
        </div>

        {{-- Payment number + Transaction ID — only for bKash / Nagad --}}
        @if(in_array($data->payment_method, ['bkash', 'nagad']))
        <div class="grid grid-cols-2">
            <div class="p-3 border-r border-gray-200">
                <p class="mb-1 text-[0.72rem] text-gray-500">Sender Number</p>
                <p class="font-bold mb-0 text-sm text-black">{{ $data->payment_number ?? '—' }}</p>
            </div>
            <div class="p-3">
                <p class="mb-1 text-[0.72rem] text-gray-500">Transaction ID</p>
                <p class="font-bold mb-0 text-sm text-black">{{ $data->transaction_id ?? '—' }}</p>
            </div>
        </div>
        @endif
    </div>

    {{-- ── Order Items ── --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
        <div class="bg-black px-5 py-3 flex items-center gap-2">
            <i class="fas fa-box-open text-orange-500 text-xs"></i>
            <span class="text-[0.72rem] font-bold tracking-widest uppercase text-orange-500">Order Delivery</span>
        </div>

        @php $net_total = 0; @endphp
@foreach($data->orderItems as $item)
@php
    $net_total  += $item->quantity * $item->price;
    $variantInfo = is_array($item->product_variant_id)
                    ? $item->product_variant_id
                    : json_decode($item->product_variant_id, true);
    $vColor      = $variantInfo['color'] ?? null;
    $vSize       = $variantInfo['size']  ?? null;
@endphp
<div class="flex items-start justify-between px-4 py-3 border-b border-gray-200">
    <div class="flex items-start gap-3">
        @if($item->product && $item->product->featured_image_1)
        <div class="rounded-lg overflow-hidden flex-shrink-0 w-12 h-12 border border-orange-200 bg-orange-50">
            <img src="{{ Storage::url($item->product->featured_image_1) }}"
                 alt="{{ $item->product->name }}"
                 class="w-full h-full object-cover" />
        </div>
        @endif
        <div>
            {{-- Product Name --}}
            <p class="font-semibold mb-1 text-sm text-black">
                {{ $item->product->name ?? 'Product' }}
            </p>

            {{-- Color / Size / Hijab badges --}}
            @if($vColor || $vSize || $item->hijab)
            <div class="flex flex-wrap gap-1 mb-1">
                @if($vColor)
                <span class="rounded-full px-2 py-1 text-[0.7rem] bg-orange-100 text-orange-700 border border-orange-200">
                    {{ $vColor }}
                </span>
                @endif
                @if($vSize)
                <span class="rounded-full px-2 py-1 text-[0.7rem] bg-orange-100 text-orange-700 border border-orange-200">
                    {{ $vSize }}
                </span>
                @endif
                @if($item->hijab)
                <span class="rounded-full px-2 py-1 text-[0.7rem] bg-orange-100 text-orange-700 border border-orange-200">
                    হিজাব: {{ $item->hijab }}
                    @if($item->hijab === 'সহ' && $item->hijab_price > 0)
                        (+{{ currency() }}{{ number_format($item->hijab_price, 2) }})
                    @endif
                </span>
                @endif
            </div>
            @endif

            {{-- Qty --}}
            <p class="mb-0 text-xs text-gray-500">
                Qty: {{ $item->quantity }} × {{ currency() }}{{ number_format($item->price, 2) }}
            </p>
        </div>
    </div>
    <span class="font-bold flex-shrink-0 ms-2 text-orange-600 text-sm whitespace-nowrap">
        {{ currency() }}{{ number_format($item->price * $item->quantity, 2) }}
    </span>
</div>
@endforeach

        {{-- Totals --}}
        <div class="px-4 py-3 flex flex-col gap-2 bg-orange-50">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Net Total</span>
                <span class="font-semibold text-black">{{ currency() }}{{ number_format($net_total, 2) }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Shipping Cost ({{ $data->delivery_area ?? 'N/A' }})</span>
                <span class="font-semibold text-black">{{ currency() }}{{ number_format($data->delivery_charge, 2) }}</span>
            </div>
            <div class="flex justify-between items-center pt-2 border-t border-dashed border-orange-400">
                <span class="font-bold text-black">Grand Total</span>
                <span class="font-extrabold text-orange-600 text-lg">
                    {{ currency() }}{{ number_format($data->total, 2) }}
                </span>
            </div>
        </div>
    </div>

    {{-- ── Billing Address ── --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-5">
        <div class="bg-black px-5 py-3 flex items-center gap-2">
            <i class="fas fa-map-marker-alt text-orange-500 text-xs"></i>
            <span class="text-[0.72rem] font-bold tracking-widest uppercase text-orange-500">Billing Address</span>
        </div>
        <div class="px-4 py-3 flex flex-col gap-3">
            <div class="flex items-start gap-2">
                <i class="fas fa-user fa-sm text-orange-500 w-4 mt-1 flex-shrink-0"></i>
                <div>
                    <p class="text-[0.72rem] text-gray-500 mb-0">Name</p>
                    <p class="text-sm font-semibold text-black mb-0">{{ $data->user->name }}</p>
                </div>
            </div>
            <div class="flex items-start gap-2">
                <i class="fas fa-phone fa-sm text-orange-500 w-4 mt-1 flex-shrink-0"></i>
                <div>
                    <p class="text-[0.72rem] text-gray-500 mb-0">Phone</p>
                    <p class="text-sm font-semibold text-black mb-0">{{ $data->user->phone }}</p>
                </div>
            </div>

            @if($data->district)
            <div class="flex items-start gap-2">
                <i class="fas fa-city fa-sm text-orange-500 w-4 mt-1 flex-shrink-0"></i>
                <div>
                    <p class="text-[0.72rem] text-gray-500 mb-0">District</p>
                    <p class="text-sm font-semibold text-black mb-0">{{ $data->district->name }}</p>
                </div>
            </div>
            @endif

            @if($data->thana)
            <div class="flex items-start gap-2">
                <i class="fas fa-location-dot fa-sm text-orange-500 w-4 mt-1 flex-shrink-0"></i>
                <div>
                    <p class="text-[0.72rem] text-gray-500 mb-0">Thana / Upazila</p>
                    <p class="text-sm font-semibold text-black mb-0">{{ $data->thana->name }}</p>
                </div>
            </div>
            @endif

            @if($data->address)
            <div class="flex items-start gap-2">
                <i class="fas fa-home fa-sm text-orange-500 w-4 mt-1 flex-shrink-0"></i>
                <div>
                    <p class="text-[0.72rem] text-gray-500 mb-0">House / Road / Area</p>
                    <p class="text-sm font-semibold text-black mb-0">{{ $data->address }}</p>
                </div>
            </div>
            @endif

            @if($data->delivery_area)
            <div class="flex items-start gap-2">
                <i class="fas fa-truck fa-sm text-orange-500 w-4 mt-1 flex-shrink-0"></i>
                <div>
                    <p class="text-[0.72rem] text-gray-500 mb-0">Delivery Area</p>
                    <p class="text-sm font-semibold text-black mb-0">{{ $data->delivery_area }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- ── Go Home Button ── --}}
    <div class="text-center pb-5">
        <a href="/"
            class="inline-block font-bold px-10 py-3 rounded-lg text-sm tracking-wide bg-black text-orange-500 border-2 border-orange-500 transition-colors duration-200 hover:bg-orange-500 hover:text-black">
            <i class="fas fa-home me-2"></i> Go To Home
        </a>
    </div>

</div>
</div>
</div>
</main>

@endsection


@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // GTM — purchase
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ ecommerce: null });
    window.dataLayer.push({
        event     : 'purchase',
        page_type : 'order_success',
        ecommerce : {
            transaction_id : '{{ $data->order_id }}',
            currency       : 'BDT',
            value          : {{ $data->total }},
            shipping       : {{ $data->delivery_charge }},
            items          : [
                @foreach($data->orderItems as $item)
                @php
                    $variantInfo = is_array($item->product_variant_id)
                        ? $item->product_variant_id
                        : json_decode($item->product_variant_id, true);
                    $vColor = $variantInfo['color'] ?? '';
                    $vSize  = $variantInfo['size']  ?? '';
                @endphp
                {
                    item_id      : '{{ $item->product_id }}',
                    item_name    : '{{ addslashes($item->product->name ?? "") }}',
                    price        : {{ $item->price }},
                    quantity     : {{ $item->quantity }},
                    item_variant : '{{ $vColor }}{{ $vSize ? " / ".$vSize : "" }}'
                }{{ !$loop->last ? ',' : '' }}
                @endforeach
            ]
        }
    });

    // Facebook Pixel — Purchase
    fbq('track', 'Purchase', {
        content_type : 'product',
        currency     : 'BDT',
        value        : {{ $data->total }},
        content_ids  : [
            @foreach($data->orderItems as $item)
            '{{ $item->product_id }}'{{ !$loop->last ? ',' : '' }}
            @endforeach
        ]
    });
});
</script>
@endsection