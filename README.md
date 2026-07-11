\# =============================================================

\# SCRIPT COMPLETO - CREAR README Y SUBIR A GITHUB

\# =============================================================



\# 1. Ir a la carpeta del proyecto

cd C:\\wamp64\\www\\Parcial2DS7



\# 2. Crear README.md

@"

\# 🏢 Sistema de Gestión de Colaboradores - iTECH Contrataciones



Sistema web para la gestión de colaboradores y perfiles laborales con firma digital OpenSSL.



\[!\[PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat\&logo=php\&logoColor=white)](https://php.net)

\[!\[MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat\&logo=mysql\&logoColor=white)](https://mysql.com)

\[!\[OpenSSL](https://img.shields.io/badge/OpenSSL-3.x-721412?style=flat\&logo=openssl\&logoColor=white)](https://openssl.org)

\[!\[Estado](https://img.shields.io/badge/Estado-Completado-brightgreen)]()

\[!\[Licencia](https://img.shields.io/badge/Licencia-MIT-blue)]()



\---



\##  Tabla de Contenidos



\- \[Descripción](#descripción)

\- \[Características](#características)

\- \[Tecnologías](#tecnologías)

\- \[Estructura del Proyecto](#estructura-del-proyecto)

\- \[Requisitos](#requisitos)

\- \[Instalación](#instalación)

\- \[Uso](#uso)

\- \[Base de Datos](#base-de-datos)

\- \[Firma Digital](#firma-digital)

\- \[Problemas Comunes](#problemas-comunes)

\- \[Autores](#autores)

\- \[Licencia](#licencia)



\---



\## Descripción



\*\*iTECH Contrataciones\*\* es un sistema desarrollado en PHP con arquitectura MVC que permite:



\- Registrar colaboradores con sus datos personales

\-  Gestionar perfiles laborales con historial

\-  Firmar digitalmente datos sensibles con OpenSSL

\-  Validar la integridad de los datos

\-  Generar reportes con indicadores visuales (verde/rojo)

\-  Exportar reportes a Excel



\---



\##  Características



| Módulo | Descripción |

|--------|-------------|

| \*\* Colaboradores\*\* | Registro con validación de identidad, correo y celular |

| \*\*Perfil Laboral\*\* | Asignación de ocupación, tipo de empleado y salario |

| \*\* Firma Digital\*\* | Firma de datos sensibles con OpenSSL |

| \*\Reportes\*\* | Visualización de integridad con indicadores verde/rojo |

| \*\* Exportación\*\* | Exportación a Excel |

| \*\* UI Moderna\*\* | Diseño responsive con Bootstrap |



\---



\## Tecnologías



| Tecnología | Versión |

|------------|---------|

| \*\*PHP\*\* | 8.0+ |

| \*\*MySQL\*\* | 8.0+ |

| \*\*OpenSSL\*\* | 3.x |

| \*\*Bootstrap\*\* | 5.3.7 |

| \*\*HTML5\*\* | - |

| \*\*CSS3\*\* | - |

| \*\*JavaScript\*\* | - |



\---


\## 📁 Estructura del Proyecto

Parcial2DS7/

├── app/

│ ├── Config/

│ │ └── Database.php # Conexión a BD

│ ├── Controllers/

│ │ ├── ColaboradorController.php # Controlador principal

│ │ └── EliminarController.php # Controlador de eliminación

│ ├── Core/

│ │ └── Router.php # Enrutador MVC

│ ├── Helpers/

│ │ ├── Firma.php # Firma digital OpenSSL

│ │ ├── Sanitizer.php # Sanitización de datos

│ │ └── Validar.php # Validaciones PHP

│ ├── Models/

│ │ ├── Catalogo.php # Modelo de catálogos

│ │ ├── Colaborador.php # Modelo de colaboradores

│ │ └── PerfilColaborador.php # Modelo de perfiles

│ └── Views/

│ ├── editar.php # Editar colaborador

│ ├── index.php # Formulario de registro

│ ├── listado.php # Listado de colaboradores

│ └── reporte.php # Reporte con integridad

├── css/

│ └── style.css # Estilos personalizados

├── js/

│ └── script.js # JavaScript

├── public/

│ ├── index.php # Punto de entrada

│ ├── procesar.php # Procesa el formulario

│ └── exportar\_excel.php # Exporta a Excel

├── sql/

│ └── tiposangre (1).sql # Base de datos

├── .gitignore # Archivos ignorados

└── README.md # Este archivo





\---



\## 🔧 Requisitos



| Requisito | Versión Mínima |

|-----------|----------------|

| \*\*PHP\*\* | 8.0+ (con OpenSSL habilitado) |

| \*\*MySQL\*\* | 8.0+ |

| \*\*Apache\*\* | 2.4+ (WAMP/XAMPP) |

| \*\*OpenSSL\*\* | Habilitado en PHP |



\### Extensiones PHP requeridas:

\- ✅ `openssl`

\- ✅ `pdo\_mysql`

\- ✅ `mbstring`



\---



\---



\## Requisitos



| Requisito | Versión Mínima |

|-----------|----------------|

| \*\*PHP\*\* | 8.0+ (con OpenSSL habilitado) |

| \*\*MySQL\*\* | 8.0+ |

| \*\*Apache\*\* | 2.4+ (WAMP/XAMPP) |

| \*\*OpenSSL\*\* | Habilitado en PHP |



\### Extensiones PHP requeridas:

\- `openssl`

\- `pdo\_mysql`

\- `mbstring`



\---



\## Instalación



\### 1. Clonar o copiar el proyecto



\*\*Opción A - Clonar desde GitHub:\*\*

```bash

git clone https://github.com/Arely200/Parcial2DS7.git









Opción B - Copiar la carpeta:

Copia la carpeta Parcial2DS7 en C:\\wamp64\\www\\ (WAMP) o C:\\xampp\\htdocs\\ (XAMPP).



2\. Configurar la base de datos

Abre http://localhost/phpmyadmin/



Crea una base de datos llamada tiposangre



Importa el archivo sql/tiposangre (1).sql



Verifica que las tablas se crearon correctamente



3\. Configurar la conexión

Edita app/Config/Database.php y ajusta las credenciales:



php

private static $host = "127.0.0.1";

private static $port = "3306";

private static $dbname = "tiposangre";   // ← Nombre de la BD

private static $user = "root";           // ← Usuario

private static $pass = "";               // ← Contraseña

4\. Generar llaves OpenSSL

Ejecuta en el navegador:



text

http://localhost/Parcial2DS7/public/generar\_llaves.php

O genera manualmente desde la terminal:



bash

cd C:\\wamp64\\www\\Parcial2DS7\\config

mkdir llaves

cd llaves

openssl genpkey -algorithm RSA -out private\_key.pem -pkeyopt rsa\_keygen\_bits:2048

openssl rsa -pubout -in private\_key.pem -out public\_key.pem

5\. Probar el sistema

Abre tu navegador y ve a:



text

http://localhost/Parcial2DS7/public/

 Uso

🔹 Registrar Colaborador

Ve a http://localhost/Parcial2DS7/public/



Completa todos los campos del formulario



Haz clic en "Guardar Colaborador"



🔹 Ver Listado

text

http://localhost/Parcial2DS7/app/Views/listado.php

🔹 Ver Reporte

text

http://localhost/Parcial2DS7/app/Views/reporte.php

🔹 Exportar a Excel

Desde el listado o reporte, haz clic en "Exportar a Excel"



🗄️ Base de Datos

Tablas del sistema

Tabla	Descripción

colaboradores	Datos personales de colaboradores

perfil\_colaborador	Perfiles laborales (historial)

cat\_sexo	Catálogo de sexos

tiposangre	Catálogo de tipos de sangre

cat\_rutas	Catálogo de rutas

cat\_ocupaciones	Catálogo de ocupaciones

cat\_tipoempleado	Catálogo de tipos de empleado

cat\_motivos\_terminacion	Catálogo de motivos de terminación

cat\_estadocivil	Catálogo de estados civiles

Diagrama de relaciones

text

colaboradores (1) ─── (N) perfil\_colaborador

&#x20;    │

&#x20;    ├── cat\_sexo (sexo\_id)

&#x20;    ├── tiposangre (tipo\_sangre\_id)

&#x20;    └── cat\_rutas (ruta\_id)



perfil\_colaborador

&#x20;    │

&#x20;    ├── cat\_ocupaciones (ocupacion\_id)

&#x20;    ├── cat\_tipoempleado (tipo\_empleado\_id)

&#x20;    └── cat\_motivos\_terminacion (motivo\_terminacion)

Firma Digital

¿Cómo funciona?

Firma: Los datos sensibles (salario, código, ocupación, etc.) se combinan en una cadena y se firman con OpenSSL.



Verificación: La firma se verifica con la llave pública para asegurar que los datos no han sido alterados.



Indicadores visuales:



🟢 Verde = Datos íntegros



🔴 Rojo = Datos corruptos



Datos firmados

Campo	Descripción

salario	Salario del colaborador

codigo\_empleado	Código de empleado

tipo\_empleado	Tipo de empleado

planilla	Planilla asociada

ocupacion	Ocupación del colaborador

fecha\_inicio	Fecha de inicio del cargo

⚠️ Problemas Comunes

❌ "Error de conexión a la base de datos"

Solución: Verifica que MySQL esté corriendo y que los datos en Database.php sean correctos.



❌ "Llaves OpenSSL no encontradas"

Solución: Ejecuta public/generar\_llaves.php o genera las llaves manualmente.



❌ "Error 404 - Not Found"

Solución: Asegúrate de que la carpeta del proyecto esté en C:\\wamp64\\www\\Parcial2DS7\\.



❌ "Duplicate entry"

Solución: Usa una identidad o código de empleado diferente (ya existen en la base de datos).



❌ "Firmas corruptas"

Solución: Ejecuta el archivo actualizar\_firmas.php para regenerar las firmas.

 Autore

Nombre	Rol

Estrella Pino	

Licencia



