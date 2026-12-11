#!/bin/bash
# Habilita HTTPS (puerto 443), bloquea HTTP (puerto 80) y activa Secure + HttpOnly
sudo sed -i 's/^Listen 80/#Listen 80/' /etc/apache2/ports.conf
sudo a2dissite 000-default.conf > /dev/null
sudo a2ensite default-ssl.conf > /dev/null
sudo tee /var/www/html/config.php > /dev/null <<'PHP'
<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
session_start();
?>
PHP
sudo rm -f /var/lib/php/sessions/sess_*
sudo systemctl restart apache2
echo ">>> MODO SEGURO (HTTPS puerto 443 + Secure + HttpOnly) ACTIVO"
