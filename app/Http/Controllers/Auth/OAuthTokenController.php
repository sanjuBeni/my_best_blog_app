<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OAuthTokenController extends Controller
{

    private CONST AUTH_URL = "/oauth/token";    

    public function generateToken(array $data) {

        // use try catch also create log

        $data = [
            'grant_type' => 'password',
            'client_id' => env('PASSPORT_PASSWORD_CLIENT_ID'),
            'client_secret' => env('PASSPORT_PASSWORD_CLIENT_SECRET'),
            'username' => "fdfd",
            'password' => "",
            'scope' => '',
        ];

        // Http::timeout(900)->asForm()->post($authFullApiUrl, $data);

//         .timeout(900) - Set Request Timeout
// Sets the maximum execution time for the request to 900 seconds (15 minutes)

// If the request takes longer than this, it will throw a ConnectionException

// Default timeout is usually 30 seconds

// Use case: For long-running operations like file uploads, large data processing, or slow APIs

// .asForm() - Set Content Type
// Sets the Content-Type header to application/x-www-form-urlencoded

// Encodes the request body as form data

// Parameters will be sent as key=value&key2=value2 format



        $response = Http::post(env('APP_URL') . self::AUTH_URL, $data);

        // if(!$response->successful()) {
        //  throw new AppException($respData['message']);
        // }

        return $response->json();

    }

}
