# Proyecto-Ambiente-Web---Grupo-3

Sistema web para consultar y administrar los cortes de agua en Costa Rica.
Hecho con HTML, CSS, Bootstrap 5, JavaScript, PHP (PDO) y MySQL.

## Cómo correrlo en XAMPP

1. Copiar la carpeta del proyecto dentro de `C:\xampp\htdocs\`.
2. Encender **Apache** y **MySQL** en el panel de XAMPP.
3. Entrar a phpMyAdmin (`http://localhost/phpmyadmin`), ir a **Importar** y subir `DataBase.sql`.
   El script crea la base `cortes_agua` con todas las tablas y los datos de prueba.
   Se puede volver a importar las veces que haga falta.
4. Si el usuario o la contraseña de MySQL no son `root` / vacía, cambiarlos en `Acceso/php/config.php`.
5. Abrir `http://localhost/<carpeta-del-proyecto>/Acceso/php/diagnostico.php` para revisar que todo esté bien
   (PHP, conexión, tablas, 7 provincias, 84 cantones, 492 distritos y llaves foráneas).
6. Abrir `http://localhost/<carpeta-del-proyecto>/Acceso/Login/login.html`.

Si los selects de provincia, cantón y distrito salen vacíos, casi siempre es porque la base
`cortes_agua` es de una versión vieja o el import se cortó: importar de nuevo `DataBase.sql`.
`verificar_base.sql` tiene consultas para revisarlo desde phpMyAdmin.

## Usuarios de prueba

| Rol | Correo | Contraseña |
|-----|--------|------------|
| Funcionario (Admin) | admin@cortesagua.cr | Admin123 |
| Usuario | maria.mora@correo.com | Usuario123 |

Las cuentas de funcionario no se pueden crear desde el registro público.
Para crear otra se registra normal y después se le cambia el rol a `Admin` en phpMyAdmin.

## Estructura

```
Acceso/
  Login/                 inicio de sesión, registro y recuperar contraseña
  Perfil/                inicio del usuario, notificaciones, perfil y configuraciones
  ConsultarCorte/        consultar cortes, detalle de un corte e historial
  ModuloAdministrativo/  panel, gestión, registrar/editar corte, notificaciones y perfil del admin
  css/                   styles.css (pantallas de usuario) y panel.css (panel y admin)
  js/                    todo el JavaScript
  php/                   todo el PHP
img/                     imágenes y logos
DataBase.sql             esquema + datos de prueba
```

## Notas

- Las provincias, cantones y distritos salen de la base de datos (tablas `provincias`, `cantones`
  y `distritos`), con los códigos oficiales de la División Territorial Administrativa
  (Decreto 44882-MGP, 2025): 7 provincias, 84 cantones y 492 distritos.
- Los cortes en borrador no salen en las consultas públicas ni generan notificaciones.
- Las notificaciones se crean al publicar un corte o cuando se le hace un cambio importante,
  y les llegan a los usuarios que tienen esa zona en sus zonas de interés.
- El canal de correo se guarda en las preferencias, pero para enviar correos hace falta configurar
  un servicio de envío (XAMPP no manda correos solo). Por ahora los avisos llegan dentro de la web.
