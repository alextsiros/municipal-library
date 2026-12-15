
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Δημοτική Βιβλιοθήκη | Αρχική</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- Website CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Header and navigation -->
    <header class="site-header">
        <div class="container header-content">

            <div class="logo">
                <h1>Δημοτική Βιβλιοθήκη</h1>
                <p>Ένας κόσμος γνώσης για όλους</p>
            </div>

            <nav class="main-nav" aria-label="Κύριο μενού">
                <a href="#home">Αρχική</a>
                <a href="#about">Η Βιβλιοθήκη</a>
                <a href="#services">Υπηρεσίες</a>
                <a href="#contact">Επικοινωνία</a>
                <a href="login.php" class="login-btn">Σύνδεση</a>
                <a href="register.php" class="register-btn">Εγγραφή</a>
            </nav>

        </div>
    </header>

    <main>

        <!-- Welcome section -->
        <section id="home" class="hero">
            <div class="container">

                <h2>Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη</h2>

                <p>
                    Ανακαλύψτε τον κόσμο των βιβλίων,
                    της γνώσης και της δημιουργίας.
                </p>

                <a href="#services" class="hero-btn">
                    Ανακαλύψτε τις υπηρεσίες μας
                </a>

            </div>
        </section>

        <!-- About the library -->
        <section id="about" class="content-section">
            <div class="container">

                <h2>Η Βιβλιοθήκη μας</h2>

                <p>
                    Η Δημοτική Βιβλιοθήκη αποτελεί έναν χώρο
                    γνώσης, πολιτισμού και εκπαίδευσης.
                    Στόχος της είναι η προώθηση της φιλαναγνωσίας
                    και η πρόσβαση των πολιτών στη γνώση.
                </p>

            </div>
        </section>

        <!-- Library services -->
        <section id="services" class="content-section services">
            <div class="container">

                <h2>Οι Υπηρεσίες μας</h2>

                <div class="services-grid">

                    <div class="service-card">
                        <h3>Κατάλογος Βιβλίων</h3>
                        <p>
                            Αναζητήστε βιβλία και ενημερωθείτε
                            για τη διαθεσιμότητά τους.
                        </p>
                    </div>

                    <div class="service-card">
                        <h3>Κρατήσεις Βιβλίων</h3>
                        <p>
                            Τα εγγεγραμμένα μέλη θα μπορούν
                            να πραγματοποιούν κρατήσεις βιβλίων.
                        </p>
                    </div>

                    <div class="service-card">
                        <h3>Δανεισμοί Βιβλίων</h3>
                        <p>
                            Παρακολουθήστε τους δανεισμούς
                            και τις ημερομηνίες επιστροφής.
                        </p>
                    </div>

                </div>

            </div>
        </section>

        <!-- Contact and map -->
        <section id="contact" class="content-section">
            <div class="container">

                <h2>Επικοινωνία</h2>

                <p>
                    Επικοινωνήστε με τη Δημοτική Βιβλιοθήκη
                    για πληροφορίες σχετικά με τις υπηρεσίες
                    και τη λειτουργία της.
                </p>

                <div class="contact-details">
                    <h3>Πού θα μας βρείτε</h3>
                    <p>
                        Δημοτική Βιβλιοθήκη Πατρών<br>
                        Μαιζώνος 110, Πάτρα, 26221
                    </p>
                </div>

                <h3 class="map-heading">Η τοποθεσία μας</h3>

                <!-- Leaflet map container -->
                <div id="library-map"
                     role="region"
                     aria-label="Χάρτης Δημοτικής Βιβλιοθήκης Πατρών">
                </div>

            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <p>
                &copy; 2026 Δημοτική Βιβλιοθήκη.
                Με επιφύλαξη παντός δικαιώματος.
            </p>
        </div>
    </footer>

    <!-- Leaflet JavaScript library -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Our map JavaScript -->
    <script src="js/map.js"></script>

</body>
</html>
