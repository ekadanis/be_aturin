<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class RedisTestController extends Controller
{
    public function getSampleBicycle()
    {
        $data = \Illuminate\Support\Facades\Redis::executeRaw(['JSON.GET', 'sample_bicycle:1001']);
        $arrayData = $data ? json_decode($data, true) : null;

        return response()->json([
            'data' => $arrayData
        ]);
    }
}
