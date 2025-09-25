# API REST en PHP - Sistema de Usuarios

Una API REST simple desarrollada en PHP para la gestión de usuarios con funcionalidades de autenticación y operaciones CRUD.

## 📋 Características

- ✅ Autenticación de usuarios con token
- ✅ Operaciones CRUD completas (Crear, Leer, Actualizar, Eliminar)
- ✅ Soporte para CORS
- ✅ Respuestas en formato JSON
- ✅ Documentación Swagger incluida
- ✅ Base de datos MySQL/MariaDB

## 🚀 Instalación

### Requisitos Previos

- PHP 7.4 o superior
- MySQL 5.7+ o MariaDB 10.4+
- Servidor web (Apache/Nginx) o XAMPP/WAMP

### Configuración de la Base de Datos

1. Crear la base de datos ejecutando el script SQL incluido:

```sql
-- El archivo api.sql contiene la estructura completa
CREATE DATABASE api;
USE api;

CREATE TABLE usuarios (
  id int(11) NOT NULL AUTO_INCREMENT,
  nombre varchar(30) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

2. Configurar la conexión en `index.php`:

```php
$host="localhost";
$usuario="root";
$password="";  // Tu contraseña de MySQL
$database="api";
```

### Instalación del Proyecto

1. Clona o descarga este repositorio
2. Coloca los archivos en tu servidor web (htdocs para XAMPP)
3. Importa la base de datos desde `api.sql`
4. Configura los datos de conexión
5. Accede a `http://localhost/Api/`

## 🔧 Uso de la API

### Base URL
```
http://localhost/Api/
```

## 🔐 Autenticación

### Login
Autentica un usuario y obtiene un token de acceso.

**Endpoint:** `POST /login.php`

**Body (JSON):**
```json
{
  "username": "admin",
  "password": "password123"
}
```

**Respuesta exitosa (200):**
```json
{
  "status": "success",
  "message": "Login exitoso.",
  "token": "ZEdWemRHOXlkR1Z5ZEN4bFpXUnBJR1J2YkdWemRDSXNJR1J2YkdWemRDSXM="
}
```

**Usuarios predefinidos:**
- Usuario: `admin` | Contraseña: `password123`
- Usuario: `usuario` | Contraseña: `admin`

## 👥 Gestión de Usuarios

### Obtener todos los usuarios
**Endpoint:** `GET /index.php`

**Respuesta:**
```json
[
  {
    "id": "1",
    "nombre": "Andy"
  },
  {
    "id": "2",
    "nombre": "leandro"
  }
]
```

### Obtener usuario por ID
**Endpoint:** `GET /index.php/{id}`

**Ejemplo:** `GET /index.php/1`

**Respuesta:**
```json
[
  {
    "id": "1",
    "nombre": "Andy"
  }
]
```

### Crear nuevo usuario
**Endpoint:** `POST /index.php`

**Body (JSON):**
```json
{
  "nombre": "Juan Pérez"
}
```

**Respuesta:**
```json
{
  "nombre": "Juan Pérez",
  "id": 7
}
```

### Actualizar usuario
**Endpoint:** `PUT /index.php/{id}`

**Body (JSON):**
```json
{
  "nombre": "Juan Carlos Pérez"
}
```

**Respuesta:**
```json
{
  "mensaje": "usuario actualizado"
}
```

### Eliminar usuario
**Endpoint:** `DELETE /index.php/{id}`

**Respuesta:**
```json
{
  "mensaje": "usuario elmininado"
}
```

## 📖 Ejemplos de Uso

### Con cURL

**Login:**
```bash
curl -X POST http://localhost/Api/login.php \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"password123"}'
```

**Obtener usuarios:**
```bash
curl -X GET http://localhost/Api/index.php
```

**Crear usuario:**
```bash
curl -X POST http://localhost/Api/index.php \
  -H "Content-Type: application/json" \
  -d '{"nombre":"María López"}'
```

**Actualizar usuario:**
```bash
curl -X PUT http://localhost/Api/index.php/1 \
  -H "Content-Type: application/json" \
  -d '{"nombre":"Andy Actualizado"}'
```

**Eliminar usuario:**
```bash
curl -X DELETE http://localhost/Api/index.php/1
```

### Con JavaScript (Fetch)

```javascript
// Login
fetch('http://localhost/Api/login.php', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    username: 'admin',
    password: 'password123'
  })
})
.then(response => response.json())
.then(data => console.log(data));

// Obtener usuarios
fetch('http://localhost/Api/index.php')
  .then(response => response.json())
  .then(data => console.log(data));
```

## 📚 Documentación Swagger

El proyecto incluye documentación Swagger en el archivo `swagger.yaml`. Puedes visualizarla usando:

1. [Swagger Editor](https://editor.swagger.io/)
2. [Swagger UI](https://swagger.io/tools/swagger-ui/)

Copia el contenido de `swagger.yaml` en cualquiera de estas herramientas para ver la documentación interactiva.

## 🗂️ Estructura del Proyecto

```
Api/
├── api.sql          # Script de base de datos
├── index.php        # Endpoint principal CRUD
├── login.php        # Endpoint de autenticación
└── swagger.yaml     # Documentación de la API
```

## ⚙️ Configuración CORS

La API está configurada para aceptar peticiones desde cualquier origen. En `login.php` se incluye la configuración CORS:

```php
header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
header('Access-Control-Allow-Credentials: true');
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
```

## 🔒 Notas de Seguridad

⚠️ **IMPORTANTE:** Este es un proyecto de ejemplo y no debe usarse en producción sin las siguientes mejoras de seguridad:

1. **Contraseñas:** Usar `password_hash()` y `password_verify()`
2. **Tokens JWT:** Implementar tokens JWT seguros
3. **Validación:** Validar y sanitizar todas las entradas
4. **SQL Injection:** Usar prepared statements
5. **HTTPS:** Usar siempre HTTPS en producción
6. **Rate Limiting:** Implementar límites de peticiones

## 🐛 Solución de Problemas

### Error de Conexión a BD
```
conexion no establecida: Access denied
```
**Solución:** Verificar credenciales de MySQL en `index.php`

### Error 404 en endpoints
**Solución:** Asegurar que el servidor web esté configurado correctamente y que PATH_INFO esté habilitado.

### Error CORS
**Solución:** Verificar que las cabeceras CORS estén configuradas en `login.php`

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Siéntete libre de usarlo y modificarlo según tus necesidades.

## 🤝 Contribuciones

Las contribuciones son bienvenidas. Por favor:

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📞 Contacto

AndyCamargo - [GitHub](https://github.com/AndyCamargo)

Link del proyecto: [https://github.com/AndyCamargo/ApiPHP](https://github.com/AndyCamargo/ApiPHP)
