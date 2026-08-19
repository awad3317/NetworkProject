<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>وثيقة دخول وخروج المركبة</title>
    <style>
        @page {
            margin-top: 10mm;
            margin-bottom: 10mm;
            margin-left: 8mm;
            margin-right: 8mm;
            footer: html_docFooter;
        }
       body {
    font-family: 'cairo', 'tajawal', 'sans-serif';
    font-size: 11px;
    color: #111;
    direction: rtl;
}
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .page-break {
            page-break-after: always;
        }
        
        /* الترويسة */
        .header-table td {
            vertical-align: top;
        }
        .doc-main-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .company-info {
            text-align: left;
            font-size: 11px;
            line-height: 1.5;
        }

        /* الجداول العامة */
        .section-table {
            border: 1.5px solid #222;
            margin-top: 8px;
            margin-bottom: 8px;
        }
        .section-header-title {
            font-weight: bold;
            font-size: 11px;
            padding: 3px 8px;
            text-align: right;
            border-bottom: 1px solid #222;
            background-color: #ffffff;
        }
        .grid-table {
            border-collapse: collapse;
            width: 100%;
        }
        .grid-table td, .grid-table th {
            border: 1px solid #222;
            padding: 5px 6px;
            text-align: center;
            font-size: 10.5px;
        }
        .grid-table .cell-label {
            font-weight: normal;
        }
        .grid-table .cell-val {
            font-weight: bold;
        }

        /* قسم الرسومات */
        .diagram-section {
            width: 100%;
            margin-top: 15px;
            margin-bottom: 15px;
        }
        .car-wrapper {
            width: 50%;
            vertical-align: top;
            text-align: center;
        }
        .fuel-wrapper {
            width: 50%;
            vertical-align: middle;
            text-align: center;
        }

        /* الشروط والأحكام */
        .terms-content {
            padding: 8px 12px;
            font-size: 9.5px;
            line-height: 1.6;
            text-align: justify;
        }

        /* التوقيعات */
        .signatures-table {
            border: 1.5px solid #222;
            margin-top: 15px;
        }
        .signatures-table th {
            border: 1px solid #222;
            padding: 4px;
            font-size: 10.5px;
            font-weight: bold;
            background-color: #fff;
        }
        .signatures-table td {
            border: 1px solid #222;
            height: 38px;
            vertical-align: bottom;
            padding: 4px;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- ==================== الصفحة 1: دخول المركبة ==================== -->
    <div class="page-container">
        
        <!-- الترويسة -->
        <table class="header-table">
            <tr>
                <td width="20%">
                    @if(!empty($qr_code))
                        <img src="{{ $qr_code }}" style="width: 70px; height: 70px;" alt="QR Code">
                    @else
                        <!-- بديل مدمج لـ QR Code -->
                        <div style="border: 1px solid #000; width: 65px; height: 65px; text-align: center; font-size: 8px; padding-top: 22px;">QR Code</div>
                    @endif
                </td>
                <td width="50%" align="center">
                    <div class="doc-main-title">وثيقة دخول وخروج المركبة</div>
                </td>
                <td width="30%" class="company-info">
                    <strong>{{ $company['name'] ?? 'awad' }}</strong><br>
                    <span>{{ $company['address'] ?? 'Al Juhfah, الكندره عاصمة جده' }}</span><br>
                    <span>{{ $company['phone'] ?? '0507407885' }}</span>
                </td>
            </tr>
        </table>

        <!-- بيانات الطلب -->
        <div class="section-table">
            <div class="section-header-title">بيانات الطلب</div>
            <table class="grid-table">
                <tr>
                    <td class="cell-label" width="10%">رقم الطلب:</td>
                    <td class="cell-val" width="15%">{{ $order['number'] ?? '202608090002' }}</td>
                    <td class="cell-label" width="8%">الفرع:</td>
                    <td class="cell-val" width="15%">{{ $order['branch'] ?? 'awad' }}</td>
                    <td class="cell-label" width="18%">تاريخ ووقت الاستلام:</td>
                    <td class="cell-val" width="34%">{{ $order['receive_date'] ?? '' }}</td>
                </tr>
            </table>
        </div>

        <!-- بيانات العميل -->
        <div class="section-table">
            <div class="section-header-title">بيانات العميل</div>
            <table class="grid-table">
                <tr>
                    <td class="cell-label" width="12%">نوع العميل:</td>
                    <td class="cell-val" width="15%">{{ $customer['type'] ?? 'فرد' }}</td>
                    <td class="cell-label" width="8%">الاسم:</td>
                    <td class="cell-val" width="25%">{{ $customer['name'] ?? 'عوض يمني يمني' }}</td>
                    <td class="cell-label" width="12%">رقم الجوال:</td>
                    <td class="cell-val" width="28%">{{ $customer['phone'] ?? '967781152674' }}</td>
                </tr>
            </table>
        </div>

        <!-- بيانات المركبة -->
        <div class="section-table">
            <div class="section-header-title">بيانات المركبة</div>
            <table class="grid-table">
                <thead>
                    <tr>
                        <th width="20%">نوع المركبة</th>
                        <th width="15%">الممشى</th>
                        <th width="20%">رقم اللوحة</th>
                        <th width="15%">اللون</th>
                        <th width="15%">الشاصي</th>
                        <th width="15%">شعار الشركة</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="cell-val">{{ $car['brand_model'] ?? 'تويوتا L' }}</td>
                        <td class="cell-val">{{ $car['odometer'] ?? '0 كم' }}</td>
                        <td class="cell-val">{{ $car['plate_number'] ?? 'س س ب 2121' }}</td>
                        <td class="cell-val">{{ $car['color'] ?? 'رمادي' }}</td>
                        <td class="cell-val">{{ $car['vin'] ?? '21' }}</td>
                        <td align="center">
                            <!-- شعار تويوتا SVG -->
                            <svg width="32" height="24" viewBox="0 0 100 70">
                                <ellipse cx="50" cy="35" rx="45" ry="30" fill="none" stroke="#000" stroke-width="4"/>
                                <ellipse cx="50" cy="25" rx="20" ry="12" fill="none" stroke="#000" stroke-width="4"/>
                                <ellipse cx="50" cy="35" rx="8" ry="26" fill="none" stroke="#000" stroke-width="4"/>
                            </svg>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- قسم الرسم (السيارة ومقياس الوقود) -->
        <table class="diagram-section">
            <tr>
                <!-- مخطط السيارة والأضرار -->
                <td class="car-wrapper">
                    <!-- دليل الرموز -->
                    <table style="width: 130px; margin: 0 auto 5px auto; font-size: 9px;">
                        <tr>
                            <td align="center">
                                <strong style="font-size: 14px;">✕</strong><br>ضرر جديد
                            </td>
                            <td align="center">
                                <span style="display:inline-block; width: 12px; height: 12px; border: 1.5px solid #000; border-radius: 50%;"></span><br>ضرر قديم
                            </td>
                        </tr>
                    </table>

                    <table style="width: 100%;">
                        <tr>
                            <td width="15%" align="center" style="font-weight: bold; font-size: 13px;">يسار</td>
                            <td width="70%" align="center">
                                <!-- سيارة Angular SVG مطابقة للأصل مع إسقاط الأضرار -->
                                <svg width="170" height="260" viewBox="0 0 180 280">
                                    <!-- الأقواس الخارجية -->
                                    <path d="M 45 15 Q 90 5 135 15" fill="none" stroke="#222" stroke-width="4" stroke-linecap="round"/>
                                    <path d="M 45 265 Q 90 275 135 265" fill="none" stroke="#222" stroke-width="4" stroke-linecap="round"/>

                                    <!-- هيكل السيارة والمرايا -->
                                    <path d="M 50 20 C 35 30 35 70 35 120 C 35 170 35 220 50 250 C 70 260 110 260 130 250 C 145 220 145 170 145 120 C 145 70 145 30 130 20 Z" fill="#fff" stroke="#222" stroke-width="2"/>
                                    
                                    <!-- الزجاج الأمامي والخلفي والكابينة -->
                                    <path d="M 52 70 Q 90 60 128 70 L 122 105 Q 90 100 58 105 Z" fill="none" stroke="#222" stroke-width="1.5"/>
                                    <path d="M 58 185 Q 90 190 122 185 L 128 220 Q 90 230 52 220 Z" fill="none" stroke="#222" stroke-width="1.5"/>
                                    <rect x="58" y="105" width="64" height="80" fill="none" stroke="#222" stroke-width="1.5"/>

                                    <!-- الإطارات الأربعة -->
                                    <rect x="20" y="45" width="15" height="35" rx="4" fill="#fff" stroke="#222" stroke-width="2"/>
                                    <rect x="145" y="45" width="15" height="35" rx="4" fill="#fff" stroke="#222" stroke-width="2"/>
                                    <rect x="20" y="200" width="15" height="35" rx="4" fill="#fff" stroke="#222" stroke-width="2"/>
                                    <rect x="145" y="200" width="15" height="35" rx="4" fill="#fff" stroke="#222" stroke-width="2"/>

                                    <!-- سهم اتجاه مقدمة السيارة -->
                                    <polygon points="90,75 80,100 100,100" fill="#222" />

                                    <!-- طباعة نقاط الأضرار الديناميكية -->
                                    @foreach($damages ?? [] as $damage)
                                        @php
                                            $x = is_array($damage) ? ($damage['x'] ?? 0) : $damage->x;
                                            $y = is_array($damage) ? ($damage['y'] ?? 0) : $damage->y;
                                            $type = is_array($damage) ? ($damage['type'] ?? 'X') : $damage->type;
                                        @endphp
                                        @if(strtoupper($type) === 'X')
                                            <!-- ضرر جديد (X) -->
                                            <g transform="translate({{ $x }}, {{ $y }})">
                                                <line x1="-5" y1="-5" x2="5" y2="5" stroke="#d00" stroke-width="2.5" stroke-linecap="round"/>
                                                <line x1="5" y1="-5" x2="-5" y2="5" stroke="#d00" stroke-width="2.5" stroke-linecap="round"/>
                                            </g>
                                        @else
                                            <!-- ضرر قديم (O) -->
                                            <circle cx="{{ $x }}" cy="{{ $y }}" r="6" fill="none" stroke="#d00" stroke-width="2"/>
                                        @endif
                                    @endforeach
                                </svg>
                            </td>
                            <td width="15%" align="center" style="font-weight: bold; font-size: 13px;">يمين</td>
                        </tr>
                    </table>
                </td>

                <!-- مقياس الوقود (Fuel Gauge) -->
                <td class="fuel-wrapper">
                    <svg width="210" height="150" viewBox="0 0 200 140">
                        <!-- تدرج نصف الدائرة -->
                        <path d="M 25 100 A 75 75 0 0 1 175 100" fill="none" stroke="#222" stroke-width="2"/>
                        
                        <!-- شرطات المؤشر -->
                        <line x1="25" y1="100" x2="35" y2="100" stroke="#d00" stroke-width="2.5" />
                        <line x1="30" y1="80" x2="40" y2="83" stroke="#d00" stroke-width="2" />
                        <line x1="43" y1="60" x2="51" y2="67" stroke="#d00" stroke-width="2" />
                        <line x1="62" y1="44" x2="69" y2="52" stroke="#222" stroke-width="2" />
                        <line x1="82" y1="31" x2="86" y2="41" stroke="#222" stroke-width="2" />
                        <line x1="100" y1="25" x2="100" y2="37" stroke="#222" stroke-width="2.5" />
                        <line x1="118" y1="31" x2="114" y2="41" stroke="#222" stroke-width="2" />
                        <line x1="138" y1="44" x2="131" y2="52" stroke="#222" stroke-width="2" />
                        <line x1="157" y1="60" x2="149" y2="67" stroke="#222" stroke-width="2" />
                        <line x1="170" y1="80" x2="160" y2="83" stroke="#222" stroke-width="2" />
                        <line x1="175" y1="100" x2="165" y2="100" stroke="#222" stroke-width="2.5" />

                        <!-- الحروف E و F -->
                        <text x="22" y="120" font-size="14" font-weight="bold" fill="#d00">E</text>
                        <text x="170" y="120" font-size="14" font-weight="bold" fill="#222">F</text>

                        <!-- أيقونة مضخة الوقود -->
                        <g transform="translate(93, 55)">
                            <rect x="0" y="0" width="14" height="18" rx="2" fill="none" stroke="#222" stroke-width="2"/>
                            <path d="M 14 5 C 18 5 18 12 18 16 L 16 16" fill="none" stroke="#222" stroke-width="1.5"/>
                            <rect x="3" y="3" width="8" height="6" fill="#222"/>
                        </g>

                        <!-- عقرب الوقود (ديناميكي) -->
                        @php
                            $fuelPercent = $car['fuel_percent'] ?? 15; // النسبة من 0 إلى 100
                            $fuelAngle = 180 + ($fuelPercent * 1.8); // زاوية الدوران
                        @endphp
                        <g transform="rotate({{ $fuelAngle }}, 100, 100)">
                            <line x1="100" y1="100" x2="45" y2="100" stroke="#d00" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="100" cy="100" r="5" fill="#222"/>
                        </g>
                    </svg>
                </td>
            </tr>
        </table>

        <!-- جدول التوقيع (صفحة الدخول) -->
        <table class="signatures-table">
            <thead>
                <tr>
                    <th width="33.33%">اسم العميل</th>
                    <th width="33.33%">تاريخ استلام المركبة</th>
                    <th width="33.33%">توقيع العميل</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $customer['name'] ?? '' }}</td>
                    <td>{{ $order['receive_date'] ?? '' }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>

    </div>

    <!-- فاصل الصفحة بين تقرير الدخول والخروج -->
    <div class="page-break"></div>

    <!-- ==================== الصفحة 2: خروج المركبة مع الشروط والأحكام ==================== -->
    <div class="page-container">

        <!-- الترويسة (الصفحة 2) -->
        <table class="header-table">
            <tr>
                <td width="20%">
                    @if(!empty($qr_code))
                        <img src="{{ $qr_code }}" style="width: 70px; height: 70px;" alt="QR Code">
                    @else
                        <div style="border: 1px solid #000; width: 65px; height: 65px; text-align: center; font-size: 8px; padding-top: 22px;">QR Code</div>
                    @endif
                </td>
                <td width="50%" align="center">
                    <div class="doc-main-title">وثيقة دخول وخروج المركبة</div>
                </td>
                <td width="30%" class="company-info">
                    <strong>{{ $company['name'] ?? 'awad' }}</strong><br>
                    <span>{{ $company['address'] ?? 'Al Juhfah, الكندره عاصمة جده' }}</span><br>
                    <span>{{ $company['phone'] ?? '0507407885' }}</span>
                </td>
            </tr>
        </table>

        <!-- بيانات الطلب (الصفحة 2) -->
        <div class="section-table">
            <div class="section-header-title">بيانات الطلب</div>
            <table class="grid-table">
                <tr>
                    <td class="cell-label" width="10%">رقم الطلب:</td>
                    <td class="cell-val" width="15%">{{ $order['number'] ?? '202608090002' }}</td>
                    <td class="cell-label" width="8%">الفرع:</td>
                    <td class="cell-val" width="15%">{{ $order['branch'] ?? 'awad' }}</td>
                    <td class="cell-label" width="18%">تاريخ ووقت الاستلام:</td>
                    <td class="cell-val" width="34%">{{ $order['receive_date'] ?? '' }}</td>
                </tr>
            </table>
        </div>

        <!-- صندوق الشروط والأحكام الكامل (مطابق للمرفق 2) -->
        <div class="section-table" style="margin-top: 15px;">
            <div class="section-header-title" style="text-align: left; direction: ltr;">
                <span style="direction: rtl; float: right; font-weight: bold;">الشروط والأحكام</span>
                <div style="clear: both;"></div>
            </div>
            <div class="terms-content">
                <strong>أولاً: استلام الورشة للمركبة:</strong><br>
                يقر العميل بأنه سلّم المركبة للورشة بناءً على طلبه لإجراء الفحص أو الإصلاح، مع اطلاعه الكامل على طبيعة الخدمة المطلوبة، ويقر بأنه استلم كافة الأغراض الشخصية من داخل المركبة، وأن الورشة غير مسؤولة عن أي ممتلكات تُركت داخلها. كما يحق للورشة استخدام المركبة لتجربتها على الطرق العامة بعد الإصلاح، وذلك للتأكد من جودة العمل، ويكون ذلك على مسؤولية العميل. كما أن الورشة غير مسؤولة عن أي أعطال لم يتم ذكرها أو الاتفاق على إصلاحها كتابةً في التقرير الفني أو أمر الإصلاح.
                <br><br>
                <strong>ثانياً: تسليم المركبة للعميل:</strong><br>
                يتم تسليم المركبة للعميل بعد إتمام الأعمال المتفق عليها، أو بناءً على طلب العميل في أي وقت يختاره، سواء تم إتمام العمل جزئياً أو كلياً. وفي حال طلب العميل استلام المركبة قبل إتمام العمل، يتحمل العميل كامل المسؤولية عن أي أضرار أو أعطال قد تنشأ نتيجة ذلك، كما يلزم العميل بسداد أجور اليد عن كافة الأعمال التي أنجزت فعلياً على المركبة حتى لحظة تسليمها، سواء اكتملت الخدمة أو لم تكتمل. ويعتبر توقيع العميل على استلام المركبة إقراراً منه بقبول حالتها وتحمله الكامل للمسؤولية عنها بعد التسليم، كما لا يحق للعميل المطالبة بأي تعويض أو تحميل الورشة أي مسؤولية لهذه المركبة بعد التسليم.<br>
                تحتفظ الورشة بنسخة من هذا المستند موقعة من العميل أو من ينوب عنه قانونياً ويعتبر هذا المستند جزءاً لا يتجزأ من أي أمر إصلاح أو تقرير فني صادر من الورشة وجميع المبالغ المستحقة تسدد قبل التسليم النهائي ولا يُسمح بإخراج المركبة قبل إتمام الدفع ما لم يتفق على خلاف ذلك كتابياً.
            </div>
        </div>

        <!-- جدول التوقيع (صفحة الخروج) -->
        <table class="signatures-table" style="margin-top: 25px;">
            <thead>
                <tr>
                    <th width="33.33%">اسم العميل</th>
                    <th width="33.33%">تاريخ خروج المركبة</th>
                    <th width="33.33%">توقيع العميل</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $customer['name'] ?? '' }}</td>
                    <td>{{ $order['release_date'] ?? '' }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>

    </div>

    <!-- أرقام الصفحات الثابتة أسفل اليسار -->
    <htmlpagefooter name="docFooter">
        <div style="text-align: left; font-size: 10px; font-weight: bold; padding-left: 5px;">
            {PAGENO}
        </div>
    </htmlpagefooter>

</body>
</html>