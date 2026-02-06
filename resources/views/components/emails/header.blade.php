<table class="no-border" width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td>
            <table
                style="width: 100%"
                cellpadding="0"
                cellspacing="0"
                class="no-border"
            >
                <tbody>
                    <tr>
                        <td class="text-center">
                            <div style="text-align: center">
                                <div
                                    style="
                                        display: block;
                                        margin-left: auto;
                                        margin-right: auto;
                                    "
                                >
                                    <table
                                        class="no-border text-center"
                                        width="100%"
                                        cellpadding="0"
                                        cellspacing="0"
                                        style="margin: 0 auto"
                                    >
                                        <tbody>
                                            <tr>
                                                <td
                                                    class="one-column"
                                                    style="
                                                        padding-top: 0;
                                                        padding-bottom: 0;
                                                        padding-right: 0;
                                                        padding-left: 0;
                                                    "
                                                >
                                                    <table
                                                        class="no-border"
                                                        cellpadding="0"
                                                        cellspacing="0"
                                                        width="100%"
                                                        style="
                                                            border-spacing: 0;
                                                        "
                                                    >
                                                        <tr>
                                                            <td>&nbsp;</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
</table>
<table class="no-border" width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td>
            <table
                style="width: 100%"
                cellpadding="0"
                cellspacing="0"
                class="no-border"
            >
                <tbody>
                    <tr>
                        <td class="text-center">
                            <div style="text-align: center">
                                <div
                                    style="
                                        display: block;
                                        margin-left: auto;
                                        margin-right: auto;
                                    "
                                >
                                    <table
                                        class="no-border text-center"
                                        width="100%"
                                        cellpadding="0"
                                        cellspacing="0"
                                        style="margin: 0 auto"
                                    >
                                        <tbody>
                                            <tr>
                                                <td
                                                    class="one-column"
                                                    style="
                                                        padding-top: 0;
                                                        padding-bottom: 0;
                                                        padding-right: 0;
                                                        padding-left: 0;
                                                    "
                                                >
                                                    <!-- ======= start header ======= -->

                                                    <table
                                                        cellpadding="0"
                                                        cellspacing="0"
                                                        class="no-border"
                                                        width="100%"
                                                        style="
                                                            border-left: 1px
                                                                solid #e8e7e5;
                                                            border-right: 1px
                                                                solid #e8e7e5;
                                                            border-top: 1px
                                                                solid #e8e7e5;
                                                                background:white;
                                                        "
                                                    >
                                                        <tr>
                                                            <td>&nbsp;</td>
                                                        </tr>
                                                        <tr>
                                                            <td>&nbsp;</td>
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
                                                                        max-width: 220px;
                                                                        display: inline-block;
                                                                        vertical-align: top;
                                                                    "
                                                                >
                                                                @if(settingValue('textlogo'))
                                                                    @php
                                                                        $logo_img = base64decodeimage(base64image(url(settingValue('textlogo'))));
                                                                    @endphp
                                                                    <table
                                                                        class="contents"
                                                                        style="
                                                                            border-spacing: 0;
                                                                            width: 100%;
                                                                        "
                                                                    >
                                                                        <tr>
                                                                            <td
                                                                                style="
                                                                                    padding-top: 0;
                                                                                    padding-bottom: 0;
                                                                                    padding-right: 0;
                                                                                    padding-left: 0px;
                                                                                "
                                                                                class="text-left"
                                                                            >
                                                                                <a
                                                                                    href="{{ config('settings.app_domain') }}"
                                                                                    target="_blank"
                                                                                >
                                                                                    <img
                                                                                        src="{{
                                                                                            isset($message) && (isset($logo_img['image']) && isset($logo_img['extension'])) ?
                                                                                                $message->embedData($logo_img['image'], 'logo.'.$logo_img['extension'])
                                                                                            :
                                                                                                url(settingValue('textlogo'))
                                                                                        }}"
                                                                                        alt=""
                                                                                        width="150"
                                                                                        height="60"
                                                                                        style="
                                                                                            border-width: 0;
                                                                                            height: auto;
                                                                                            display: block;
                                                                                        "
                                                                                        class="text-left"
                                                                                    />
                                                                                </a>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                @endif
                                                                </div>

                                                                <div
                                                                    class="column"
                                                                    style="
                                                                        width: 100%;
                                                                        max-width: 515px;
                                                                        display: inline-block;
                                                                        vertical-align: top;
                                                                    "
                                                                ></div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td height="80">
                                                                &nbsp;
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
</table>
