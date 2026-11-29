@php
    /** @var \App\Models\Booking $booking */
    $bill = app(\App\Services\StayManagement::class)->summary($booking);
    $zone = config('hotel.timezone', 'Europe/London');
    $issued = now($zone);
    $logoPath = public_path('mclovin/monogram.webp');

    $money = static fn (?int $minor): string => $minor === null
        ? 'Under review'
        : 'BDT ' . number_format($minor / 100, 2);

    $date = static fn ($value): string => $value
        ? \Illuminate\Support\Carbon::parse($value, $zone)->format('d M Y')
        : 'Under review';

    $status = $booking->status;
    $payment = $booking->payment_status ?: 'pending';
    $departed = $booking->actual_departed_at !== null;

    $statusLabel = match ($status) {
        'checked_in' => $departed ? 'Departed' : 'Checked in',
        'checked_out' => 'Checked out',
        default => ucfirst(str_replace('_', ' ', $status ?: 'Under review')),
    };

    $notice = match ($status) {
        'pending' => match ($payment) {
            'submitted' => 'Your booking request is in. Reception is reviewing your payment details.',
            'verified' => 'Your payment has been verified. Reception will confirm your booking separately.',
            'rejected' => 'Reception could not verify your payment. Please contact the front desk about the next step.',
            default => 'We have received your booking request. Please submit your payment details for review.',
        },
        'confirmed' => 'Your reservation is confirmed. We look forward to welcoming you.',
        'checked_in' => $departed
            ? 'Your departure has been recorded. Reception is completing your checkout.'
            : 'We hope you are enjoying your stay. Your balance below is current as of the issue date.',
        'checked_out' => 'Thank you for staying with us. Please keep this receipt for your records.',
        'cancelled' => 'This reservation has been cancelled. Please contact reception with any payment questions.',
        default => 'Your reservation details are listed below.',
    };

    $room = collect([$booking->room?->number, $booking->room?->name])
        ->filter(static fn ($value) => filled($value))
        ->implode(' · ');

    $stay = [
        'Room' => $room ?: 'Under review',
        'Scheduled nights' => $bill['nights'] > 0 ? $bill['nights'] : 'Under review',
        'Agreed nightly rate' => $money($bill['priced'] ? $bill['rate'] : null),
    ];

    $payments = ['Original payment status' => ucfirst($payment)];

    if (filled($booking->payment_method)) {
        $payments['Payment method'] = match ($booking->payment_method) {
            'bkash' => 'bKash',
            default => ucfirst(str_replace('_', ' ', $booking->payment_method)),
        };
    }

    if (filled($booking->transaction_id)) {
        $payments['Transaction ID'] = $booking->transaction_id;
    }

    if ($bill['late_nights'] > 0) {
        $payments['Late stay charges'] = $money($bill['late_charge']);
    }

    $payments['Total stay charges'] = $money($bill['total']);
    $payments['Verified payments'] = $money($bill['paid']);
    $credit = $bill['priced'] && $bill['credit'] > 0;
@endphp

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking receipt #{{ $booking->id }} | McLovin Hotel</title>
    <style>
        @media only screen and (max-width: 480px) {
            .outer {
                padding: 8px !important;
            }

            .inset {
                padding-left: 18px !important;
                padding-right: 18px !important;
            }
        }
    </style>
</head>
<body style="margin:0;background:#eef2ed;color:#203b34;font-family:Arial,Helvetica,sans-serif;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#eef2ed;">
    <tr>
        <td class="outer" align="center" style="padding:24px 12px;">
            <!--[if mso]><table role="presentation" width="600"><tr><td><![endif]-->

            <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
                   style="max-width:600px;background:#fff;border:1px solid #d6dfd9;">
                <tr>
                    <td class="inset" bgcolor="#163d35"
                        style="padding:24px 30px;border-top:4px solid #cba669;color:#fff;">

                        @if (isset($message) && is_file($logoPath) && is_readable($logoPath))
                            <img src="{{ $message->embed($logoPath) }}"
                                 alt=""
                                 width="44"
                                 height="44"
                                 style="display:block;width:44px;height:44px;margin-bottom:8px;">
                        @endif

                        <p style="margin:0 0 18px;color:#edd4aa;font:20px Georgia,serif;">
                            McLovin Hotel
                        </p>

                        <h1 style="margin:0;font:normal 34px/1.15 Georgia,serif;">
                            Booking receipt
                        </h1>

                        <p style="margin:10px 0 0;color:#e2ece6;font-size:14px;">
                            #{{ $booking->id }} &nbsp;&middot;&nbsp; Issued {{ $issued->format('d M Y') }}
                        </p>
                    </td>
                </tr>

                <tr>
                    <td class="inset" style="padding:24px 30px 18px;font-size:16px;line-height:1.55;">
                        <p style="margin:0 0 8px;">Hello {{ $booking->guest?->full_name ?: 'Guest' }},</p>
                        <p style="margin:0;">{{ $notice }}</p>
                    </td>
                </tr>

                <tr>
                    <td class="inset" style="padding:0 30px 12px;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
                               style="background:#f5f1e8;table-layout:fixed;">
                            <tr>
                                @foreach (['Check-in' => $booking->check_in, 'Check-out' => $booking->check_out] as $label => $value)
                                    <td width="50%" valign="top" style="padding:14px 12px;">
                                        <p style="margin:0 0 5px;font-size:13px;color:#52665f;">
                                            {{ $label }}
                                        </p>
                                        <strong style="font:normal 19px Georgia,serif;">
                                            {{ $date($value) }}
                                        </strong>
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td class="inset" style="padding:0 30px 20px;">
                        @foreach (['Your stay' => ['Booking status' => $statusLabel] + $stay, 'Payment summary' => $payments] as $heading => $rows)
                            <h2 style="margin:20px 0 6px;font:normal 22px Georgia,serif;">
                                {{ $heading }}
                            </h2>

                            <table width="100%" cellspacing="0" cellpadding="0" aria-label="{{ $heading }}"
                                   style="border-collapse:collapse;table-layout:fixed;font-size:14px;line-height:1.5;">
                                @foreach ($rows as $label => $value)
                                    <tr>
                                        <th scope="row" width="47%" align="left" valign="top"
                                            style="padding:9px 6px 9px 0;border-bottom:1px solid #dce4df;color:#4b6159;font-weight:normal;">
                                            {{ $label }}
                                        </th>
                                        <td align="right" valign="top"
                                            style="padding:9px 0;border-bottom:1px solid #dce4df;overflow-wrap:anywhere;word-break:break-word;">
                                            {{ $value }}
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        @endforeach

                        @if ($status !== 'cancelled')
                            <p style="margin:16px 0 0;padding:14px;background:#e5eee8;color:#163d35;font-size:17px;">
                                {{ $credit ? 'Credit balance' : 'Remaining balance' }}
                                <strong>{{ $money($credit ? $bill['credit'] : $bill['balance']) }}</strong>
                            </p>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td class="inset"
                        style="padding:16px 30px;background:#f5f1e8;font-size:13px;line-height:1.6;color:#40564e;">
                        For help with your stay, quote booking <strong>#{{ $booking->id }}</strong> to reception.<br>
                        McLovin Hotel &middot; Cox&rsquo;s Bazar, Bangladesh
                    </td>
                </tr>
            </table>

            <!--[if mso]></td></tr></table><![endif]-->
        </td>
    </tr>
</table>
</body>
</html>