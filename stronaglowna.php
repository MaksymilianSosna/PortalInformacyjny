<!DOCTYPE html>
<html lang="pl">
  <?php
    $db = mysqli_connect("localhost", "root", "", "mopsik");
  ?>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mopsik - Portal Influencerów</title>
  <link rel="stylesheet" href="styl.css">
</head>
<body>

  <!-- HEADER -->
  <header class="hero">

    <nav class="navbar">
      <div class="logo">Mopsik</div>

      <ul class="nav-links">
        <li><a href="aktualnosci.php">Aktualności</a></li>
        <li><a href="#">Influencerzy</a></li>
        <li><a href="#">Trendy</a></li>
        <li><a href="#">Drama</a></li>
        <li><a href="#">Kontakt</a></li>
      </ul>
    </nav>

    <div class="hero-content">

      <div class="hero-text">
        <p class="small-text">Portal o świecie influencerów</p>

        <h1>
          Najnowsze informacje<br>
          ze świata social media
        </h1>

        <p class="hero-description">
          Dramы, trendy, viralowe akcje oraz newsy o influencerach
          w jednym miejscu.
        </p>

        <button>Czytaj więcej</button>
      </div>

      <div class="hero-image">
        <div class="image-placeholder">
          <?php
            $query1 = "SELECT zdjecia.zdjecia FROM zdjecia WHERE zdjecia.id = 1;";
            $result = mysqli_query($db,$query1);
            while($row = mysqli_fetch_array($result)){
              echo "<img src='$row[0]' alt='zdjecie' id='sk'>";
            }
          ?>
        </div>
      </div>

    </div>
  </header>

  <!-- ADVANTAGES -->
  <section class="advantages">

    <div class="section-title">
      <p>Dlaczego Mopsik?</p>
      <h2>Zalety portalu</h2>
    </div>

    <div class="advantages-grid">

      <div class="card">
        <div class="icon">
          <?php
            $query1 = "SELECT zdjecia.zdjecia FROM zdjecia WHERE zdjecia.id = 3;";
            $result = mysqli_query($db,$query1);
            while($row = mysqli_fetch_array($result)){
              echo "<img src='$row[0]' alt='zdjecie' id='mm'>";
            }
          ?>
        </div>
        <h3>Newsy</h3>
        <p>Codzienne informacje ze świata influencerów.</p>
      </div>

      <div class="card">
        <div class="icon">
                    <?php
            $query1 = "SELECT zdjecia.zdjecia FROM zdjecia WHERE zdjecia.id = 4;";
            $result = mysqli_query($db,$query1);
            while($row = mysqli_fetch_array($result)){
              echo "<img src='$row[0]' alt='zdjecie' id='mm'>";
            }
          ?>
        </div>
        <h3>Trendy</h3>
        <p>Najpopularniejsze trendy TikToka i Instagrama.</p>
      </div>

      <div class="card">
        <div class="icon">
                    <?php
            $query1 = "SELECT zdjecia.zdjecia FROM zdjecia WHERE zdjecia.id = 5;";
            $result = mysqli_query($db,$query1);
            while($row = mysqli_fetch_array($result)){
              echo "<img src='$row[0]' alt='zdjecie' id='mm'>";
            }
          ?>
        </div>
        <h3>Rankingi</h3>
        <p>Top influencerzy i viralowe profile.</p>
      </div>

      <div class="card">
        <div class="icon">
                    <?php
            $query1 = "SELECT zdjecia.zdjecia FROM zdjecia WHERE zdjecia.id = 6;";
            $result = mysqli_query($db,$query1);
            while($row = mysqli_fetch_array($result)){
              echo "<img src='$row[0]' alt='zdjecie' id='mm'>";
            }
          ?>
        </div>
        <h3>Drama</h3>
        <p>Najgłośniejsze afery i konflikty internetu.</p>
      </div>

    </div>
  </section>

  <!-- VALUE SECTION -->
  <section class="value-section">

    <div class="value-text">
      <h2>Co znajdziesz na Mopsiku?</h2>

      <p>
        Portal Mopsik skupia najważniejsze informacje dotyczące
        influencerów, YouTuberów oraz trendów social media.
      </p>

      <div class="stats">

        <div class="stat-box">
          <h3>500+</h3>
          <p>Artykułów</p>
        </div>

        <div class="stat-box">
          <h3>100K</h3>
          <p>Użytkowników</p>
        </div>

      </div>
    </div>

    <div class="value-image">
      <div class="image-placeholder large">
        <img src="fagata.jpg" alt="fagata" id='fagata'>
      </div>
    </div>

  </section>

  <!-- FEATURES -->
  <section class="features">

    <div class="video-box">
      ▶
    </div>

    <div class="features-content">

      <h2>Najpopularniejsze tematy</h2>

      <p>
        Śledzimy trendy i publikujemy najgorętsze newsy
        influencerów każdego dnia.
      </p>

      <div class="features-grid">

        <div class="feature-item">TikTok</div>
        <div class="feature-item">Instagram</div>
        <div class="feature-item">YouTube</div>
        <div class="feature-item">Drama</div>
        <div class="feature-item">Lifestyle</div>
        <div class="feature-item">Viral</div>

      </div>

    </div>

  </section>

</body>
  <?php
    mysqli_close($db);
  ?>
</html>