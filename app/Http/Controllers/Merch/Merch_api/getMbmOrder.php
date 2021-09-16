<?php

namespace App\Http\Controllers\Merch\Merch_api;
// use App\Http\Controllers\Merch\Merch_api\Http;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Http;

class getMbmOrder extends Controller
{
    public function fetchOrder()
    {

        $response = Http::get('http://192.168.13.93:8080/ords/orcls/merchandising/order', [
            'apiKey' => 'YOUR_API_KEY_HERE',
            'limit' => 10,
        ]);
        $mbmOrder = json_decode($response->body());

        // dd($mbmOrder);
        foreach($mbmOrder as $mbmOrder){
                $question = new Question;
                $question->question = $quiz->question;
                $question->answer_a = $quiz->answers->answer_a;
                $question->answer_b = $quiz->answers->answer_b;
                $question->answer_c = $quiz->answers->answer_c;
                $question->answer_d = $quiz->answers->answer_d;
                $question->save();
        }
        return "DONE";
    }
}
