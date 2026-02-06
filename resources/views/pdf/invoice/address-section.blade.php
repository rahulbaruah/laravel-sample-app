@section('style')
    @parent
    <style type="text/css">
        #address_table th {
            text-align: left;
        }
    </style>
@endsection
<table id="address_table" style="width: 100%">
    <thead>
        <tr>
            <th style="width: 50%"></th>
            <th style="width: 50%"></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="vertical-align: top;">
                <table id="meta" class="table-bordered table">
                    <tr>
                        <td class="meta-head">Order Id</td>
                        <td>
                            <p>{{ $order->id }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="meta-head">Order Date</td>
                        <td>
                            <p>
                                {{ ConvertDate2($order->created_at) }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td class="meta-head">Invoice No</td>
                        <td><p><b>#INVOICE NO</b></p></td>
                    </tr>
                    <tr>
                        <td class="meta-head">Invoice Date</td>
                        <td><p><b>#INVOICE DATE</b></p></td>
                    </tr>
                </table>

                <br/>

                <p class="bold-text">SOLD BY</p>
                <p>
                    {{ $seller->entity_name }}
                    <br />
                    @if ($seller->sellerAddress->address_line_1)
                        {{ $seller->sellerAddress->address_line_1 }}
                        @if ($seller->sellerAddress->address_line_2)
                            , {{ $seller->sellerAddress->address_line_2 }}
                            <br />
                        @endif

                        {{ $seller->sellerAddress->city }}, {{ $seller->sellerAddress->state }},
                        {{ $seller->sellerAddress->country }} -
                        {{ $seller->sellerAddress->pin }}
                        <br />
                        @if ($seller->sellerAddress->contact_no_1)
                                Ph: {{ $seller->sellerAddress->contact_no_1 }}
                        @endif
                    @endif
                </p>
                @if ($seller->gstin)
                    <p>GSTIN: {{ $seller->gstin }}</p>
                @endif
            </td>

            <td style="vertical-align: top; text-align: right">
                <p class="bold-text">BILLING ADDRESS</p>
                <p>
                    {{ $orderShippingAddress->billing_name }}
                    <br />
                    {{ $orderShippingAddress->billing_address_line_1 }}
                    <br />
                    @if ($orderShippingAddress->billing_address_line_2)
                        {{ $orderShippingAddress->billing_address_line_2 }}
                        <br />
                    @endif

                    {{ $orderShippingAddress->billing_city }},
                    {{ $orderShippingAddress->billing_state }}
                    <br />
                    {{ $orderShippingAddress->billing_country }} -
                    {{ $orderShippingAddress->billing_pin_code }}
                    <br />
                    Ph: {{ $orderShippingAddress->billing_phone }}
                </p>
                @if ($orderShippingAddress->gst_no)
                    <p>GSTIN: {{ $orderShippingAddress->gst_no }}</p>
                @endif

                <br/>

                <p class="bold-text">SHIPPING ADDRESS</p>
                <p>
                    {{ $orderShippingAddress->shipping_name }}
                    <br />
                    {{ $orderShippingAddress->shipping_address_line_1 }}
                    <br />
                    @if ($orderShippingAddress->shipping_address_line_2)
                        {{ $orderShippingAddress->shipping_address_line_2 }}
                        <br />
                    @endif

                    {{ $orderShippingAddress->shipping_city }},
                    {{ $orderShippingAddress->shipping_state }}
                    <br />
                    {{ $orderShippingAddress->shipping_country }} -
                    {{ $orderShippingAddress->shipping_pin_code }}
                    <br />
                    Ph: {{ $orderShippingAddress->shipping_phone }}
                </p>
            </td>
        </tr>
    </tbody>
</table>
