<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <title>Biuty – Creșterea Sprâncenelor</title>
  <link rel="stylesheet" href="style.css">
  <script defer src="script.js"></script>
</head>
<body>
  <header>
    <h1>Biuty – Ghid pentru Sprâncene Frumoase</h1>
    <nav>
      <a href="#info">Informații</a>
      <a href="#galerie">Galerie</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <section id="hero">
    <h2>Redescoperă frumusețea naturală a sprâncenelor tale</h2>
    <p>Te ajutăm cu sfaturi, produse recomandate și rutine eficiente pentru o creștere sănătoasă.</p>
  </section>

  <section id="info">
    <h2>Cum să stimulezi creșterea sprâncenelor?</h2>
    <ul>
      <li>Folosește uleiuri naturale precum ricin, migdale sau argan.</li>
      <li>Evita smulgerea excesivă.</li>
      <li>Exfoliază delicat zona sprâncenelor o dată pe săptămână.</li>
      <li>Aplică seruri special formulate pentru creștere.</li>
    </ul>
  </section>

  <section id="galerie">
    <h2>Rezultate reale</h2>
    <div class="gallery">
      <img src="images/brow1.jpg" alt="Sprâncene naturale">
      <img src="images/brow2.jpg" alt="Proces de creștere">
      <img src="images/brow3.jpg" alt="Rezultat final">
    </div>
  </section>

  <section id="contact">
    <h2>Contactează-ne</h2>
    <form method="post" action="">
      <input type="text" name="nume" placeholder="Numele tău" required>
      <input type="email" name="email" placeholder="Emailul tău" required>
      <textarea name="mesaj" placeholder="Mesajul tău..." required></textarea>
      <button type="submit">Trimite</button>
    </form>
    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nume = htmlspecialchars($_POST["nume"]);
        $email = htmlspecialchars($_POST["email"]);
        $mesaj = htmlspecialchars($_POST["mesaj"]);
        echo "<p class='success'>Mulțumim, $nume! Mesajul a fost primit.</p>";
        // Aici poți adăuga trimiterea pe email sau salvarea într-un fișier
      }
    ?>
  </section>

  <footer>
    <p>&copy; 2025 Biuty – Frumusețe Naturală</p>
  </footer>
</body>
</html>
