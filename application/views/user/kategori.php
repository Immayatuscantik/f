<!DOCTYPE html>
<html>

<head>
 <title>Diskon dan Promo</title>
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
  /* top margin agar tidak tertutup header */
  padding: 0 16px;
  text-align: center;
 }

 h1 {
  font-size: 1.8rem;
  color: #006a02;
  font-weight: bold;
  margin-bottom: 24px;
 }

 /* Grid Kategori */
 .kategori-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 24px;
  justify-items: center;
 }

 .card {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 4px 24px rgba(0, 0, 0, 0.10);
  text-decoration: none;
  color: inherit;
  width: 100%;
  max-width: 300px;
  overflow: hidden;
  transition: all 0.3s;
 }

 .card:hover {
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.14);
 }

 .card img {
  width: 100%;
  height: auto;
  display: block;
  object-fit: cover;
 }

 .card h3 {
  padding: 12px 8px;
  font-size: 1.2rem;
  color: #006a02;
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
 @media(max-width: 768px) {
  h1 {
   font-size: 1.5rem;
  }

  .card {
   max-width: 90%;
  }
 }

 @media(max-width: 480px) {
  h1 {
   font-size: 1.3rem;
  }

  .card {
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
  <h1>Diskon dan Promo</h1>

  <div class="kategori-grid">
   <?php foreach ($kategori as $k): ?>
   <?php if ($k->status == 'aktif'): ?>
   <a href="<?= site_url('user/promo/'.$k->id_kategori); ?>" class="card">
    <img src="<?= base_url('uploads/flyer/'.$k->thumbnail) ?>" alt="<?= $k->nama_kategori ?>">
    <h3><?= $k->nama_kategori; ?></h3>
   </a>
   <?php endif; ?>
   <?php endforeach; ?>
  </div>
 </div>

 <footer>
  <p>© Copyright IT Team RSIS 2025. All Rights Reserved.</p>
 </footer>

</body>

</html>