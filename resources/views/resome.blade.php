<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>امیر اسدی | توسعه‌دهنده وب</title>
    
    <!-- Tailwind CSS -->
    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    
    <!-- CSS شخصی -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-black">

    <!-- ===== HEADER ===== -->
<header class="w-full h-[85px] mt-5 fixed -top-5 bg-black/90 backdrop-blur-sm z-10 pt-5 reveal" id="header">
    <div class="max-w-9/12 flex mx-auto items-center justify-between text-nowrap">
        <img src="{{ asset('assets/img/logo.png') }}" alt="logo" class="hover:scale-105 transition-transform duration-300">
        
        <!-- دکمه همبرگری -->
        <div class="w-[60px] h-[40px] flex items-center justify-center lg:hidden cursor-pointer" onclick="hamberger_menu(this)">
            <svg class="size-8 fill-white hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                <path d="M380.2 58.3c5.7-6.7 4.9-16.8-1.9-22.5s-16.8-4.9-22.6 1.9L192 231.2 28.2 37.7c-5.7-6.7-15.8-7.6-22.5-1.9s-7.6 15.8-1.9 22.5L171 256 3.8 453.7c-5.7 6.7-4.9 16.8 1.9 22.6s16.8 4.9 22.5-1.9L192 280.8 355.8 474.3c5.7 6.7 15.8 7.6 22.6 1.9s7.6-15.8 1.9-22.6L213 256 380.2 58.3z"/>
            </svg>
            <svg class="size-10 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
                <path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z"/>
            </svg>
        </div>

        <!-- ===== منوی دسکتاپ با استایل جدید ===== -->
        <div class="w-[70%] flex items-center justify-end gap-8 p-2 max-lg:hidden" id="desktopMenu">
            <a class="nav-link-modern active" href="#header">صفحه اصلی</a>
            <a class="nav-link-modern" href="#darbare_man">درباره من</a>
            <a class="nav-link-modern" href="#khadamat">خدمات</a>
            <a class="nav-link-modern" href="#project">پروژه ها</a>
            <a class="nav-link-modern" href="#team">تیم ما</a>
            <a class="nav-link-modern" href="#tamas">تماس باما</a>
        </div>
    </div>

    <!-- ===== منوی موبایل ===== -->
    <div class="max-w-9/12 h-0 mx-auto flex flex-col overflow-hidden my-3 transition-all duration-500 gap-4 pl-5 items-end lg:hidden z-20 bg-black/95 backdrop-blur-sm" id="menu">
        <a class="nav-link-mobile active mt-5" href="#header">صفحه اصلی</a>
        <a class="nav-link-mobile" href="#darbare_man">درباره من</a>
        <a class="nav-link-mobile" href="#khadamat">خدمات</a>
        <a class="nav-link-mobile" href="#project">پروژه ها</a>
        <a class="nav-link-mobile" href="#team">تیم ها</a>
        <a class="nav-link-mobile" href="#tamas">تماس باما</a>
    </div>
    <div class="w-full h-[1px] bg-gradient-to-r from-transparent via-gray-700 to-transparent lg:hidden mt-0"></div>
</header>

    <!-- ===== MAIN ===== -->
    <main class="w-full">

        <!-- ===== HERO SECTION ===== -->
        <div class="max-w-9/12 mx-auto flex mt-5 justify-between items-center max-lg:flex-col max-lg:mt-25 reveal">
            <div class="w-[50%] flex flex-col gap-1 max-lg:text-center max-lg:w-full">
                <b class="text-white text-[25px]">سلام من</b>
                <b class="text-[60px] text-white text-nowrap max-sm:text-[45px] typing-text neon"></b>
                <b class="text-[#20c997] text-[25px] my-1 floating-slow">طراح سایت برای همه کسب و کار</b>
                <p class="text-white text-[18px]">توسعه‌دهنده وب با بیش از ۲ سال تجربه در طراحی و پیاده‌سازی وب‌سایت‌های مدرن و کاربردی. علاقه‌مند به ساخت تجربه‌های کاربری جذاب، توسعه راهکارهای بهینه و تبدیل ایده‌ها به محصولات دیجیتال حرفه‌ای.</p>
                <div class="w-[50%] h-[45px] flex gap-4 items-end max-lg:w-full max-lg:justify-center max-lg:mb-5">
                    <svg class="hover:mb-[3px] transition-all duration-300 hover:fill-[#20c997] fill-white size-5 rotate-hover" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                        <path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/>
                    </svg>
                    <svg class="hover:mb-[3px] transition-all duration-300 hover:fill-[#20c997] fill-white size-5 rotate-hover" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                        <path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/>
                    </svg>
                    <img class="hover:mb-[3px] transition-all duration-300 hover:bg-[#20c997] bg-white size-5 rounded-full rotate-hover" src="{{ asset('assets/img/Github-Logo-450x450.png') }}" alt="">
                    <svg class="hover:mb-[3px] transition-all duration-300 hover:fill-[#20c997] fill-white size-5 rotate-hover" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                        <path d="M290.7 477.3c-1.8-9.5-2.7-19.3-2.7-29.3c0-38.4 13.5-73.7 36.1-101.3l78.6 78.6c-31 26.9-69.5 45.4-112 52zm-32 2.7c-.9 0-1.8 0-2.7 0c-56.1 0-107.4-20.6-146.7-54.7L256 278.6 301.4 324C273.1 357.5 256 400.7 256 448c0 10.9 .9 21.6 2.7 32zM324 301.4L278.6 256 425.3 109.3C459.4 148.6 480 199.9 480 256c0 .9 0 1.8 0 2.7c-10.4-1.7-21.1-2.7-32-2.7c-47.3 0-90.5 17.1-124 45.4zm22.7 22.7C374.3 301.5 409.6 288 448 288c10 0 19.8 .9 29.3 2.7c-6.6 42.5-25.1 81-52 112l-78.6-78.6zM256 233.4L210.6 188C238.9 154.5 256 111.3 256 64c0-10.9-.9-21.6-2.7-32c.9 0 1.8 0 2.7 0c56.1 0 107.4 20.6 146.7 54.7L256 233.4zm-68.1-68.1L109.3 86.7c31-26.9 69.5-45.4 112-52C223.1 44.2 224 54 224 64c0 38.4-13.5 73.7-36.1 101.3zm-22.6 22.6C137.7 210.5 102.4 224 64 224c-10 0-19.8-.9-29.3-2.7c6.6-42.5 25.1-81 52-112l78.6 78.6zM32 253.3c10.4 1.7 21.1 2.7 32 2.7c47.3 0 90.5-17.1 124-45.4L233.4 256 86.7 402.7C52.6 363.4 32 312.1 32 256c0-.9 0-1.8 0-2.7zM256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                    </svg>
                    <svg class="hover:mb-[3px] transition-all duration-300 hover:fill-[#20c997] fill-white size-5 rotate-hover" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                        <path d="M56 32C25.1 32 0 57.1 0 88V256 424c0 30.9 25.1 56 56 56H196c68.5 0 124-55.5 124-124c0-48.9-28.3-91.1-69.3-111.3c23-22.5 37.3-53.9 37.3-88.7c0-68.5-55.5-124-124-124H56zM164 232H48V88c0-4.4 3.6-8 8-8H164c42 0 76 34 76 76s-34 76-76 76zM48 280H164h28 4c42 0 76 34 76 76s-34 76-76 76H56c-4.4 0-8-3.6-8-8V280z"/>
                    </svg>
                </div>
            </div>
            <div class="parallax">
                <img src="{{ asset('assets/img/file_00000000f6bc824696ab7d41d57f5de5.png') }}" class="w-[600px]" alt="">
            </div>
        </div>

        <!-- ===== ABOUT SECTION ===== -->
        <div class="w-full">
            <section class="max-w-9/12 flex flex-col items-center justify-center mx-auto mt-10">

                <div class="w-full flex items-center justify-center">
                    <div class="w-1 relative bg-white h-20 rounded-lg">
                        <div class="w-1.5 h-4 animateTop border-black border-y-4"></div>
                    </div>
                </div>

                <div class="w-full flex flex-col mt-20 items-center justify-center reveal" id="darbare_man">
                    <div class="flex items-center text-[#20c997] neon">درباره من</div>
                    <div class="title text-white text-nowrap">پیشرو در بازاریابی دیجیتال خلاق</div>
                    <div class="w-20 relative bg-[#20c997] h-1 rounded-lg mt-10">
                        <div class="w-4 h-1.5 animateLeft border-black border-x-4"></div>
                    </div>
                </div>

                <div class="w-full mt-10 flex flex-col md:flex-row items-center justify-center reveal stagger-children">
                    <div class="w-full md:w-6/12 flex gap-1 p-2">
                        <div class="spin-slow">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-8 fill-[#20c997]" viewBox="0 0 512 512">
                                <path d="M106.4 191.5c7.5-7.8 15.6-14.9 24.2-21.4L38.5 32l103.4 0 61.6 102.7c10.9-2.8 22.2-4.8 33.8-5.9l-68-113.3C163.5 5.9 153.1 0 141.9 0H24.6C11 0 0 11 0 24.6c0 4.8 1.4 9.6 4.1 13.6L106.4 191.5zm168.3-62.7c11.6 1 22.9 3 33.8 5.9L370.1 32l103.4 0L381.5 170.1c8.6 6.5 16.7 13.7 24.2 21.4L507.9 38.2c2.7-4 4.1-8.8 4.1-13.6C512 11 501 0 487.4 0H370.1c-11.2 0-21.7 5.9-27.4 15.5l-68 113.3zM256 192a144 144 0 1 1 0 288 144 144 0 1 1 0-288zm0 320a176 176 0 1 0 0-352 176 176 0 1 0 0 352zm38.8-229.5l-17.3-35.1c-8.8-17.8-34.2-17.8-43 0l-17.3 35.1-38.7 5.6c-19.7 2.9-27.5 27.1-13.3 40.9l28 27.3L186.5 395c-3.4 19.6 17.2 34.6 34.8 25.3L256 402.1l34.6 18.2c17.6 9.3 38.2-5.7 34.8-25.3l-6.6-38.6 28-27.3c14.2-13.9 6.4-38.1-13.3-40.9l-38.7-5.6zM244 300.5l12-24.3 12 24.3c3.5 7.1 10.3 12 18.1 13.1l26.8 3.9-19.4 18.9c-5.7 5.5-8.2 13.5-6.9 21.2l4.6 26.7-24-12.6c-7-3.7-15.3-3.7-22.3 0l-24 12.6 4.6-26.7c1.3-7.8-1.2-15.7-6.9-21.2l-19.4-18.9 26.8-3.9c7.8-1.1 14.6-6 18.1-13.1z"/>
                            </svg>
                        </div>
                        <div class="flex flex-col gap-2">
                            <div class="text-xl text-white py-1">مهارت</div>
                            <span class="w-13 h-[2px] bg-zinc-500 rounded-full"></span>
                            <div class="text-sm text-white text-[18px]">
                                من امیر اسدی هستم، توسعه‌دهنده وب با تمرکز بر **Laravel** و **PHP**. 
                                بیش از ۲ سال است که در زمینه طراحی و پیاده‌سازی وب‌سایت‌های پویا، فعالیت می‌کنم. 
                                به کدنویسی تمیز و بهینه‌سازی عملکرد وب‌سایت‌ها علاقه‌مندم. 
                                همیشه در حال یادگیری تکنولوژی‌های جدید هستم تا بتوانم بهترین راه‌حل‌ها را برای مشتریانم ارائه دهم.
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-6/12 flex flex-col gap-5">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <div class="text-white">php / laravel</div>
                                <div class="text-white counter-jump" data-target="90">90%</div>
                            </div>
                            <div class="bg-[#202225] w-full h-1 rounded-full">
                                <div class="bg-[#20c997] w-[90%] h-1 rounded-full skill-bar" data-width="90"></div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <div class="text-white">javascript</div>
                                <div class="text-white counter-jump" data-target="80">80%</div>
                            </div>
                            <div class="bg-[#202225] w-full h-1 rounded-full">
                                <div class="bg-[#20c997] w-[80%] h-1 rounded-full skill-bar" data-width="80"></div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <div class="text-white">taiwind / css</div>
                                <div class="text-white counter-jump" data-target="80">80%</div>
                            </div>
                            <div class="bg-[#202225] w-full h-1 rounded-full">
                                <div class="bg-[#20c997] w-[80%] h-1 rounded-full skill-bar" data-width="80"></div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <div class="text-white">HTML</div>
                                <div class="text-white counter-jump" data-target="90">90%</div>
                            </div>
                            <div class="bg-[#202225] w-full h-1 rounded-full">
                                <div class="bg-[#20c997] w-[90%] h-1 rounded-full skill-bar" data-width="90"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full h-[1px] bg-[#202225] mt-15"></div>

                <div class="my-10 flex flex-col md:flex-row items-center justify-center max-sm:gap-8 reveal">
                    <div class="w-full md:w-6/12 flex gap-1 p-2">
                        <div class="spin-slow">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-8 fill-[#20c997]" viewBox="0 0 448 512">
                                <path d="M224 48c-35.3 0-64 28.7-64 64v48H288V112c0-35.3-28.7-64-64-64zM48 160h64V112C112 50.1 162.1 0 224 0s112 50.1 112 112v48h64c26.5 0 48 21.5 48 48V416c0 53-43 96-96 96H96c-53 0-96-43-96-96V208c0-26.5 21.5-48 48-48zm96 152c-13.3 0-24 10.7-24 24s10.7 24 24 24H304c13.3 0 24-10.7 24-24s-10.7-24-24-24H144z"/>
                            </svg>
                        </div>
                        <div class="flex flex-col gap-3">
                            <div class="text-xl text-white py-1">گواهی تجربه</div>
                            <span class="w-13 h-[2px] bg-zinc-500 rounded-full"></span>
                            <div class="text-sm text-white text-[17px]">
                                تا به امروز نزدیک به **10 پروژه** موفق در حوزه‌های مختلف از جمله فروشگاه‌های اینترنتی، 
                                سیستم‌های مدیریت محتوا، پنل‌های مدیریتی و وب‌سایت‌های شخصی و وبسایت های اموزشی پیاده‌سازی کردیم. 
                                همیشه کیفیت، سرعت و امنیت برای ما اولویت دارد.
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-6/12 flex gap-x-3">
                        <div class="w-full flex gap-3">
                            <div class="w-full flex flex-col gap-2">
                                <div class="text-base text-white text-[17px]">گروه اصلی</div>
                                <div class="text-sm text-white text-[16px]">
                                    متخصص در توسعه وب با **Laravel** و **PHP**. 
                                    طراحی معماری تمیز، پایگاه داده بهینه و APIهای قدرتمند.
                                </div>
                            </div>
                            <div class="w-full flex flex-col gap-2">
                                <div class="text-base text-white text-[17px]">گروه اصلی</div>
                                <div class="text-sm text-white text-[16px]">
                                    همکاری با تیم‌های حرفه‌ای برای خلق وب‌سایت‌های مدرن، 
                                    مقیاس‌پذیر و کاربرپسند با استفاده از **Tailwind CSS** و **JavaScript**.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- ===== SERVICES SECTION ===== -->
        <div class="w-9/12 mx-auto mb-10">
            <div>
                <div class="h-20 w-1 bg-white relative overflow-hidden mx-auto my-15">
                    <div class="w-1 relative bg-white h-20 rounded-lg mb-15">
                        <div class="w-1.5 h-4 animateTop border-black border-y-4"></div>
                    </div>
                </div>

                <div id="khadamat" class="reveal">
                    <p class="text-[#04c37f] text-sm text-center font-bold neon">چه کاری انجام میدهیم؟</p>
                    <p class="text-3xl text-white font-bold text-center mt-2">خدمات ما</p>
                </div>

                <div class="w-[80px] h-1.5 bg-[#04c37f] relative overflow-hidden rounded-xl mx-auto my-15">
                    <span class="w-1.5 h-4 border-x-4 px-0.5 animateLeft"></span>
                </div>
            </div>

            <div class="w-full box_container mt-25 flex flex-col items-center justify-between gap-19 md:grid md:grid-cols-2 md:gap-x-10 lg:grid-cols-3">
                
                <div class="group h-[320px] w-full bg-[#111111] relative flex flex-col items-center z-0 service-card reveal sparkle">
                    <div class="absolute mx-auto rounded-full border-4 border-[#111111] p-6 bg -top-10 z-3 bg-black group-hover:bg-[#04c37f] transition duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 spin-slow" viewBox="0 0 512 512">
                            <path fill="white" d="M304 0H288V16 72 88h16 32c8.8 0 16 7.2 16 16s-7.2 16-16 16H304 288v16 56 16h16 48c0 26.5 21.5 48 48 48s48-21.5 48-48h48 16V192 16 0H496 304zm16 56V32H480V176H432 416v16 16c0 8.8-7.2 16-16 16s-16-7.2-16-16V192 176H368 320V152h16c26.5 0 48-21.5 48-48s-21.5-48-48-48H320zM16 64H0V80 288 496v16H16 224 432h16V496 288 272H432 352 336v16 32c0 8.8-7.2 16-16 16s-16-7.2-16-16V288 272H288 240V80 64H224 16zM208 96V272H176V256c0-26.5-21.5-48-48-48s-48 21.5-48 48v16H32V96H208zM96 304h16V288 256c0-8.8 7.2-16 16-16s16 7.2 16 16v32 16h16 48v32H192c-26.5 0-48 21.5-48 48s21.5 48 48 48h16v48H32V304H96zM240 416V400H224 192c-8.8 0-16-7.2-16-16s7.2-16 16-16h32 16V352 304h32v16c0 26.5 21.5 48 48 48s48-21.5 48-48V304h48V480H240V416z"/>
                        </svg>
                    </div>
                    <p class="text-white text-lg mt-15 font-bold mb-5 group-hover:text-[#04c37f] text-[18px] duration-500">توسعه وب با laravel</p>
                    <p class="text-white text-[20px] text-center w-8/10 leading-10">
                        طراحی و پیاده‌سازی وب‌سایت‌های پویا، فروشگاه‌های اینترنتی و 
                        پنل‌های مدیریتی با استفاده از فریم‌ورک قدرتمند **Laravel** و معماری MVC.
                    </p>
                  
                </div>

                <div class="group h-[320px] w-full bg-[#111111] relative flex flex-col items-center z-0 service-card reveal sparkle">
                    <div class="absolute mx-auto rounded-full border-4 border-[#111111] p-6 bg -top-10 z-3 bg-black group-hover:bg-[#04c37f] transition duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 spin-slow" viewBox="0 0 512 512">
                            <path fill="white" d="M304 0H288V16 72 88h16 32c8.8 0 16 7.2 16 16s-7.2 16-16 16H304 288v16 56 16h16 48c0 26.5 21.5 48 48 48s48-21.5 48-48h48 16V192 16 0H496 304zm16 56V32H480V176H432 416v16 16c0 8.8-7.2 16-16 16s-16-7.2-16-16V192 176H368 320V152h16c26.5 0 48-21.5 48-48s-21.5-48-48-48H320zM16 64H0V80 288 496v16H16 224 432h16V496 288 272H432 352 336v16 32c0 8.8-7.2 16-16 16s-16-7.2-16-16V288 272H288 240V80 64H224 16zM208 96V272H176V256c0-26.5-21.5-48-48-48s-48 21.5-48 48v16H32V96H208zM96 304h16V288 256c0-8.8 7.2-16 16-16s16 7.2 16 16v32 16h16 48v32H192c-26.5 0-48 21.5-48 48s21.5 48 48 48h16v48H32V304H96zM240 416V400H224 192c-8.8 0-16-7.2-16-16s7.2-16 16-16h32 16V352 304h32v16c0 26.5 21.5 48 48 48s48-21.5 48-48V304h48V480H240V416z"/>
                        </svg>
                    </div>
                    <p class="text-white text-lg mt-15 font-bold mb-5 group-hover:text-[#04c37f] text-[18px] duration-500">طراحی UI/UX با Tailwind</p>
                    <p class="text-white text-[20px] text-center w-8/10 text-[#8987a3] leading-10">
                        طراحی رابط‌های کاربری مدرن، واکنش‌گرا و جذاب با **Tailwind CSS** و **CSS3**. بهینه‌سازی تجربه کاربری و افزایش نرخ تعامل.
                    </p>
                  
                </div>

                <div class="group h-[320px] w-full bg-[#111111] relative flex flex-col items-center z-0 service-card reveal sparkle">
                    <div class="absolute mx-auto rounded-full border-4 border-[#111111] p-6 bg -top-10 z-3 bg-black group-hover:bg-[#04c37f] transition duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 spin-slow" viewBox="0 0 512 512">
                            <path fill="white" d="M304 0H288V16 72 88h16 32c8.8 0 16 7.2 16 16s-7.2 16-16 16H304 288v16 56 16h16 48c0 26.5 21.5 48 48 48s48-21.5 48-48h48 16V192 16 0H496 304zm16 56V32H480V176H432 416v16 16c0 8.8-7.2 16-16 16s-16-7.2-16-16V192 176H368 320V152h16c26.5 0 48-21.5 48-48s-21.5-48-48-48H320zM16 64H0V80 288 496v16H16 224 432h16V496 288 272H432 352 336v16 32c0 8.8-7.2 16-16 16s-16-7.2-16-16V288 272H288 240V80 64H224 16zM208 96V272H176V256c0-26.5-21.5-48-48-48s-48 21.5-48 48v16H32V96H208zM96 304h16V288 256c0-8.8 7.2-16 16-16s16 7.2 16 16v32 16h16 48v32H192c-26.5 0-48 21.5-48 48s21.5 48 48 48h16v48H32V304H96zM240 416V400H224 192c-8.8 0-16-7.2-16-16s7.2-16 16-16h32 16V352 304h32v16c0 26.5 21.5 48 48 48s48-21.5 48-48V304h48V480H240V416z"/>
                        </svg>
                    </div>
                    <p class="text-white text-lg mt-15 font-bold mb-5 group-hover:text-[#04c37f] text-[18px] duration-500">برنامه‌نویسی فرانت‌اند</p>
                    <p class="text-white text-[20px] text-center w-8/10 text-[#8987a3] leading-10">
                        توسعه تعاملات پویا، انیمیشن‌ها و منطق سمت کاربر با **JavaScript (ES6+)**، **jQuery** و **AJAX** برای وب‌سایت‌های سریع و روان.
                    </p>
                  
                </div>

                <div class="group h-[320px] w-full bg-[#111111] relative flex flex-col items-center z-0 service-card reveal sparkle">
                    <div class="absolute mx-auto rounded-full border-4 border-[#111111] p-6 bg -top-10 z-3 bg-black group-hover:bg-[#04c37f] transition duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 spin-slow" viewBox="0 0 512 512">
                            <path fill="white" d="M304 0H288V16 72 88h16 32c8.8 0 16 7.2 16 16s-7.2 16-16 16H304 288v16 56 16h16 48c0 26.5 21.5 48 48 48s48-21.5 48-48h48 16V192 16 0H496 304zm16 56V32H480V176H432 416v16 16c0 8.8-7.2 16-16 16s-16-7.2-16-16V192 176H368 320V152h16c26.5 0 48-21.5 48-48s-21.5-48-48-48H320zM16 64H0V80 288 496v16H16 224 432h16V496 288 272H432 352 336v16 32c0 8.8-7.2 16-16 16s-16-7.2-16-16V288 272H288 240V80 64H224 16zM208 96V272H176V256c0-26.5-21.5-48-48-48s-48 21.5-48 48v16H32V96H208zM96 304h16V288 256c0-8.8 7.2-16 16-16s16 7.2 16 16v32 16h16 48v32H192c-26.5 0-48 21.5-48 48s21.5 48 48 48h16v48H32V304H96zM240 416V400H224 192c-8.8 0-16-7.2-16-16s7.2-16 16-16h32 16V352 304h32v16c0 26.5 21.5 48 48 48s48-21.5 48-48V304h48V480H240V416z"/>
                        </svg>
                    </div>
                    <p class="text-white text-lg mt-15 font-bold mb-5 group-hover:text-[#04c37f] text-[18px] duration-500">طراحی API و پنل مدیریت</p>
                    <p class="text-white text-[20px] text-center w-8/10 text-[#8987a3] leading-10">
                        ساخت **RESTful API**های امن و قدرتمند با Laravel، و طراحی پنل‌های مدیریتی سفارشی برای کنترل کامل وب‌سایت.
                    </p>
                  
                </div>

                <div class="group h-[320px] w-full bg-[#111111] relative flex flex-col items-center z-0 service-card reveal sparkle">
                    <div class="absolute mx-auto rounded-full border-4 border-[#111111] p-6 bg -top-10 z-3 bg-black group-hover:bg-[#04c37f] transition duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 spin-slow" viewBox="0 0 512 512">
                            <path fill="white" d="M304 0H288V16 72 88h16 32c8.8 0 16 7.2 16 16s-7.2 16-16 16H304 288v16 56 16h16 48c0 26.5 21.5 48 48 48s48-21.5 48-48h48 16V192 16 0H496 304zm16 56V32H480V176H432 416v16 16c0 8.8-7.2 16-16 16s-16-7.2-16-16V192 176H368 320V152h16c26.5 0 48-21.5 48-48s-21.5-48-48-48H320zM16 64H0V80 288 496v16H16 224 432h16V496 288 272H432 352 336v16 32c0 8.8-7.2 16-16 16s-16-7.2-16-16V288 272H288 240V80 64H224 16zM208 96V272H176V256c0-26.5-21.5-48-48-48s-48 21.5-48 48v16H32V96H208zM96 304h16V288 256c0-8.8 7.2-16 16-16s16 7.2 16 16v32 16h16 48v32H192c-26.5 0-48 21.5-48 48s21.5 48 48 48h16v48H32V304H96zM240 416V400H224 192c-8.8 0-16-7.2-16-16s7.2-16 16-16h32 16V352 304h32v16c0 26.5 21.5 48 48 48s48-21.5 48-48V304h48V480H240V416z"/>
                        </svg>
                    </div>
                    <p class="text-white text-lg mt-15 font-bold mb-5 group-hover:text-[#04c37f] text-[18px] duration-500">بهینه‌سازی و امنیت</p>
                    <p class="text-white text-[20px] text-center w-8/10 text-[#8987a3] leading-10">
                        بهینه‌سازی سرعت بارگذاری، سئو فنی، امنیت در برابر حملات رایج و پیاده‌سازی بهترین روش‌های برنامه‌نویسی امن.
                    </p>
                    
                </div>

                <div class="group h-[320px]  w-full bg-[#111111] relative flex flex-col items-center z-0 service-card reveal sparkle">
                    <div class="absolute mx-auto rounded-full border-4 border-[#111111] p-6 bg -top-10 z-3 bg-black group-hover:bg-[#04c37f] transition duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 spin-slow" viewBox="0 0 512 512">
                            <path fill="white" d="M304 0H288V16 72 88h16 32c8.8 0 16 7.2 16 16s-7.2 16-16 16H304 288v16 56 16h16 48c0 26.5 21.5 48 48 48s48-21.5 48-48h48 16V192 16 0H496 304zm16 56V32H480V176H432 416v16 16c0 8.8-7.2 16-16 16s-16-7.2-16-16V192 176H368 320V152h16c26.5 0 48-21.5 48-48s-21.5-48-48-48H320zM16 64H0V80 288 496v16H16 224 432h16V496 288 272H432 352 336v16 32c0 8.8-7.2 16-16 16s-16-7.2-16-16V288 272H288 240V80 64H224 16zM208 96V272H176V256c0-26.5-21.5-48-48-48s-48 21.5-48 48v16H32V96H208zM96 304h16V288 256c0-8.8 7.2-16 16-16s16 7.2 16 16v32 16h16 48v32H192c-26.5 0-48 21.5-48 48s21.5 48 48 48h16v48H32V304H96zM240 416V400H224 192c-8.8 0-16-7.2-16-16s7.2-16 16-16h32 16V352 304h32v16c0 26.5 21.5 48 48 48s48-21.5 48-48V304h48V480H240V416z"/>
                        </svg>
                    </div>
                    <p class="text-white text-lg mt-15 font-bold mb-5 group-hover:text-[#04c37f] text-[18px] duration-500">مشاوره و پشتیبانی</p>
                    <p class="text-white text-[20px] text-center w-8/10 text-[#8987a3] leading-10">
                        ارائه مشاوره فنی در انتخاب تکنولوژی مناسب، عیب‌یابی، رفع باگ و پشتیبانی ۲۴/۷ از پروژه‌های شما.
                    </p>
                   
                </div>
            </div>
        </div>

        <!-- ===== PROJECTS SECTION ===== -->
        <div class='w-full bg-black'>
            <div class="w-full flex items-center justify-center">
                <div class="w-1 relative bg-white h-20 rounded-lg mb-15">
                    <div class="w-1.5 h-4 animateTop border-black border-y-4"></div>
                </div>
            </div>

            <div class='w-10/12 mx-auto flex justify-center items-center mb-10 reveal'>
                <div class='flex flex-col gap-2 text-center items-center p-2'>
                    <span class='text-[#04C37F] text-13px neon'>پروژه های تکمیل شده ما</span>
                    <span class='text-4xl font-bold mb-10 text-[#FFFFFF]' id="project">نمونه کار ها</span>
                    <div class="w-20 relative bg-[#20c997] h-1 rounded-lg mt-10">
                        <div class="w-4 h-1.5 animateLeft border-black border-x-4"></div>
                    </div>
                </div>
            </div>

            <div class='max-w-full min-w-full py-1 flex gap-8 overflow-x-scroll ' style="scrollbar-width:none;">
                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://caffegreen.com" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/caffegreen.png')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>سایت کافه گرین</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>منو خدمات انلاین و منوی دیجیتال</span>
                    </div>
                </div>
                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://taskbonab.ir" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/taskup.png')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>سایت دانشگاه بناب</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>سامانه ارتباط دانشجوبان و استید</span>
                    </div>
                </div>
                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://technoneon.com" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/technoneon.png')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>سایت دنیای تکنولوژی</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>دنیای کامپیوتر و گیمینگ</span>
                    </div>
                </div>

                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://mrshimy.ir" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/mrsimy.png')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>سایت مستر شیمی</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>سایت تخصصی اموزش شیمی</span>
                    </div>
                </div>

               

                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://rinteach.ir" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/rinTeach.png')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>رین تیچ</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>خدمات تخصصی ویژه اموزشگاه</span>
                    </div>
                </div>
                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://vafadarteb.com" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/vafadarteb.webp')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>سایت تجهیزات پزشکی وفادار</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>سایت فروشگاهی وفادار طب</span>
                    </div>
                </div>
                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://baskoolderakhti.ir" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/Screenshot (26).png')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>سایت تجهیزات ترازوی درختی</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>قروشگاه تعمیرات و انواع ترازوی درختی</span>
                    </div>
                </div>
                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://mrolyafam.ir/sattari-gold/public" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/sattarigold.png')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>سایت طلای ستاری</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>فروشگاه خرید و فروش طلا و نمایش اطلاعات بازار</span>
                    </div>
                </div>
                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://shahrpashm.com" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/shahrpashm.png')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>سایت شهر پشم</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>فروشگاه خرید و فروش و دسته بندی پشم</span>
                    </div>
                </div>
                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://tababook.ir" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/tababook.png')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>سایت طبا بوک</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>سایت تخصصی چاپخانه و سفارش انلاین</span>
                    </div>
                </div>
                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://sinthomme.com" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/sinthomme (2).png')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>سینثام</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>سایت تخصصی روان شناسی</span>
                    </div>
                </div>
                <div class='parent_element lg:min-w-90 lg:max-w-90 lg:min-h-100 lg:max-h-100 md:min-w-124 md:max-w-124 md:min-h-138 md:max-h-138 min-w-74 max-w-74 min-h-82 max-h-82 relative'>
                    <a href="https://rinso.ir" class='absolute'>
                        <img class='image_child_element  duration-200 transition-all' src="{{asset('assets/img/ringa.webp')}}" alt="img">
                    </a>
                    <div class='span_child_element absolute lg:max-w-11/12 md:w-9/12 w-10/12 bg-black flex flex-col lg:py-[11px] md:py-[31px] py-[13.5px] gap-4 z-2 lg:top-74 md:top-102 top-55'>
                        <span class='mt-5 mr-10 text-xl text-[#FFFFFF] font-bold z-3'>سایت رینسو</span>
                        <span class='element_text transition-all duration-200 delay-100 mr-10 text-sm text-[#04C37F] font-bold z-3'>پلتفرم چند منظوره برای کسب و کار ها</span>
                    </div>
                </div>

              
            </div>

            <div class='w-10/12 mx-auto flex justify-center items-center mt-13 gap-3'>
                <div class='p-2 cursor-pointer flex justify-center items-center bg-black hover:bg-[#04C37F] rounded-full transition-all duration-400 pulse'>
                    <svg class='size-4 fill-white' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                        <path d="M445.5 261.8c1.6-1.5 2.5-3.6 2.5-5.8s-.9-4.3-2.5-5.8l-192-184c-3.2-3.1-8.3-2.9-11.3 .2s-2.9 8.3 .2 11.3L420.1 248 8 248c-4.4 0-8 3.6-8 8s3.6 8 8 8l412.1 0L242.5 434.2c-3.2 3.1-3.3 8.1-.2 11.3s8.1 3.3 11.3 .2l192-184z"/>
                    </svg>
                </div>
                <div class='p-2 cursor-pointer flex justify-center items-center bg-black hover:bg-[#04C37F] rounded-full transition-all duration-400 pulse'>
                    <svg class='size-4 fill-white' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                        <path d="M2.5 250.2C.9 251.7 0 253.8 0 256s.9 4.3 2.5 5.8l192 184c3.2 3.1 8.3 3 11.3-.2s2.9-8.3-.2-11.3L27.9 264 440 264c4.4 0 8-3.6 8-8s-3.6-8-8-8L27.9 248 205.5 77.8c3.2-3.1 3.3-8.1 .2-11.3s-8.1-3.3-11.3-.2l-192 184z"/>
                    </svg>
                </div>
            </div>
        </div>

    
        <div class="mx-auto w-1 relative bg-white h-20 rounded-lg ">
                    <div class="w-1.5 h-4 animateTop border-black border-y-4"></div>
                </div>


<section class="w-full flex justify-center bg-black py-10 md:py-20 reveal" id="team">
    
    <div class="w-11/12 md:w-10/12 lg:w-9/12 mx-auto flex flex-col items-center gap-8 md:gap-12">

        <!-- ===== عنوان ===== -->
        <div class="w-full flex flex-col items-center text-center">
            <span class="text-[#04c37f] font-bold neon text-xs md:text-sm lg:text-base">با کارشناسان ما ملاقات کنید</span>
            <h2 class="text-white font-bold text-2xl md:text-4xl lg:text-5xl mt-2">تیم ما</h2>
            <div class="w-16 md:w-20 h-1 bg-[#04c37f] rounded-full mt-3 md:mt-4 relative overflow-hidden">
                <span class="w-4 h-1.5 animateLeft border-black border-x-4"></span>
            </div>
            <p class="text-gray-400 mt-3 md:mt-4 max-w-2xl text-xs md:text-sm lg:text-base px-2">
                تیمی متخصص و حرفه‌ای در کنار شماست تا بهترین تجربه را برای شما رقم بزنیم
            </p>
        </div>

        <!-- ===== کارت‌های تیم - اسکرول افقی با عرض ثابت ===== -->
        <div class="w-full overflow-x-auto overflow-y-hidden pb-4" style="scrollbar-width: none;">
            
            <style>
                .team-scroll::-webkit-scrollbar {
                    height: 6px;
                }
                .team-scroll::-webkit-scrollbar-track {
                    background: #1a1a1a;
                    border-radius: 10px;
                }
                .team-scroll::-webkit-scrollbar-thumb {
                    background: #04c37f;
                    border-radius: 10px;
                }
                .team-scroll::-webkit-scrollbar-thumb:hover {
                    background: #20c997;
                }
                
                /* عرض ثابت برای کارت‌ها */
                .team-card {
                    min-width: 220px;
                    max-width: 220px;
                    flex-shrink: 0;
                }
                
                @media (min-width: 640px) {
                    .team-card {
                        min-width: 240px;
                        max-width: 240px;
                    }
                }
                
                @media (min-width: 768px) {
                    .team-card {
                        min-width: 260px;
                        max-width: 260px;
                    }
                }
                
                @media (min-width: 1024px) {
                    .team-card {
                        min-width: 280px;
                        max-width: 280px;
                    }
                }
            </style>

            <!-- ===== اصلاح اصلی اینجا ===== -->
            <!-- حذف justify-center و اضافه کردن w-max و justify-start -->
            <div class="team-scroll flex gap-4 md:gap-6 w-max min-w-full justify-start p-5">

                <!-- ===== عضو ۱ ===== -->
                <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/17958490896806411292025015088745.jpg')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>

                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">محمد منتظمی</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس فول استک و مشاوره کسب وکار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>

                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- ===== عضو ۲ ===== -->
                <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/sc_94834951775744 (1).jpg')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>
                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">محمد افتخاری</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس فول استک و مشاوره کسب وکار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>
                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- ===== عضو ۳ ===== -->
                <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/17958483660217319087045062697197.jpg')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>
                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">محمد رضا علیافام</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس فول استک و مشاوره کسب وکار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>
                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>


                <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/1776606605125.jpg')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>
                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">رضا فتح زاده</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس در فرانت  اند و مشاوره کسب و کار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>
                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- ===== عضو ۴ ===== -->
               
                

                <!-- ===== عضو ۶ ===== -->
                <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/sc_94958448503233.jpg')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>
                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">امیر رحمتی</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس فول استک و مشاوره کسب وکار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>
                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>
                <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/sc_93834999843844.jpg')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>
                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">ایلار خداقلی پور</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس فول استک و مشاوره کسب وکار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>
                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>
                <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/sc_94871137060987.jpg')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>
                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">مهدی بندلی</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس در فرانت  اند و مشاوره کسب و کار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>
                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>
                 <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/sc_94851280276271.jpg')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>
                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">سروین نصیری</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس فول استک و مشاوره کسب وکار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>
                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>
                
                <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/sc_94987795467596.jpg')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>
                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">فائزه علی عسگری</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس فول استک و مشاوره کسب وکار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>
                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>
                <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/sc_94928007452216.jpg')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>
                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">سبحان علیزاده</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس در فرانت  اند و مشاوره کسب و کار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>
                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>
                <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/sc_95009169277466.jpg')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>
                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">حسین ابیاری</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس فول استک و مشاوره کسب وکار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>
                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- ===== عضو ۷ ===== -->
                <div class="team-card group bg-gradient-to-b from-[#1a1a1a] to-[#0d0d0d] rounded-xl md:rounded-2xl p-4 md:p-6 text-center hover:scale-[1.02] md:hover:scale-105 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.15)] border border-white/5 hover:border-[#04c37f]/30">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.3)]">
                        <img src="{{asset('assets/img/najafi.webp')}}" alt="عضو تیم" class="w-full h-full object-cover  transition-all duration-500 group-hover:scale-110">
                    </div>
                    <h3 class="text-white text-sm sm:text-base md:text-lg font-bold mt-3 md:mt-4 group-hover:text-[#04c37f] transition-colors duration-300">معصومه نجفی</h3>
                    <span class="text-[#04c37f] text-xs sm:text-sm font-semibold block mt-1">برنامه نویس در فرانت  اند و مشاوره کسب و کار</span>
                    <div class="w-8 md:w-12 h-0.5 bg-[#04c37f]/30 mx-auto my-3 md:my-4 group-hover:w-12 md:group-hover:w-20 transition-all duration-500"></div>
                    <div class="flex justify-center items-center gap-1.5 sm:gap-2 flex-wrap">
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="w-3 sm:w-3.5 fill-white"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-3 sm:w-3.5 fill-white"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="w-3 sm:w-3.5 fill-white"><path d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3.3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5.3-6.2 2.3zm44.2-1.7c-2.9.7-4.9 2.6-4.6 4.9.3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3.7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3.3 2.9 2.3 3.9 1.6 1 3.6.7 4.3-.7.7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3.7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3.7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z"/></svg>
                        </a>
                        <a href="#" class="w-7 h-7 sm:w-8 sm:h-8 bg-[#222] rounded-full flex items-center justify-center hover:bg-[#04c37f] transition-all duration-300 hover:scale-110 hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="w-3 sm:w-3.5 fill-white"><path d="M232 237.2c31.8-15.2 48.4-38.2 48.4-74 0-70.6-52.6-87.8-113.3-87.8H0v354.4h171.8c64.4 0 124.9-30.9 124.9-102.9 0-44.5-21.1-77.4-64.7-89.7zM77.9 135.9H151c28.1 0 53.4 7.9 53.4 40.5 0 30.1-19.7 42.2-47.5 42.2h-79v-82.7zm83.3 233.7H77.9V272h84.9c34.3 0 56 14.3 56 50.6 0 35.8-25.9 47-57.6 47zm358.5-240.7H376V94h143.7v34.9zM576 305.2c0-75.9-44.4-139.2-124.9-139.2-78.2 0-131.3 58.8-131.3 135.8 0 79.9 50.3 134.7 131.3 134.7 61.3 0 101-27.6 120.1-86.3H509c-6.7 21.9-34.3 33.5-55.7 33.5-41.3 0-63-24.2-63-65.3h185.1c.3-4.2.6-8.7.6-13.2zM390.4 274c2.3-33.7 24.7-54.8 58.5-54.8 35.4 0 53.2 20.8 56.2 54.8H390.4z"/></svg>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ===== TEAM TESTIMONIALS ===== -->
<section class="w-full bg-black md:py-24 reveal" id="comments">
     <div class="mx-auto w-1 relative mb-20 bg-white h-20 rounded-lg ">
                    <div class="w-1.5 h-4 animateTop border-black border-y-4"></div>
                </div>
    <div class="w-11/12 md:w-10/12 lg:w-9/12 mx-auto flex flex-col items-center gap-10 md:gap-14">

        <!-- عنوان -->
        <div class="w-full flex flex-col items-center text-center">
            <span class="text-[#04c37f] font-bold neon text-xs md:text-sm lg:text-base">نظرات همکاران و مشتریان</span>
            <h2 class="text-white font-bold text-2xl md:text-4xl lg:text-5xl mt-2">آن‌ها درباره ما می‌گویند</h2>
            <div class="w-16 md:w-20 h-1 bg-[#04c37f] rounded-full mt-3 md:mt-4 relative overflow-hidden">
                <span class="w-4 h-1.5 animateLeft border-black border-x-4"></span>
            </div>
            <p class="text-gray-400 mt-3 md:mt-4 max-w-2xl text-xs md:text-sm lg:text-base px-2">
                نظرات همکاران و مشتریانی که با ما همکاری داشته‌اند
            </p>
        </div>

        <!-- ===== کارت‌های نظرات - افقی با اسکرول ===== -->
        <div class="w-full relative">
            <!-- دکمه چپ -->
            <button onclick="scrollTestimonials('left')" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 p-2 md:p-3 rounded-full bg-[#1a1a1a]/80 backdrop-blur-sm border border-white/10 hover:border-[#04c37f] hover:bg-[#04c37f]/20 transition-all duration-300 group hidden md:flex">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-white group-hover:text-[#04c37f] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <!-- دکمه راست -->
            <button onclick="scrollTestimonials('right')" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 p-2 md:p-3 rounded-full bg-[#1a1a1a]/80 backdrop-blur-sm border border-white/10 hover:border-[#04c37f] hover:bg-[#04c37f]/20 transition-all duration-300 group hidden md:flex">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-white group-hover:text-[#04c37f] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <div class="w-full overflow-x-auto overflow-y-hidden pb-4" style="scrollbar-width:none;">
                <!-- اسکرول‌بار سفارشی برای Webkit -->
                <style>
                    .testimonial-scroll::-webkit-scrollbar {
                        height: 6px;
                    }
                    .testimonial-scroll::-webkit-scrollbar-track {
                        background: #1a1a1a;
                        border-radius: 10px;
                    }
                    .testimonial-scroll::-webkit-scrollbar-thumb {
                        background: #04c37f;
                        border-radius: 10px;
                    }
                    .testimonial-scroll::-webkit-scrollbar-thumb:hover {
                        background: #03a86a;
                    }
                </style>
                
                <div id="testimonialContainer" class="testimonial-scroll flex flex-nowrap gap-5 md:gap-6 w-max min-w-full" style="scrollbar-width:none;">

                    <!-- ===== نظر ۱ ===== -->
                    <div class="group w-[280px] sm:w-[300px] md:w-[380px] lg:w-[420px] flex-shrink-0 bg-gradient-to-br from-[#1a1a1a] to-[#0d0d0d] rounded-2xl p-6 md:p-8 border border-white/5 hover:border-[#04c37f]/40 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.1)] scroll-snap-align-start">
                        <div class="flex flex-col items-center text-center gap-4">
                            <!-- عکس -->
                            <div class="flex-shrink-0">
                                <div class="w-20 h-20 md:w-24 md:h-24 rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.2)]">
                                    <img src="{{asset('assets/img/4 (3).png')}}" alt="نظر دهنده" class="w-full h-full object-cover  transition-all duration-500">
                                </div>
                            </div>
                            
                            <!-- محتوای نظر -->
                            <div class="flex-1">
                                <div class="relative">
                                    <svg class="w-8 h-8 text-[#04c37f]/20 absolute -top-2 right-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                    </svg>
                                    <p class="text-gray-300 text-sm md:text-base leading-relaxed px-2 pt-2 line-clamp-4">
                                        "با تیم امیر اسدی کار کردم و واقعاً تحت تأثیر professionalism و کیفیت کارشون قرار گرفتم. پروژه دقیقاً طبق زمان‌بندی تحویل داده شد و از جزئیات به خوبی مراقبت شده بود."
                                    </p>
                                </div>

                                <!-- امتیاز -->
                                <div class="flex justify-center gap-1 my-3 text-[#04c37f] text-lg">
                                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                                </div>

                                <!-- نام و سمت -->
                                <h4 class="text-white font-bold text-base md:text-lg group-hover:text-[#04c37f] transition-colors duration-300">مهدی رضایی</h4>
                                <span class="text-[#04c37f] text-xs md:text-sm">مدیر عامل شرکت دیجیتال</span>
                            </div>
                        </div>
                    </div>

                    <!-- ===== نظر ۲ ===== -->
                    <div class="group w-[280px] sm:w-[300px] md:w-[380px] lg:w-[420px] flex-shrink-0 bg-gradient-to-br from-[#1a1a1a] to-[#0d0d0d] rounded-2xl p-6 md:p-8 border border-white/5 hover:border-[#04c37f]/40 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.1)] scroll-snap-align-start">
                        <div class="flex flex-col items-center text-center gap-4">
                            <div class="flex-shrink-0">
                                <div class="w-20 h-20 md:w-24 md:h-24 rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.2)]">
                                    <img src="{{asset('assets/img/4 (3).png')}}" alt="نظر دهنده" class="w-full h-full object-cover  transition-all duration-500">
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="relative">
                                    <svg class="w-8 h-8 text-[#04c37f]/20 absolute -top-2 right-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                    </svg>
                                    <p class="text-gray-300 text-sm md:text-base leading-relaxed px-2 pt-2 line-clamp-4">
                                        "طراحی سایت فروشگاهی ما توسط امیر اسدی انجام شد. نتیجه نهایی فراتر از انتظارات بود و سرعت بارگذاری سایت به طرز چشمگیری افزایش یافت. قطعاً همکاری مجدد خواهیم داشت."
                                    </p>
                                </div>
                                <div class="flex justify-center gap-1 my-3 text-[#04c37f] text-lg">
                                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                                </div>
                                <h4 class="text-white font-bold text-base md:text-lg group-hover:text-[#04c37f] transition-colors duration-300">سارا احمدی</h4>
                                <span class="text-[#04c37f] text-xs md:text-sm">مدیر فروشگاه اینترنتی</span>
                            </div>
                        </div>
                    </div>

                    <!-- ===== نظر ۳ ===== -->
                    <div class="group w-[280px] sm:w-[300px] md:w-[380px] lg:w-[420px] flex-shrink-0 bg-gradient-to-br from-[#1a1a1a] to-[#0d0d0d] rounded-2xl p-6 md:p-8 border border-white/5 hover:border-[#04c37f]/40 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.1)] scroll-snap-align-start">
                        <div class="flex flex-col items-center text-center gap-4">
                            <div class="flex-shrink-0">
                                <div class="w-20 h-20 md:w-24 md:h-24 rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.2)]">
                                    <img src="{{asset('assets/img/4 (3).png')}}" alt="نظر دهنده" class="w-full h-full object-cover  transition-all duration-500">
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="relative">
                                    <svg class="w-8 h-8 text-[#04c37f]/20 absolute -top-2 right-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                    </svg>
                                    <p class="text-gray-300 text-sm md:text-base leading-relaxed px-2 pt-2 line-clamp-4">
                                        "به عنوان یک توسعه‌دهنده، از کیفیت کد و ساختار پروژه‌هایی که امیر پیاده‌سازی کرده شگفت‌زده شدم. کدها تمیز، مستند و بهینه هستند. همکاری با ایشون لذت‌بخش بود."
                                    </p>
                                </div>
                                <div class="flex justify-center gap-1 my-3 text-[#04c37f] text-lg">
                                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                                </div>
                                <h4 class="text-white font-bold text-base md:text-lg group-hover:text-[#04c37f] transition-colors duration-300">علی محمدی</h4>
                                <span class="text-[#04c37f] text-xs md:text-sm">توسعه‌دهنده ارشد</span>
                            </div>
                        </div>
                    </div>

                    <!-- ===== نظر ۴ ===== -->
                    <div class="group w-[280px] sm:w-[300px] md:w-[380px] lg:w-[420px] flex-shrink-0 bg-gradient-to-br from-[#1a1a1a] to-[#0d0d0d] rounded-2xl p-6 md:p-8 border border-white/5 hover:border-[#04c37f]/40 transition-all duration-500 hover:shadow-[0_20px_60px_rgba(4,195,127,0.1)] scroll-snap-align-start">
                        <div class="flex flex-col items-center text-center gap-4">
                            <div class="flex-shrink-0">
                                <div class="w-20 h-20 md:w-24 md:h-24 rounded-full overflow-hidden border-4 border-[#04c37f]/30 group-hover:border-[#04c37f] transition-all duration-500 group-hover:shadow-[0_0_30px_rgba(4,195,127,0.2)]">
                                    <img src="{{asset('assets/img/4 (3).png')}}" alt="نظر دهنده" class="w-full h-full object-cover  transition-all duration-500">
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="relative">
                                    <svg class="w-8 h-8 text-[#04c37f]/20 absolute -top-2 right-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                    </svg>
                                    <p class="text-gray-300 text-sm md:text-base leading-relaxed px-2 pt-2 line-clamp-4">
                                        "همکاری با امیر اسدی یکی از بهترین تجربه‌های کاری من بود. دقیق، منظم، باکیفیت و همیشه پاسخگو. بدون شک توصیه می‌کنم به همه دوستان."
                                    </p>
                                </div>
                                <div class="flex justify-center gap-1 my-3 text-[#04c37f] text-lg">
                                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                                </div>
                                <h4 class="text-white font-bold text-base md:text-lg group-hover:text-[#04c37f] transition-colors duration-300">نرگس کریمی</h4>
                                <span class="text-[#04c37f] text-xs md:text-sm">مدیر پروژه</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- ===== دکمه‌های ناوبری برای موبایل ===== -->
        <div class="flex gap-3 mt-2 md:hidden">
            <button onclick="scrollTestimonials('left')" class="p-3 rounded-full bg-[#1a1a1a] border border-white/10 hover:border-[#04c37f] hover:bg-[#04c37f]/10 transition-all duration-300 group flex-1 max-w-[120px]">
                <span class="text-white group-hover:text-[#04c37f] transition-colors text-sm flex items-center justify-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    قبلی
                </span>
            </button>
            <button onclick="scrollTestimonials('right')" class="p-3 rounded-full bg-[#1a1a1a] border border-white/10 hover:border-[#04c37f] hover:bg-[#04c37f]/10 transition-all duration-300 group flex-1 max-w-[120px]">
                <span class="text-white group-hover:text-[#04c37f] transition-colors text-sm flex items-center justify-center gap-1">
                    بعدی
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </span>
            </button>
        </div>

    </div>
</section>


<section id="keepInTouch" class="max-w-9/12 mx-auto mt-20 reveal">
            <div class="w-full flex flex-col items-center justify-between">
                <div class="w-1 relative bg-white h-20 rounded-lg mb-15">
                    <div class="w-1.5 h-4 animateTop border-black border-y-4"></div>
                </div>
                <div class="flex flex-col items-center text-center mb-10">
                    <p class="text-[#04B576] text-sm mb-5 neon">بیایید گپ بزنیم</p>
                    <h2 class="text-white text-lg font-bold" id="tamas">با ما در تماس باشید</h2>
                    <div class="w-20 relative bg-[#20c997] h-1 rounded-lg mt-10">
                        <div class="w-4 h-1.5 animateLeft border-black border-x-4"></div>
                    </div>
                </div>
                <div class="w-full grid gird-cols-1 lg:grid-cols-2 gap-10">
                    <div class="size-full flex items-center justify-center parallax">
                        <img src="{{asset('assets/img/contact.png')}}" alt="" class="">
                    </div>
                    <div class="size-full">
                        <form action="" method="post" class="">
                            <div class="grid grid-cols-1 sm:grid-cols-2 grid-rows-5 gap-8">
                                <input type="text" name="name" placeholder="نام و نام خانوادگی"
                                    class="bg-[#212121] rounded-[10px] p-4 text-white outline-none transition-all duration-300">
                                <input type="text" name="email" placeholder="ایمیل"
                                    class="bg-[#212121] rounded-[10px] p-4 text-white outline-none transition-all duration-300">
                                <input type="text" name="subject" placeholder="موضوع"
                                    class="bg-[#212121] rounded-[10px] p-4 sm:col-span-2 text-white outline-none transition-all duration-300">
                                <textarea name="description" placeholder="توضیحات دلخواه"
                                    class="bg-[#212121] rounded-[10px] p-4 sm:col-span-2 row-span-3 text-white outline-none transition-all duration-300"></textarea>
                            </div>
                            <button type="button" class="bg-[#04B576] text-white py-4 px-6 mt-10 cursor-pointer rounded-[10px] hover:bg-[#039e65] transition-colors pulse">
                                ثبت درخواست همکاری
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== FOOTER ===== -->
        <footer class="w-full mt-20 bg-[#111111] relative bottom-0 py-10">
            <img src="{{asset('assets/img/shape3.png')}}" alt="" class="absolute top-0 left-0">
            <img src="{{asset('assets/img/shape4.png')}}" alt="" class="absolute bottom-0 right-0">
            <div class="2xl:container 2xl:max-w-11/12 max-w-11/12 p-5 mx-auto">
                <div class="w-full md:w-1/2 flex flex-col items-center gap-10 mx-auto text-white text-sm">
                    <img src="{{asset('assets/img/logo.png')}}" alt="" class="floating-slow">
                    <p>این یک متن ساختگی است که هیچ ارزشی ندارد فقط گذاشتم که جاش خالی نباشه در کل چرت و پرت و جیز خاصی نیست.</p>
                    <div class="flex flex-col md:flex-row items-center gap-4">
                        <span>
                            <a class="text-[18px] underline-animation" href="tel:09027139373">تلفن : 09027139373</a>
                        </span>
                        <span class="max-md:hidden">/</span>
                        <span>
                            <a class="text-[18px] underline-animation" href="mailto:mohammadrezaolyafam@gmail.com">ایمیل : amirdodgedev@gmail.com</a>
                        </span>
                    </div>
                    <div class="flex items-center gap-5">
                        <a href="#" class="rotate-hover">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                                <path d="M13.5 22V13.5H16.5L17 10.5H13.5V8.8C13.5 7.9 13.8 7.3 15.1 7.3H17V4.6C16.7 4.6 15.7 4.5 14.5 4.5C11.9 4.5 10.2 6.1 10.2 9V10.5H7.5V13.5H10.2V22H13.5Z"/>
                            </svg>
                        </a>
                        <a href="#" class="rotate-hover">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                                <path d="M18.9 2H22L15.2 9.8L23.2 22H16.9L11.9 14.4L5.3 22H2.2L9.5 13.6L1.8 2H8.3L12.8 8.9L18.9 2Z"/>
                            </svg>
                        </a>
                        <a href="#" class="rotate-hover">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                                <path d="M12 2C6.48 2 2 6.58 2 12.22C2 16.74 4.87 20.57 8.84 21.93C9.34 22.03 9.52 21.71 9.52 21.43V19.75C6.73 20.38 6.14 18.53 6.14 18.53C5.68 17.33 5.03 17.01 5.03 17.01C4.12 16.37 5.1 16.38 5.1 16.38C6.11 16.45 6.65 17.44 6.65 17.44C7.55 19.02 9.01 18.56 9.59 18.28C9.68 17.61 9.94 17.15 10.23 16.89C8.01 16.63 5.67 15.74 5.67 11.77C5.67 10.64 6.06 9.72 6.72 9C6.62 8.74 6.28 7.68 6.82 6.24C6.82 6.24 7.66 5.96 9.5 7.23C10.29 7.01 11.14 6.9 12 6.9C12.86 6.9 13.71 7.01 14.5 7.23C16.34 5.96 17.18 6.24 17.18 6.24C17.72 7.68 17.38 8.74 17.28 9C17.94 9.72 18.33 10.64 18.33 11.77C18.33 15.75 15.99 16.63 13.76 16.88C14.13 17.21 14.46 17.86 14.46 18.87V21.43C14.46 21.71 14.64 22.03 15.15 21.93C19.13 20.57 22 16.74 22 12.22C22 6.58 17.52 2 12 2Z"/>
                            </svg>
                        </a>
                        <a href="#" class="rotate-hover">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                                <path d="M4.98 3.5C4.98 4.6 4.1 5.5 3 5.5C1.9 5.5 1 4.6 1 3.5C1 2.4 1.9 1.5 3 1.5C4.1 1.5 4.98 2.4 4.98 3.5ZM1.3 8H4.7V22H1.3V8ZM9 8H12.3V9.9H12.35C12.8 9.05 13.9 8 15.8 8C19.1 8 20 10.1 20 13.3V22H16.6V14.1C16.6 12.2 16.57 9.8 14.02 9.8C11.43 9.8 11.03 11.8 11.03 13.96V22H7.7V8H9Z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </footer>

    </main>

    <!-- ===== JAVASCRIPT ===== -->
    <script>
        // ========== 1. REVEAL ON SCROLL ==========
const revealElements = document.querySelectorAll('.reveal, .fade-shift-left, .fade-shift-right, .fade-shift-up, .slide-in-left, .slide-in-right, .zoom-in');

const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
        }
    });
}, {
    threshold: 0.15,
    rootMargin: '0px 0px -50px 0px'
});

revealElements.forEach(el => revealObserver.observe(el));

// ========== 2. STAGGER CHILDREN ==========
const staggerElements = document.querySelectorAll('.stagger-children');

const staggerObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
        }
    });
}, {
    threshold: 0.2
});

staggerElements.forEach(el => staggerObserver.observe(el));

// ========== 3. TYPING EFFECT ==========
const typingText = document.querySelector('.typing-text');
if (typingText) {
    const words = ['امیر اسدی هستم', 'توسعه‌دهنده وب', 'طراح سایت'];
    let wordIndex = 0;
    let charIndex = 0;
    let isDeleting = false;

    function typeEffect() {
        const currentWord = words[wordIndex];
        if (isDeleting) {
            typingText.textContent = currentWord.substring(0, charIndex - 1);
            charIndex--;
        } else {
            typingText.textContent = currentWord.substring(0, charIndex + 1);
            charIndex++;
        }

        if (!isDeleting && charIndex === currentWord.length) {
            isDeleting = true;
            setTimeout(typeEffect, 2000);
            return;
        }

        if (isDeleting && charIndex === 0) {
            isDeleting = false;
            wordIndex = (wordIndex + 1) % words.length;
            setTimeout(typeEffect, 500);
            return;
        }

        const speed = isDeleting ? 50 : 100;
        setTimeout(typeEffect, speed);
    }
    typeEffect();
}

// ========== 4. GLASS HEADER ON SCROLL ==========
const header = document.querySelector('header');
let lastScroll = 0;

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    if (currentScroll > 50) {
        header.classList.add('glass-header');
    } else {
        header.classList.remove('glass-header');
    }
    lastScroll = currentScroll;
});

// ========== 5. SKILL BARS COUNT-UP ==========
const skillBars = document.querySelectorAll('.skill-bar');

const skillObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const bar = entry.target;
            const targetWidth = bar.dataset.width || bar.style.width;
            bar.style.width = '0%';
            let current = 0;
            const target = parseInt(targetWidth);
            const interval = setInterval(() => {
                if (current >= target) {
                    clearInterval(interval);
                    bar.style.width = target + '%';
                    return;
                }
                current++;
                bar.style.width = current + '%';
            }, 15);
            skillObserver.unobserve(bar);
        }
    });
}, { threshold: 0.5 });

skillBars.forEach(bar => skillObserver.observe(bar));

// ========== 6. 3D HOVER ON SERVICE CARDS ==========
document.querySelectorAll('.service-card').forEach(card => {
    card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const centerX = rect.width / 2;
        const centerY = rect.height / 2;
        const rotateX = (y - centerY) / 10;
        const rotateY = (centerX - x) / 10;
        card.style.transform = `perspective(800px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02)`;
    });

    card.addEventListener('mouseleave', () => {
        card.style.transform = 'perspective(800px) rotateX(0) rotateY(0) scale(1)';
    });
});

// ========== 7. PROJECT SLIDER AUTOPLAY ==========
const slider = document.querySelector('.slider-wrapper');
if (slider) {
    let scrollAmount = 0;
    const slideWidth = slider.querySelector('.parent_element')?.offsetWidth || 300;

    setInterval(() => {
        scrollAmount += slideWidth + 32;
        if (scrollAmount >= slider.scrollWidth - slider.clientWidth) {
            scrollAmount = 0;
        }
        slider.scrollTo({ left: scrollAmount, behavior: 'smooth' });
    }, 3000);
}

// ========== 8. NAVBAR TOGGLE ==========
function hamberger_menu(btn) {
    const menu = document.getElementById('menu');
    const svgs = btn.querySelectorAll('svg');
    svgs.forEach(svg => svg.classList.toggle('hidden'));
    menu.classList.toggle('h-0');
    menu.classList.toggle('h-[300px]');
}

// ========== 9. SMOOTH SCROLL FOR ANCHOR LINKS ==========
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// ========== 10. ACTIVE NAV LINK HIGHLIGHT ==========
const sections = document.querySelectorAll('section, div[id]');
const navLinks = document.querySelectorAll('header a[href^="#"]');

window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(section => {
        const sectionTop = section.offsetTop - 100;
        if (pageYOffset >= sectionTop) {
            current = section.getAttribute('id');
        }
    });

    navLinks.forEach(link => {
        link.classList.remove('active-nav');
        if (link.getAttribute('href') === '#' + current) {
            link.classList.add('active-nav');
        }
    });
});

// ========== 11. RIPPLE EFFECT ON BUTTONS ==========
document.querySelectorAll('.ripple-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        const rect = this.getBoundingClientRect();
        const ripple = document.createElement('span');
        ripple.className = 'ripple-effect';
        const size = Math.max(rect.width, rect.height);
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = e.clientX - rect.left - size / 2 + 'px';
        ripple.style.top = e.clientY - rect.top - size / 2 + 'px';
        this.appendChild(ripple);
        setTimeout(() => ripple.remove(), 600);
    });
});

// ========== 12. COUNTER JUMP ==========
const counters = document.querySelectorAll('.counter-jump');

const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.animation = 'none';
            setTimeout(() => {
                entry.target.style.animation = 'counterJump 0.6s ease';
            }, 10);
            counterObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

counters.forEach(c => counterObserver.observe(c));

console.log('✅ All animations loaded successfully!');




// ===== ACTIVE NAV LINK MODERN =====
function updateActiveLinkModern() {
    const scrollY = window.pageYOffset;
    const navLinks = document.querySelectorAll('.nav-link-modern, .nav-link-mobile');
    
    // پیدا کردن بخش فعال
    let activeId = '';
    const sections = document.querySelectorAll('section[id], div[id]');
    
    sections.forEach(section => {
        const id = section.getAttribute('id');
        if (!id) return;
        
        const top = section.offsetTop - 150;
        const bottom = top + section.offsetHeight;
        
        if (scrollY >= top && scrollY < bottom) {
            activeId = id;
        }
    });
    
    // اگه هیچ بخشی پیدا نشد، اولین لینک رو فعال کن
    if (!activeId && sections.length > 0) {
        activeId = sections[0].getAttribute('id');
    }
    
    // به‌روزرسانی لینک‌ها
    navLinks.forEach(link => {
        link.classList.remove('active');
        const href = link.getAttribute('href');
        if (href === '#' + activeId) {
            link.classList.add('active');
        }
    });
}

// اجرا در زمان لود و اسکرول
window.addEventListener('load', updateActiveLinkModern);
window.addEventListener('scroll', updateActiveLinkModern);

// ===== هدر شیشه‌ای هنگام اسکرول =====
window.addEventListener('scroll', function() {
    const header = document.querySelector('header');
    if (window.scrollY > 50) {
        header.classList.add('glass-header');
    } else {
        header.classList.remove('glass-header');
    }
});

function scrollTestimonials(direction) {
    const container = document.getElementById('testimonialContainer');
    if (!container) return;
    
    // پیدا کردن اولین کارت قابل مشاهده
    const cards = container.querySelectorAll('.flex-shrink-0');
    if (cards.length === 0) return;
    
    // محاسبه عرض هر کارت + فاصله
    const cardWidth = cards[0].offsetWidth;
    const gap = 20; // gap-5 = 20px (در موبایل) یا 24px (در دسکتاپ)
    const gapSize = window.innerWidth >= 768 ? 24 : 20;
    const scrollAmount = cardWidth + gapSize;
    
    let targetScroll = container.scrollLeft;
    
    if (direction === 'right') {
        targetScroll = container.scrollLeft + scrollAmount;
    } else {
        targetScroll = container.scrollLeft - scrollAmount;
    }
    
    // محدود کردن به حداکثر اسکرول
    const maxScroll = container.scrollWidth - container.clientWidth;
    if (targetScroll < 0) targetScroll = 0;
    if (targetScroll > maxScroll) targetScroll = maxScroll;
    
    container.scrollTo({
        left: targetScroll,
        behavior: 'smooth'
    });
}

// اسکرول خودکار با موس (برای دسکتاپ)
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('testimonialContainer');
    if (!container) return;
    
    let isDown = false;
    let startX;
    let scrollLeft;
    
    container.addEventListener('mousedown', (e) => {
        isDown = true;
        startX = e.pageX - container.offsetLeft;
        scrollLeft = container.scrollLeft;
        container.style.cursor = 'grabbing';
    });
    
    container.addEventListener('mouseleave', () => {
        isDown = false;
        container.style.cursor = 'grab';
    });
    
    container.addEventListener('mouseup', () => {
        isDown = false;
        container.style.cursor = 'grab';
    });
    
    container.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - container.offsetLeft;
        const walk = (x - startX) * 1.5;
        container.scrollLeft = scrollLeft - walk;
    });
    
    // مخفی کردن دکمه‌های چپ/راست در ابتدا و انتها
    const leftBtn = document.querySelector('button[onclick*="left"]');
    const rightBtn = document.querySelector('button[onclick*="right"]');
    
    if (leftBtn && rightBtn) {
        container.addEventListener('scroll', function() {
            const maxScroll = this.scrollWidth - this.clientWidth;
            if (this.scrollLeft <= 10) {
                leftBtn.style.opacity = '0.3';
                leftBtn.style.pointerEvents = 'none';
            } else {
                leftBtn.style.opacity = '1';
                leftBtn.style.pointerEvents = 'auto';
            }
            
            if (this.scrollLeft >= maxScroll - 10) {
                rightBtn.style.opacity = '0.3';
                rightBtn.style.pointerEvents = 'none';
            } else {
                rightBtn.style.opacity = '1';
                rightBtn.style.pointerEvents = 'auto';
            }
        });
        
        // اجرای اولیه برای تنظیم وضعیت دکمه‌ها
        setTimeout(() => {
            container.dispatchEvent(new Event('scroll'));
        }, 100);
    }
});

    </script>

</body>
</html>