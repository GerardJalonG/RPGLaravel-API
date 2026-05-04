# Proyecto Laravel - Gestión de Personajes e Inventario

## Descripción

Este proyecto es una aplicación desarrollada con **Laravel** para gestionar personajes, objetos y su inventario dentro de un sistema similar a un videojuego o aplicación de gestión.

Permite crear personajes, registrar objetos y controlar los movimientos de inventario, como añadir o quitar objetos a un personaje.

Además de la parte de API REST, esta segunda parte de la práctica se centra especialmente en el trabajo con **vistas web**, **observers** y **subida de archivos e imágenes**, ampliando así la funcionalidad del proyecto hacia una experiencia más completa desde navegador.

El objetivo del proyecto es practicar el desarrollo de una **API REST**, el uso de **Laravel**, el trabajo con **bases de datos** y la organización de un proyecto backend con una capa web funcional.

---

## Funcionalidades principales

- Registro e inicio de sesión de usuarios
- Creación, edición y eliminación de personajes
- Gestión de objetos del sistema
- Sistema de inventario para los personajes
- Registro de movimientos de inventario
- Control de acceso mediante roles y permisos
- Registro de logs en base de datos
- Vistas web para autenticación, personajes e items
- Subida de imágenes asociadas a los items

---

## Segunda parte de la práctica

En esta segunda fase del proyecto se ha reforzado especialmente:

- El desarrollo de **vistas con Blade** para permitir trabajar desde una interfaz web
- La creación de **formularios** para personajes e items
- La lógica de **autenticación web** y protección de rutas mediante middleware
- El uso de **observers** para automatizar comportamientos del modelo `Item`
- La **subida de archivos de imagen** para los items, almacenándolos en `storage`
- La visualización de las imágenes ya subidas dentro de los formularios de edición

Esta parte complementa la API y hace que el proyecto no solo funcione como backend, sino también como una aplicación web básica para gestionar la información de forma más cómoda.

Video Demo: https://youtu.be/WttqdPdylp4

---

## Tecnologías utilizadas

- **Laravel**
- **PHP**
- **MySQL** (base de datos principal)
- **MongoDB** (para almacenamiento de logs)
- **Laravel Sanctum** para autenticación
- **Blade** para las vistas web

---

## Estructura del proyecto

El proyecto sigue la estructura típica de Laravel:

- **Controllers** → Controlan las peticiones de la API y de la parte web
- **Models** → Representan las entidades de la base de datos
- **Requests** → Validación de datos
- **Policies** → Control de permisos y acceso
- **Observers** → Automatización de lógica sobre eventos de modelos
- **Views** → Interfaz web con Blade
- **Seeders y Factories** → Datos de prueba

---

## Objetivo del proyecto

Este proyecto forma parte de una práctica académica para aprender:

- Desarrollo de APIs con Laravel
- Diseño de bases de datos
- Autenticación y seguridad básica
- Organización de proyectos backend
- Creación de vistas y formularios web
- Automatización de lógica con observers
- Gestión de subida de archivos
- Uso de control de versiones con Git y GitHub

---

## Autores

- Dean Martin: Migrations, Seeders & Factories, Roles & Policies, Equipment, Inventory Movement
- Gerard Jalón: Characters (CRUD), Auth, Bonus, Mongo, Logs, Inventory (Endpoint)
