<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title>Invoice for Order #@yield('order_id')</title>
        <link
            href="{{ public_path('css/vendors/bootstrap.css') }}"
            rel="stylesheet"
            type="text/css"
            media="all"
        />
        <link
            href="{{ public_path('/assets/font-awesome/css/font-awesome.min.css') }}"
            rel="stylesheet"
            type="text/css"
            media="all"
        />
        <style type="text/css">
            * {
                margin: 0;
                padding: 0;
            }
            body {
                font: 14px/1.4 Arial, serif;
            }

            #header {
                width: 100%;
                margin: 20px 0;
                background: #222;
                text-align: center;
                color: white;
                font: bold 15px Helvetica, Sans-Serif;
                letter-spacing: 20px;
                padding: 8px 0px;
            }

            /* .meta_address {
                margin-top: 1px;
                width: 400px;
                float: left;
            }
            .meta_address th {
                width: 200px;
                background: #eee;
                font-size: 15px;
            }*/
            #meta {
                margin-top: 1px;
                width: 300px;
                clear: both;
            }
            #meta td {
                text-align: left;
            }
            #meta .meta-head {
                text-align: left;
                background: #eee;
                font-size: 13px;
            }
            #terms {
                margin: 20px 0 0 0;
            }
            #terms h5 {
                text-transform: uppercase;
                font: 13px Helvetica, Sans-Serif;
                letter-spacing: 10px;
                border-bottom: 1px solid black;
                padding: 0 0 8px 0;
                margin: 0 0 8px 0;
            }

            p {
                font-size: 12px;
                margin: auto;
            }

            p.bold-text {
                font-size: 14px;
                font-weight: bold;
            }

            #meta tbody > tr > td {
                padding-top: 3px;
                padding-bottom: 3px;
            }


            /* #ship_details {
                margin-bottom: 10px;
            }
            #ship_details h4 {
                font-size: 15px;
            } */
            #page-wrap{padding: 0 1em}
        </style>
        @section('style')
        @show
    </head>
    <body>
        @yield('content')
    </body>
</html>
