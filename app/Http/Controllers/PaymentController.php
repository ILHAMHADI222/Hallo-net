<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /* ============================================================
     | Helpers
     |============================================================ */

    private function baseUrl(): string
    {
        return config('services.tripay.mode') === 'sandbox'
            ? 'https://tripay.co.id/api-sandbox'
            : 'https://tripay.co.id/api';
    }

    private function authHeader(): array
    {
        return ['Authorization' => 'Bearer '.config('services.tripay.api_key')];
    }

    private function debugEnabled(): bool
    {
        return (bool) config('app.debug') || (bool) env('TRIPAY_DEBUG', false);
    }

    private function redact(array $payload): array
    {
        $out = $payload;

        if (isset($out['signature'])) {
            $out['signature'] = '***redacted***';
        }

        if (!empty($out['customer_email'])) {
            $out['customer_email'] = preg_replace('/(^.).+(@.*$)/', '$1***$2', $out['customer_email']);
        }

        return $out;
    }

    private function channelsCacheKey(): string
    {
        return 'tripay_channels_'.(config('services.tripay.mode') ?? 'sandbox');
    }

    /**
     * Ambil daftar channel + logo + batas nominal + fee (cache 3 jam).
     */
    private function fetchChannels()
    {
        return Cache::remember($this->channelsCacheKey(), now()->addHours(3), function () {
            $res = Http::withHeaders($this->authHeader())
                ->get($this->baseUrl().'/merchant/payment-channel');

            if (!$res->ok() || empty($res['data'])) {
                Log::warning('Tripay payment-channel gagal', [
                    'status' => $res->status(),
                    'body' => $res->body(),
                ]);

                return collect();
            }

            return collect($res['data'])
                ->where('active', true)
                ->map(function ($c) {
                    return [
                        'code' => $c['code'],                  // ex: BRIVA, BCAVA, QRISC, ALFAMART
                        'name' => $c['name'],
                        'group' => $c['group'],                 // Virtual Account / E-Wallet / Convenience Store / ...
                        'icon' => $c['icon_url'],
                        'min' => $c['minimum_amount'] ?? null,
                        'max' => $c['maximum_amount'] ?? null,
                        'fee_flat' => $c['fee_customer']['flat'] ?? 0,
                        'fee_percent' => $c['fee_customer']['percent'] ?? 0, // contoh QRISC = 0.7
                    ];
                })
                ->values();
        });
    }

    /* ============================================================
     | Views
     |============================================================ */

    public function index()
    {
        $packages = [
            ['speed' => '15 Mbps',  'price' => 168000, 'label' => 'Rp 168.000'],
            ['speed' => '30 Mbps',  'price' => 218000, 'label' => 'Rp 218.000'],
            ['speed' => '50 Mbps',  'price' => 260000, 'label' => 'Rp 260.000'],
            ['speed' => '100 Mbps', 'price' => 320000, 'label' => 'Rp 320.000'],
        ];

        $channels = $this->fetchChannels();

        // Label grup untuk UI (QRIS/QRISC tampil sebagai “GoPay / QRIS”)
        $labelMap = [
            'Virtual Account' => 'Transfer Bank',
            'E-Wallet' => 'E-Wallet',
            'Convenience Store' => 'Gerai Retail',
            'Credit Card' => 'Kartu Kredit/Debit',
        ];

        $channels = $channels->map(function ($c) use ($labelMap) {
            $isQris = (strpos($c['code'], 'QRIS') === 0); // aman untuk PHP < 8
            $uiGroup = $isQris ? 'GoPay / QRIS' : ($labelMap[$c['group']] ?? $c['group']);

            return $c + ['ui_group' => $uiGroup];
        });

        $grouped = $channels->groupBy('ui_group');

        return view('pembayaran', compact('packages', 'grouped'));
    }

    /* ============================================================
     | AJAX Endpoints
     |============================================================ */

    /**
     * (Opsional) Ambil channel terbaru via JS.
     */
    public function channels()
    {
        $channels = $this->fetchChannels()->map(function ($c) {
            $uiGroup = (strpos($c['code'], 'QRIS') === 0) ? 'GoPay / QRIS' : $c['group'];

            return $c + ['ui_group' => $uiGroup];
        });

        return response()->json([
            'data' => $channels->groupBy('ui_group'),
        ]);
    }

    /**
     * Cek ID pelanggan (mock).
     */
    public function check(Request $request)
    {
        $request->validate(['customer_id' => 'required|string']);

        // Simulasi data pelanggan
        $data = [
            'A001' => [
                'customer_id' => 'A001',
                'name' => 'Budi Santoso',
                'package' => '15 Mbps',
                'address' => 'Jl. Melati No.10, Jakarta Selatan',
                'amount' => 168000,
            ],
            'A002' => [
                'customer_id' => 'A002',
                'name' => 'Siti Aisyah',
                'package' => '30 Mbps',
                'address' => 'Jl. Mawar No.5, Bandung',
                'amount' => 218000,
            ],
            'A003' => [
                'customer_id' => 'A003',
                'name' => 'Andi Wijaya',
                'package' => '50 Mbps',
                'address' => 'Jl. Kenanga No.21, Surabaya',
                'amount' => 260000,
            ],
            'A004' => [
                'customer_id' => 'A004',
                'name' => 'Rina Marlina',
                'package' => '100 Mbps',
                'address' => 'Jl. Anggrek No.3, Yogyakarta',
                'amount' => 320000,
            ],
            'A005' => [
                'customer_id' => 'A005',
                'name' => 'Dedi Pratama',
                'package' => '15 Mbps',
                'address' => 'Jl. Dahlia No.8, Depok',
                'amount' => 168000,
            ],
            'A006' => [
                'customer_id' => 'A006',
                'name' => 'Maya Sari',
                'package' => '30 Mbps',
                'address' => 'Jl. Flamboyan No.18, Bekasi',
                'amount' => 218000,
            ],
            'A007' => [
                'customer_id' => 'A007',
                'name' => 'Agus Salim',
                'package' => '50 Mbps',
                'address' => 'Jl. Cempaka No.12, Tangerang',
                'amount' => 260000,
            ],
            'A008' => [
                'customer_id' => 'A008',
                'name' => 'Lina Kurnia',
                'package' => '100 Mbps',
                'address' => 'Jl. Teratai No.7, Semarang',
                'amount' => 320000,
            ],
            'A009' => [
                'customer_id' => 'A009',
                'name' => 'Farhan Hadi',
                'package' => '30 Mbps',
                'address' => 'Jl. Merpati No.4, Medan',
                'amount' => 218000,
            ],
            'A010' => [
                'customer_id' => 'A010',
                'name' => 'Tika Lestari',
                'package' => '15 Mbps',
                'address' => 'Jl. Kamboja No.2, Malang',
                'amount' => 168000,
            ],
        ];

        $cid = $request->customer_id;

        if (!isset($data[$cid])) {
            return response()->json(['status' => 'error', 'message' => 'ID tidak ditemukan'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $data[$cid]]);
    }

    /**
     * Buat transaksi Tripay & kembalikan checkout URL.
     */
    public function token(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
            'package_code' => 'nullable|string',
            'gross_amount' => 'required|integer|min:1000',
            'customer_name' => 'nullable|string',
            'customer_email' => 'nullable|email',
            'customer_phone' => 'nullable|string',
            'channel_code' => 'required|string', // harus kode Tripay persis
        ]);

        // Tentukan amount di server (opsional)
        $priceMap = ['P15' => 168000, 'P30' => 218000, 'P50' => 260000, 'P100' => 320000];
        $amount = (int) $request->gross_amount;

        if ($request->filled('package_code') && isset($priceMap[$request->package_code])) {
            $amount = (int) $priceMap[$request->package_code];
        }

        // Validasi channel aktif
        $channels = $this->fetchChannels();
        $allowedCodes = $channels->pluck('code')->all();

        if (!in_array($request->channel_code, $allowedCodes, true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Channel tidak aktif/invalid: '.$request->channel_code,
                'debug' => $this->debugEnabled() ? ['allowed' => $allowedCodes] : null,
            ], 422);
        }

        // Cek min/max nominal
        $ch = $channels->firstWhere('code', $request->channel_code);

        if (!empty($ch['min']) && $amount < $ch['min']) {
            return response()->json([
                'status' => 'error',
                'message' => "Nominal minimal untuk {$ch['name']} adalah ".number_format($ch['min'], 0, ',', '.'),
            ], 422);
        }

        if (!empty($ch['max']) && $amount > $ch['max']) {
            return response()->json([
                'status' => 'error',
                'message' => "Nominal maksimal untuk {$ch['name']} adalah ".number_format($ch['max'], 0, ',', '.'),
            ], 422);
        }

        // Signature & data pelanggan (dengan fallback wajib)
        $merchantCode = config('services.tripay.merchant_code');
        $privateKey = config('services.tripay.private_key');
        $merchantRef = $request->order_id;                 // unik
        $expired = now()->addDay()->timestamp;         // UNIX detik
        $signature = hash_hmac('sha256', $merchantCode.$merchantRef.$amount, $privateKey);

        $name = trim((string) $request->customer_name);
        $email = trim((string) $request->customer_email);
        $phone = trim((string) $request->customer_phone);

        // Fallback wajib untuk email: selalu kirim email valid
        $host = parse_url(config('app.url'), PHP_URL_HOST) ?: $request->getHost() ?: 'example.test';

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $safeRef = preg_replace('/[^A-Za-z0-9\-]/', '', $merchantRef);
            $email = 'billing+'.$safeRef.'@'.$host;
        }

        if ($name === '') {
            $name = 'Pelanggan';
        }

        // Payload wajib (kirim customer_name & customer_email SELALU)
        $payload = [
            'method' => $request->channel_code, // ex: BRIVA / QRISC / ALFAMART
            'merchant_ref' => $merchantRef,
            'amount' => $amount,
            'customer_name' => $name,
            'customer_email' => $email,
            'return_url' => url('/pembayaran'),
            'callback_url' => config('services.tripay.callback_url') ?: route('tripay.callback'),
            'expired_time' => $expired,
            'signature' => $signature,
            // Item opsional
            'order_items[0][sku]' => $request->package_code ?? $merchantRef,
            'order_items[0][name]' => 'Tagihan Internet',
            'order_items[0][price]' => $amount,
            'order_items[0][quantity]' => 1,
        ];

        if ($phone !== '') {
            $payload['customer_phone'] = $phone;
        }

        try {
            $url = $this->baseUrl().'/transaction/create';

            $res = Http::asForm()
                ->withHeaders($this->authHeader())
                ->post($url, $payload);

            Log::debug('Tripay /transaction/create', [
                'http_status' => $res->status(),
                'json' => $res->json(),
                'raw' => $res->body(),
                'sent' => $this->redact($payload),
                'mode' => config('services.tripay.mode'),
            ]);

            if (!$res->ok() || empty($res['data'])) {
                $json = $res->json();
                $msg = $json['message'] ?? 'Gagal membuat transaksi Tripay';
                $errs = $json['errors'] ?? null;

                return response()->json([
                    'status' => 'error',
                    'message' => $msg,
                    'debug' => $this->debugEnabled() ? [
                        'http_status' => $res->status(),
                        'tripay_message' => $msg,
                        'tripay_errors' => $errs,
                        'response_json' => $json,
                        'payload_sent' => $this->redact($payload),
                        'url' => $url,
                    ] : null,
                ], 500);
            }

            $data = $res['data'];
            $payUrl = $data['checkout_url'] ?? $data['pay_url'] ?? null;

            if (!$payUrl) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'checkout_url tidak tersedia',
                    'debug' => $this->debugEnabled() ? ['response_json' => $res->json()] : null,
                ], 500);
            }

            return response()->json([
                'status' => 'success',
                'pay_url' => $payUrl,
                'reference' => $data['reference'] ?? null,
            ]);
        } catch (\Throwable $e) {
            Log::error('Tripay exception', ['e' => $e]);

            return response()->json([
                'status' => 'error',
                'message' => 'Tripay error: '.$e->getMessage(),
            ], 500);
        }
    }

    /* ============================================================
     | Callback
     |============================================================ */

    public function callback(Request $request)
    {
        $privateKey = config('services.tripay.private_key');

        $incoming = (string) $request->header('X-Callback-Signature');
        $calc = hash_hmac('sha256', $request->getContent(), $privateKey);

        if (!hash_equals($calc, $incoming)) {
            return response('Invalid signature', 403);
        }

        if ($request->header('X-Callback-Event') !== 'payment_status') {
            return response('Invalid event', 400);
        }

        $payload = $request->json()->all();
        $status = $payload['status'] ?? null; // PAID / UNPAID / EXPIRED
        $mref = $payload['merchant_ref'] ?? null; // order id kamu

        // TODO: update DB order $mref -> $status
        return response()->json(['ok' => true]);
    }
}
