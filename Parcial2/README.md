# iTECH · Sistema de Inscripción (Parcial 2)

## Estructura (modelo MVC, agrupado por responsabilidad)
```
Parcial2/
├── index.php                     # Front controller (enrutador)
├── controllers/
│   └── InscriptorController.php
├── models/
│   ├── InscriptorModel.php
│   ├── PaisModel.php
│   └── AreaInteresModel.php
├── views/
│   ├── formulario.php
│   ├── reporte.php
│   └── partials/ (header.php, footer.php)
├── core/                         # Parte IV: clases OOP
│   ├── Validator.php              # Validación del lado de PHP
│   ├── Sanitizer.php              # Sanitización / Data Cleaning (Título Case)
│   └── Auditor.php                # Hash SHA-256 + firma digital OpenSSL
├── config/
│   ├── Database.php               # Clase de conexión (PDO)
│   └── keys/                      # Llaves RSA (se generan automáticamente)
├── public/css/style.css
├── database/itech_inscripciones.sql
└── exportar_excell.php
```

## Pasos para correrlo

1. **Base de datos**: abre `http://127.0.0.1/phpmyadmin/`, pestaña SQL, y ejecuta
   el contenido de `database/parcial_itech.sql` (la base de datos que ya tenías,
   con las columnas `hash_integridad` / `firma_digital` y las llaves foráneas
   `ON DELETE RESTRICT ON UPDATE CASCADE` agregadas). Esto crea la BD
   `parcial_itech`, las tablas `paises`, `areas_interes`, `inscriptores` e
   `inscriptor_temas`, y los datos iniciales.

2. **Conexión**: revisa `config/Database.php` y ajusta usuario/clave de tu
   MySQL local si no usas `root` sin contraseña.

3. **Levantar el proyecto**: coloca la carpeta `Parcial2` dentro de tu
   carpeta de servidor (htdocs/www) y abre `http://localhost/Parcial2/`.

4. **Llaves OpenSSL**: la primera vez que se guarde una inscripción,
   `core/Auditor.php` genera automáticamente un par de llaves RSA en
   `config/keys/` (private.pem y public.pem) usadas para firmar y
   verificar la integridad de cada registro.

## Flujo
- `index.php?page=formulario` → formulario de inscripción (GET) / guarda (POST).
- `index.php?page=reporte` → listado de inscritos con insignia verde
  (🍃 Validado) o roja (🥀 Vulnerado) según el hash/firma de integridad.
- `exportar_excell.php` → descarga el reporte en formato Excel (.xls).
