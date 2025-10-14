<div align="center">

# 🏨 **HOTELSTAR API** 
## 🌐 Servicio Web de Autenticación para Sistema Hotelero

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-3307-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Apache](https://img.shields.io/badge/Apache-2.4+-D22128?style=for-the-badge&logo=apache&logoColor=white)](https://httpd.apache.org)

**API RESTful** para gestión de usuarios en sistema hotelero. Soporta **registro** e **inicio de sesión** seguros.

</div>

---

## 🚀 **Características Principales**

- ✅ **Autenticación JSON** con validación completa
- ✅ **Registro de usuarios** con verificación de duplicados  
- ✅ **Encriptación MD5** de contraseñas
- ✅ **Manejo de CORS** para frontend
- ✅ **Códigos HTTP** estandarizados
- ✅ **Base de datos MySQL** optimizada
- ✅ **Documentación completa** de endpoints

## 🛠️ **Tecnologías Utilizadas**

| Frontend | Backend | Base de Datos | Herramientas |
|----------|---------|---------------|--------------|
| JSON API | PHP 8.2+ | MySQL 3307 | XAMPP |
| Postman | PDO | utf8mb4 | Apache |

---

## 📋 **Endpoints Disponibles**

### **🔐 INICIO DE SESIÓN**
```bash
POST http://localhost/hotelstar-api/api/login.php
Content-Type: application/json