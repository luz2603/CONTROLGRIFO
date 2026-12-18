# 🏫 INSTITUTO DE EDUCACIÓN SUPERIOR TECNOLÓGICO PÚBLICO SANTA LUCÍA

## ⛽ *PROYECTO: GRIFOCONTROL*

### **SISTEMA DE GESTIÓN DE CLIENTES Y PROMOCIONES**

## 📚 DATOS ACADÉMICOS

*Estudiante:* Luz Esmeralda Ali Cutipa

*Docente:* Rene Choqquetinco Mamani

*Semestre:* IV – Único

*Año:* 2026


   # GRIFOCONTROL #

***Sistema de Gestión de Clientes y Promociones***

## 📌1.  DESCRIPCIÓN DEL PROYECTO ##

GrifoControl es un sistema web diseñado para gestionar clientes, promociones y beneficios de fidelización de un establecimiento de venta de combustible.

El sistema permite organizar la información de los clientes, clasificarlos según su categoría, administrar promociones y consultar los puntos acumulados y canjeados.
***Su finalidad es facilitar la atención al cliente, mejorar el control de beneficios y mantener organizada la información mediante una base de datos.***

GrifoControl funciona como un módulo complementario al sistema de ventas existente del establecimiento.

## 🎯 2. OBJETIVOS DEL PROYECTO ##

Objetivo general

Diseñar y desarrollar el sistema GrifoControl para gestionar clientes, promociones y beneficios de fidelización, facilitando su consulta y administración.

Objetivos específicos

- Registrar, buscar y actualizar información de los clientes.
- Clasificar clientes permanentes, regulares y ocasionales.
- Administrar promociones y beneficios.
- Consultar puntos acumulados y disponibles.
- Registrar acumulaciones y canjes autorizados.
- Generar reportes para facilitar la administración.

## ⚠️ 3. PROBLEMÁTICA ##

La información de los clientes, sus categorías y los beneficios promocionales puede encontrarse dispersa o requerir consultas manuales.

Esto ocasiona dificultades para identificar clientes, revisar sus antecedentes, controlar promociones y verificar los puntos acumulados.

Por ello, se propone GrifoControl como una solución informática que permita centralizar y organizar dicha información.

## 💻 4. FUNCIONALIDADES DEL SISTEMA ##

### 🔐 Inicio de sesión ###

- Acceso mediante usuario y contraseña.
- Identificación de roles.
- Acceso según permisos asignados.

### 👥 Gestión de clientes ###

- Registrar clientes.
- Buscar clientes.
- Consultar información.
- Modificar datos.
- Desactivar clientes.
- Clasificar clientes por categorías.

### 🎁 Gestión de promociones ###

- Registrar promociones.
- Modificar información.
- Activar y desactivar promociones.
- Consultar vigencia y condiciones.

### ⭐ Gestión de puntos y beneficios ###

- Consultar saldo de puntos.
- Registrar acumulaciones autorizadas.
- Consultar historial.
- Registrar canjes.
- Validar puntos disponibles.

### 📊 Reportes ###

- Consultar clientes registrados.
- Revisar promociones vigentes y vencidas.
- Consultar puntos acumulados.
- Consultar puntos canjeados.
- Filtrar información por fechas.

## 🛠️ 5. TECNOLOGÍAS UTILIZADAS ##

Tecnología| Descripción
PHP| Lenguaje de programación del servidor.
MySQL| Gestor de base de datos.
HTML| Estructura de las páginas web.
CSS| Diseño y estilos visuales.
JavaScript| Funcionalidad e interacción.
Bootstrap| Diseño de interfaces.
Apache| Servidor web.
XAMPP| Entorno de desarrollo local.
StarUML| Elaboración de diagramas UML.

## 🗄️ 6. BASE DE DATOS ##

*El sistema utiliza una base de datos denominada "grifocontrol", organizada en seis tablas principales:*

1. "usuarios"
2. "clientes"
3. "promociones"
4. "config"
5. "acumulaciones"
6. "canjes"

Estas tablas permiten almacenar usuarios, información de clientes, promociones y movimientos de fidelización.

## 🏗️ 7. ARQUITECTURA DEL SISTEMA ##

*GrifoControl utiliza una arquitectura web de tres capas:*

- Capa de presentación: HTML, CSS, JavaScript y Bootstrap.
- Capa lógica: PHP ejecutado mediante Apache.
- Capa de datos: MySQL.

La comunicación entre estas capas permite procesar solicitudes, consultar información y almacenar los movimientos del sistema.

## 📐 8. DIAGRAMAS UML ##

*El proyecto contempla los siguientes diagramas:*

- Diagrama de casos de uso.
- Diagrama de actividades.
- Diagrama de clases.
- Diagrama de secuencia.
- Diagrama de componentes.
- Modelo entidad-relación.

Estos diagramas permiten representar la estructura, funcionamiento y organización del sistema.

## 📸 9. INTERFACES DEL SISTEMA ##

*Las principales interfaces documentadas son:*

- Inicio de sesión.
- Menú principal.
- Registro y consulta de clientes.
- Gestión de promociones.
- Puntos y beneficios.
- Registro de canjes.
- Consultas y reportes.

## ⚙️ 10. INSTALACIÓN DEL SISTEMA ##

*Requisitos*

- Computadora con Windows.
- XAMPP instalado.
- Servidor Apache.
- MySQL.
- Navegador web.
- Archivos del proyecto GrifoControl.

# Pasos de instalación #

1. Instalar XAMPP.

2. Ingresar a la carpeta de instalación de XAMPP.

3. Abrir la carpeta "htdocs".

4. Copiar la carpeta del proyecto "grifocontrol" dentro de "htdocs".

5. Abrir el panel de control de XAMPP e iniciar Apache y MySQL.

6. Ingresar a phpMyAdmin desde el navegador.

7. Importar el archivo "grifocontrol.sql" para crear la base de datos.

8. Abrir el navegador e ingresar a:

http://localhost/grifocontrol/login.php

9. Ingresar con las credenciales correspondientes.

10. Utilizar los módulos disponibles según el rol asignado.

## 🧪 11. PRUEBAS Y RESULTADOS ##

*El proyecto contempla pruebas relacionadas con:*

- Inicio de sesión.
- Registro de clientes.
- Consulta de clientes.
- Registro de acumulaciones.
- Validación de canjes.
- Generación de reportes.

*Las evidencias visuales documentan las interfaces principales. Las operaciones pendientes deben validarse en el entorno instalado.*

## 📌 12. ALCANCES Y LIMITACIONES ##

### Alcances ###

- Gestión de clientes.
- Administración de promociones.
- Control de puntos y beneficios.
- Consulta de historial.
- Generación de reportes.

### Limitaciones ###

***GrifoControl es un módulo complementario. No realiza las siguientes operaciones:***

- Control de combustible.
- Control de tanques y surtidores.
- Registro oficial de ventas.
- Procesamiento de pagos.
- Emisión de comprobantes.

***Las acumulaciones de puntos requieren referencias de compra verificables del sistema comercial existente.***

## ✅ 13. CONCLUSIONES ##

- Se definió GrifoControl como un módulo web para gestionar clientes, promociones y beneficios de fidelización.
- Se establecieron los requerimientos, formularios, diagramas UML y estructura de la base de datos.
- Se documentaron las interfaces principales para la gestión de clientes, puntos y reportes.
- El sistema permite organizar la información y facilitar la consulta de beneficios.

## 📚 14. REFERENCIAS ##

- PHP: https://www.php.net/manual/es/
- MySQL: https://dev.mysql.com/doc/refman/8.4/en/
- XAMPP: https://www.apachefriends.org/
