<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtransService): JsonResponse
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return response()->json(['message' => 'Payload notifikasi Midtrans tidak lengkap.'], 400);
        }

        if (! $midtransService->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $pembayaran = Pembayaran::where('Order_ID', $orderId)->first();
        if (! $pembayaran) {
            return response()->json(['message' => 'Data pembayaran tidak ditemukan.'], 404);
        }

        $pembayaran = $midtransService->syncFromMidtransPayload($pembayaran, $request->all());

        return response()->json([
            'message' => 'Notifikasi Midtrans diproses.',
            'order_id' => $pembayaran->Order_ID,
            'status' => $pembayaran->Status,
        ]);
    }
}
