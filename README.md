# Base CRUD - Plantilla PHP

## 📋 Descripción

Los archivos están listos para generar un CRUD completo de **Guardar, Mostrar, Editar y Eliminar**. Solo hay que cambiar el nombre de los atributos y ajustar la tabla.

- Si solo se necesita **Mostrar, Ver y Eliminar**: elimina de la tabla en `index.php` la sección de editar y elimínala también del `db.php`.
- En caso de que sean más tablas, solo se replica el código.

---

## 🛠️ Uso del Generador SQL (sqlgen.py)

### Ejecutar el script

Para ejecutar el generador SQL desde la misma carpeta donde está el archivo:

```bash
python3 ./sqlgen.py
```

O desde otra carpeta (por ejemplo):

```bash
python3 /var/www/html/BaseCRUD/sqlgen.py
```

### Funcionamiento

1. Primero se pone el **nombre de la tabla**
2. Después la **cantidad de atributos** que va a tener la tabla
3. El primer atributo siempre será por defecto **id** como llave primaria y auto incrementable
4. Después se pone el **nombre de cada atributo**, que por defecto será de tipo `VARCHAR` con una longitud de **40**
5. La terminal dará la sentencia SQL como texto
6. Solo hay que **copiarla y pegarla** en la terminal de MySQL (primero seleccionando la base de datos)

---

## 📂 Comandos Útiles de Terminal

### Copiar carpetas completas

```bash
cp -r "ruta donde esté la carpeta" "ruta a la que la quieras copiar"
```

### Copiar archivo por archivo

```bash
cp "ubicacion de la carpeta/nombre del archivo" "ubicacion a donde copiar"
```

### Mostrar el contenido de un archivo en la terminal

Para ver el contenido completo de un archivo y poder copiarlo:

```bash
cat /ruta/al/archivo
```

O desde otra carpeta con la ruta completa:

```bash
cat /var/www/html/baseCRUD/db.php
```

### Ver el directorio actual

```bash
pwd
```

---

## 🗄️ Configuración de MySQL

### Comandos básicos de MySQL

#### Conectarse a MySQL

```bash
mysql -u root -p
```

#### Ver todas las bases de datos

```sql
SHOW DATABASES;
```

#### Crear una base de datos

```sql
CREATE DATABASE nombre_base_datos;
```

#### Seleccionar una base de datos

```sql
USE nombre_base_datos;
```

#### Mostrar todas las tablas

```sql
SHOW TABLES;
```

#### Ver estructura de una tabla

```sql
DESCRIBE nombre_tabla;
```

#### Eliminar una tabla

```sql
DROP TABLE nombre_tabla;
```

#### Eliminar una base de datos

```sql
DROP DATABASE nombre_base_datos;
```

### Crear usuario y asignar permisos

#### Crear un nuevo usuario

```sql
CREATE USER 'nombre_usuario'@'localhost' IDENTIFIED BY 'contraseña_segura';
```

#### Dar todos los permisos a una base de datos específica

```sql
GRANT ALL PRIVILEGES ON nombre_base_datos.* TO 'nombre_usuario'@'localhost';
```

#### Dar todos los permisos a todas las bases de datos (no recomendado en producción)

```sql
GRANT ALL PRIVILEGES ON *.* TO 'nombre_usuario'@'localhost';
```

#### Aplicar los cambios de permisos

```sql
FLUSH PRIVILEGES;
```

#### Ver los permisos de un usuario

```sql
SHOW GRANTS FOR 'nombre_usuario'@'localhost';
```

#### Eliminar un usuario

```sql
DROP USER 'nombre_usuario'@'localhost';
```

### Ejemplo completo de configuración

```sql
-- Crear la base de datos
CREATE DATABASE mi_aplicacion;

-- Crear el usuario
CREATE USER 'webapp'@'localhost' IDENTIFIED BY 'WebApp@123';

-- Asignar permisos
GRANT ALL PRIVILEGES ON mi_aplicacion.* TO 'webapp'@'localhost';

-- Aplicar cambios
FLUSH PRIVILEGES;

-- Seleccionar la base de datos
USE mi_aplicacion;
```

---

## 🖥️ Recomendaciones de Desarrollo

### Remote-SSH

Trabaja todo desde el servidor usando **Remote-SSH**. Consume RAM al droplet, por lo que procura que tu droplet sea de al menos **3GB de RAM** para no tener problemas.

📹 **Video tutorial:** [Cómo usar Remote-SSH](https://youtu.be/HZxuuWlJ7_s?si=DBNcpRVnmBsSgAr3)

### Base de Datos

Ten una base de datos ya preparada antes en MySQL:
1. Crea las credenciales
2. Dale todos los permisos
3. Haz pruebas con ella para ver que funcione correctamente
4. Después solo borra las tablas creadas y guarda las credenciales

### Historial del portapapeles

Si puedes, usa el truco de ver el **historial de portapapeles**. Aquí puedes tener tus credenciales de la base de datos y tu token de GitHub si lo pide para hacer push al repo.

**Atajo en Windows:** `Windows + V`

---

## 🎨 Estilos CSS

El estilo que está incluido es uno muy básico y sencillo, pero de preferencia **no uses estilo** porque se vería raro o ajústalo según tus necesidades.

---

## ✅ Notas Finales

- Revisa los comentarios en los archivos PHP (`db.php` e `index.php`) para saber qué cambiar al crear un CRUD diferente
- Asegúrate de actualizar las credenciales de la base de datos en `db.php`
- Modifica los nombres de las tablas y atributos según tu proyecto

**¡Mucha Suerte!** 🫶

