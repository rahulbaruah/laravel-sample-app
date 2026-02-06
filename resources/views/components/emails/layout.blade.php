<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <!--[if !mso]><!-->
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!--<![endif]-->
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ config('settings.app_name') }}</title>

        {{ $styles ?? '' }}
    </head>

    <body
        style="Margin:0;padding-top:0;padding-bottom:0;padding-right:0;padding-left:0;min-width:100%;background-color:#f3f2f0;">
        <div class="wrapper"
            style="width:100%;table-layout:fixed;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;background-color:#f3f2f0;">
            <table width="100%" cellpadding="0" cellspacing="0" class="no-border" style="background-color:#f3f2f0;">
                <tr>
                    <td width="100%">
                        <div class="webkit" style="max-width:800px;Margin:0 auto;">

                            <!-- ======= start main body ======= -->
                            <table cellpadding="0" cellspacing="0" class="no-border outer text-center"
                                style="border-spacing:0;Margin:0 auto;width:100%;max-width:800px;">
                                <tr>
                                    <td style="padding-top:0;padding-bottom:0;padding-right:0;padding-left:0;">
                                        <!-- ======= start header ======= -->


                                        {{ $header ?? '' }}

                                        <table class="one-column" class="no-border" cellpadding="0" cellspacing="0" width="100%"
                                            style="border-spacing:0; border-left:1px solid #e8e7e5; border-right:1px solid #e8e7e5; border-bottom:1px solid #e8e7e5; background:white;">
                                            <tr>
                                                <td class="text-left" style="padding:0px 40px 40px 40px">
                                                    {{ $slot }}
                                                </td>
                                            </tr>
                                        </table>

                                        <!-- ======= start footer ======= -->

                                        {{ $footer ?? '' }}

                                        <!-- ======= end footer ======= -->
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </body>

</html>
