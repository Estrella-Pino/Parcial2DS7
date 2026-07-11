# Sistema de Gestión de Colaboradores - iTECH Contrataciones

Sistema web desarrollado en PHP bajo arquitectura MVC para la gestión de colaboradores y perfiles laborales, incorporando firmas digitales mediante OpenSSL para garantizar la integridad de la información.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3.7-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![OpenSSL](https://img.shields.io/badge/OpenSSL-Enabled-721412?style=flat-square&logo=openssl&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)

---

## Descripción

El Sistema de Gestión de Colaboradores permite registrar, administrar y consultar la información de colaboradores de una organización, incluyendo sus perfiles laborales. Además, implementa firmas digitales mediante OpenSSL para validar la integridad de los datos almacenados.

---

## Características

- Registro de colaboradores.
- Gestión de perfiles laborales.
- Validación de datos.
- Firma digital con OpenSSL.
- Reportes de integridad.
- Exportación de información a Excel.
- Interfaz responsiva con Bootstrap.

---

## Tecnologías Utilizadas

| Tecnología | Versión |
|------------|----------|
| PHP | 8.0+ |
| MySQL | 8.0+ |
| Bootstrap | 5.3.7 |
| HTML5 | - |
| CSS3 | - |
| JavaScript | - |
| OpenSSL | 3.x |

---

## Arquitectura

El proyecto sigue el patrón de arquitectura **Modelo - Vista - Controlador (MVC)**.

```
Usuario
    │
    ▼
Router
    │
    ▼
Controlador
    │
    ▼
Modelo
    │
    ▼
Base de Datos
```

---

## Estructura del Proyecto

```text
Parcial2DS7/
│
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Core/
│   ├── Helpers/
│   ├── Models/
│   └── Views/
│
├── css/
├── js/
├── public/
├── sql/
├── .gitignore
└── README.md
```

---

## Requisitos

- PHP 8.0 o superior.
- MySQL 8.0 o superior.
- Apache 2.4 o superior.
- OpenSSL habilitado.
- WAMP o XAMPP.

### Extensiones PHP

- openssl
- pdo_mysql
- mbstring

---

## Instalación

### Clonar el repositorio

```bash
git clone https://github.com/Arely200/Parcial2DS7.git
```

### Crear la base de datos

Crear una base de datos llamada:

```
tiposangre
```

Importar el archivo:

```
sql/tiposangre (1).sql
```

### Configurar la conexión

Editar el archivo:

```
app/Config/Database.php
```

```php
private static $host = "127.0.0.1";
private static $port = "3306";
private static $dbname = "tiposangre";
private static $user = "root";
private static $pass = "";
```

### Generar las llaves OpenSSL

```
http://localhost/Parcial2DS7/public/generar_llaves.php
```

### Ejecutar el proyecto

```
http://localhost/Parcial2DS7/public/
```

---

## Uso

| Funcionalidad | Ruta |
|---------------|------|
| Inicio | `/public/` |
| Registro de colaboradores | `/public/` |
| Listado | `/app/Views/listado.php` |
| Reportes | `/app/Views/reporte.php` |
| Exportación | Disponible desde el listado y reporte |

---

## Base de Datos

### Tablas principales

- colaboradores
- perfil_colaborador
- cat_sexo
- tiposangre
- cat_rutas
- cat_ocupaciones
- cat_tipoempleado
- cat_motivos_terminacion
- cat_estadocivil

### Relación principal

```text
colaboradores
      │
      ├──────── perfil_colaborador
      │
      ├──────── cat_sexo
      ├──────── tiposangre
      └──────── cat_rutas
```

---

## Firma Digital

El sistema utiliza OpenSSL para generar y verificar firmas digitales sobre información sensible.

Los campos protegidos incluyen:

- Salario.
- Código del empleado.
- Tipo de empleado.
- Planilla.
- Ocupación.
- Fecha de inicio.

El proceso de verificación permite detectar cualquier alteración en la información almacenada.

---

## Problemas Comunes

| Problema | Solución |
|----------|----------|
| Error de conexión | Verificar la configuración de `Database.php`. |
| Llaves OpenSSL no encontradas | Ejecutar `generar_llaves.php`. |
| Error 404 | Verificar la ubicación del proyecto en `www` o `htdocs`. |
| Duplicate Entry | Utilizar un código o identidad diferente. |
| Firmas corruptas | Regenerar las firmas mediante `actualizar_firmas.php`. |

---

## Autor

| Nombre | Rol |
|---------|-----|
| Estrella Pino | Desarrollador |

---

## Licencia

Este proyecto fue desarrollado con fines académicos para la asignatura **Desarrollo de Software VII**.