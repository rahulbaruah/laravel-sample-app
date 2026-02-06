<table cellpadding="0" cellspacing="0" class="no-border" width="100%">
    <tr>
        <td height="30">&nbsp;</td>
    </tr>
    <tr>
        <td
            class="two-column"
            style="
                padding-top: 0;
                padding-bottom: 0;
                padding-right: 0;
                padding-left: 0;
                text-align: center;
                font-size: 0;
            "
        >
            <div
                class="column"
                style="
                    width: 100%;
                    max-width: 399px;
                    display: inline-block;
                    vertical-align: top;
                "
            >
                <table class="contents" style="border-spacing: 0; width: 100%">
                    <tr>
                        {{-- <td
                            width="39%"
                            align="right"
                            style="
                                padding-top: 0;
                                padding-bottom: 0;
                                padding-right: 0;
                                padding-left: 0;
                            "
                        >
                            <a
                                href="{{ config('settings.app_domain') }}"
                                target="_blank"
                            >
                                <img
                                    src="{{ $message->embed(public_path('images/' . config('settings.textlogo'))) }}"
                                    alt=""
                                    width="59"
                                    height="59"
                                    style="
                                        border-width: 0;
                                        max-width: 59px;
                                        height: auto;
                                        display: block;
                                        padding-right: 20px;
                                    "
                                />
                            </a>
                        </td> --}}
                        <td
                            width="100%"
                            class="text-left"
                            valign="middle"
                            style="
                                padding-top: 0;
                                padding-bottom: 0;
                                padding-right: 0;
                                padding-left: 0;
                            "
                        >
                            <p
                                style="
                                    color: #787777;
                                    font-size: 13px;
                                    text-align: left;
                                    font-family: Verdana, Geneva, sans-serif;
                                "
                            >
                                &copy; {{ date('Y') }} {{ config('settings.app_domain') }}. @lang('All rights reserved.')
                            </p>
                        </td>
                    </tr>
                </table>
            </div>
        </td>
    </tr>
    <tr>
        <td height="30">&nbsp;</td>
    </tr>
</table>
