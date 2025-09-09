<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Remake RSHP Unair</title>
    <style>
      body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: #fff;
      }
      header {
        display: flex;
        align-items: center;
        background: #fff;
        border-bottom: 2px solid #eee;
        justify-content: center;
      }
      header img {
        height: 80px;
        align-self: center;
      }
      .bar-kuning {
        background: #ffd600;
        height: 30px;
        font-weight: bold;
        display: flex;
        justify-content: flex-end;
        gap: 30px;
        font-size: 15px;
      }


      .container {
        max-width: 1400px;
        margin: 30px auto 0 auto;
        padding: 0 20px;
        display: flex;
        gap: 30px;
        align-items: flex-start;
      }
      .konten-kiri {
        max-width: 600px;
        padding: 10px 50px;
        align-items: center;
        display: flex;
        flex-direction: column;
      }
      .konten-kiri h1 {
        color: #1436a3;
        margin-bottom: 10px;
        text-align: center;
      }
      .konten-kiri p {
        font-size: 16px;
        color: #222;
        text-align: center;
      }
      .konten-kanan {
        max-width: 600px;
        padding: 10px 50px;
      }
      .konten-kanan iframe {
        width: 560px;
        height: 315px;
        margin: 20px;
        border: none;
      }
      .btn-kuning {
        background: #ffd600;
        color: #222;
        border: none;
        padding: 15px 40px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 5px;
        margin-bottom: 20px;
        cursor: pointer;
        margin-top: 10px;
        text-decoration: none;
        display: inline-block;
      }
      .btn-biru {
        background: #36a3d9;
        color: #fff;
        border: none;
        padding: 15px 40px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 5px;
        margin-bottom: 20px;
        cursor: pointer;
        margin-top: 10px;
        text-decoration: none;
        display: inline-block;
      }


    .container-berita {
      max-width: 1100px;
      margin: 40px auto 40px auto;
      padding: 0 20px;
    }
    .berita-list {
      display: flex;
      gap: 24px;
      justify-content: center;
      flex-wrap: wrap;
      }
    .berita-item {
      width: 320px;
      background: #fafafa;
      border-radius: 8px;
      box-shadow: 0 2px 8px #0001;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 20px;
      }
    .berita-item img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .berita-item h3 {
      font-weight: bold;
      font-size: 18px;
      margin: 15px 15px 5px 15px;
      color: #1436a3;
      text-align: center;
    }
    .berita-item p {
      font-size: 15px;
      color: #444;
      margin: 0 15px 15px 15px;
      text-align: center;
    }
    .footer {
      background: #1436a3;
      color: #fff;
      padding: 18px 0;
      font-size: 15px;
      margin-top: 40px;
    }
    </style>
  </head>



  <body>

    <?php include 'navbarrshp.php'; ?>

    <header>
      <img src="../aset/logogabungan.png" alt="logo_gabungan">
    </header>
    <div class="bar-kuning"></div>

    <div class="container">
      <div class="konten-kiri">
        <h1 id="home">Selamat Datang di <span style="color:#ffd600;"><br>RSHP Universitas Airlangga</span></h1>
        <button class="btn-kuning">PENDAFTARAN ONLINE</button>
        <p>Rumah Sakit Hewan Pendidikan Universitas Airlangga berinovasi untuk selalu meningkatkan kualitas pelayanan, maka dari itu Rumah Sakit Hewan Pendidikan Universitas Airlangga mempunyai fitur pendaftaran online yang mempermudah untuk mendaftarkan hewan kesayangan anda</p>
        <button class="btn-biru">KONSULTASI ONLINE</button>
      </div>
      <div class="konten-kanan">
        <iframe
          src="https://www.youtube.com/embed/rCfvZPECZvE">
        </iframe>
      </div>
    </div>

    <div class="container-berita">
      <h2 style="text-align: center;">Berita Terkini</h2>
      <div class="berita-list">
        <div class="berita-item">
          <img src="../aset/kucingkecil.jpg" alt="kucingkecil">
          <h3>Tips Merawat Kucing Kecil</h3>
          <p>Pelajari cara merawat kucing kecil kesayangan Anda agar tetap sehat dan aktif setiap hari</p>
        </div>
        <div class="berita-item">
          <img src="../aset/kucingbesar.jpg" alt="kucingbesar">
          <h3>Tips Merawat Kucing Besar</h3>
          <p>Pelajari cara merawat kucing besar kesayangan Anda agar tetap sehat dan aktif setiap hari</p>
        </div>
        <div class="berita-item">
          <img src="../aset/kucingbesarbanget.jpg" alt="kucingbesarbanget">
          <h3>Tips Merawat Kucing Besar Banget</h3>
          <p>Pelajari cara merawat kucing besar banget kesayangan Anda agar tetap sehat dan aktif setiap hari</p>
        </div>
      </div>
    </div>

    <footer class="footer">
      <table style="width:100%;">
        <tr>
          <td style="text-align:left; padding-left:40px;">
            &copy; 2024 Universitas Airlangga. All Rights Reserved
          </td>
          <td style="text-align:right; padding-right:40px;">
            <b>RUMAH SAKIT HEWAN PENDIDIKAN</b><br>
            GEDUNG RS HEWAN PENDIDIKAN<br>
            rshp@fkh.unair.ac.id<br>
            Telp : 031 5927832<br>
            Kampus C Universitas Airlangga<br>
            Surabaya 60115, Jawa Timur
          </td>
        </tr>
      </table>
    </footer>

  </body>
</html>