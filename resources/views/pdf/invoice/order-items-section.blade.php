@section('style')
    @parent
    <style type="text/css">
        #items {
            margin-top:1em;
            clear: both;
            width: 100%;
        }
        #items th {
            background: #eee;
        }
        #items .item-row td {
            border: 0;
            vertical-align: top;
        }
        #items .sl {
            width: 60px;
        }
        #items .description {
            width: 300px;
        }
        #items .qty {
            width: 100px;
        }
        #items .unit_price {
            width: 200px;
        }
        #items .gst {
            width: 200px;
        }
        #items .amount {
            width: 200px;
        }
        #items .total-line {
            border-right: 0;
            text-align: right;
        }
        #items .total-value {
            border-left: 0;
            padding: 10px;
        }
        #items .blank {
            border: 0;
        }
        #items tfoot {
            font-weight: bold;
        }
    </style>
@endsection
<table id="items" class="table-bordered table">
    <tr>
        <th class="sl">Sl</th>
        <th class="description">Description</th>
        <th class="unit_price">Unit Price</th>
        <th class="qty">Qty</th>
        <th class="gst">GST</th>
        <th class="amount">Amount</th>
    </tr>
    @foreach ($order->orderItems as $key=>$orderItem)
        <tr class="item-row">
            <td style="text-align: center">
                <p>{{$key + 1}}</p>
            </td>
            <td style="text-align: center">
                <p>
                    {{ $orderItem->product_name }}
                    (#{{ $orderItem->product_id }})
                    @if (strlen($orderItem->hsn))
                        <br />
                        HSN: {{ $orderItem->hsn }}
                    @endif
                </p>
            </td>
            <td style="text-align: center">
                <p>
                    {!! currency_custom($orderItem->unit_base_price, ['to' => 'INR']) !!}
                </p>
            </td>
            <td style="text-align: center">
                <p>{{ $orderItem->quantity }} {{ $orderItem->quantity_unit }}</p>
            </td>
            <td style="text-align: center">
                <p>
                    {!! currency_custom(($orderItem->gst_amount * $orderItem->quantity), ['to' => 'INR']) !!} @ {{ $orderItem->tax_percent }}%
                </p>
            </td>
            <td style="text-align: center">
                <p>
                    {!! currency_custom(($orderItem->final_price * $orderItem->quantity), ['to' => 'INR']) !!}
                </p>
                @if($orderItem->discount_amount)
                <p>
                    <small>(Discount: {!! currency_custom(($orderItem->discount_amount * $orderItem->quantity), ['to' => 'INR']) !!})</small>
                </p>
                @endif
            </td>
        </tr>

        @if($orderItem->shipping_amount)
        <tr class="item-row">
            <td style="text-align: center">
            </td>
            <td style="text-align: center">
                <p>Shipping & Packaging</p>
            </td>
            <td style="text-align: center">
            </td>
            <td style="text-align: center">
                <p>
                    {!! currency_custom($orderItem->shipping_base_amount, ['to' => 'INR']) !!}
                </p>
            </td>
            <td style="text-align: center">
                <p>
                    {!! currency_custom(($orderItem->shipping_gst_amount * $orderItem->quantity), ['to' => 'INR']) !!} @ {{ $orderItem->tax_percent }}%
                </p>
            </td>
            <td style="text-align: center">
                <p>
                    {!! currency_custom(($orderItem->shipping_amount * $orderItem->quantity), ['to' => 'INR']) !!}
                </p>
            </td>
        </tr>
        @endif

    @endforeach
    <tfoot>
        <tr>
            <td colspan="3" rowspan="3">
                <p>
                    Total In Words:
                    {{ convert_amount_to_text(round($order->total_amount)) }} Only
                </p>
            </td>
            <td colspan="2" style="text-align: right"><p>Total Before Tax:</p></td>
            <td colspan="1" style="text-align: center">
                <p>{!! currency_custom($order->base_amount, ['to' => 'INR']) !!}</p>
            </td>
        </tr>
        {{-- <tr>
            <td colspan="3"></td>
            <td colspan="2" style="text-align: right"><p>Discount:</p></td>
            <td colspan="1">
                <p>{!! currency_custom($order->discount_amount, ['to' => 'INR']) !!}</p>
            </td>
        </tr> --}}
        <tr>
            {{-- <td colspan="3"></td> --}}
            <td colspan="2" style="text-align: right"><p>Total Tax Amount:</p></td>
            <td colspan="1" style="text-align: center">
                <p>{!! currency_custom($order->gst_amount, ['to' => 'INR']) !!}</p>
            </td>
        </tr>
        <tr>
            {{-- <td colspan="3"></td> --}}
            <td colspan="2" style="text-align: right"><p>Total Amount:</p></td>
            <td colspan="1" style="text-align: center">
                <p>{!! currency_custom($order->total_amount, ['to' => 'INR']) !!}</p>
            </td>
        </tr>
    </tfoot>
</table>
