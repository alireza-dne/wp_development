 <!-- footer-area -->
 <footer>
     <div class="footer-area">
         <div class="footer-top">
             <div class="container">
                 <div class="row">
                     <div class="col-lg-3 col-md-7">
                         <div class="footer-widget">
                             <div class="fw-logo">
                                 <a href="index.html"><img
                                         src="<?= esc_url(wp_get_attachment_image_url(get_option('cy_theme_general')['logo_id'] ?? 0, 'full') ?: ASSET . 'zaira/assets/img/logo/w_logo.png') ?>"
                                         alt="logo"></a>
                             </div>
                             <div class="footer-content">
                                 <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ، و با استفاده از طراحان
                                     گرافیک است، چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که </p>
                             </div>
                         </div>
                     </div>
                     <div class="col-lg-2 col-md-5 col-sm-6">
                         <div class="footer-widget">
                             <h4 class="fw-title">شرکت</h4>
                             <div class="footer-link-wrap">
                                 <ul class="list-wrap">
                                     <li><a href="about.html">درباره ما</a></li>
                                     <li><a href="contact.html">آشپزخانه تست</a></li>
                                     <li><a href="contact.html">ورود به سیستم</a></li>
                                     <li><a href="contact.html">مناسبت ها</a></li>
                                     <li><a href="contact.html">شغل ها</a></li>
                                 </ul>
                             </div>
                         </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6">
                         <div class="footer-widget">
                             <h4 class="fw-title">کمک بگیر</h4>
                             <div class="footer-link-wrap">
                                 <ul class="list-wrap">
                                     <li><a href="contact.html">تماس و سؤالات متداول</a></li>
                                     <li><a href="contact.html">بو و بازده</a></li>
                                     <li><a href="contact.html">کارت هدیه</a></li>
                                     <li><a href="contact.html">ثبت نام</a></li>
                                     <li><a href="contact.html">کاتالوگ</a></li>
                                 </ul>
                             </div>
                         </div>
                     </div>
                     <div class="col-lg-2 col-md-4 col-sm-6">
                         <div class="footer-widget">
                             <h4 class="fw-title">کاوش کردن</h4>
                             <div class="footer-link-wrap">
                                 <ul class="list-wrap">
                                     <li><a href="contact.html">فروشگاه</a></li>
                                     <li><a href="contact.html">دستور پخت</a></li>
                                     <li><a href="contact.html">غذا</a></li>
                                     <li><a href="contact.html">مسافرت رفتن</a></li>
                                     <li><a href="contact.html">خط تلفن</a></li>
                                 </ul>
                             </div>
                         </div>
                     </div>
                     <div class="col-lg-2 col-md-4 col-sm-6">
                         <div class="footer-widget">
                             <h4 class="fw-title">ما را دنبال در</h4>
                             <div class="footer-link-wrap">
                                 <ul class="list-wrap">
                                     <li><a href="index-3.html#">فیس بوک</a></li>
                                     <li><a href="index-3.html#">توییتر</a></li>
                                     <li><a href="index-3.html#">اینستاگرام</a></li>
                                     <li><a href="index-3.html#">یوتیوب</a></li>
                                     <li><a href="index-3.html#">پانترست</a></li>
                                 </ul>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
         <div class="footer-bottom">
             <div class="container">
                 <div class="row">
                     <div class="col-md-6">
                         <div class="footer-bottom-menu">
                             <ul class="list-wrap">
                                 <li><a href="contact.html">سیاست حفظ حریم شخصی</a></li>
                                 <li><a href="contact.html">اعتبار سایت</a></li>
                             </ul>
                         </div>
                     </div>
                     <div class="col-md-6">
                         <div class="copyright-text">
                             <p>© 1403 کلیه حقوق محفوظ است . توسط <a href="#">فرهام اقدسی</a></p>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </footer>
 <!-- footer-area-end -->


 <!-- JS here -->
 <?php wp_footer() ?>

 </body>

 </html>