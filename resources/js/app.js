import './bootstrap';
import './bootstrap'; // (حافظ على هذا السطر إذا كان موجودًا)
import Alpine from 'alpinejs'; // ⭐️ استيراد حزمة Alpine.js ⭐️

window.Alpine = Alpine;

// تهيئة Alpine.js للبدء بالعمل
Alpine.start();
// استيراد ملفات CSS الرئيسية لـ Swiper
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';


// استيراد الوحدات النمطية الإضافية (مثل Navigation و Pagination)
import Swiper from 'swiper/bundle'; // أو فقط 'swiper' إذا كنت لا تحتاج جميع الوحدات

// ⭐️ جعل Swiper متاحاً بشكل عام (اختياري، لكن مفيد) ⭐️
window.Swiper = Swiper;
