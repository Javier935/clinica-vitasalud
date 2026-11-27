# Clínica Médica VitaSalud (PHP 8 MVC + MySQL + REST API)

## Pasos rápidos para subir a GitHub y desplegar en Render (Gratis con HTTPS)

1. **Crear Base de Datos MySQL gratuita en la nube (2 minutos):**
   - Entra a [Aiven.io](https://aiven.io/) o [Clever Cloud](https://www.clever-cloud.com/) y crea un servicio **MySQL** gratuito.
   - Copia los datos de conexión: `Host`, `Port`, `Database Name`, `User` y `Password`.
   - Importa el archivo `database/clinica_medica.sql` usando MySQL Workbench, DBeaver o phpMyAdmin.

2. **Subir esta carpeta a GitHub:**
   - Crea un repositorio nuevo en GitHub (ej. `clinica-vitasalud`).
   - Sube todo el contenido de la carpeta `clinica_vitasalud/` (asegúrate de que `Dockerfile`, `public/` y `src/` queden en la raíz del repositorio).

3. **Desplegar en Render:**
   - Entra a [Render.com](https://render.com/) -> **New +** -> **Web Service**.
   - Conecta tu repositorio de GitHub `clinica-vitasalud`.
   - Render detectará automáticamente el **Dockerfile** (Language: `Docker`).
   - En la sección **Environment Variables**, agrega:
     - `DB_HOST` = (el host de tu MySQL en la nube)
     - `DB_PORT` = (el puerto, ej. `3306` o el que te dé Aiven)
     - `DB_NAME` = `clinica_medica` (o el nombre de tu BD)
     - `DB_USER` = (tu usuario MySQL)
     - `DB_PASS` = (tu contraseña MySQL)
     - `DB_SSL_MODE` = `REQUIRED` (si usas Aiven)
   - Haz clic en **Create Web Service**. En ~2 minutos tendrás tu URL `https://...onrender.com` funcionando.
