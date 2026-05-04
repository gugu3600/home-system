<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BaseController extends Controller
{
    
    public function success($data,$msg,$status = 200)
    {
        $response = [
            "success" => true,
            "status" => $status,
            "message" => $msg,
            "data" => $data
        ];
        return response()->json($response,$status);
    }

    public function error($msg,$err,$status = 500)
    {
        $response = [
            "success" => false,
            "status" => $status,
            "message" => $msg,
        ];

        if(!empty($err)){
            $response["error"] = $err;
        }

        return response()->json($response,$status);
    }

}
