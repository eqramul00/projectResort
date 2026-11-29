<x-app-layout>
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

        $recorded = (int) round((float) ($booking->paid_amount ?? 0) * 100);

        $money = static fn (?int $minor) => $minor === null
            ? 'Requires review'
            : '৳ ' . number_format($minor / 100, 2);

        $prefill = $recorded > 0 ? $recorded : $total;

        $amount = $prefill === null
            ? ''
            : number_format($prefill / 100, 2, '.', '');

        $methods = [
            'bkash' => 'bKash',
            'nagad' => 'Nagad',
            'rocket' => 'Rocket',
            'cash' => 'Cash',
            'bank' => 'Bank',
        ];

        $details = [
            'Guest' => $booking->guest?->full_name ?? 'Unavailable',

            'Room' => collect([
                $booking->room?->number,
                $booking->room?->name,
            ])->filter(fn ($value) => filled($value))->implode(' · ') ?: 'Unavailable',

            'Check-in' => $start?->format('d M Y') ?? 'Requires review',
            'Checkout' => $end?->format('d M Y') ?? 'Requires review',
            'Nights' => $nights ?? 'Requires review',
            'Agreed nightly rate' => $money($rate),
            'Payment status' => ucfirst($booking->payment_status ?: 'pending'),
            'Currently recorded' => $money($recorded),
        ];
    @endphp

    <style>
        .mp {
            max-width: 1000px;
            margin: 24px auto;
            padding: 0 14px;
            color: #193d36;
            font: 16px/1.5 system-ui, sans-serif;
        }

        .mp * {
            box-sizing: border-box;
        }

        .mp a {
            color: #24564b;
            text-underline-offset: 3px;
        }

        .mp h1,
        .mp h2 {
            font-family: Georgia, serif;
            font-weight: 500;
            line-height: 1.15;
        }

        .mp h1 {
            margin: 16px 0 22px;
            font-size: clamp(2rem, 4vw, 3rem);
        }

        .mp h2 {
            margin: 0 0 16px;
            font-size: 1.5rem;
        }

        .mp-grid {
            display: grid;
            grid-template-columns: minmax(240px, 0.85fr) minmax(0, 1.4fr);
            gap: 20px;
            align-items: start;
        }

        .mp-summary,
        .mp-panel {
            padding: clamp(18px, 3vw, 30px);
            border-radius: 16px;
        }

        .mp-summary {
            background: #153f38;
            color: #fff;
            border-top: 4px solid #bd9d62;
        }

        .mp-summary h2 {
            color: #fff;
        }

        .mp-total {
            display: block;
            margin: 4px 0 18px;
            font: 2rem/1.25 Georgia, serif;
        }

        .mp dl {
            margin: 0;
        }

        .mp dl div {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 0;
            border-top: 1px solid #42635b;
        }

        .mp dt {
            color: #d6e3dc;
        }

        .mp dd {
            margin: 0;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .mp-panel {
            background: #fffdf8;
            border: 1px solid #d7ded7;
        }

        .mp-note,
        .mp-error {
            padding: 10px 14px;
            margin: 12px 0;
            border-left: 3px solid #ae8546;
            background: #faf1dd;
        }

        .mp-error {
            border-color: #ad4739;
            background: #fff1ee;
            color: #842f25;
        }

        .mp label {
            display: block;
            margin: 14px 0 5px;
            font-weight: 650;
        }

        .mp label small {
            font-weight: 400;
            color: #51645d;
        }

        .mp input,
        .mp select,
        .mp textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #98aaa2;
            border-radius: 7px;
            background: white;
            color: #193d36;
            font: inherit;
        }

        .mp textarea {
            resize: vertical;
        }

        .mp button {
            margin-top: 18px;
            padding: 12px 20px;
            border: 0;
            border-radius: 7px;
            background: #194c40;
            color: white;
            cursor: pointer;
            font: inherit;
            font-weight: 650;
        }

        .mp button:hover {
            background: #10382f;
        }

        .mp :focus-visible {
            outline: 3px solid #977332;
            outline-offset: 3px;
        }

        @media (max-width: 720px) {
            .mp-grid {
                grid-template-columns: 1fr;
            }

            .mp button {
                width: 100%;
            }
        }
    </style>

    <div class="mp">
        <a href="{{ route('bookings.show', $booking) }}">
            ← Back to booking #{{ $booking->id }}
        </a>

        <h1>Record a payment</h1>

        @if(session('error'))
            <p class="mp-error" role="alert">
                {{ session('error') }}
            </p>
        @endif

        @if($errors->any())
            <div class="mp-error" role="alert">
                <strong>Check the payment details</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mp-grid">
            <aside class="mp-summary" aria-label="Booking summary">
                <h2>Booking #{{ $booking->id }}</h2>

                <span>Scheduled stay total</span>
                <strong class="mp-total">{{ $money($total) }}</strong>

                <dl>
                    @foreach($details as $key => $value)
                        <div>
                            <dt>{{ $key }}</dt>
                            <dd>{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </aside>

            <section class="mp-panel">
                <h2>Manual payment</h2>

                @if($rate === null)
                    <p class="mp-note">
                        Check the original booking record.
                        The agreed nightly rate is missing or invalid.
                    </p>
                @endif

                @if($nights === null)
                    <p class="mp-note">
                        Review the stay dates. Checkout must follow check-in.
                    </p>
                @endif

                @if($booking->status === 'cancelled')
                    <p class="mp-note">
                        This booking was cancelled. Payment entry is closed.
                    </p>

                @elseif($booking->stayPayments()->exists())
                    <p class="mp-note">
                        This booking already has additional stay payments.
                        Use Stay Management to record further payments.
                    </p>

                    <a href="{{ route('stays.index') }}">
                        Open Stay Management →
                    </a>

                @else
                    <p class="mp-note" id="mp-rule">
                        Enter the full amount you have verified.
                        Saving replaces the original recorded payment
                        and marks it as verified.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('bookings.manual.payment.submit', $booking) }}"
                    >
                        @csrf

                        <label for="payment_method">Payment method</label>

                        <select id="payment_method" name="payment_method" required>
                            <option value="">Choose a method</option>

                            @foreach($methods as $key => $name)
                                <option
                                    value="{{ $key }}"
                                    @selected(old('payment_method', $booking->payment_method) === $key)
                                >
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>

                        <label for="paid_amount">Total verified amount (BDT)</label>

                        <input
                            id="paid_amount"
                            name="paid_amount"
                            type="number"
                            inputmode="decimal"
                            min="0.01"
                            max="99999999.99"
                            step="0.01"
                            value="{{ old('paid_amount', $amount) }}"
                            aria-describedby="mp-rule"
                            required
                        >

                        <label for="transaction_id">
                            Transaction ID <small>(optional)</small>
                        </label>

                        <input
                            id="transaction_id"
                            name="transaction_id"
                            type="text"
                            maxlength="100"
                            value="{{ old('transaction_id', $booking->transaction_id) }}"
                        >

                        <label for="payment_description">
                            Payment notes <small>(optional)</small>
                        </label>

                        <textarea
                            id="payment_description"
                            name="payment_description"
                            rows="3"
                            maxlength="2000"
                        >{{ old('payment_description', $booking->payment_description) }}</textarea>

                        <button type="submit">Save verified payment</button>
                    </form>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>