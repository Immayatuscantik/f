<!DOCTYPE html>
<html>

<head>
 <title><?= $flyer->nama_flyer; ?></title>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <style>
 body {
  font-family: "Lato", Arial, sans-serif;
  margin: 0;
  background: linear-gradient(120deg, #e8f5e9 0%, #d7e7d7 40%, #daf2db 100%);
  min-height: 100vh;
 }

 /* Header */
 .header-bar {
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

 /* Container */
 .container {
  max-width: 1300px;
  margin: 120px auto 40px auto;
  padding: 0 16px;
  text-align: center;
 }

 h2 {
  font-size: 1.8rem;
  color: #006a02;
  font-weight: bold;
  margin: 16px 0;
 }

 /* Tombol home/back */
 .header {
  display: flex;
  justify-content: center;
  gap: 16px;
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

 /* Gambar flyer */
 .container img {
  width: 100%;
  max-width: 800px;
  height: auto;
  border-radius: 16px;
  box-shadow: 0 4px 24px rgba(0, 0, 0, 0.1);
  margin: 0 auto 40px auto;
  display: block;
 }

 /* Footer */
 footer {
  text-align: center;
  padding: 16px;
  background: #c5eec7;
  color: #000;
  font-size: 14px;
  border-radius: 12px 12px 0 0;
 }

 /* Responsive */
 @media (max-width: 768px) {
  h2 {
   font-size: 1.5rem;
  }

  .btn-icon {
   width: 36px;
   height: 36px;
   font-size: 16px;
  }

  .container img {
   max-width: 95%;
  }
 }
 </style>
</head>

<body>

 <!-- Header -->
 <header class="header-bar">
  <img src="<?= base_url('assets/icons/sakinah_logo.png'); ?>" class="logo" alt="Logo Sakinah Mart">
 </header>

 <div class="container">
  <div class="header">
   <a href="<?= site_url('user/'); ?>" class="btn-icon btn-home">
    <i class="fa-solid fa-house"></i>
   </a>
   <a href="<?= site_url('user/promo/'.$id_kategori); ?>" class="btn-icon btn-back">
    <i class="fa-solid fa-arrow-left"></i>
   </a>
  </div>

  <h2><?= $flyer->nama_flyer; ?></h2>

  <img src="<?= base_url('uploads/flyer/'.$flyer->gambar); ?>" alt="<?= $flyer->nama_flyer; ?>">
 </div>

 <footer>
  <p>© Copyright IT Team RSIS 2025. All Rights Reserved.</p>
 </footer>

</body>

</html>