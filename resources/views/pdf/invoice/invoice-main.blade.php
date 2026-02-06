@extends('layouts.invoice-layout')

@section('order_id', $order->id)

@section('content')
<div id="page-wrap">
    <div id="header">TAX INVOICE</div>

    <div style="clear: both"></div>

    <div id="customer">
        @include('pdf.invoice.address-section', [
            'seller' => $seller,
            'order' => $order,
            'orderShippingAddress' => $order->orderShippingAddress,
        ])
    </div>

    @include('pdf.invoice.order-items-section', ['order' => $order])

    <div id="terms">
        <h5>Declaration</h5>
        <p>
            We declare that this invoice shows the actual price of the
            goods described inclusive of all taxes and that all
            particulars are true and correct. Goods sold as part of this
            invoice are intended for end user consumption and not for
            re-sale.
        </p>
        <br />
        <h5>Customer Acknowledgement</h5>
        <p>
            I {{ $order->orderShippingAddress->billing_name }} confirm that the said
            products are being purchased for my internal/personal
            consumption and not for re-sale. I further understand and
            agree with {{ config('settings.app_domain') }} terms and
            conditions for sale.
        </p>
    </div>
    <br />
    <div>
        <div style="text-align: center; width: 100%">
            <p
                style="
                    font: 12px Helvetica, Sans-Serif;
                    text-transform: uppercase;
                "
            >
                Ordered Through
                <br />
                <img
                    src="{{ public_path(settingValue('textlogo')) }}"
                    width="120px"
                />
            </p>
            <br />
            <p
                style="
                    font: 12px Helvetica, Sans-Serif;
                    text-transform: uppercase;
                "
            >
                This is a computer generated invoice and does not
                require signature. For other T&C please refer to the
                product page at our website
                <b>{{ config('settings.app_url') }}</b>
            </p>
        </div>
    </div>
</div>
@endsection
