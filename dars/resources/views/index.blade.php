@extends('layouts.main')


@section('content')

    <!----search bar start-->
    <div class="    t">
        <div>                                                                           
            <div class="search-header">
                <h2>Nimani qidiryapsiz?</h2>
                <i class="fa-solid fa-clipboard-list"></i>
                <p>Retsept bilan buyurtma bering</p>
                <div>
                    <h3>HOZIR YUKLASH</h3>
                    <i class="fa-solid fa-angle-right"></i>
                </div>
            </div>
            <form action="#" class="search-bar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="#" placeholder="Search for medicine" id="#">
                    <input type="submit" value="Search">
            </form>
        </div>
    </div>
    <!----search bar end-->
    <!---nav card layout start-->
   <div class="nav-card-layout container">
    <div>
        <div>
            <img src="img/dori.webp" alt="">
            <img src="{{ asset('img/dori.jpg') }}" alt="">
            <h4>Dori</h4>
            <p>50% gacha chegirma</p>
        </div>
        <div>
            <img src="{{ asset('img/shanpun.webp') }}" alt="">
            <h4>Sog'liqni saqlash</h4>
            <p>80% gacha chegirma</p>
        </div>
         <div>
            <img src="{{ asset('img/qon.webp') }}" alt="">
            <h4>Laboratoriya testi</h4>
            <p>70% gacha chegirma</p>
        </div>
         <div>
            <img src="{{ asset('img/health_blogs_ff.webp') }}" alt="">
            <h4>Salomatlik blogi</h4>
            <p></p>
        </div>
         <div>
            <img src="{{ asset('img/plus_ff.webp') }}" alt="">
            <h4>Bundan tashqari</h4>
            <p>Qo'shimcha 5% tejang</p>
        </div>
         <div>
            <img src="{{ asset('img/offers_ff.webp') }}" alt="">
            <h4>Takliflar</h4>
            <p></p>
        </div>
         <div>
            <img src="{{ asset('img/offers_1_ff.webp') }}" alt="">
            <h4>Shakarsiz</h4>
         </div>
         <div>
            <img src="{{ asset('img/value_store.png') }}" alt="">
            <h4>Qiymat do'koni</h4>
            <p>50% gacha chegirma</p>
         </div>
    </div>
</div>
<!---nav card layout end-->

<!---bannnerr start-->
<div class="banner"></div>
<!---bannnerr end-->


<!---new offer list start-->
<div class="new-user-offer container">
    <h1 class="title">Faqat siz uchun takliflar</h1>
    <div class="cards-layout">
        <div>
            <img src="{{ asset('img/25.jpg') }}" alt="">
            <p>Yagona 25% chegirma</p>
        </div>
        <div>
            <img src="{{ asset('img/20.jpg') }}" alt="">
            <p>Sinov - 20% chegirma + 1000 rupiygacha kutilmagan chegirma</p>
        </div>
        <div>
            <i class="fa-solid fa-lock"></i>
            <p>Boshqa takliflarni ko'rish uchun tizimga kiring</p>
        </div>
    </div>
</div>
<!---new offer list end-->
<!---shop categories start-->
    <div class="shop-categories container">
        <h1 class="title">Kategoriyalar bo'yicha xarid qiling</h1>
        <div>
            <div>
                <img src="{{ asset('img/otrivin.webp') }}" alt="">
                <h4>Covid uchun zaruriy narsalar</h4>
            </div>
            <div>
                <img src="{{ asset('img/plam.webp') }}" alt="">
                <h4>Shaxsiy parvarish</h4>
            </div>
            <div>
                <img src="{{ asset('img/pedia.webp') }}" alt="">
                <h4>Sog'lom oziq-ovqat va ichimliklar</h4>
            </div>
            <div>
                <img src="{{ asset('img/pop.webp') }}" alt="">
                <h4>Go'zallik</h4>
            </div>
            <div>
                <img src="{{ asset('img/nivea.webp') }}" alt="">
                <h4>Terini parvarish qilish</h4>
            </div>
            <div>
                <img src="{{ asset('img/dettol.webp') }}" alt="">
                <h4>Uyda parvarish qilish</h4>
            </div>
            <div>
                <img src="{{ asset('img/ZANDU.webp') }}" alt="">
                <h4>Ayurveda</h4>
            </div>
        </div>
    </div>
    <!---shop categories end-->

    <!---order with prescription start-->
    <div class="order-with-prescription">
        <div>
            <img src="{{ asset('img/daftar.svg') }}" alt="">
            <div>
                <h3>Retsept bilan buyurtma bering</h3>
                <p>Retseptni yuklang va biz sizning dorilaringizni yetkazib beramiz</p>
                <button>
                    <i class="fa-solid fa-paperclip"></i>
                    Yuklash
                </button>
            </div>
        </div>
        <div>
            <h4>Bu qanday ishlaydi?</h4>
            <div>
                <div>
                    <h3>1</h3>
                    <p>Retseptingizning rasmini yuklang</p>
                </div>
                <div>
                    <h3>2</h3>
                    <p>Yetkazib berish manzilini qo'shing va buyurtma bering</p>
                </div>
                <div>
                    <h3>3</h3>
                    <p>Dori-darmonlarni moslashtirish uchun sizni chaqiramiz</p>
                </div>
                <div>
                    <h3>4</h3>
                    <p>Endi orqaga o'tir! Dori-darmonlaringiz ostonada yetkaziladi</p>
                </div>
            </div>
        </div>
    </div>
    <!---order with prescription end-->


<!---new launches start-->
    <div class="new-launches container">
        <div class="title">Yangi ishga tushirishlar</div>
        <div class="subtitle">Yangi sog'lomlashtirish diapazoni aynan siz uchun!</div>
        <div class="product-cards">
        </div>
    </div>
    <!---new launches end-->
    
    <!---trending start-->
    <div class="trending container">
        <div class="title">Sizning yaqiningizda ommabop</div>
        <div class="subtitle">Sizning shahringizda mashhur</div>
        <div class="product-cards">
        </div>
    </div>
    <!---trending end-->
    <!---lab test start-->
    <div class="lab-tests container">
        <h1 class="title">Sog'lom tashvish bo'yicha laboratoriya testi</h1>
        <h3 class="subtitle">Tomonidan qo'llab-quvvatlanadi <img src="img/emblema.webp" alt=""></h3>
        <div>
            <div>
                <i class="fa-regular fa-thumbs-up"></i>
                <p>Tavsiya etilgan <br>sog'lom mutaxassislar tomonidan</p>
            </div>
            <div>
                <i class="fa-solid fa-bolt-lightning"></i>
                <p>Hisobot<br>24 soat ichida</p>
            </div>
            <div>
                <i class="fa-solid fa-house"></i>
                <p>Uy <br>Olib ketish</p>
            </div>
            <div>
                <i class="fa-solid fa-vial"></i>
                <p>Dunyo miqyosidagi<br>Texnologiyalar va laboratoriyalar</p>
            </div>
            <div>
                <i class="fa-solid fa-shield"></i>
                <p>Yuqori malakali<br>Texnik</p>
            </div>
            <div>
                <i class="fa-solid fa-ribbon"></i>
                <p>100% xavfsiz<br>Gigienik</p>
            </div>
        </div>
        <div>
            <img src="{{ asset('img/vitamin.jpg') }}" alt="">
            <img src="{{ asset('img/test.jpg') }}" alt="">
            <img src="{{ asset('img/yurak_uraydigan.jpg') }}" alt="">
            <img src="{{ asset('img/heart.jpg') }}" alt="">
            <img src="{{ asset('img/Diabetes.jpg') }}" alt="">
            <img src="{{ asset('img/thyroid.png') }}" alt="">
        </div>
    </div>
    <!---lab test end-->


<!---become plus member start-->
    <div class="become-plus-member">
        <div>
            <h2>Bo'lmoq <span><i class="fa-solid fa-plus"></i> Bundan tashqari</span> a'zosi</h2>
            <p>Va har bir buyurtmada qo'shimcha bachatdan bahramand bo'ling</p>
            <hr>
        </div>
        <div>
            <p>Dori-darmonlarga 5% qo'shimcha tejang va Plus a'zoligi bilan bepul yetkazib berishdan bahramand bo'ling</p>
            <button>Hozir oʻrganing <i class="fa-solid fa-angle-right"></i></button>
        </div>
        <div>
            <img src="img/oila.png" alt="">
        </div>
    </div>
    <!---become plus member end-->
    <!---shop by concern start-->
   <div class="shop-by-concern container">
    <h1 class="title">Konsern orqali xarid qiling</h1>
    <h3 class="subtitle">Mahsulotlar mutaxassislar tomonidan tanlanadi</h3>
    <div>
        <div>
            <img src="{{ asset('img/ayol.png') }}" alt="">
            <h3>Terini parvarish qilish</h3>
        </div>
        <div>
            <img src="{{ asset('img/E_vitamin.png') }}" alt="">
            <h3>Vitamin va qo'shimchalar</h3>
        </div>
        <div>
            <img src="{{ asset('img/qol.webp') }}" alt="">
            <h3>Qandli diabet va shakar o'rnini bosuvchi vositalar</h3>
        </div>
        <div>
            <img src="{{ asset('img/yurak.png') }}" alt="">
            <h3>Yurakni parvarish qilish</h3>
        </div>
        <div>
            <img src="{{ asset('img/Pregnancy.webp') }}" alt="">
            <h3>Chaqaloq va onaga g'amxo'rlik</h3>
        </div>
        <div>
            <img src="{{ asset('img/Covid.webp') }}" alt="">
            <h3></h3>
        </div>
        <div>
            <img src="{{ asset('img/Lifestyle.webp') }}" alt="">
            <h3>Lifestyle Disorders</h3>
        </div>
    </div>
</div>
<!---shop by concern end-->
<!-- ------------------------------------------------------------------------------------------------------------------------------------- -->
<!---freq booked start-->
<div class="freq-booked-lab-tests container">
    <h1 class="title">Frequently Booked Lab Tests <span class="view-all">View All</span></h1>
    <div class="product-banner"></div>
</div>
<!---freq booked end-->

<!---payment offer start-->
<div class="payment-offers container">
    <h1 class="title">Payment Offers</h1>
    <div></div>
</div>
<!---payment offer end-->

<!-----welnes essential start-->
<div class="wellness-essential container">
    <div class="title">Wellness Essentials of the Week</div>
    <h3 class="subtitle">Super charge of immunity your immunity with us</h3>
    <div class="product-cards2"></div>
</div>
<!-----welnes essential end-->

<!----featured brand start-->
<div class="featured-brands container">
    <h1 class="title">Featured Brands</h1>
    <h3 class="subtitle">Pick from our favourite brands</h3>
    <div class="brand-promo"></div>
    <div class="brand-offer"></div>
</div>
<!----featured brand end-->

<!----deals of the day start-->
<div class="deals-of-the-day container">
    <h1 class="title">Deals of the days <span class="timer"><i class="fa-regular fa-clock"></i> 06:00 HOURS LEFT, HURRY!</span> <span class="view-all">View All</span></h1>
    <div class="product-cards"></div>
</div>
<!----deals of the day end-->

<!---spotlight start-->
<div class="spotlight container">
    <h1 class="title">Spotlight</h1>
    <div class="product-cards"></div>
    <div class="product-promo"></div>
</div>
<!---spotlight end-->


<!---health article start-->
<div class="health-articles container">
    <h1 class="title">Health Articles <span class="view-all">View All</span></h1>
    <h3 class="subtitle">Get up-to-date on our latest health updates</h3>
    
    <div></div>
</div>
<!---health article end-->
<!---WHY CHOOSE START-->
<div class="why-choose-us container">
    <h1 class="title">Why Choose Us?</h1>
    <div>
        <div>
            <img src="{{ asset('img/family.svg') }}" alt="">
            <div>
                <h1>46 Million+</h1>
                <p>Registered users as of Jan 31,2023</p>
            </div>
        </div>
         <div>
            <img src="{{ asset('img/motorbike.svg') }}" alt="">
            <div>
                <h1>50 Millions+</h1>
                <p>Orders on pharmacy till date</p>
            </div>
        </div>
         <div>
            <img src="{{ asset('img/tabletka.svg') }}" alt="">
            <div>
                <h1>452011+</h1>
                <p>Unique items sold last 3 month</p>
            </div>
        </div>
         <div>
            <img src="{{ asset('img/address.svg') }}" alt="">
            <div>
                <h1>452001+</h1>
                <p>Pin code services last 3 month</p>
            </div>
        </div>
    </div>
</div>
<!---WHY CHOOSE END-->

<!---customer review start-->
<div class="customer-review container">
    <h1 class="title">What our customer have ta say</h1>
    <div class="reviews"></div>
</div>
<!---customer review end-->

<!--app promo start-->
<div class="app-promo container">
    <h1>Simplifying<br>HealthCare<br>Impacting</h1>
    <h3>Download the App for free</h3>
    <div>
        <img src="{{ asset('img/googlePlay.svg') }}" alt="">
        <img src="{{ asset('img/appStore.svg') }}" alt="">
    </div>
</div>
<!--app promo end-->

<!----FAQ START-->
<div class="FAQ container">
     <h5>
        <b>Top-Selling Healthcare Products:</b>
        <span>Accu-Chek Active - 100 Strips</span>
        |
        <span>Supradyn Multivitamin Tablets</span>
        |
        <span>DR Morepen BG 03 - 50 Strips</span>
        |
        <span>Dettol Antiseptic Liquid</span>
        |
        <span>Ensure Diabetes Care Vanilla Sugar Free Jar</span>
        |
        <span>Dettol Instant Hand Sanitizer</span>
        |
        <span>Everherb Shilajit</span>
        |
        <span>Softovac SF Powder</span>
        |
        <span>Pediasure Premium Chocolate Refill</span>
    </h5>
    <h5>
        <b>Top-Selling Medicines:</b>
        <span>Dolovera Gel</span>
        |
        <span>Neurobion Forte</span>
        |
        <span>Chymoral Forte</span>
        |
        <span>Crocin Advance</span>
        |
        <span>Soframycin</span>
        |
        <span>Dexorange</span>
        |
        <span>Becadexamin</span>
        |
        <span>Folvite</span>
        |
        <span>Livogen</span>
        |
        <span>Becosules</span>
        |
        <span>Fourderm</span>
        |
        <span>Nurokind Plus</span>
        |
        <span>Burnol</span>
        |
        <span>Crocin 650</span>
        |
        <span>Mintop 5</span>
        |
        <span>Thrombophob</span>
        |
        <span>Evion 600</span>
    </h5>
    <h5>
        <b>COVID-19 Preventatives:</b>
        <span>N95 Masks</span>
        |
        <span>Hand Sanitizers</span>
        |
        <span>Hand Gloves, Disinfectants, Thermometers & more!</span>
    </h5>
</div>
<!----FAQ END-->




<!---floating button start-->
<div class="floating-button">
    <i class="fa-solid fa-phone"></i>
</div>
<!---floating button end-->


<div class="sidebar-background">
    <div class="pincode-sidebar">
        <i class="fa-solid fa-xmark close" id="close"></i>
        <h1>Choose your<br>Location</h1>
        <form action="">
            <input type="number" placeholder="Enter Pin Code" id="pincode">
            <input type="submit" value="Check">
        </form>
        <div>
            <img src="{{ asset('img/house.svg') }}" alt="">
            <h3>Login to view address</h3>
        </div>
        <div>
            <img src="{{ asset('img/moto.svg') }}" alt="">
            <h3>Serving more than 1000 towns and cities in India.</h3>
        </div>
        <div>
             <img src="{{ asset('img/s.svg') }}" alt="">
            <h3>Over 50,000,000 orders safely delivered <a href="https://pharmeasy.in/blog/5-step-safety-measures-were-taking-while-delivering-medicines/">Know More</a></h3>
        </div>
    </div>
    <div class="login-sidebar" id="login-close">
        <div>
            <img src="{{ asset('img/take.png') }}" alt="">
            <img src="{{ asset('img/trush.svg') }}" alt="">
        </div>
        <i class="fa-solid fa-xmark close"></i>
        <h3>Quick Login / Register</h3>
        <form action="">
            <div>   
                <label for="phone">+91</label>
                <input type="tel" placeholder="Enter your phone number" id="phone">
            </div>
            <input type="submit" value="Send OTP">
        </form>
        <p>By Clickng continue, you agree with our Privacy Policy</p>
    </div>
</div>

@endsection