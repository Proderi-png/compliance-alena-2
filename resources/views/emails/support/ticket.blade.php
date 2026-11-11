<x-email-layout>
    <table cellpadding="0" cellspacing="0" width="100%" bgcolor="#ffffff" style="mso-table-lspace:0;mso-table-rspace:0;border-collapse:separate;border-spacing:0;border:1px solid #e1effc;background-color:#fff;border-radius:12px;box-shadow:0 20px 20px #ccc" role="presentation">
        <tr style="border-collapse:collapse">
            <td align="center" style="padding:0;margin:0;padding-top:30px;padding-left:30px;padding-right:30px">
                <h2 style="margin:0;line-height:34px;font-family:'Roboto Condensed','Arial Narrow',Arial,sans-serif;font-size:28px;font-weight:normal;color:#151d41">
                    {{ $heading }}
                </h2>
            </td>
        </tr>
        <tr style="border-collapse:collapse">
            <td align="left" style="margin:0;padding:35px 30px 20px 30px">
                @foreach ($lines as $line)
                    <p style="margin:0 0 12px 0;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                        {{ $line }}
                    </p>
                @endforeach

                @if ($quote)
                    <blockquote style="margin:16px 0;padding:12px 16px;border-left:4px solid #e1effc;background-color:#f6f9fc;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:22px;color:#4a4f66;font-size:15px;white-space:pre-line">{{ $quote }}</blockquote>
                @endif
            </td>
        </tr>
        <tr style="border-collapse:collapse">
            <td align="center" style="padding:0 30px 35px 30px">
                <a href="{{ $actionUrl }}" style="display:inline-block;padding:12px 28px;border-radius:6px;background-color:#2563eb;color:#ffffff;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;font-size:16px;font-weight:bold;text-decoration:none">
                    {{ $actionLabel }}
                </a>
            </td>
        </tr>
    </table>
</x-email-layout>
