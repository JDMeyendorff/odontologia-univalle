# Configuración común del equipo con XAMPP (Linux y Windows)

## Objetivo: mismos motores y versiones en los cinco computadores

El proyecto se desarrollará con esta combinación:

| Componente | Versión acordada |
|---|---|
| XAMPP | Paquete Apache Friends que incluye PHP 8.4.28 |
| PHP CLI y Apache | PHP 8.4.28 |
| Base de datos | MariaDB 10.11.19 |
| Laravel | 13.x |
| Node.js / npm | Versión LTS instalada por cada integrante |
| Puerto de la base de datos | 3306 |

Apache Friends publicó paquetes XAMPP para Windows, Linux y macOS que incluyen PHP 8.3.37, 8.4.28 o 8.5.13, MariaDB 10.11.19, Apache 2.4.71 y phpMyAdmin 5.2.3. Para evitar diferencias entre máquinas, todos deben seleccionar la variante **PHP 8.4.28**. No mezclar paquetes de versiones distintas.

Laravel 13 requiere PHP 8.3 o superior y soporta MariaDB 10.3 o superior. MariaDB 10.11.19 de XAMPP cumple ese requisito.

Fuentes oficiales:
- [Descargas XAMPP - Apache Friends](https://www.apachefriends.org/download.html)
- [Anuncio de XAMPP 8.3.37 / 8.4.28 / 8.5.13 (20 de noviembre de 2026)](https://www.apachefriends.org/blog/new_xampp_20261120.html)
- [Requisitos de Laravel 13](https://laravel.com/docs/13.x/deployment)
- [Bases de datos soportadas por Laravel 13](https://laravel.com/docs/13.x/database)

## 1. Confirmar versiones antes de programar

Cada integrante debe compartir en el canal del equipo el resultado de:

```bash
php -v
composer --version
node --version
npm --version
```

También debe comprobar que PHP CLI procede de XAMPP y que está activa la extensión `pdo_mysql`:

```bash
php --ini
php -m
```

En la lista de módulos deben aparecer, como mínimo, `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `session`, `tokenizer` y `xml`.

**Importante:** ejecutar Laravel desde terminal utiliza el PHP CLI. No basta con que Apache muestre una versión de PHP distinta o más nueva. Composer también debe ejecutarse con el PHP de XAMPP.

## 2. Linux

XAMPP se instala normalmente en `/opt/lampp`.

Iniciar los servicios de XAMPP:

```bash
sudo /opt/lampp/lampp start
```

Agregar el PHP de XAMPP al PATH de la terminal actual:

```bash
export PATH="/opt/lampp/bin:$PATH"
which php
php -v
php --ini
php -m
composer --version
```

La salida de `which php` debe apuntar a `/opt/lampp/bin/php`. Para conservar esta configuración, agregar la línea `export PATH="/opt/lampp/bin:$PATH"` al archivo de inicio del shell usado por el integrante, por ejemplo `~/.bashrc` o `~/.zshrc`, y abrir una terminal nueva.

Si ya existe otro MySQL/MariaDB instalado en Linux y usa el puerto 3306, detener ese servicio antes de iniciar XAMPP o acordar un puerto diferente para todos. No mantener dos servidores de base de datos compitiendo por el mismo puerto.

## 3. Windows (PowerShell)

Instalar XAMPP en la ruta recomendada `C:\xampp`. En el panel de control de XAMPP, iniciar el servicio **MySQL** (el motor distribuido es MariaDB). Apache es opcional si se ejecuta Laravel con `php artisan serve`.

En la terminal PowerShell, anteponer el PHP de XAMPP al PATH de la sesión:

```powershell
$env:Path = "C:\xampp\php;$env:Path"
where.exe php
php -v
php --ini
php -m
composer --version
```

La primera ruta que reporte `where.exe php` debe ser `C:\xampp\php\php.exe`. Instalar o reconfigurar Composer para que use ese mismo ejecutable, no otra instalación PHP de Windows.

Si el puerto 3306 está ocupado, revisar qué proceso lo utiliza:

```powershell
netstat -ano | findstr :3306
```

No cambiar el puerto de forma aislada: cualquier cambio debe comunicarse y reflejarse en el `.env` local de cada integrante.

## 4. Crear la base de datos

Abrir [phpMyAdmin](http://localhost/phpmyadmin) desde el mismo computador. Crear una base de datos llamada:

`odontologia_univalle`

Usar codificación `utf8mb4` y collation `utf8mb4_unicode_ci`.

XAMPP utiliza MariaDB, no MySQL. Por eso en el archivo `.env` local se configura el driver MariaDB de Laravel:

```dotenv
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=odontologia_univalle
DB_USERNAME=root
DB_PASSWORD=
```

El usuario y contraseña deben coincidir con la instalación local. El ejemplo de XAMPP suele venir con root sin contraseña, pero es una configuración de desarrollo local, no de producción. No habilitar el acceso remoto de phpMyAdmin ni exponer el servidor de base de datos a Internet. Nunca compartir contraseñas ni subir el archivo `.env` a Git.

## 5. Integrar y ejecutar el proyecto

Desde la raíz del repositorio y después de cambiar a `develop`:

```bash
git switch develop
git pull origin develop
```

El repositorio inicial contiene los modelos, migraciones y documentación, pero todavía debe combinarse con el esqueleto oficial de Laravel 13. Generarlo en una carpeta temporal:

```bash
composer create-project laravel/laravel ../laravel-base "^13.0"
```

En Linux, copiar solamente archivos que todavía no existan en el repositorio:

```bash
rsync -a --ignore-existing \
  --exclude='.git' --exclude='.env' \
  --exclude='vendor' --exclude='node_modules' \
  ../laravel-base/ ./
```

En Windows PowerShell, usar este script equivalente para copiar solo archivos que falten, sin sobrescribir las migraciones ni modelos del proyecto:

```powershell
$source = (Resolve-Path ..\laravel-base).Path
$destination = (Get-Location).Path

Get-ChildItem $source -Recurse -File | ForEach-Object {
    $relative = $_.FullName.Substring($source.Length).TrimStart([char[]]@('\', '/'))
    $target = Join-Path $destination $relative

    if ($relative -ne ".env" -and
        $relative -notlike "vendor\*" -and
        $relative -notlike "node_modules\*" -and
        -not (Test-Path $target)) {
        New-Item -ItemType Directory -Force -Path (Split-Path $target) | Out-Null
        Copy-Item $_.FullName $target
    }
}
```

Después de copiar el esqueleto Laravel:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan test
npm run build
php artisan serve
```

En Windows, crear el archivo de entorno con `Copy-Item .env.example .env` en lugar de `cp`, si se prefiere usar el comando nativo de PowerShell. Antes de migrar, completar en `.env` la conexión `mariadb` del apartado anterior.

La aplicación servida con Artisan estará disponible en [http://127.0.0.1:8000](http://127.0.0.1:8000). Apache no necesita estar activo para ese servidor de desarrollo; MariaDB sí.

## 6. Reglas del equipo

- Todos desarrollan con PHP 8.4.28 y MariaDB 10.11.19, independientemente del sistema operativo.
- Mantener el mismo esquema, nombres de tablas y collation.
- Cada integrante conserva su propio `.env`; solo se versiona `.env.example`.
- Usar datos ficticios, nunca datos personales o historias clínicas reales.
- No subir `vendor/`, `node_modules/`, respaldos o volcados de base de datos.
- Las pruebas de bloqueo concurrente deben ejecutarse contra MariaDB/InnoDB, no solo SQLite.
- XAMPP es un entorno local de desarrollo, no la configuración de despliegue de producción.
