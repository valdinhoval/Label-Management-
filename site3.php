<!-- header.php -->
<?php /* header.php - en-tête commun */ ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo isset($page_title)? $page_title : 'TechPartner'; ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <meta name="description" content="Vente de logiciels, matériel, installation et maintenance — Votre partenaire informatique de confiance." />
  
</head>
<body>
  <div class="container">
    <header>
      <div class="nav-inner">
        <div class="brand">
          <div class="logo">IT</div>
          <div>
            <div style="font-weight:800">TechPartner</div>
            <div style="font-size:13px;color:#94a3b8">Solutions & Maintenance</div>
          </div>
        </div>
        <div class="nav-right">
          <nav>
            <ul class="menu">
              <li class="dropdown"><a href="index.php">Accueil</a></li>
              <li class="dropdown"><a href="services.php">Services</a>
                <ul class="submenu">
                  <li><a href="services.php#logiciels">Vente de logiciels</a></li>
                  <li><a href="services.php#materiel">Matériel informatique</a></li>
                  <li><a href="installation.php">Installation</a></li>
                  <li><a href="maintenance.php">Maintenance</a></li>
                </ul>
              </li>
              <li class="dropdown"><a href="produits.php">Produits</a>
                <ul class="submenu">
                  <li><a href="produits.php#erp">ERP</a></li>
                  <li><a href="produits.php#antivirus">Antivirus</a></li>
                  <li><a href="produits.php#cloud">Solutions Cloud</a></li>
                </ul>
              </li>
              <li class="dropdown"><a href="about.php">À propos</a></li>
              <li class="dropdown"><a href="contact.php">Contact</a></li>
            </ul>
          </nav>
        </div>
        <div class="burger">
          <button onclick="document.querySelector('.nav-right').classList.toggle('open')">☰</button>
        </div>
      </div>
    </header>

<!-- index.php -->
<?php /* index.php - page d'accueil */
$page_title = 'Accueil - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card" style="margin-top:8px">
    <h1>Votre partenaire pour l'achat, l'installation et la maintenance</h1>
    <p style="color:#6b7280">Fourniture de logiciels professionnels, vente de matériel, déploiement et support continu. Nous accompagnons PME et grandes entreprises.</p>
  </section>
  <section style="display:grid;grid-template-columns:1fr 340px;gap:16px;margin-top:16px">
    <div>
      <div class="card">
        <h2>Nos services</h2>
        <ul>
          <li><a href="services.php#logiciels">Vente de logiciels</a></li>
          <li><a href="services.php#materiel">Vente de matériel</a></li>
          <li><a href="installation.php">Installation & déploiement</a></li>
          <li><a href="maintenance.php">Maintenance & support</a></li>
        </ul>
      </div>

      <div class="card" style="margin-top:12px">
        <h2>Produits phares</h2>
        <ul>
          <li><a href="produits.php#erp">ERP BusinessPro</a></li>
          <li><a href="produits.php#antivirus">SecureShield Antivirus</a></li>
          <li><a href="produits.php#cloud">BackupCloud</a></li>
        </ul>
      </div>
    </div>
    <aside class="card">
      <h3>Contact rapide</h3>
      <p style="color:#6b7280">Email: contact@techpartner.cm<br>Tel: +237 6X XX XX XX</p>
      <a class="cta" href="contact.php">Demander un devis</a>
    </aside>
  </section>
</main>
<?php include 'footer.php'; ?>

<!-- services.php -->
<?php /* services.php */
$page_title = 'Services - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card">
    <h1>Services</h1>
    <p style="color:#6b7280">Des solutions complètes pour couvrir l'ensemble de vos besoins informatiques.</p>
  </section>

  <section id="logiciels" class="card" style="margin-top:12px">
    <h2>Vente de logiciels</h2>
    <p class="muted">ERP, gestion commerciale, comptabilité, solutions de sauvegarde, antivirus, etc.</p>
    <ul>
      <li><a href="logiciels-gestion.php">Logiciels de gestion commerciale</a></li>
      <li><a href="logiciels-comptabilite.php">Logiciels de comptabilité</a></li>
      <li><a href="logiciels-securite.php">Solutions de sécurité</a></li>
    </ul>
  </section>

  <section id="materiel" class="card" style="margin-top:12px">
    <h2>Matériel informatique</h2>
    <p class="muted">PC, imprimantes, serveurs, routeurs, accessoires.</p>
    <ul>
      <li><a href="materiels-ordinateurs.php">Ordinateurs & postes de travail</a></li>
      <li><a href="materiels-reseaux.php">Réseaux & infrastructure</a></li>
      <li><a href="materiels-accessoires.php">Accessoires & périphériques</a></li>
    </ul>
  </section>
</main>
<?php include 'footer.php'; ?>

<!-- logiciels-gestion.php -->
<?php /* logiciels-gestion.php */
$page_title = 'Logiciels de gestion - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>Logiciels de gestion commerciale</h1><p class="muted">Solutions pour la facturation, le stock, la relation client (CRM) et la gestion commerciale.</p>
  <ul>
    <li>BusinessPro ERP - gestion complète</li>
    <li>MiniFact - facturation rapide</li>
  </ul>
  </section>
</main>
<?php include 'footer.php'; ?>

<!-- logiciels-comptabilite.php -->
<?php /* logiciels-comptabilite.php */
$page_title = 'Logiciels de comptabilite - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>Logiciels de comptabilité</h1><p class="muted">Systèmes conformes aux normes locales pour la gestion comptable et les déclarations fiscales.</p></section>
</main>
<?php include 'footer.php'; ?>

<!-- logiciels-securite.php -->
<?php /* logiciels-securite.php */
$page_title = 'Solutions de securite - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>Solutions de sécurité</h1><p class="muted">Antivirus professionnels, pare-feu, chiffrement et audits de sécurité.</p></section>
</main>
<?php include 'footer.php'; ?>

<!-- materiels-ordinateurs.php -->
<?php /* materiels-ordinateurs.php */
$page_title = 'Ordinateurs - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>Ordinateurs & postes de travail</h1><p class="muted">Configurations pour bureaux, stations graphiques et serveurs.</p></section>
</main>
<?php include 'footer.php'; ?>

<!-- materiels-reseaux.php -->
<?php /* materiels-reseaux.php */
$page_title = 'Réseaux - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>Réseaux & infrastructure</h1><p class="muted">Routeurs, commutateurs, Wi-Fi d'entreprise, et solutions de virtualisation.</p></section>
</main>
<?php include 'footer.php'; ?>

<!-- materiels-accessoires.php -->
<?php /* materiels-accessoires.php */
$page_title = 'Accessoires - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>Accessoires & périphériques</h1><p class="muted">Imprimantes, onduleurs, claviers, souris, et consommables.</p></section>
</main>
<?php include 'footer.php'; ?>

<!-- produits.php -->
<?php /* produits.php */
$page_title = 'Produits - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>Produits</h1>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-top:12px">
      <div class="card"><h3 id="erp">ERP BusinessPro</h3><p class="muted">Gestion commerciale & facturation.</p><a href="produit-erp.php">Détail</a></div>
      <div class="card"><h3 id="antivirus">SecureShield Antivirus</h3><p class="muted">Protection multi-postes.</p><a href="produit-antivirus.php">Détail</a></div>
      <div class="card"><h3 id="cloud">BackupCloud</h3><p class="muted">Sauvegarde & restauration.</p><a href="produit-cloud.php">Détail</a></div>
    </div>
  </section>
</main>
<?php include 'footer.php'; ?>

<!-- produit-erp.php -->
<?php /* produit-erp.php */
$page_title = 'ERP BusinessPro - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>ERP BusinessPro</h1><p class="muted">Solution ERP pour PME : ventes, achats, inventaire, comptabilité et reporting.</p>
  <a class="cta" href="contact.php">Demander une démo</a></section>
</main>
<?php include 'footer.php'; ?>

<!-- produit-antivirus.php -->
<?php /* produit-antivirus.php */
$page_title = 'SecureShield - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>SecureShield Antivirus</h1><p class="muted">Protection endpoint, déploiement centralisé et mises à jour automatiques.</p>
  <a class="cta" href="contact.php">Obtenir une offre</a></section>
</main>
<?php include 'footer.php'; ?>

<!-- produit-cloud.php -->
<?php /* produit-cloud.php */
$page_title = 'BackupCloud - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>BackupCloud</h1><p class="muted">Sauvegarde cloud, chiffrée et plan de restauration.</p>
  <a class="cta" href="contact.php">Souscrire</a></section>
</main>
<?php include 'footer.php'; ?>

<!-- installation.php -->
<?php /* installation.php */
$page_title = 'Installation - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>Installation & Déploiement</h1>
    <p class="muted">Installation des applications, configuration réseau, migrations et déploiements sur site.</p>
  </section>
</main>
<?php include 'footer.php'; ?>

<!-- maintenance.php -->
<?php /* maintenance.php */
$page_title = 'Maintenance - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>Maintenance & Support</h1>
    <p class="muted">Contrats annuels, support 24/7, interventions préventives et correctives.</p>
  </section>
</main>
<?php include 'footer.php'; ?>

<!-- about.php -->
<?php /* about.php */
$page_title = 'A propos - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>À propos</h1>
    <p class="muted">TechPartner accompagne les entreprises depuis 2015. Mission : fournir des solutions fiables, sécurisées et adaptées au besoin client.</p>
  </section>
</main>
<?php include 'footer.php'; ?>

<!-- contact.php -->
<?php /* contact.php */
$page_title = 'Contact - TechPartner';
include 'header.php'; ?>
<main>
  <section class="card"><h1>Contact</h1>
    <form action="contact-send.php" method="post">
      <input type="text" name="name" placeholder="Nom" required style="width:100%;padding:10px;border-radius:8px;margin:6px 0;border:1px solid #e6e9ef">
      <input type="email" name="email" placeholder="Email" required style="width:100%;padding:10px;border-radius:8px;margin:6px 0;border:1px solid #e6e9ef">
      <input type="tel" name="phone" placeholder="Téléphone" style="width:100%;padding:10px;border-radius:8px;margin:6px 0;border:1px solid #e6e9ef">
      <select name="service" style="width:100%;padding:10px;border-radius:8px;margin:6px 0;border:1px solid #e6e9ef">
        <option value="">Sélectionner le service</option>
        <option value="logiciels">Vente de logiciels</option>
        <option value="materiel">Vente matériel</option>
        <option value="installation">Installation</option>
        <option value="maintenance">Maintenance</option>
      </select>
      <textarea name="message" rows="5" placeholder="Votre message" style="width:100%;padding:10px;border-radius:8px;margin:6px 0;border:1px solid #e6e9ef"></textarea>
      <button class="cta" type="submit">Envoyer</button>
    </form>
  </section>
</main>
<?php include 'footer.php'; ?>

<!-- contact-send.php -->
<?php /* contact-send.php - traitement simple du formulaire (sans librairie) */
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = strip_tags(trim($_POST['name'] ?? ''));
  $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
  $phone = strip_tags(trim($_POST['phone'] ?? ''));
  $service = strip_tags(trim($_POST['service'] ?? ''));
  $message = strip_tags(trim($_POST['message'] ?? ''));

  if(!$name || !$email){
    header('Location: contact.php?error=1'); exit;
  }
  $to = 'contact@techpartner.cm';
  $subject = "Nouveau message - site web";
  $body = "Nom: $name\nEmail: $email\nTel: $phone\nService: $service\n\nMessage:\n$message";
  $headers = "From: $name <$email>\r\nReply-To: $email";
  // tentative d'envoi (fonction mail native) - sur certaines config, mail() n'est pas opérationnel
  $sent = mail($to, $subject, $body, $headers);
  header('Location: contact.php?sent=' . ($sent? '1' : '0'));
}
?>

<!-- footer.php -->
<?php /* footer.php - pied de page commun */ ?>
  <footer>
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap">
      <div>
        <strong>TechPartner</strong><br>
        <small style="color:#94a3b8">Douala, Cameroun • contact@techpartner.cm</small>
      </div>
      <div style="font-size:13px;color:#94a3b8">© <?php echo date('Y'); ?> TechPartner — Tous droits réservés</div>
    </div>
  </footer>
  </div>
  <script>
    // simple mobile nav toggle
    document.addEventListener('click', function(e){
      if(e.target.closest('.burger button')) return;
      // close if click outside when open
      var nav = document.querySelector('.nav-right.open');
      if(nav && !e.target.closest('.nav-right')) nav.classList.remove('open');
    });
  </script>
</body>
</html>
