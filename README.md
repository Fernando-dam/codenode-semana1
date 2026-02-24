# 🚀 Codenode – Semana 1

Proyecto de la **Semana 1** del curso Codenode.  
Formulario de contacto con HTML semántico, CSS moderno, JavaScript de validación, PHP para procesamiento y MySQL para almacenamiento.

---

## 📁 Estructura del Proyecto

```
codenode-semana1/
├── index.php          ← Página principal + procesamiento PHP
├── db.php             ← Conexión a la base de datos MySQL
├── database.sql       ← Script para crear la BD y la tabla
├── css/
│   └── style.css      ← Estilos del sitio
├── js/
│   └── main.js        ← Validación con JavaScript
└── README.md          ← Este archivo
```

---

## 🛠️ Tecnologías utilizadas

| Tecnología | Uso |
|-----------|-----|
| HTML5 semántico | Estructura de la página |
| CSS3 (Variables, Flexbox, Grid) | Diseño y responsividad |
| JavaScript (ES6+) | Validación del formulario en tiempo real |
| PHP 8+ | Procesamiento del formulario del lado del servidor |
| MySQL / MariaDB | Base de datos para guardar los mensajes |
| XAMPP | Entorno de desarrollo local |

---

## ⚙️ Requisitos previos

- [XAMPP](https://www.apachefriends.org/) instalado (incluye Apache + PHP + MySQL)
- [Visual Studio Code](https://code.visualstudio.com/) (recomendado)
- Navegador web moderno (Chrome, Firefox, Edge)

---

## 🚀 Instrucciones de instalación paso a paso

### Paso 1 – Descargar e instalar XAMPP

1. Ve a [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Descarga e instala XAMPP para tu sistema operativo
3. Abre el **Panel de Control de XAMPP**
4. Haz clic en **Start** en los módulos **Apache** y **MySQL**
   - ✅ Apache debe ponerse en verde
   - ✅ MySQL debe ponerse en verde

---

### Paso 2 – Copiar el proyecto a XAMPP

1. Abre la carpeta de instalación de XAMPP:
   - **Windows:** `C:\xampp\htdocs\`
   - **Mac:** `/Applications/XAMPP/htdocs/`
   - **Linux:** `/opt/lampp/htdocs/`
2. Copia la carpeta **`codenode-semana1`** dentro de `htdocs/`

La ruta final debe ser:
```
C:\xampp\htdocs\codenode-semana1\
```

---

### Paso 3 – Crear la base de datos

#### Opción A – Usando phpMyAdmin (recomendado)

1. Abre tu navegador y ve a: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. En el menú izquierdo, haz clic en **"Nueva"** o **"New"**
3. Escribe el nombre: `codenode_semana1`
4. Haz clic en **"Crear"**
5. Haz clic en la pestaña **"SQL"**
6. Copia y pega el contenido del archivo `database.sql`
7. Haz clic en **"Continuar"** o **"Go"**

> ⚠️ Si cambiaste la contraseña de MySQL en XAMPP, actualiza `DB_PASS`.

## 🧪 Probar el formulario

### 1. Comprobar XAMPP
- Apache: ✅ Verde en el panel
- MySQL: ✅ Verde en el panel (puerto 3307)

### 2. Comprobar phpMyAdmin
Abrir: [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)
- Debe entrar sin pedir contraseña
- Debe verse la base de datos `codenode_semana1` en el menú izquierdo

### 3. Comprobar el proyecto
Abrir: [http://localhost/codenode-semana1/](http://localhost/codenode-semana1/)
- Debe cargarse la página con el formulario
- Rellenar nombre, email y mensaje → hacer clic en **Enviar**
- Debe aparecer el mensaje de éxito en verde ✅

### 4. Verificar que el dato se guardó
- Ir a phpMyAdmin → `codenode_semana1` → tabla `contactos`
- Debe aparecer el registro enviado desde el formulario ✅
---

### 🔴 Error 2 – MySQL no arranca: "Port 3306 in use"

**Síntoma en el log de XAMPP:**
```
[mysql] Problem detected!
[mysql] Port 3306 in use by "Unable to open process"!
[mysql] MySQL WILL NOT start without the configured ports free!
```

**Causa:**  
El puerto 3306 estaba siendo usado por otra instalación de MySQL en Windows (instalación independiente de MySQL Server).

**Solución aplicada:**  
Cambiar el puerto de MySQL en XAMPP de 3306 a **3307**:

1. En el Panel de XAMPP → **Config** (junto a MySQL) → **my.ini**
2. Buscar la línea `port=3306` y cambiarla a:
```ini
port=3307
```
3. Guardar y reiniciar MySQL desde el panel

> ✅ Resultado: MySQL arrancó correctamente en el puerto **3307**

---

### 🔴 Error 3 – phpMyAdmin no conecta después del cambio de puerto

**Síntoma:**  
Aunque MySQL ya corría en el puerto 3307, phpMyAdmin seguía sin conectar porque buscaba en el 3306.

**Solución aplicada:**  
Editar el archivo `C:\xampp\phpMyAdmin\config.inc.php` y añadir el puerto correcto:

**Antes:**
```php
$i++;
$cfg['Servers'][$i]['auth_type'] = 'config';
$cfg['Servers'][$i]['user'] = 'root';
$cfg['Servers'][$i]['password'] = '';
$cfg['Servers'][$i]['extension'] = 'mysqli';
$cfg['Servers'][$i]['AllowNoPassword'] = true;
```

**Después (configuración corregida):**
```php
$i++;
$cfg['Servers'][$i]['auth_type'] = 'config';
$cfg['Servers'][$i]['host'] = '127.0.0.1';
$cfg['Servers'][$i]['port'] = 3307;
$cfg['Servers'][$i]['user'] = 'root';
$cfg['Servers'][$i]['password'] = '';
$cfg['Servers'][$i]['extension'] = 'mysqli';
$cfg['Servers'][$i]['AllowNoPassword'] = true;
```

> ✅ Resultado: phpMyAdmin conectó correctamente con MySQL

---

### 🔴 Error 4 – "Base de datos desconocida 'tu_base_datos'"

**Síntoma:**
```
Error fatal: mysqli_sql_exception no detectada: Base de datos desconocida 'tu_base_datos'
en D:\XAMPP\htdocs\codenode-semana1\db.php:17
```

**Causa:**  
La base de datos `codenode_semana1` no existía todavía en MySQL. Además, el archivo `db.php` no especificaba el puerto 3307.


El archivo `db.php` quedó así (versión corregida definitiva):

```php
<?php
/**
 * db.php – Conexión a la base de datos MySQL con MySQLi
 * Puerto corregido a 3307 (XAMPP con conflicto en 3306)
 */

function conectar(): mysqli {
    $conn = mysqli("127.0.0.1", "root", "", "codenode_semana1", 3307);

    if ($conn->connect_error) {
        die("❌ Error de conexión: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");
    return $conn;
}



## 📤 Subir a GitHub

```bash
# 1. Inicializa el repositorio Git en la carpeta del proyecto
git init

# 2. Agrega todos los archivos
git add .

# 3. Primer commit
git commit -m "feat: proyecto semana 1 - formulario PHP + MySQL"

# 4. Crea el repositorio en GitHub con el nombre: codenode-semana1
# (Ir a https://github.com/new)

# 5. Conecta tu repositorio local con GitHub
git remote add origin https://github.com/TU_USUARIO/codenode-semana1.git

# 6. Sube el código
git branch -M main
git push -u origin main
```

> 🔁 Reemplaza `TU_USUARIO` con tu nombre de usuario de GitHub.

