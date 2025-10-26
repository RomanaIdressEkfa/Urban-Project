@php
    $subtotal = 0;
    $tax = 0;
    $shipping = 0;

    if (isset($preorders_for_summary)) {
        foreach ($preorders_for_summary as $preorder) {
            $subtotal += $preorder->subtotal;
            $tax += $preorder->tax;
            $shipping += $preorder->shipping_cost;
        }
    }
    $grand_total = $subtotal + $tax + $shipping;

    // কন্ট্রোলার থেকে পাঠানো ভ্যারিয়েবলটি এখানে ব্যবহার করুন, যদি না থাকে তবে ডিফল্ট ৫০
    $advance_percentage = $advance_percentage ?? 50;
    $due_percentage = 100 - $advance_percentage;
@endphp

<div class="card-header p-3">
    <h3 class="fs-16 fw-600 mb-0">{{ translate('Pre-order Summary') }}</h3>
</div>
<div class="card-body">
    <table class="table">
        <tfoot>
            <tr class="cart-subtotal">
                <th class="pl-0 fs-14 fw-400">{{ translate('Items Subtotal') }}</th>
                <td class="text-right pr-0 fs-14">
                    <span class="fw-600">{{ single_price($subtotal) }}</span>
                </td>
            </tr>
            <tr class="cart-shipping">
                <th class="pl-0 fs-14 fw-400">{{ translate('Total Shipping') }}</th>
                <td class="text-right pr-0 fs-14">
                    <span class="fw-600">{{ single_price($shipping) }}</span>
                </td>
            </tr>
            <tr class="cart-tax">
                <th class="pl-0 fs-14 fw-400">{{ translate('Total Tax') }}</th>
                <td class="text-right pr-0 fs-14">
                    <span class="fw-600">{{ single_price($tax) }}</span>
                </td>
            </tr>
            <tr class="cart-total">
                <th class="pl-0 fs-14 fw-600">{{ translate('Total Order Value') }}</th>
                <td class="text-right pr-0 fs-14">
                    <span class="fw-700">{{ single_price($grand_total) }}</span>
                </td>
            </tr>
            <tr class="cart-payment">
                <th class="pl-0 fs-14 fw-600 text-success">{{ translate('Advance Payment') }} ({{ round($advance_percentage) }}%)</th>
                <td class="text-right pr-0 fs-14 text-success">
                    <span class="fw-700">{{ single_price($advance_amount ?? 0) }}</span>
                </td>
            </tr>
            <tr class="cart-due">
                <th class="pl-0 fs-14 fw-600 text-danger">{{ translate('Due on Delivery') }} ({{ round($due_percentage) }}%)</th>
                <td class="text-right pr-0 fs-14 text-danger">
                    <span class="fw-700">{{ single_price($grand_total - ($advance_amount ?? 0)) }}</span>
                </td>
            </tr>
        </tfoot>
    </table>

     <!-- নতুন লেখা এখান থেকে শুরু -->

    {{-- ১. প্রি-অর্ডার পেমেন্ট পার্সেন্টেজের বার্তা --}}
    <div class="alert alert-info text-center small mt-3 mb-0">
        {{-- এই প্রি-অর্ডারের জন্য আপনাকে নির্ধারিত <strong>{{ round($advance_percentage) }}%</strong> অগ্রিম পেমেন্ট করতে হবে এবং বাকিটা ডেলিভারি ম্যানের কাছে <strong>{{ round($due_percentage) }}%</strong> স ডেলিভারি চার্জ প্রদান করতে হবে। --}}

        এই প্রি-অর্ডারটি কনফার্ম করার জন্য আপনাকে মোট অর্ডারের <strong>{{ round($advance_percentage) }}%</strong> অর্থাৎ<strong>{{ single_price($advance_amount ?? 0) }}</strong> এখনই অনলাইনে পরিশোধ করতে হবে।
               
    </div>
    <div class="alert alert-warning text-center small mt-1 mb-0">
        {{-- এই প্রি-অর্ডারের জন্য আপনাকে নির্ধারিত <strong>{{ round($advance_percentage) }}%</strong> অগ্রিম পেমেন্ট করতে হবে এবং বাকিটা ডেলিভারি ম্যানের কাছে <strong>{{ round($due_percentage) }}%</strong> স ডেলিভারি চার্জ প্রদান করতে হবে। --}}

        পণ্যের বাকি <strong>{{ round($due_percentage) }}%</strong> মূল্য এবং আপনার এলাকা অনুযায়ী নির্ধারিত ডেলিভারি চার্জসহ, পণ্যটি হাতে পাওয়ার সময় ডেলিভারি ম্যানের কাছে পরিশোধ করতে হবে।
               
    </div>
    <style>
        .small, small{
            font-size: 100%;
        }
    </style>
    
    {{-- <div class="mt-4">
        <h4 class="text-center">{{ translate('Pay Now') }}:</h4>
        <h2 class="text-center fw-700 text-primary">{{ single_price($advance_amount ?? 0) }}</h2>
    </div> --}}

    {{-- ২. ডেলিভারি চার্জের তথ্য (সবসময় দেখা যাবে) --}}
    {{-- style="display: none;" এবং id="delivery-charge-info" মুছে ফেলা হয়েছে --}}
    <div class="border rounded p-3 mt-4 bg-soft-secondary">
        <h6 class="fw-600 fs-14 mb-2">{{ translate('ডেলিভারি চার্জের তথ্য') }}</h6>
        <ul class="list-unstyled small text-muted mb-0">
            <li class="d-flex justify-content-between">
                <span><i class="las la-truck text-primary me-2"></i>ঢাকার ভিতরে:</span>
                <strong class="text-dark">৭০ টাকা</strong>
            </li>
            <li class="d-flex justify-content-between mt-1">
                <span><i class="las la-truck text-primary me-2"></i>ঢাকার সাব-সিটি (সাভার, গাজীপুর):</span>
                <strong class="text-dark">১০০ টাকা</strong>
            </li>
            <li class="d-flex justify-content-between mt-1">
                <span><i class="las la-truck text-primary me-2"></i>ঢাকার বাইরে:</span>
                <strong class="text-dark">১৩০ টাকা</strong>
            </li>
            <li class="mt-2 text-danger">
                <i class="las la-info-circle me-1"></i><strong>নোট:</strong> পিক-আপ পয়েন্ট থেকে পণ্য সংগ্রহ করলে কোনো ডেলিভারি চার্জ প্রযোজ্য হবে না।
            </li>
        </ul>
    </div>
    
    <!-- নতুন লেখা এখানে শেষ -->

    <div class="mt-4">
        <h4 class="text-center">{{ translate('Pay Now') }}:</h4>
        <h2 class="text-center fw-700 text-primary">{{ single_price($advance_amount ?? 0) }}</h2>
    </div>
</div>

