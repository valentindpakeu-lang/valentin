<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Contact';

ob_start();
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-envelope"></i> Nous contacter</h1>
        <p>Une question ? Besoin d'aide ? Contactez-nous</p>
    </div>
</div>

<div class="contact-container">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2><i class="fas fa-address-card"></i> Nos coordonnées</h2>
                
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <strong>Téléphone</strong>
                        <p><a href="tel:+23560349594">+235 60 34 95 94</a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fab fa-whatsapp"></i>
                    <div>
                        <strong>WhatsApp</strong>
                        <p><a href="https://wa.me/23560349594" target="_blank">+235 60 34 95 94</a></p>
                        <small>Cliquez pour nous écrire directement</small>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <strong>Email</strong>
                        <p><a href="mailto:contact@airteltchad.com">valentin@airteltchad.com</a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <strong>Adresse</strong>
                        <p>N'Djamena, Tchad</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <strong>Horaires d'ouverture</strong>
                        <p>Lundi - Samedi: 8h - 20h<br>Dimanche: 10h - 14h</p>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-card">
                <h2><i class="fas fa-paper-plane"></i> Envoyez-nous un message</h2>
                <p>Vous serez redirigé vers WhatsApp pour nous contacter directement</p>
                <a href="https://wa.me/23560349594?text=Bonjour%2C%20je%20souhaite%20avoir%20des%20informations%20sur%20vos%20services%20Airtel" 
                   target="_blank" class="btn-whatsapp-large">
                    <i class="fab fa-whatsapp"></i> Nous contacter sur WhatsApp
                </a>
                <div class="qr-code">
                    <p>Ou scannez ce QR code avec votre téléphone :</p>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=https://wa.me/23560349594" alt="QR Code WhatsApp">
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.page-header {
    background: linear-gradient(135deg, #1a1a2e, #2d2d4a);
    color: white;
    padding: 80px 0;
    margin-top: 70px;
    text-align: center;
}
.contact-container {
    padding: 3rem 0;
}
.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}
.contact-info, .contact-form-card {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
.contact-info h2, .contact-form-card h2 {
    margin-bottom: 1.5rem;
    color: #1a1a2e;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.info-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #eee;
}
.info-item i {
    font-size: 1.5rem;
    width: 40px;
    color: #e60012;
}
.info-item strong {
    display: block;
    font-size: 0.9rem;
    color: #6c757d;
}
.info-item p {
    margin: 0;
    font-size: 1rem;
}
.info-item a {
    color: #1a1a2e;
    text-decoration: none;
}
.info-item a:hover {
    color: #e60012;
}
.btn-whatsapp-large {
    display: inline-block;
    background: #25d366;
    color: white;
    padding: 1rem 2rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    margin-top: 1rem;
    transition: all 0.3s;
}
.btn-whatsapp-large:hover {
    background: #128c7e;
    transform: translateY(-2px);
}
.qr-code {
    text-align: center;
    margin-top: 2rem;
    padding-top: 1rem;
    border-top: 1px solid #eee;
}
.qr-code img {
    margin-top: 0.5rem;
    border-radius: 10px;
}
@media (max-width: 768px) {
    .contact-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
$content = ob_get_clean();
require_once 'includes/header.php';
echo $content;
require_once 'includes/footer.php';
?>