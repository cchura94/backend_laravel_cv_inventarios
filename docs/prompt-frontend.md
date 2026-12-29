Con HTML CSS y JAVASCRIPT (tailwindcss)
necesito desarrollar una plataforma administrativa que consuma todo mi proyecto backend api rest
Es un servicio api rest full para un sistema de inventarios, compras, ventas:
el dominio del backend principal es: https://apiinventarios.blumbit.net/
y estas fueron mis pruebas:
POST https://apiinventarios.blumbit.net/api/v1/auth/login
Content-Type: application/json
Accept: application/json

{
    "email": "admin@mail.com",
    "password": "admin54321"
}

### guardar
POST http://127.0.0.1:8000/api/v1/auth/register
Content-Type: application/json
Accept: application/json

{
    "name": "Test test",
    "email": "test@mail.com",
    "password": "test54321"
}
### Mi Pefile
GET http://127.0.0.1:8000/api/v1/auth/profile
Accept: application/json
Authorization: Bearer 6|xiGX1uESKXKGqjT1EnfUlRjXSeIQXK8eHmyb7HCWc128b5e0
### 
POST http://127.0.0.1:8000/api/v1/auth/logout
Accept: application/json
Authorization: Bearer 4|vj359YfV3WKbtiDt9nW1MykUpFFG1O2Id7lvKb5zedfbd523

GET http://127.0.0.1:8000/api/categoria
Authorization: Bearer 6|fgKl9fWUMsvnW9fKPO98TN0OQguJMrF4DzF3pN3f52ee97d6

###Guardar Categoria
POST http://127.0.0.1:8000/api/categoria
Content-Type: application/json
Authorization: Bearer 6|fgKl9fWUMsvnW9fKPO98TN0OQguJMrF4DzF3pN3f52ee97d6

{
    "nombre": "ELECTRONICOS",
    "descripcion": "electronicos para PC",
    "observacion": "NINGUNO"
}

### 

GET http://127.0.0.1:8000/api/categoria/1
Authorization: Bearer 2|vUpkVpg5yDoN4GPsn2Xt2BUKKHE70vC90Hd8sDc42608a892

### modificar
PUT http://127.0.0.1:8000/api/categoria/2
Content-Type: application/json
Authorization: Bearer 2|vUpkVpg5yDoN4GPsn2Xt2BUKKHE70vC90Hd8sDc42608a892

{
    "nombre": "JUGUETES",
    "descripcion": "JUGUETES PARA NIÑOS",
    "observacion": "NINGUNO"
}

### Eliminar
DELETE http://127.0.0.1:8000/api/categoria/4
Authorization: Bearer 2|vUpkVpg5yDoN4GPsn2Xt2BUKKHE70vC90Hd8sDc42608a892

### Listar almacenes
GET http://127.0.0.1:8000/api/almacen?sucursal_id=
Authorization: Bearer 13|fZc9lzoLCHphYb4qX1BxE0OF9370V8mB7Ohu4rRef1f02768

Accept: application/json
###

### Guardar almacén
POST http://127.0.0.1:8000/api/almacen
Authorization: Bearer 10|oVkpVIz9RcLySeXgl8G8fo2CvqkZCVNPJPAVxJxqde3f98bb
Content-Type: application/json

{
    "nombre": "ALM-FRIO",
    "codigo": "ALM005",
    "descripcion": "Almacen refrigerado 005",
    "sucursal_id": 5
}


### Mostrar almacén por ID
GET http//://127.0.0.1:8000/api/almacen/3
Authorization: Bearer 8|yZsSxxXzHEhI2tf8ra7PzexLTxG3Cg3Tp7sh2vbae60f94f1

###

### Modificar almacén
PUT http://127.0.0.1:8000/api/almacen/11
Content-Type: application/json
Authorization: Bearer 10|oVkpVIz9RcLySeXgl8G8fo2CvqkZCVNPJPAVxJxqde3f98bb


{
    "nombre": "ALM SEC",
    "codigo": "ALM004",
    "descripcion": "Almacen Secundario de productos",
    "sucursal_id": 3
  }

###

### Eliminar almacén
DELETE http://127.0.0.1:8000/api/almacen/12
Authorization: Bearer 8|yZsSxxXzHEhI2tf8ra7PzexLTxG3Cg3Tp7sh2vbae60f94f1'


GET http://127.0.0.1:8000/api/sucursal
Authorization: Bearer 10|oVkpVIz9RcLySeXgl8G8fo2CvqkZCVNPJPAVxJxqde3f98bb

### guardar
POST http://127.0.0.1:8000/api/sucursal
Content-Type: application/json
Authorization: Bearer 10|oVkpVIz9RcLySeXgl8G8fo2CvqkZCVNPJPAVxJxqde3f98bb

{
    "nombre": "Sucursal Sur",
    "direccion": "Av 321 Zona Sur",
    "telefono": "8455555",
    "ciudad": "La Paz"   
}

### Mostrar
GET http://127.0.0.1:8000/api/sucursal/6
Authorization: Bearer 10|oVkpVIz9RcLySeXgl8G8fo2CvqkZCVNPJPAVxJxqde3f98bb

### modificar

PUT http://127.0.0.1:8000/api/sucursal/4
Authorization: Bearer 10|oVkpVIz9RcLySeXgl8G8fo2CvqkZCVNPJPAVxJxqde3f98bb
Content-Type: application/json

{
    "nombre": "Sucursal Central ABC",
    "direccion": "Av 123 Zona ABC MOD",
    "telefono": "84555451",
    "ciudad": "La Paz 2"
  }

###

DELETE http://127.0.0.1:8000/api/sucursal/2
Authorization: Bearer 3|bBDY2fheMK4rXwv8ePIxJ5hJV8dSVpvhfIp4drrT0ab563f8


GET http://127.0.0.1:8000/api/producto?page=1&limit=3&search=
Authorization: Bearer 13|fZc9lzoLCHphYb4qX1BxE0OF9370V8mB7Ohu4rRef1f02768
### guardar
POST http://127.0.0.1:8000/api/producto
Authorization: Bearer 6|fgKl9fWUMsvnW9fKPO98TN0OQguJMrF4DzF3pN3f52ee97d6
Content-Type: application/json

{
    "nombre": "Tablet Samsung",
    "descripcion": "Tablet nuevo",
    "marca": "ABC",
    "categoria_id": 2,
    "precio_venta_actual": 3359,
    "estado": true
}

### Mostrar por id
GET http://127.0.0.1:8000/api/producto/3
Authorization: Bearer 10|oVkpVIz9RcLySeXgl8G8fo2CvqkZCVNPJPAVxJxqde3f98bb



### modificar por id
PUT http://127.0.0.1:8000/api/producto/2
Authorization: Bearer 6|fgKl9fWUMsvnW9fKPO98TN0OQguJMrF4DzF3pN3f52ee97d6
Content-Type: application/json

{
    "nombre": "MONITOR ASUS ACTUALIZADO",
    "descripcion": "Monitor nuevo",
    "marca": "ABC",
    "categoria_id": 2,
    "precio_venta_actual": 2359,
    "estado": true
}

### delete
DELETE  http://127.0.0.1:8000/api/producto/2
Authorization: Bearer 6|fgKl9fWUMsvnW9fKPO98TN0OQguJMrF4DzF3pN3f52ee97d6


GET https://apiinventarios.blumbit.net/api/usuario
Authorization: Bearer 7|R0WB4QfG7r4tk6MrbwMhbUeA4XgIlV4iatIFkbDL5445205e

### Guardar
POST http://127.0.0.1:8000/api/usuario
Content-Type: application/json
Accept: application/json
Authorization: Bearer 1|xbXcmCcNDJBl2Ri4E8YkHtp4JvnYpiMETF7y8GUsfb0954f4
{
    "name": "pedro",
    "email": "pedro@mail.com",
    "password": "pedro54321"
}

### Mostrar
GET http://127.0.0.1:8000/api/usuario/5
Authorization: Bearer 6|xiGX1uESKXKGqjT1EnfUlRjXSeIQXK8eHmyb7HCWc128b5e0

### Modificar
PUT http://127.0.0.1:8000/api/usuario/2
Content-Type: application/json
Accept: application/json

{
  "name": "juan MOD",
  "email": "juan.mod@mail.com",
  "password": "juan54321"
}

### Eliminar
DELETE http://127.0.0.1:8000/api/usuario/4


GET http://127.0.0.1:8000/api/nota?tipo_nota=venta
Accept: application/json
Content-Type: application/json
Authorization: Bearer 14|wy1cEqAfibeMnsWYTveqYthowAyONWu7eD9iEvMS19a343aa

### Compra
POST http://127.0.0.1:8000/api/nota
Accept: application/json
Content-Type: application/json
Authorization: Bearer 13|fZc9lzoLCHphYb4qX1BxE0OF9370V8mB7Ohu4rRef1f02768

{
    "tipo_nota": "compra",
    "clienteproveedor_id": 1,
    "movimientos": [
        {"producto_id": 1, "almacen_id": 11, "cantidad": 10, "tipo_movimiento": "ingreso", "precio_unitario": 150, "observaciones": "NINGUNO"},
        {"producto_id": 4, "almacen_id": 12, "cantidad": 20, "tipo_movimiento": "ingreso", "precio_unitario": 500, "observaciones": "NINGUNO"}
    ]
}


### ventas
POST http://127.0.0.1:8000/api/nota
Accept: application/json
Content-Type: application/json
Authorization: Bearer 13|fZc9lzoLCHphYb4qX1BxE0OF9370V8mB7Ohu4rRef1f02768

{
    "tipo_nota": "venta",
    "clienteproveedor_id": 1,
    "movimientos": [
        {"producto_id": 1, "almacen_id": 12, "cantidad": 5, "tipo_movimiento": "salida", "precio_unitario": 250, "observaciones": "NINGUNO"},
        {"producto_id": 4, "almacen_id": 12, "cantidad": 10, "tipo_movimiento": "salida", "precio_unitario": 300, "observaciones": "NINGUNO"}
    ]
}

