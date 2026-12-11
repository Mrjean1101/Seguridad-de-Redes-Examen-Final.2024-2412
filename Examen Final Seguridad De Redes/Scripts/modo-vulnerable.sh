#!/bin/bash
# Habilita HTTP (puerto 80) y desactiva las banderas Secure y HttpOnly para demostración del ataque
sudo sed -i 's/^#Listen 80/Listen 80/' /etc/apache2/ports.conf
sudo a2ensite 000-default.conf > /dev/null
sudo a2dissite default-ssl.conf > /dev/null
sudo tee /var/www/html/config.php > /dev/null <<'PHP'
<?php
ini_set('session.cookie_httponly', 0);
ini_set('session.cookie_secure', 0);
session_start();
?>
PHP
sudo rm -f /var/lib/php/sessions/sess_*
sudo systemctl restart apache2
echo ">>> MODO VULNERABLE (HTTP puerto 80) ACTIVO"
