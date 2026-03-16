# Documentación API - Sistema de Apuestas

## 1. Descripción

La **API de Sistema de Apuestas** es un servicio backend desarrollado en **Laravel** que permite a los usuarios registrarse, autenticarse y participar en apuestas sobre eventos deportivos.

El sistema permite:

- Registro de usuarios
- Autenticación mediante JWT
- Verificación de correo mediante OTP
- Consulta de eventos deportivos
- Realización de apuestas
- Cobro de apuestas ganadas
- Administración de eventos y cuotas (Administrador)

---

# 2. Tecnologías Utilizadas

- PHP
- Laravel
- MySQL
- JWT Authentication
- SMTP Mail (envío de correos)
- Sistema OTP para verificación de usuarios
- Postman (Testing)

# 3. Autenticación

La API utiliza **JSON Web Tokens (JWT)** para autenticar usuarios.

Después de iniciar sesión, el cliente debe enviar el token en el header:

```
Authorization: Bearer TOKEN
```

Ejemplo:

```
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

# 4. Sistema de Verificación OTP

El sistema implementa **OTP (One Time Password)** para verificar la identidad del usuario mediante correo electrónico.

Cuando el usuario se registra o inicia sesión, el sistema puede enviar un **código OTP al correo electrónico** utilizando el servicio SMTP configurado en Laravel.

El usuario debe ingresar ese código para completar la verificación.

### Flujo de verificación OTP

1. El usuario se registra o solicita autenticación.
2. El sistema genera un **código OTP aleatorio**.
3. El código se envía al correo del usuario mediante **SMTP**.
4. El usuario envía el código OTP al endpoint `/verify-otp`.
5. El sistema valida el código.
6. Si es correcto, se completa la autenticación.

---

# 5. Base URL

```
http://localhost:8000/api
```

---

# 6. Endpoints Públicos

## Enviar correo de prueba

### GET
```
/api/test-mail
```

Este endpoint envía un correo de prueba utilizando la configuración SMTP del sistema.

Respuesta:

```
Correo enviado
```

---

## Registrar Usuario

### POST
```
/api/register
```

Body:

```json
{
 "name": "Juan",
 "email": "juan@email.com",
 "password": "123456"
}
```

Respuesta:

```json
{
 "message": "Usuario registrado correctamente"
}
```

## Login

### POST
```
/api/login
```

Body:

```json
{
 "email": "juan@email.com",
 "password": "123456"
}
```

Respuesta:

```json
{
 "token": "JWT_TOKEN"
}
```

## Verificar OTP

### POST
```
/api/verify-otp
```

Este endpoint permite verificar el **código OTP enviado por correo electrónico**.

Body:

```json
{
 "email": "usuario@email.com",
 "otp": "123456"
}
```

Respuesta esperada:

```json
{
 "message": "OTP verificado correctamente"
}
```

## Obtener Eventos

### GET
```
/api/eventos
```

Obtiene la lista de eventos deportivos disponibles para apostar.

Respuesta:

```json
[
 {
  "id": 1,
  "equipo_local": "Barcelona",
  "equipo_visitante": "Real Madrid",
  "estado": "pendiente"
 }
]
```

# 7. Endpoints Protegidos (JWT)

Estos endpoints requieren autenticación mediante JWT.

Header obligatorio:

```
Authorization: Bearer TOKEN
```

## Consultar saldo

### GET
```
/api/saldo
```

Respuesta:

```json
{
 "saldo": 50000
}
```

---

## Realizar apuesta

### POST
```
/api/apuestas
```

Body:

```json
{
 "evento_id": 1,
 "tipo_apuesta": "local",
 "monto": 10000
}
```

Funcionamiento:

1. Verifica saldo disponible.
2. Obtiene la cuota del evento.
3. Calcula posible ganancia.
4. Registra la apuesta.

## Ver apuestas del usuario

### GET
```
/api/mis-apuestas
```

Respuesta:

```json
[
 {
  "evento": "Barcelona vs Real Madrid",
  "monto": 10000,
  "estado": "pendiente"
 }
]

## Cobrar apuesta

### POST
```
/api/cobrar-apuesta/{id}
```

Permite cobrar una apuesta ganadora.

Funcionamiento:

1. Verifica que la apuesta sea ganadora.
2. Calcula la ganancia.
3. Aumenta el saldo del usuario.

---

## Perfil de Usuario

### GET
```
/api/profile
```

Obtiene la información del usuario autenticado.

## Logout

### POST
```
/api/logout
```

Cierra la sesión del usuario invalidando el token.

# 8. Endpoints de Administrador

Estos endpoints requieren que el usuario tenga el **rol de administrador**.

Middleware utilizado:

```
rol:admin
```
## Crear Evento

### POST
```
/api/eventos
```

Body:

```json
{
 "equipo_local": "Barcelona",
 "equipo_visitante": "Real Madrid",
 "fecha": "2026-06-10"
}


## Agregar cuota a evento

### POST
```
/api/eventos/{id}/cuota
```

Body:

```json
{
 "tipo_apuesta": "local",
 "cuota": 1.8
}
```

Tipos de apuesta posibles:

- local
- visitante
- empate

---

## Simular resultado de evento

### POST
```
/api/admin/eventos/{id}/resultado
```

Body:

```json
{
 "resultado": "local"
}

Funcionamiento:

1. Marca el evento como finalizado.
2. Determina las apuestas ganadoras.
3. Actualiza el estado de las apuestas.

## Ver todas las apuestas

### GET
```
/api/admin/apuestas
```

Permite al administrador visualizar todas las apuestas registradas en el sistema.

---

## Ajustar saldo de usuario

### PUT
```
/api/admin/usuarios/{id}/saldo
```

Body:

```json
{
 "saldo": 50000
}

Este endpoint permite modificar manualmente el saldo de un usuario.

# 9. Seguridad

La API utiliza los siguientes middlewares:

### jwt.auth

Protege rutas que requieren autenticación.

### rol:admin

Restringe acceso únicamente a usuarios con rol administrador.

# 10. Flujo del Sistema

### Flujo completo del usuario

1. El usuario se registra en la plataforma.
2. El sistema envía un **código OTP al correo electrónico**.
3. El usuario verifica el código OTP.
4. El usuario inicia sesión y obtiene un **token JWT**.
5. Consulta eventos deportivos disponibles.
6. Realiza apuestas.
7. El administrador registra el resultado de los eventos.
8. Si la apuesta es ganadora, el usuario puede cobrar su ganancia.

# 11. Estructura del Proyecto
app
 ├── Http
 │   ├── Controllers
 │   │    ├── AuthController
 │   │    ├── EventoController
 │   │    ├── ApuestaController
 │   │    └── AdminController
 │
 ├── Models
 │    ├── User
 │    ├── Evento
 │    ├── Apuesta
 │    ├── Cuota
 │
routes
 └── api.php
```
