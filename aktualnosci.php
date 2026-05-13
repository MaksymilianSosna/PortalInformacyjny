<!DOCTYPE html>
<html lang="pl">
  <?php
    $db = mysqli_connect("localhost", "root", "", "mopsik");
  ?>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Aktualności</title>

  <link rel="stylesheet" href="aktualnosci.css" />
</head>

<body>

  <!-- HERO -->

  <nav class="navbar">
  <div class="container nav-content">

    <div class="logo">
      Mopsik
    </div>

    <ul class="nav-links">
      <li><a href="stronaglowna.php">Strona główna</a></li>
      <li><a href="aktualnosci.html">Aktualności</a></li>
    </ul>

  </div>
</nav>

  <section class="hero">
    <div class="container hero-content">

      <div class="hero-text">
        <h1>Aktualności</h1>

        <p>
          Najnowsze informacje, wydarzenia oraz aktualizacje z życia firmy.
          Bądź na bieżąco z naszymi projektami i nowościami.
        </p>

        <a href="#" class="hero-btn">
          Czytaj więcej
        </a>
      </div>

      <div class="hero-image">
          <?php
            $query1 = "SELECT zdjecia.zdjecia FROM zdjecia WHERE zdjecia.id = 1;";
            $result = mysqli_query($db,$query1);
            while($row = mysqli_fetch_array($result)){
              echo "<img src='$row[0]' alt='zdjecie' id='sk'>";
            }
          ?>
      </div>

    </div>
  </section>

  <!-- NEWS -->

  <section class="news-section">

    <div class="container">

      <div class="section-title">
        <h2>Ostatnie wpisy</h2>
        <p>Sprawdź najnowsze artykuły i aktualności</p>
      </div>

      <div class="news-grid">

        <!-- CARD 1 -->

        <article class="news-card">

          <div class="news-image">
                      <?php
            $query1 = "SELECT zdjecia.zdjecia FROM zdjecia WHERE zdjecia.id = 1;";
            $result = mysqli_query($db,$query1);
            while($row = mysqli_fetch_array($result)){
              echo "<img src='$row[0]' alt='zdjecie' id='ss'>";
            }
          ?>
          </div>

          <div class="news-content">

            <div class="news-date">12 maja 2026</div>

            <h3>Nowa realizacja projektu</h3>

            <p>
              Zakończyliśmy kolejny etap wdrożenia nowoczesnych rozwiązań
              dla naszych klientów biznesowych.
            </p>

            <button class="read-more"
              data-title="Nowa realizacja projektu"
              data-text="Zakończyliśmy wdrożenie nowoczesnego systemu zarządzania projektami. Klienci otrzymują teraz szybszy dostęp i lepszą organizację procesów.">
              Czytaj więcej →
            </button>

          </div>

        </article>

        <!-- CARD 2 -->

        <article class="news-card">

          <div class="news-image">
                      <?php
            $query1 = "SELECT zdjecia.zdjecia FROM zdjecia WHERE zdjecia.id = 1;";
            $result = mysqli_query($db,$query1);
            while($row = mysqli_fetch_array($result)){
              echo "<img src='$row[0]' alt='zdjecie' id='ss'>";
            }
          ?>
          </div>

          <div class="news-content">

            <div class="news-date">08 maja 2026</div>

            <h3>Rozbudowa naszego zespołu</h3>

            <p>
              Do firmy dołączyli nowi specjaliści odpowiedzialni za rozwój
              działu projektowego i marketingowego.
            </p>

            <button class="read-more"
              data-title="Rozbudowa naszego zespołu"
              data-text="Zespół powiększył się o programistów, designerów i marketerów. Dzięki temu możemy realizować większe projekty.">
              Czytaj więcej →
            </button>

          </div>

        </article>

        <!-- CARD 3 -->

        <article class="news-card">

          <div class="news-image">
                      <?php
            $query1 = "SELECT zdjecia.zdjecia FROM zdjecia WHERE zdjecia.id = 1;";
            $result = mysqli_query($db,$query1);
            while($row = mysqli_fetch_array($result)){
              echo "<img src='$row[0]' alt='zdjecie' id='ss'>";
            }
          ?>
          </div>

          <div class="news-content">

            <div class="news-date">01 maja 2026</div>

            <h3>Nowoczesny redesign strony</h3>

            <p>
              Pracujemy nad nową wersją serwisu internetowego
              w minimalistycznym stylu.
            </p>

            <button class="read-more"
              data-title="Nowoczesny redesign strony"
              data-text="Nowa strona będzie szybsza, nowoczesna i w pełni responsywna. Wprowadzamy nowy design i lepszą nawigację.">
              Czytaj więcej →
            </button>

          </div>

        </article>

      </div>

    </div>

  </section>

  <!-- MODAL -->

  <div class="modal" id="modal">

    <div class="modal-box">

      <button class="close-btn" id="closeModal">×</button>

      <h2 id="modalTitle">Tytuł</h2>

      <p id="modalText">Treść</p>

    </div>

  </div>

  <!-- FOOTER -->

  <footer>
    © 2026 Twoja Firma — Wszystkie prawa zastrzeżone
  </footer>

  <!-- JS (NAPRAWIONE) -->
  <script>
    const modal = document.getElementById("modal");
    const modalTitle = document.getElementById("modalTitle");
    const modalText = document.getElementById("modalText");
    const closeModal = document.getElementById("closeModal");

    const buttons = document.querySelectorAll(".read-more");

    buttons.forEach(button => {
      button.addEventListener("click", () => {
        modalTitle.textContent = button.dataset.title;
        modalText.textContent = button.dataset.text;
        modal.classList.add("active");
      });
    });

    closeModal.addEventListener("click", () => {
      modal.classList.remove("active");
    });

    modal.addEventListener("click", (e) => {
      if (e.target === modal) {
        modal.classList.remove("active");
      }
    });
  </script>

</body>

</html>
