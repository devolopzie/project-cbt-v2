<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class N8nTestController extends Controller
{
    public function testWebhook()
    {
        // 1. URL Webhook n8n Anda
        $webhookUrl = 'http://localhost:5678/webhook/a394b86d-84c8-41ce-83a3-53321e73653c';

        // 2. Data payload yang akan dikirim
        $data = [
            'pesan' => 'Tolong dong, AC di Ruang Guru 2 netes airnya deres banget dari tadi pagi, lantainya jadi becek.'
        ];

        try {
            // 3. Mengirim HTTP POST request ke webhook n8n
            $response = \Illuminate\Support\Facades\Http::post($webhookUrl, $data);

            // Jika berhasil, kembalikan response langsung dari webhook n8n
            return $response->json();
            
        } catch (\Exception $e) {
            // Jika gagal (timeout, URL salah, dsb.), tangkap error dan return HTTP 500
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghubungi webhook n8n',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
