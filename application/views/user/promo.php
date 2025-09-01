<!DOCTYPE html>
<html>

<head>
 <title><?= $kategori->nama_kategori; ?></title>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <style>
 /* ========================= */
 /* Header */
 /* ========================= */
 body {
  font-family: "Lato", Arial, sans-serif;
  margin: 0;
  min-height: 100vh;
  background: linear-gradient(120deg, #e8f5e9 0%, #d7e7d7 40%, #daf2db 100%);
  overflow-x: hidden;
 }

 .header-top {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: flex-start;
  background: linear-gradient(120deg, #e8f5e9 0%, #d7e7d7 40%, #daf2db 100%);
  padding: 12px 16px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  z-index: 1000;
 }

 .logo {
  max-height: 50px;
  width: auto;
 }

 .container {
  max-width: 1300px;
  margin: 120px auto 40px auto;
  /* beri top margin agar tidak tertutup header */
  padding: 0 16px;
 }

 h2 {
  font-size: 1.8rem;
  color: #006a02;
  font-weight: bold;
  text-align: center;
  margin-bottom: 24px;
 }

 .btn-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background-color: #ade0adff;
  color: #003f01ff;
  font-size: 18px;
  text-decoration: none;
  transition: all 0.3s;
 }

 .btn-icon:hover {
  background-color: #29a96f;
  color: #fff;
 }

 .header-bar {
  display: flex;
  justify-content: flex-end;
  position: relative;
  margin-bottom: 20px;
 }

 /* ========================= */
 /* Swiper / Promo Cards */
 /* ========================= */
 .swiper {
  width: 100%;
  padding-bottom: 40px;
 }

 .swiper-wrapper {
  align-items: stretch;
 }

 .swiper-slide {
  display: flex;
  justify-content: center;
 }

 .promo-card {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 4px 24px rgba(0, 0, 0, 0.10);
  width: 100%;
  max-width: 420px;
  height: auto;
  overflow: hidden;
  text-decoration: none;
  color: inherit;
  position: relative;
 }

 .promo-card img {
  width: 100%;
  height: auto;
  display: block;
  object-fit: cover;
 }

 .promo-title {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  color: #fff;
  font-size: 1.5rem;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
 }

 /* Footer */
 footer {
  text-align: center;
  padding: 16px;
  background: #c5eec7;
  color: #000;
  font-size: 14px;
  margin-top: 40px;
  border-radius: 12px 12px 0 0;
 }

 /* ========================= */
 /* Responsive */
 /* ========================= */
 @media (max-width: 768px) {
  h2 {
   font-size: 1.5rem;
  }

  .swiper {
   padding-bottom: 30px;
  }

  .promo-card {
   max-width: 90%;
  }
 }

 @media (max-width: 480px) {
  .promo-card {
   max-width: 95%;
  }

  .btn-icon {
   width: 36px;
   height: 36px;
   font-size: 16px;
  }
 }
 </style>
</head>

<body>
 <header class="header-top">
  <img src="<?= base_url('assets/icons/sakinah_logo.png'); ?>" class="logo" alt="Logo Sakinah Mart">
 </header>

 <div class="container">
  <div class="header-bar">
   <a href="<?= site_url('user'); ?>" class="btn-icon">
    <i class="fa-solid fa-arrow-left"></i>
   </a>
  </div>
  <h2><?= $kategori->nama_kategori; ?></h2>
 </div>

 <div class="swiper">
  <div class="swiper-wrapper">
   <?php foreach ($flyer as $item): ?>
   <div class="swiper-slide">
    <a href="<?= site_url('user/flyer/'.$item->id_flyer); ?>" class="promo-card">
     <img src="<?= base_url('uploads/flyer/'.$item->gambar); ?>" alt="<?= $item->nama_flyer; ?>">
    </a>
   </div>
   <?php endforeach; ?>
  </div>
  <div class="swiper-pagination"></div>
 </div>

 <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
 <script>
 var swiper = new Swiper('.swiper', {
  loop: true,
  slidesPerView: 3,
  spaceBetween: 30,
  centeredSlides: true,
  speed: 800,
  pagination: {
   el: '.swiper-pagination',
   clickable: true
  },
  autoplay: {
   delay: 3000,
   disableOnInteraction: false
  },
  breakpoints: {
   0: {
    slidesPerView: 1,
    spaceBetween: 16
   },
   601: {
    slidesPerView: 2,
    spaceBetween: 20
   },
   901: {
    slidesPerView: 3,
    spaceBetween: 30
   }
  }
 });
 </script>

 <footer>