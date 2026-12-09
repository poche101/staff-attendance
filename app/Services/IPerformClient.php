<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Talks to the iPerform attendance API (see iPerform routes/attendance_api.php). */
class IPerformClient
{
    private function http(): PendingRequest
    {
        if (!config('iperform.url') || !config('iperform.token')) {
            throw new RuntimeException('IPERFORM_URL and IPERFORM_TOKEN are not set in the .env file.');
        }

        return Http::withToken(config('iperform.token'))->acceptJson()->asJson()->timeout(30);
    }

    /** @return array<int, array{id:int,name:string,username:?string,department:?string,designation:?string}> */
    public function staff(): array
    {
        $r = $this->http()->get(config('iperform.url') . '/api/attendance/staff');
        $this->check($r);
        return $r->json('staff') ?? [];
    }

    /** @param array<int, array{iperform_user_id:int,type:string,attended:int,total:int}> $records */
    public function sync(string $month, array $records): array
    {
        $r = $this->http()->post(config('iperform.url') . '/api/attendance/sync', [
            'month'   => $month,
            'records' => $records,
        ]);
        $this->check($r);
        return $r->json();
    }

    private function check($response): void
    {
        if ($response->successful()) {
            return;
        }
        $msg = $response->json('message') ?: ('HTTP ' . $response->status());
        if ($errors = $response->json('errors')) {
            $msg .= ' — ' . collect($errors)->flatten()->take(3)->implode('; ');
        }
        throw new RuntimeException("iPerform said: {$msg}");
    }
}
