<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile ของ Sidaporn Pasee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Mali:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Mali', cursive, sans-serif;
            background-color: #fbf9f5;
        }

        /* กรอบหลักสไตล์เส้นสีเทียนนุ่มๆ */
        .crayon-box {
            background: #ffffff;
            border: 3px solid #44403c;
            border-radius: 28px 22px 30px 24px / 24px 30px 22px 28px;
            box-shadow: 6px 7px 0px #ede9fe;
        }

        /* กรอบรูปวาดสีเทียน */
        .crayon-drawing {
            background: #fffbeb;
            border: 3px solid #44403c;
            border-radius: 24px 28px 22px 26px / 26px 22px 28px 24px;
            box-shadow: 4px 4px 0px #fbcfe8;
        }

        /* ปุ่มสไตล์สีเทียน */
        .crayon-btn {
            border: 2.5px solid #44403c;
            border-radius: 14px 12px 16px 13px / 13px 16px 12px 14px;
            box-shadow: 3px 3px 0px #44403c;
            transition: transform 0.1s ease, box-shadow 0.1s ease;
        }
        .crayon-btn:active {
            transform: translate(2px, 2px);
            box-shadow: 1px 1px 0px #44403c;
        }

        /* ป้ายสีพาสเทล */
        .crayon-tag {
            border: 2px solid #44403c;
            border-radius: 12px 15px 11px 14px / 14px 11px 15px 12px;
        }
    </style>
</head>
<body class="min-h-screen text-stone-800 antialiased py-10 px-4 flex items-center justify-center">

    <main class="crayon-box w-full max-w-2xl overflow-hidden">
        <!-- แบนเนอร์สีพาสเทลเรียบๆ -->
        <div class="h-28 sm:h-32 bg-[#e0f2fe] border-b-[3px] border-dashed border-[#44403c] flex items-start justify-between p-4">

            <span class="ml-auto crayon-tag bg-[#fce7f3] text-stone-800 text-xs font-bold px-3 py-1">
                ไม่มีทักษะ · ไม่มีประสบการณ์
            </span>
        </div>

        <!-- เนื้อหาโปรไฟล์ -->
        <div class="px-6 sm:px-9 pb-9">
            <!-- รูปวาดสีเทียนเด็กผู้หญิงตัวสูงผมสั้นประบ่า (เวอร์ชันน่ารัก!) + ปุ่ม -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between -mt-16 sm:-mt-20 mb-6 gap-4">
                <div class="crayon-drawing self-center sm:self-auto w-36 h-44 sm:w-40 sm:h-48 p-1.5 overflow-hidden">
                    <svg viewBox="0 0 200 250" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <!-- ฟิลเตอร์สีเทียนแบบละเอียดอ่อน เส้นไม่เบี้ยวเละ -->
                            <filter id="soft-crayon" x="-5%" y="-5%" width="110%" height="110%">
                                <feTurbulence type="fractalNoise" baseFrequency="0.18" numOctaves="2" result="noise" />
                                <feDisplacementMap in="SourceGraphic" in2="noise" scale="1.15" xChannelSelector="R" yChannelSelector="G" />
                            </filter>
                        </defs>

                        <g filter="url(#soft-crayon)" stroke-linecap="round" stroke-linejoin="round">
                            <!-- เงาพื้นสีพาสเทลนุ่มๆ -->
                            <ellipse cx="95" cy="233" rx="44" ry="7" fill="#fde68a" />

                            <!-- ขีดวัดส่วนสูงน่ารักๆ ด้านขวา -->
                            <line x1="164" y1="36" x2="164" y2="232" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="4 4" />
                            <line x1="158" y1="36" x2="170" y2="36" stroke="#94a3b8" stroke-width="2" />
                            <line x1="160" y1="85" x2="168" y2="85" stroke="#cbd5e1" stroke-width="2" />
                            <line x1="160" y1="135" x2="168" y2="135" stroke="#cbd5e1" stroke-width="2" />
                            <line x1="160" y1="185" x2="168" y2="185" stroke="#cbd5e1" stroke-width="2" />


                           <!-- ผมด้านหลัง (ทรงเวนดี้ สไลซ์ไล่ระดับประบ่า ปลายพลิ้วมีเลเยอร์) -->
                            <path d="M60 66 C60 40 130 40 130 66
                                     C136 78 137 92 132 100
                                     C136 105 137 113 131 118
                                     C127 115 125 112 123 119
                                     C118 117 115 114 111 116
                                     L79 116
                                     C75 114 72 117 67 119
                                     C65 112 63 115 59 118
                                     C53 113 54 105 58 100
                                     C53 92 54 78 60 66 Z"
                                  fill="#57534e" stroke="#44403c" stroke-width="2.4" />

                                  <!-- ทรงเวนดี้: หน้าม้าซีทรูบางๆ + เลเยอร์สไลซ์โอบแก้มและปลายบ่า -->
                            <path d="M62 68 C61 39 129 39 128 68
                                     C124 58 118 54 112 62
                                     C108 55 103 54 99 63
                                     C96 54 92 54 89 63
                                     C85 54 80 55 76 62
                                     C70 54 65 58 62 68 Z"
                                  fill="#57534e" stroke="#44403c" stroke-width="2.3" />

                            <!-- เลเยอร์ชั้นบนสไลซ์โอบแก้ม (เอกลักษณ์ทรงเวนดี้) -->
                            <path d="M63 62 C56 74 58 88 67 95 C69 87 68 76 68 67 Z"
                                  fill="#57534e" stroke="#44403c" stroke-width="2.1" />
                            <path d="M127 62 C134 74 132 88 123 95 C121 87 122 76 122 67 Z"
                                  fill="#57534e" stroke="#44403c" stroke-width="2.1" />

                            <!-- เลเยอร์ชั้นล่างสไลซ์ยาวระบ่า -->
                            <path d="M61 84 C55 96 57 110 65 117 C68 109 67 98 66 89 Z"
                                  fill="#57534e" stroke="#44403c" stroke-width="2.1" />
                            <path d="M129 84 C135 96 133 110 125 117 C122 109 123 98 124 89 Z"
                                  fill="#57534e" stroke="#44403c" stroke-width="2.1" />

                            <!-- เส้นขีดเลเยอร์สีเทียนเบาๆ ให้ผมดูมีมิติพองสวย -->
                            <path d="M76 47 Q95 43 114 47" fill="none" stroke="#78716c" stroke-width="1.6" />


                            <!-- ขายาวเรียว (ตัวสูงสมส่วน) -->
                            <path d="M83 176 L81 224" stroke="#fed7aa" stroke-width="8.5" />
                            <path d="M83 176 L81 224" stroke="#44403c" stroke-width="2.2" fill="none" />
                            <path d="M107 176 L109 224" stroke="#fed7aa" stroke-width="8.5" />
                            <path d="M107 176 L109 224" stroke="#44403c" stroke-width="2.2" fill="none" />

                            <!-- ถุงเท้าขาวขอบพาสเทล -->
                            <path d="M81 214 L81 224" stroke="#ffffff" stroke-width="8.5" />
                            <path d="M109 214 L109 224" stroke="#ffffff" stroke-width="8.5" />

                            <!-- รองเท้าผ้าใบสีฟ้าพาสเทลน่ารัก -->
                            <path d="M70 227 C70 221 86 221 86 227 L86 232 L68 232 Z" fill="#bae6fd" stroke="#44403c" stroke-width="2.2" />
                            <line x1="68" y1="230" x2="86" y2="230" stroke="#ffffff" stroke-width="1.8" />
                            <path d="M104 227 C104 221 120 221 120 227 L122 232 L104 232 Z" fill="#bae6fd" stroke="#44403c" stroke-width="2.2" />
                            <line x1="104" y1="230" x2="122" y2="230" stroke="#ffffff" stroke-width="1.8" />

                            <!-- แขนซ้าย-ขวา (ท่าโบกมือน่ารักนิดๆ) -->
                            <path d="M72 116 C62 128 58 140 61 149" stroke="#fed7aa" stroke-width="7.5" fill="none" />
                            <path d="M72 116 C62 128 58 140 61 149" stroke="#44403c" stroke-width="2.2" fill="none" />
                            <circle cx="61" cy="150" r="4.2" fill="#ffedd5" stroke="#44403c" stroke-width="2" />

                            <path d="M118 116 C129 124 136 117 139 107" stroke="#fed7aa" stroke-width="7.5" fill="none" />
                            <path d="M118 116 C129 124 136 117 139 107" stroke="#44403c" stroke-width="2.2" fill="none" />
                            <circle cx="139" cy="106" r="4.2" fill="#ffedd5" stroke="#44403c" stroke-width="2" />

                            <!-- เสื้อยืดแขนสั้นสีขาวครีม -->
                            <path d="M72 110 L118 110 L122 126 L114 128 L112 146 L78 146 L76 128 L68 126 Z"
                                  fill="#ffffff" stroke="#44403c" stroke-width="2.3" />

                            <!-- ชุดเอี๊ยมกระโปรงสีชมพูพาสเทล -->
                            <path d="M77 124 L113 124 L116 146 L123 178 L67 178 L74 146 Z"
                                  fill="#fbcfe8" stroke="#44403c" stroke-width="2.4" />
                            <!-- สายเอี๊ยม + กระดุมเหลือง -->
                            <line x1="82" y1="110" x2="82" y2="125" stroke="#f9a8d4" stroke-width="5" />
                            <line x1="82" y1="110" x2="82" y2="125" stroke="#44403c" stroke-width="2" />
                            <line x1="108" y1="110" x2="108" y2="125" stroke="#f9a8d4" stroke-width="5" />
                            <line x1="108" y1="110" x2="108" y2="125" stroke="#44403c" stroke-width="2" />
                            <circle cx="82" cy="127" r="2.5" fill="#fef08a" stroke="#44403c" stroke-width="1.5" />
                            <circle cx="108" cy="127" r="2.5" fill="#fef08a" stroke="#44403c" stroke-width="1.5" />
                            <!-- กระเป๋าหน้าเอี๊ยม -->
                            <path d="M87 134 L103 134 L102 145 Q95 148 88 145 Z" fill="#fce7f3" stroke="#44403c" stroke-width="1.8" />

                            <!-- คอเรียว -->
                            <rect x="90" y="96" width="10" height="15" rx="4" fill="#fed7aa" stroke="#44403c" stroke-width="2.2" />

                            <!-- ใบหน้าน่ารักแก้มป่องนิดๆ -->
                            <path d="M67 66 C67 43 123 43 123 66 C123 88 111 99 95 99 C79 99 67 88 67 66 Z"
                                  fill="#ffedd5" stroke="#44403c" stroke-width="2.5" />

                            <!-- คิ้วโค้งละมุน -->
                            <path d="M77 65 Q82 62 87 65" fill="none" stroke="#44403c" stroke-width="1.8" />
                            <path d="M103 65 Q108 62 113 65" fill="none" stroke="#44403c" stroke-width="1.8" />

                            <!-- ดวงตากลมโตเป็นประกาย -->
                            <ellipse cx="82" cy="73" rx="4.2" ry="4.8" fill="#44403c" />
                            <circle cx="80.5" cy="71.2" r="1.6" fill="#ffffff" />
                            <circle cx="83.5" cy="74.5" r="0.8" fill="#ffffff" />

                            <ellipse cx="108" cy="73" rx="4.2" ry="4.8" fill="#44403c" />
                            <circle cx="106.5" cy="71.2" r="1.6" fill="#ffffff" />
                            <circle cx="109.5" cy="74.5" r="0.8" fill="#ffffff" />

                            <!-- แก้มชมพูพาสเทล + ขีดสีเทียนเล็กๆ -->
                            <ellipse cx="75" cy="81" rx="5.5" ry="3.2" fill="#fda4af" opacity="0.65" />
                            <ellipse cx="115" cy="81" rx="5.5" ry="3.2" fill="#fda4af" opacity="0.65" />

                            <!-- ปากยิ้มน่ารัก (ทรงแมวเหมียวนิดๆ) -->
                            <path d="M90 83 Q92.5 86 95 83 Q97.5 86 100 83" fill="none" stroke="#44403c" stroke-width="2" />

                            <!-- ผมหน้าม้าซีทรู + ปอยผมบ๊อบสั้นประบ่างุ้มเข้ากรอบหน้า -->
                            <path d="M64 68 C63 40 127 40 126 68 C122 57 115 53 108 61 C104 53 98 52 95 61 C91 52 85 53 81 61 C74 53 68 57 64 68 Z"
                                  fill="#57534e" stroke="#44403c" stroke-width="2.4" />
                            <!-- ปอยผมด้านข้างประบ่างุ้มเข้า -->
                            <path d="M65 62 C58 80 58 103 68 115 C71 103 70 84 68 70 Z"
                                  fill="#57534e" stroke="#44403c" stroke-width="2.3" />
                            <path d="M125 62 C132 80 132 103 122 115 C119 103 120 84 122 70 Z"
                                  fill="#57534e" stroke="#44403c" stroke-width="2.3" />

                            <!-- กิ๊บติดผมสีเหลือง-ฟ้าพาสเทล -->
                            <rect x="111" y="51" width="10" height="4" rx="2" transform="rotate(18 111 51)" fill="#fef08a" stroke="#44403c" stroke-width="1.5" />
                            <rect x="113" y="56" width="10" height="4" rx="2" transform="rotate(18 113 56)" fill="#bae6fd" stroke="#44403c" stroke-width="1.5" />
                        </g>
                    </svg>
                </div>

                <div class="flex flex-wrap items-center justify-center sm:justify-end gap-3 pt-2 sm:pt-0">
                    <button
                        type="button"
                        onclick="sendHelp()"
                        class="crayon-btn bg-[#fef08a] hover:bg-[#fde047] text-stone-800 text-sm font-bold px-4 py-2 cursor-pointer"
                    >
                        ส่งกำลังใจ
                    </button>
                    <button
                        type="button"
                        onclick="copyEmail()"
                        class="crayon-btn bg-[#f5f5f4] hover:bg-[#e7e5e4] text-stone-800 text-sm font-bold px-4 py-2 cursor-pointer"
                    >
                        อีเมล
                    </button>
                </div>
            </div>

            <!-- ชื่อและคำแนะนำตัว -->
            <div class="text-center sm:text-left space-y-2">
                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                    <h1 class="text-2xl sm:text-3xl font-bold text-stone-900">
                        Sidaporn Pasee
                    </h1>
                    <span class="crayon-tag inline-block self-center sm:self-auto bg-[#dcfce7] text-stone-800 text-xs font-bold px-3 py-0.5">
                        นักศึกษาปี 2 · มือใหม่หัดเขียนโค้ด
                    </span>
                </div>

                <p class="text-sm font-semibold text-stone-500">
                    สาขาวิศวกรรมซอฟต์แวร์ · มหาวิทยาลัยบูรพา, ประเทศไทย
                </p>

                <p class="crayon-tag bg-[#fafaf9] text-sm sm:text-base text-stone-700 leading-relaxed p-4 mt-3">
                    สวัสดีค่ะ หนูชื่อ "ไอออน" อยู่ปี 2 ตอนนี้ยัง งง ๆ กับชีวิตและโค้ดอยู่เลย ทักษะโปร ๆ ยังไม่มี ประสบการณ์ทำงานจริงเป็นศูนย์ วัน ๆ ตีอยู่แต่กับ chat GPT แล้วก็กิน แล้วก็นอนค่ะ อันนี้ css หนูให้แชททำให้ แต่ข้อความหนูเขียนเองนะ เก่งมั้ย:D
                </p>
            </div>

            <!-- สถานะแบบเด็กปี 2 -->
            <div class="grid grid-cols-3 gap-3 my-6 text-center">
                <div class="crayon-tag bg-[#fce7f3] p-3">
                    <div class="text-lg sm:text-xl font-bold text-stone-800">0</div>
                    <div class="text-xs font-semibold text-stone-600 mt-0.5">ประสบการณ์จริง</div>
                </div>
                <div class="crayon-tag bg-[#e0f2fe] p-3">
                    <div class="text-lg sm:text-xl font-bold text-stone-800">ไม่มี</div>
                    <div class="text-xs font-semibold text-stone-600 mt-0.5">ทักษะขั้นเทพ</div>
                </div>
                <div class="crayon-tag bg-[#fef9c3] p-3">
                    <div class="text-lg sm:text-xl font-bold text-stone-800">999+</div>
                    <div class="text-xs font-semibold text-stone-600 mt-0.5">บัคที่เคยเจอ</div>
                </div>
            </div>

            <!-- สิ่งที่ทำได้ตอนนี้ -->
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-stone-500 mb-3 text-center sm:text-left">
                    สิ่งที่พอทำได้ตอนนี้ (นิดหน่อยจริงๆ)
                </h2>
                <div class="flex flex-wrap justify-center sm:justify-start gap-2.5">
                    <span class="crayon-tag bg-[#fef9c3] text-stone-800 text-xs font-bold px-3.5 py-1.5">
                        พิมพ์ชื่อตัวเองได้
                    </span>
                    <span class="crayon-tag bg-[#fce7f3] text-stone-800 text-xs font-bold px-3.5 py-1.5">
                        ก๊อปวางโค้ดแล้วลุ้นเอา
                    </span>
                    <span class="crayon-tag bg-[#e0f2fe] text-stone-800 text-xs font-bold px-3.5 py-1.5">
                        นั่งมองหน้าจอเฉยๆ ตอน error
                    </span>
                    <span class="crayon-tag bg-[#dcfce7] text-stone-800 text-xs font-bold px-3.5 py-1.5">
                        กินมัทฉะสู้ชีวิต
                    </span>
                </div>
            </div>

            <!-- ข้อความตอบกลับเวลาจิ้มปุ่ม -->
            <p id="status-msg" class="mt-5 text-center sm:text-left text-xs sm:text-sm font-bold text-stone-600 min-h-[1.25rem]"></p>
        </div>
    </main>

    <script>
        let lastIndex = -1;

        function sendHelp() {
            const msg = document.getElementById('status-msg');
            const lines = [
                'เย้! ได้รับกำลังใจ 1 ดวงแล้ว!',
                'ขอบคุณค่ะ ตอนนี้ใจฟูขึ้น 0.5% แล้ว!',
                'ใครเก่งก็เข้ามา ช่วยหนูหน่อยนะคะ จะเดรสละ!',
                'รับทราบกำลังใจ! เดี๋ยวไปต้มมาม่ากินแล้วกลับมาสู้ต่อค่ะ',
                'กำลังใจมาแล้ว 1 แต่บัคยังอยู่ครบ 100 เลยค่ะ!',
                'ใจฟูมากค่ะ แต่ตอนนี้ขอไปนอนร้องไห้แป๊บนึงนะคะ',
                'ขอบคุณผู้ใจดี! ถ้ามีเฉลย Lab ด้วยจะกราบงามๆ เลยค่ะ',
                'หนูตั้งใจทำสุดฝีมือแล้วนะคะ อย่าหักคะแนนหนูเลยน้าาا',
                'ขอบคุณค่า หนูสัญญาว่าจะไม่แอบหลับในคาบ... ถ้าไม่จำเป็นจริงๆ ค่ะ'

        ];

        let nextIndex;
            do {
                nextIndex = Math.floor(Math.random() * lines.length);
            } while (nextIndex === lastIndex);

            lastIndex = nextIndex;
            msg.textContent = lines[nextIndex];
        }

        function copyEmail() {
            const email = 'sidaaonz1810@gmail.com';
            navigator.clipboard?.writeText(email);
            const msg = document.getElementById('status-msg');
            msg.textContent = 'ก๊อปอีเมล (' + email + ') ให้แล้วนะ แต่ไม่รู้จะตอบไวไหม';
        }
    </script>
</body>
</html>
