<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Statement of Account - {{ $invoice->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 p-4 sm:p-8 print:bg-white print:p-0">
    @php
        $elecDiff = max(0, (int)$invoice->elec_curr_reading - (int)$invoice->elec_prev_reading);
        $waterDiff = max(1, (int)$invoice->water_curr_reading - (int)$invoice->water_prev_reading);
        $periodLabel = \Carbon\Carbon::parse($invoice->billing_period . '-01')->format('F Y');
    @endphp

    <div class="max-w-3xl mx-auto mb-4 flex justify-end print:hidden">
        <button onclick="window.print()" class="px-4 py-2 bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold rounded-lg shadow-sm">
            Print / Save PDF
        </button>
    </div>

    <div class="max-w-3xl mx-auto bg-white border-2 border-slate-700 shadow-lg print:shadow-none">
        {{-- Header --}}
        <div class="bg-slate-200 px-8 py-5 flex items-center justify-between border-b border-slate-400">
            <div class="flex items-center gap-4">
                <svg class="w-16 h-12" viewBox="0 0 80 56" fill="none">
                    <path d="M8 22L40 4L72 22" stroke="#111827" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="16" y="22" width="48" height="22" fill="#86efac"/>
                    <line x1="26" y1="22" x2="26" y2="44" stroke="#111827" stroke-width="3"/>
                    <line x1="40" y1="16" x2="40" y2="48" stroke="#111827" stroke-width="3.5"/>
                    <line x1="54" y1="22" x2="54" y2="44" stroke="#111827" stroke-width="3"/>
                    <line x1="16" y1="51" x2="64" y2="51" stroke="#111827" stroke-width="3" stroke-linecap="round"/>
                </svg>
                <div>
                    <div class="text-2xl font-bold tracking-[0.25em] text-slate-900">LETICIA</div>
                    <div class="text-xs font-semibold tracking-[0.35em] text-slate-700 text-right">DORMITORY</div>
                </div>
            </div>
        </div>

        {{-- Green Title Bar --}}
        <div class="bg-[#14532d] text-white px-6 py-2 flex items-center justify-between font-semibold text-sm">
            <span>Statement of Account :</span>
            <span class="text-base">{{ $periodLabel }}</span>
        </div>

        {{-- Tenant & Room Bar --}}
        <div class="bg-slate-200 px-6 py-2 flex items-center justify-between border-b border-slate-400 text-sm">
            <div>
                <span class="text-slate-600 mr-2">Tenant/s:</span>
                <span class="font-bold uppercase">{{ $invoice->tenant->last_name }}, {{ $invoice->tenant->first_name }}</span>
                <div class="text-xs italic text-slate-500 ml-16">-nothing follows-</div>
            </div>
            <div class="font-bold text-base">Room {{ $invoice->room->room_number ?? 'N/A' }}</div>
        </div>

        {{-- Table --}}
        <div class="p-6">
            <table class="w-full text-xs sm:text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-300 border border-slate-500 text-slate-900">
                        <th class="py-1.5 px-2 text-left" colspan="2">QTY.</th>
                        <th class="py-1.5 px-2 text-center" colspan="2">PRICE</th>
                        <th class="py-1.5 px-2 text-left">DESCRIPTION</th>
                        <th class="py-1.5 px-2 text-right">TOTAL</th>
                    </tr>
                    <tr class="text-[11px] italic text-slate-600 border-b border-slate-300">
                        <th class="py-1 px-2"></th>
                        <th class="py-1 px-2"></th>
                        <th class="py-1 px-2 text-right">DIFF.</th>
                        <th class="py-1 px-2 text-right">RATE</th>
                        <th class="py-1 px-2"></th>
                        <th class="py-1 px-2"></th>
                    </tr>
                </thead>
                <tbody class="border border-slate-400 divide-y divide-slate-100">
                    <tr>
                        <td class="py-1 px-2"></td>
                        <td class="py-1 px-2"></td>
                        <td class="py-1 px-2"></td>
                        <td class="py-1 px-2"></td>
                        <td class="py-1 px-2 font-medium">MONTHLY RENTAL</td>
                        <td class="py-1 px-2 text-right font-semibold">{{ number_format($invoice->base_rent_centavos / 100, 0) }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 px-2 text-amber-900">Current Rdg.</td>
                        <td class="py-1 px-2 text-right font-medium text-amber-900">{{ $invoice->elec_curr_reading }}</td>
                        <td class="py-1 px-2"></td>
                        <td class="py-1 px-2"></td>
                        <td class="py-1 px-2 font-medium" rowspan="2">ELECTRICITY</td>
                        <td class="py-1 px-2 text-right font-semibold" rowspan="2">{{ number_format($invoice->electricity_centavos / 100, 0) }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 px-2 text-amber-900">Previous Rdg.</td>
                        <td class="py-1 px-2 text-right font-medium text-amber-900">{{ $invoice->elec_prev_reading }}</td>
                        <td class="py-1 px-2 text-right font-semibold text-amber-900">{{ $elecDiff }}</td>
                        <td class="py-1 px-2 text-right text-amber-900">{{ number_format($invoice->elec_rate_centavos / 100, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 px-2 text-sky-800">Current Rdg.</td>
                        <td class="py-1 px-2 text-right font-medium text-sky-800">{{ $invoice->water_curr_reading }}</td>
                        <td class="py-1 px-2"></td>
                        <td class="py-1 px-2"></td>
                        <td class="py-1 px-2 font-medium">DRINKING WATER</td>
                        <td class="py-1 px-2 text-right font-semibold">{{ number_format($invoice->drinking_water_centavos / 100, 0) }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 px-2 text-sky-800">Previous Rdg.</td>
                        <td class="py-1 px-2 text-right font-medium text-sky-800">{{ $invoice->water_prev_reading }}</td>
                        <td class="py-1 px-2 text-right font-semibold text-sky-800">{{ $waterDiff }}</td>
                        <td class="py-1 px-2 text-right text-sky-800">{{ number_format($invoice->water_rate_centavos / 100, 2) }}</td>
                        <td class="py-1 px-2 font-medium text-sky-800">WATER <span class="text-[11px] font-normal">min. 1 cu.</span></td>
                        <td class="py-1 px-2 text-right font-semibold">{{ number_format($invoice->water_centavos / 100, 0) }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 px-2" colspan="4"></td>
                        <td class="py-1 px-2 font-medium">INTERNET FEE{{ $invoice->internet_exempted ? '*' : '' }}</td>
                        <td class="py-1 px-2 text-right font-semibold">{{ $invoice->internet_exempted ? '-' : number_format($invoice->internet_fee_centavos / 100, 0) }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 px-2" colspan="4"></td>
                        <td class="py-1 px-2 font-medium">MAINTENANCE FEE</td>
                        <td class="py-1 px-2 text-right font-semibold">{{ number_format($invoice->maintenance_fee_centavos / 100, 0) }}</td>
                    </tr>
                </tbody>
            </table>

            @if ($invoice->internet_exempted)
                <p class="text-[11px] italic text-slate-600 text-right mt-2">*Exempted; own internet connection</p>
            @endif

            <div class="mt-4 flex justify-end">
                <div class="bg-[#14532d] text-white px-6 py-2.5 flex items-center justify-between w-72 font-bold text-base">
                    <span>TOTAL AMOUNT DUE:</span>
                    <span>{{ number_format($invoice->total_centavos / 100, 0) }}</span>
                </div>
            </div>

            {{-- Payment Instructions Box --}}
            <div class="mt-8 bg-[#dcfce7] border border-slate-600 p-4 max-w-md text-xs space-y-2">
                <div class="flex justify-between">
                    <span class="font-medium">Please pay on or before due date:</span>
                    <span class="font-bold">{{ \Carbon\Carbon::parse($invoice->due_date)->format('F d, Y') }}</span>
                </div>
                <div class="flex justify-between pt-1">
                    <span>Payment method: <strong class="ml-2">CHINABANK</strong> &rarr;</span>
                    <div class="text-right font-semibold">
                        <div>Elena Juanich Lazaro</div>
                        <div>628602092827</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="bg-slate-200 border-t border-slate-400 px-6 py-3 text-center text-xs font-medium text-slate-700">
            #107, Lot 239A S. Artiaga St., Brgy. 33-D, Davao City
        </div>
    </div>
</body>
</html>
