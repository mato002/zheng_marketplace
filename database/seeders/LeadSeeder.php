<?php

namespace Database\Seeders;

use App\Models\BuyRequest;
use App\Models\Country;
use App\Models\Lead;
use App\Models\Service;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        $services = Service::where('status', 'active')->get();
        $buyRequests = BuyRequest::where('status', 'active')->get();
        $countries = Country::all();

        $leads = [
            [
                'inquiry_type' => 'buy',
                'customer_name' => 'Marcus Webb',
                'email' => 'marcus.webb@example.com',
                'preferred_platform' => 'telegram',
                'contact_handle' => '@marcus_w',
                'message' => 'Interested in the USA Binance KYC package. Can you confirm availability today?',
                'status' => 'new',
                'link' => 'service',
            ],
            [
                'inquiry_type' => 'buy',
                'customer_name' => 'Fatima Al-Rashid',
                'email' => 'fatima.ar@example.com',
                'preferred_platform' => 'whatsapp',
                'contact_handle' => '+971500000001',
                'message' => 'Need UAE Bybit account details and payment options.',
                'status' => 'contacted',
                'link' => 'service',
            ],
            [
                'inquiry_type' => 'sell',
                'customer_name' => 'James Okafor',
                'email' => 'james.o@example.com',
                'preferred_platform' => 'telegram',
                'contact_handle' => '@jokafor_ng',
                'message' => 'I can fulfill the Nigeria Binance buy request. Sending sample screenshots.',
                'status' => 'negotiating',
                'link' => 'buy_request',
            ],
            [
                'inquiry_type' => 'question',
                'customer_name' => 'Helena Costa',
                'email' => 'helena.costa@example.com',
                'preferred_platform' => 'email',
                'contact_handle' => 'helena.costa@example.com',
                'message' => 'Do you support PIX settlement packages for Brazil merchants?',
                'status' => 'new',
                'link' => null,
            ],
            [
                'inquiry_type' => 'buy',
                'customer_name' => 'Tom Hughes',
                'email' => 'liam.g@example.com',
                'preferred_platform' => 'discord',
                'contact_handle' => 'liamg#2048',
                'message' => 'Looking at the UK Coinbase KYC listing. Need ETA and document list.',
                'status' => 'completed',
                'link' => 'service',
            ],
            [
                'inquiry_type' => 'sell',
                'customer_name' => 'Ayse Demir',
                'email' => null,
                'preferred_platform' => 'telegram',
                'contact_handle' => '@ayse_supply',
                'message' => 'I have 20 Turkey OKX accounts ready matching your open buy request.',
                'status' => 'contacted',
                'link' => 'buy_request',
            ],
            [
                'inquiry_type' => 'question',
                'customer_name' => 'Noah Patel',
                'email' => 'noah.patel@example.com',
                'preferred_platform' => 'wechat',
                'contact_handle' => 'noah_patel_wx',
                'message' => 'General inquiry about wholesale pricing for document packs.',
                'status' => 'closed',
                'link' => null,
            ],
        ];

        foreach ($leads as $index => $data) {
            $serviceId = null;
            $buyRequestId = null;

            if ($data['link'] === 'service' && $services->isNotEmpty()) {
                $serviceId = $services[$index % $services->count()]->id;
            }

            if ($data['link'] === 'buy_request' && $buyRequests->isNotEmpty()) {
                $buyRequestId = $buyRequests[$index % $buyRequests->count()]->id;
            }

            Lead::create([
                'service_id' => $serviceId,
                'buy_request_id' => $buyRequestId,
                'inquiry_type' => $data['inquiry_type'],
                'customer_name' => $data['customer_name'],
                'country_id' => $countries->isNotEmpty() ? $countries[$index % $countries->count()]->id : null,
                'email' => $data['email'],
                'preferred_platform' => $data['preferred_platform'],
                'contact_handle' => $data['contact_handle'],
                'message' => $data['message'],
                'status' => $data['status'],
                'admin_notes' => $data['status'] === 'negotiating' ? 'Waiting on sample screenshots.' : null,
            ]);
        }
    }
}
