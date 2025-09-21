<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BaseController extends Controller
{
    /**
     * sendResponse
     *
     * @param  mixed $result
     * @param  mixed $message
     * @return void
     */
    public function sendResponse($result = '', $messageCode, $code = 200 )
    {
        $response = [
            'success' => true,
            'message' => config('constants.messages')[$messageCode],
            'data' => isset($result->resource) ? $result->resource : $result,
        ];

        return response()->json($response, $code);
    }

    /**
     * sendError
     *
     * @param  mixed $error
     * @param  mixed $errorMessages
     * @param  mixed $code
     * @return void
     */
    public function sendError($errorMsgCode, $errorMessages = [], $code = 404)
    {
    	$response = [
            'success' => false,
            'message' => config('constants.messages')[$errorMsgCode],
        ];
        $response['error'] = $errorMessages;
        return response()->json($response, $code);
    }

    /**
     * Generate Random Number
     *
     * @param  mixed $length of Code
     * @param  mixed $errorMessages
     * @param  mixed $code
     * @return void
     */
    public function generateRandomNumber($length = 4)
    {
    	return str_pad(rand(0, pow(10, $length)-1), $length, '0', STR_PAD_LEFT);
    }
}
