# Pre-registro Cartilla Militar

Sistema web para el pre-registro de cartilla militar en México.

## Características

- ✅ Sistema de autenticación completo
- ✅ Formulario de pre-registro multi-paso
- ✅ Carga y validación de documentos
- ✅ Dashboard administrativo
- ✅ Interfaz responsive y moderna
- ✅ Validaciones de seguridad

## Requisitos del Sistema

- PHP 8.2 o superior
- MySQL 5.7 o superior
- Composer
- Node.js y NPM

## Instalación

1. **Clonar el repositorio**
   ```bash
   git clone [url-del-repositorio]
   cd preregistro-cartilla
   ```

2. **Instalar dependencias de PHP**
   ```bash
   composer install
   ```

3. **Instalar dependencias de Node.js**
   ```bash
   npm install
   ```

4. **Configurar el archivo .env**
   ```bash
   cp .env.example .env
   ```
   
   Editar el archivo `.env` con la configuración de tu base de datos:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=preregistro_cartilla
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Generar la clave de aplicación**
   ```bash
   php artisan key:generate
   ```

6. **Ejecutar las migraciones**
   ```bash
   php artisan migrate
   ```

7. **Crear un usuario administrador**
   ```bash
   php artisan tinker
   ```
   
   En la consola de Tinker:
   ```php
   $user = new App\Models\User();
   $user->name = 'Administrador';
   $user->email = 'admin@example.com';
   $user->password = Hash::make('password');
   $user->save();
   ```

8. **Compilar los assets**
   ```bash
   npm run build
   ```

9. **Iniciar el servidor**
   ```bash
   php artisan serve
   ```

## Estructura del Proyecto

```
preregistro-cartilla/
├── app/
│   ├── Http/Controllers/
│   │   ├── PreregistroController.php
│   │   ├── DocumentoController.php
│   │   └── AdminController.php
│   └── Models/
│       ├── Preregistro.php
│       ├── Documento.php
│       └── User.php
├── database/
│   └── migrations/
│       ├── create_preregistros_table.php
│       └── create_documentos_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── preregistro/
│       └── admin/
└── routes/
    └── web.php
```

## Funcionalidades

### Para Usuarios
- Registro e inicio de sesión
- Formulario de pre-registro en múltiples pasos
- Carga de documentos requeridos
- Seguimiento del estatus del pre-registro

### Para Administradores
- Dashboard con estadísticas
- Revisión de pre-registros
- Aprobación o rechazo de solicitudes
- Gestión de documentos

## Documentos Requeridos

- Acta de nacimiento
- Comprobante de domicilio
- Fotografía reciente
- Identificación oficial (INE)

## Tecnologías Utilizadas

- **Backend**: Laravel 12
- **Frontend**: Bootstrap 5, jQuery
- **Base de datos**: MySQL
- **Autenticación**: Laravel Auth

## Contribución

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## Contacto

Para soporte técnico o consultas, contactar a:
- Email: soporte@cartillamilitar.gob.mx
- Teléfono: (55) 1234-5678