<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/car-entry-exit-doc', function () {
    $data = [
        'company' => [
            'name'    => 'awad',
            'address' => 'Al Juhfah, الكندره عاصمة جده',
            'phone'   => '0507407885',
        ],
        'order' => [
            'number'       => '202608090002',
            'branch'       => 'awad',
            'receive_date' => '',
            'release_date' => '',
        ],
        'customer' => [
            'type'  => 'فرد',
            'name'  => 'عوض يمني يمني',
            'phone' => '967781152674',
        ],
        'car' => [
            'brand_model'  => 'تويوتا L',
            'odometer'     => '0 كم',
            'plate_number' => 'س س ب 2121',
            'color'        => 'رمادي',
            'vin'          => '21',
            'fuel_percent' => 10, // نسبة البنزين (مؤشر E)
        ],
        'damages' => [
    ['x' => 90,  'y' => 35,  'type' => 'X'], // الصدام الأمامي (في المنتصف بالأعلى)
    ['x' => 50,  'y' => 60,  'type' => 'O'], // الرفرف الأمامي الأيسر
    ['x' => 130, 'y' => 120, 'type' => 'X'], // الباب الأيمن (الوسط يمين)
    ['x' => 50,  'y' => 210, 'type' => 'O'], // الرفرف الخلفي الأيسر
    ['x' => 90,  'y' => 250, 'type' => 'X'], // الصدام الخلفي (في المنتصف بالأسفل)
],
    ];

    $pdf = \PDF::loadView('reports.car-entry-exit', $data, [], [
        'format'           => 'A4',
        'default_font'     => 'xbriyaz',
        'margin_left'      => 8,
        'margin_right'     => 8,
        'margin_top'       => 10,
        'margin_bottom'    => 10,
    ]);

    return $pdf->stream('ARO-AL-release-car.pdf');
});