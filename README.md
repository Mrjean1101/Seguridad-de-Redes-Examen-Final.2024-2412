# Examen Final - Seguridad de Redes: Session Hijacking y Mitigación HTTPS/TLS

* **Estudiante:** Jean Heriberto Alvarez Sierra
* **Matrícula:** 2024-2412
* **Asignatura:** Seguridad de Redes (ITLA)
* **Video Demostrativo:** [Ver demostración en vivo en YouTube](https://youtu.be/H9ouairQNfY)

---

## 1. Propósito del Laboratorio

El objetivo de este laboratorio es analizar, explotar y mitigar una vulnerabilidad crítica de gestión de sesiones web en un entorno de red aislado. Inicialmente, una aplicación interna de autenticación opera sobre **HTTP (puerto 80)** sin cifrado y emite identificadores de sesión (`PHPSESSID`) carentes de atributos de protección (`Secure` y `HttpOnly`). Mediante técnicas de duplicación de tráfico (*Port Mirroring*), se demuestra cómo un atacante dentro de la red puede interceptar la cookie de sesión en texto plano y suplantar la identidad de un usuario autenticado sin conocer sus credenciales. Posteriormente, se implementa una estrategia de endurecimiento (*hardening*) basada en **HTTPS (TLS 1.3)**, bloqueo estricto del puerto 80 y configuración segura de cookies para neutralizar el ataque.

---

## 2. Diagrama de la Topología

La topología implementada en PNETLab utiliza el direccionamiento IP `10.24.12.0/24` derivado de la matrícula **2024-2412**, interconectando el enrutador de borde (`R1-2024-2412`), el conmutador de acceso (`SW1-2024-2412`) y tres nodos finales:

```text
+--------------------------------------------------+
|             Router Cisco c7200                   |
|          Hostname: R1-2024-2412                  |
|          Interfaz e2/0: 10.24.12.1/24            |
+--------------------------------------------------+
                         |
                         | (e2/0)
                         | (Gi0/0)
                         v
+--------------------------------------------------+
|             Switch Cisco IOSvL2                  |
|          Hostname: SW1-2024-2412                 |
|          SVI VLAN 1: 10.24.12.2/24               |
|  [Espejo de tráfico PNETLab: eth2 ---> eth6]     |
+--------------------------------------------------+
         |               |               |
      (Gi0/1)         (Gi0/2)         (Gi0/3)
         |               |               |
         v               v               v
+----------------+ +----------------+ +----------------+
| Ubuntu Desktop | | Ubuntu Server  | |   Kali Linux   |
|   (Víctima)    | | (Servidor Web) | |   (Atacante)   |
| 10.24.12.20/24 | | 10.24.12.10/24 | | 10.24.12.30/24 |
| Navegador Web | | Apache2 + PHP  | | Wireshark/Web  |
+----------------+ +----------------+ +----------------+
```

---

## 3. Tabla de Direccionamiento IP

| Dispositivo | Hostname | Interfaz | Dirección IP | Máscara de Subred | Gateway | Rol en el Laboratorio |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| Router Cisco c7200 | `R1-2024-2412` | `Ethernet2/0` | `10.24.12.1` | `255.255.255.0` (`/24`) | N/A | Puerta de enlace predeterminada |
| Switch Cisco IOSvL2 | `SW1-2024-2412` | `VLAN 1` | `10.24.12.2` | `255.255.255.0` (`/24`) | `10.24.12.1` | Conmutación de capa de acceso |
| Servidor Web (Ubuntu) | `server1` | `ens37` | `10.24.12.10` | `255.255.255.0` (`/24`) | `10.24.12.1` | Aplicación web PHP / Apache2 |
| PC Usuario (Ubuntu Desktop) | `jean1` | `ens33` | `10.24.12.20` | `255.255.255.0` (`/24`) | `10.24.12.1` | Cliente legítimo (víctima) |
| Equipo Atacante (Kali Linux) | `kali` | `eth0` | `10.24.12.30` | `255.255.255.0` (`/24`) | `10.24.12.1` | Sniffing (Wireshark) e inyección |

---

## 4. Explicación Técnica del Ataque y la Mitigación

### Funcionamiento del Ataque (Session Hijacking sobre HTTP)
El protocolo **HTTP** transmite las cabeceras y el cuerpo de las peticiones en texto plano. Cuando la víctima inicia sesión en el portal interno, PHP asigna un token único (`PHPSESSID`) almacenado en una cookie del navegador para mantener el estado autenticado en peticiones posteriores. Al duplicar el tráfico de la interfaz del servidor web (`eth2`) hacia la interfaz del atacante (`eth6`) mediante `tc` (*Traffic Control* en PNETLab), Kali Linux captura las tramas HTTP con Wireshark, extrae el valor exacto de `PHPSESSID` y lo inyecta en su propio almacenamiento local. Al recargar la página, el servidor valida el identificador activo y otorga acceso completo al panel privado sin solicitar usuario ni contraseña.

### Controles de Mitigación Implementados
1. **Publicación mediante HTTPS (TLS 1.3 en puerto 443):** Se generó un certificado digital X.509 RSA de 2048 bits y se habilitó `mod_ssl` en Apache2. Todo el tráfico entre cliente y servidor viaja cifrado, impidiendo que un analizador de paquetes en la red lea credenciales o cookies de sesión.
2. **Atributo `Secure` (`session.cookie_secure = 1`):** Instruye al navegador a enviar la cookie `PHPSESSID` únicamente a través de conexiones cifradas HTTPS, evitando su exposición accidental por canales sin cifrar.
3. **Atributo `HttpOnly` (`session.cookie_httponly = 1`):** Impide que el valor de la cookie sea leído o manipulado mediante scripts del lado del cliente (`document.cookie` en JavaScript), mitigando el robo de sesiones a través de vulnerabilidades *Cross-Site Scripting* (XSS).
4. **Bloqueo de HTTP (puerto 80):** Se deshabilitó el VirtualHost inseguro (`000-default.conf`) y se cerró la escucha en el puerto `80` (`ports.conf`), eliminando conexiones en texto plano y previniendo ataques de degradación (*downgrade*).

---

## 5. Evidencias de Implementación y Pruebas

### Etapa 1: Estado Inicial (Antes del Ataque)

**Topología e Identidad del Laboratorio**

![Topología en PNETLab](Examen%20Final%20Seguridad%20De%20Redes/IMG/01_topologia.png)

**Conectividad Base Verificada (`10.24.12.0/24`)**

![Pruebas de Conectividad Base](Examen%20Final%20Seguridad%20De%20Redes/IMG/02_conectividad_base.png)

**Sesión Legítima en HTTP sin Banderas de Seguridad (`HttpOnly: false`, `Secure: false`)**

![Login HTTP Víctima](Examen%20Final%20Seguridad%20De%20Redes/IMG/03_login_http_victima.png)

---

### Etapa 2: Ejecución del Ataque (Session Hijacking)

**Interceptación de la Cookie `PHPSESSID` en Texto Plano con Wireshark**

![Captura Wireshark Cookie HTTP](Examen%20Final%20Seguridad%20De%20Redes/IMG/04_wireshark_cookie_http.png)

**Acceso No Autorizado desde Kali Linux Reutilizando la Cookie Robada**

![Session Hijacking en Kali Linux](Examen%20Final%20Seguridad%20De%20Redes/IMG/05_session_hijacking_kali.png)

---

### Etapa 3: Mitigación y Comprobación (Después)

**Verificación de Bloqueo del Puerto 80 (HTTP) y Disponibilidad del Puerto 443 (HTTPS)**

![Bloqueo HTTP y Puerto 443](Examen%20Final%20Seguridad%20De%20Redes/IMG/06_bloqueo_http_puerto_443.png)

**Sesión Protegida sobre HTTPS con Atributos `HttpOnly: true` y `Secure: true`**

![Cookie con Secure y HttpOnly](Examen%20Final%20Seguridad%20De%20Redes/IMG/07_cookie_secure_httponly.png)

**Tráfico Cifrado bajo TLS 1.3 en Wireshark (Cookie Oculta en el Puerto Espejo)**

![Tráfico Cifrado TLS en Wireshark](Examen%20Final%20Seguridad%20De%20Redes/IMG/08_wireshark_trafico_tls.png)

**Reutilización de Sesión Bloqueada en Kali Linux**

![Ataque Bloqueado en Kali Linux](Examen%20Final%20Seguridad%20De%20Redes/IMG/09_ataque_bloqueado_kali.png)

---

## 6. Estructura del Repositorio

* `Examen Final Seguridad De Redes/IMG/`: Capturas de pantalla del antes, el ataque y la mitigación.
* `Examen Final Seguridad De Redes/Running-Configs/`: Archivos de configuración exportados de `R1-2024-2412` y `SW1-2024-2412`.
* `Examen Final Seguridad De Redes/Scripts/`: Código fuente de la aplicación web PHP (`config.php`, `index.php`, `panel.php`, `logout.php`), configuración de *port mirroring* en PNETLab (`port-mirror-pnetlab.sh`) y scripts de endurecimiento (`modo-vulnerable.sh`, `modo-seguro.sh`).
* `README.md`: Documentación técnica del proyecto.

