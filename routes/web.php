<?php

use Devfaysal\Icombd\Facades\Icombd;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // dd('icombdsms.test');
    // $balance = Icombd::accountBalance();
    // dd($balance);
    $numbers = '8801717718110';
    // $message = 'Testing';
    // Icombd::send($numbers, $message);
    $audioFileName = 'Recording-1-_9_04_12-AM_-1766804729409-655285614.wav';
    // $response = Icombd::sendVoice($numbers, $audioFileName);
    dd($response);
});
