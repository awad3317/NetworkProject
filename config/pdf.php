<?php

return [
    'mode'                     => 'utf-8',
    'format'                   => 'A4',
    'default_font_size'        => '12',
    'default_font'             => 'cairo',
    'margin_left'              => 10,
    'margin_right'             => 10,
    'margin_top'               => 10,
    'margin_bottom'            => 10,
    'margin_header'            => 0,
    'margin_footer'            => 0,
    'orientation'              => 'P',
    'title'                    => 'Laravel mPDF',
    'custom_font_dir'          => public_path('fonts/'),
    'custom_font_data'         => [
        'cairo' => [
            'R'          => 'Cairo-Regular.ttf',
            'B'          => 'Cairo-Bold.ttf',
            'useOTL'     => 0xFF,
            'useKashida' => 75,
        ]
    ],
    'auto_language_detection'  => true,
    'temp_dir'                 => storage_path('app'),
];