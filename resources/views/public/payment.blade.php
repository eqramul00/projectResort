@php
    $start = $booking->check_in
        ? \Illuminate\Support\Carbon::parse($booking->check_in)->startOfDay()
        : null;

    $end = $booking->check_out
        ? \Illuminate\Support\Carbon::parse($booking->check_out)->startOfDay()
        : null;

    $nights = $start && $end && $end->gt($start)
        ? (int) $start->diffInDays($end)
        : null;

    $rate = is_numeric($booking->agreed_rate) && $booking->agreed_rate >= 0
        ? (int) round((float) $booking->agreed_rate * 100)
        : null;

    $total = $rate !== null && $nights !== null
        ? $rate * $nights
        : null;

    $money = static fn (?int $minor) => $minor === null
        ? 'Under review'
        : '৳ ' . number_format($minor / 100, 2);

    $status = $booking->payment_status ?? 'pending';

    $accepts = $booking->status === 'pending'
        && in_array($status, ['pending', 'rejected'], true);

    $canSubmit = $accepts && $total !== null && $total > 0;

    $methods = [
        'bkash' => 'bKash',
        'nagad' => 'Nagad',
        'rocket' => 'Rocket',
    ];

    $details = [
        'Guest' => $booking->guest?->full_name ?? 'Unavailable',
        'Phone' => $booking->guest?->phone ?? 'Unavailable',

        'Room' => collect([
            $booking->room?->number,
            $booking->room?->name,
        ])->filter(fn ($value) => filled($value))->implode(' · ') ?: 'Unavailable',

        'Check-in' => $start?->format('d M Y') ?? 'Under review',
        'Checkout' => $end?->format('d M Y') ?? 'Under review',
        'Nights' => $nights ?? 'Under review',
        'Agreed nightly rate' => $money($rate),
        'Booking status' => ucfirst(str_replace('_', ' ', $booking->status)),
        'Payment status' => ucfirst($status),
    ];
@endphp

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Booking #{{ $booking->id }} · Payment | McLovin Hotel</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f6f4ef;
            color: #193e37;
            font: 16px/1.55 system-ui, sans-serif;
        }

        a { color: inherit; text-underline-offset: 4px; }

        header {
            background: #123d36;
            color: #fffaf0;
            border-bottom: 3px solid #b79b61;
        }

        nav, main {
            width: min(1020px, calc(100% - 32px));
            margin: auto;
        }

        nav, .brand, .actions {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        nav { justify-content: space-between; padding: 16px 0; }

        .brand {
            gap: 10px;
            font: 1.45rem Georgia, serif;
            text-decoration: none;
        }

        .brand img { width: 40px; height: 40px; object-fit: contain; }

        main { padding: clamp(24px, 5vw, 56px) 0; }

        h1, h2 {
            font-family: Georgia, serif;
            font-weight: 500;
            line-height: 1.12;
        }

        h1 { margin: 0 0 24px; font-size: clamp(2.2rem, 5vw, 3.5rem); }
        h2 { margin: 0 0 12px; font-size: 1.6rem; }

        .columns {
            display: grid;
            grid-template-columns: minmax(0, 4fr) minmax(0, 6fr);
            gap: 20px;
            align-items: start;
        }

        aside, article {
            padding: clamp(20px, 3vw, 32px);
            border-radius: 16px;
        }

        aside { background: #17483e; color: #fff; }
        article { background: #fffefa; border: 1px solid #d6ddd5; }

        .total {
            font: 2rem Georgia, serif;
            margin: 4px 0 18px;
            overflow-wrap: anywhere;
        }

        dl { margin: 0; }

        dl div {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            border-top: 1px solid #45695f;
            padding: 7px 0;
        }

        dt { color: #d9e5dc; }
        dd { margin: 0; text-align: right; overflow-wrap: anywhere; }

        .notice {
            padding: 12px 16px;
            border-left: 3px solid #a4894e;
            background: #f7efdc;
        }

        .error {
            border-color: #ab4435;
            color: #802e23;
            background: #fff0ec;
        }

        label {
            display: block;
            margin: 16px 0 5px;
            font-weight: 650;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border-radius: 7px;
            border: 1px solid #92a69b;
            background: white;
            color: #153a32;
            font: inherit;
        }

        textarea { resize: vertical; }
        .actions { margin-top: 20px; }

        button {
            padding: 12px 20px;
            border: 0;
            border-radius: 7px;
            font: inherit;
            font-weight: 650;
            cursor: pointer;
            background: #194c40;
            color: white;
        }

        button:hover { background: #10382f; }

        :focus-visible {
            outline: 3px solid #aa813c;
            outline-offset: 3px;
        }

        @media (max-width: 720px) {
            .columns { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
<header>
    <nav aria-label="Hotel navigation">
        <a class="brand" href="{{ route('welcome') }}">
            <img src="{{ asset('mclovin/monogram.webp') }}" alt="">
            McLovin Hotel
        </a>

        <a href="{{ route('public.book') }}">Book another room</a>
    </nav>
</header>

<main>
    <h1>Booking payment</h1>

    @foreach(['warning', 'error', 'success'] as $key)
        @if(session($key))
            <p
                class="notice {{ $key === 'error' ? 'error' : '' }}"
                role="{{ $key === 'error' ? 'alert' : 'status' }}"
            >
                {{ session($key) }}
            </p>
        @endif
    @endforeach

    @if($errors->any())
        <div class="notice error" role="alert">
            <strong>Please check your submission.</strong>

            <ul>
                @foreach($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="columns">
        <aside aria-label="Reservation summary">
            <h2>Booking #{{ $booking->id }}</h2>

            <span>Scheduled stay total</span>
            <p class="total">{{ $money($total) }}</p>

            <dl>
                @foreach($details as $key => $value)
                    <div>
                        <dt>{{ $key }}</dt>
                        <dd>{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </aside>

        <article>
            @if($rate === null || $nights === null)
                <p class="notice">
                    Please contact reception to check your
                    {{ $rate === null && $nights === null ? 'nightly rate and stay dates' : ($rate === null ? 'nightly rate' : 'stay dates') }}
                    before paying.
                </p>
            @endif

            @if($canSubmit)
                <h2>
                    {{ $status === 'rejected' ? 'Resubmit your receipt' : 'Submit your receipt' }}
                </h2>

                @if($status === 'rejected')
                    <p class="notice error">
                        Reception could not verify your previous submission.
                        Check the details and upload the corrected receipt.
                        Contact reception if you need the reason.
                    </p>
                @endif

                <p>
                    Already paid by bKash, Nagad or Rocket? Enter the amount
                    you sent and attach your receipt for reception to verify.
                </p>

                <p class="notice">
                    Before making a transfer, contact reception for the hotel’s
                    receiving number.
                </p>

                <form
                    action="{{ route('public.book.payment.submit', $booking) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <label for="payment_method">Payment method</label>

                    <select id="payment_method" name="payment_method" required>
                        <option value="">Choose your provider</option>

                        @foreach($methods as $key => $name)
                            <option
                                value="{{ $key }}"
                                @selected(old('payment_method') === $key)
                            >
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>

                    <label for="paid_amount">Amount sent (BDT)</label>

                    <input
                        id="paid_amount"
                        name="paid_amount"
                        type="number"
                        inputmode="decimal"
                        min="0.01"
                        max="99999999.99"
                        step="0.01"
                        value="{{ old('paid_amount', number_format($total / 100, 2, '.', '')) }}"
                        required
                    >

                    <label for="transaction_id">Transaction ID (optional)</label>

                    <input
                        id="transaction_id"
                        name="transaction_id"
                        maxlength="100"
                        value="{{ old('transaction_id') }}"
                    >

                    <label for="payment_description">Payment notes (optional)</label>

                    <textarea
                        id="payment_description"
                        name="payment_description"
                        rows="2"
                        maxlength="2000"
                    >{{ old('payment_description') }}</textarea>

                    <label for="payment_receipt">Payment receipt</label>

                    <input
                        id="payment_receipt"
                        name="payment_receipt"
                        type="file"
                        accept=".jpg,.jpeg,.png,.pdf"
                        aria-describedby="file-help"
                        required
                    >

                    <small id="file-help">
                        JPG, PNG or PDF, up to 2 MB.
                        @if($errors->any())
                            Choose your file again before submitting.
                        @endif
                    </small>

                    <div class="actions">
                        <button type="submit">Submit receipt</button>
                        <a href="{{ route('welcome') }}">Finish later</a>
                    </div>
                </form>
            @else
                <h2>
                    {{ match ($status) {
                        'submitted' => 'Receipt received',
                        'verified' => 'Payment verified',
                        default => 'Payment status',
                    } }}
                </h2>

                @if($status === 'submitted')
                    <p>Reception has your receipt for review. You can leave this page.</p>
                @elseif($status === 'verified')
                    <p>Reception has verified your payment.</p>
                @elseif($accepts && $total === 0)
                    <p>No room payment is due. Please contact reception about booking confirmation.</p>
                @else
                    <p>This booking is closed to payment submissions. Please contact reception if you need help.</p>
                @endif

                @if($booking->status === 'pending' && in_array($status, ['submitted', 'verified'], true))
                    <p>Your booking is still awaiting confirmation.</p>
                @endif

                <a href="{{ route('welcome') }}">Return to hotel home →</a>
            @endif
        </article>
    </div>
</main>
</body>
</html>