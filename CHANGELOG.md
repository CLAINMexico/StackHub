# CHANGELOG | StackHub

## **`v.0.1.3`**

### Resumen

Se define la configuración compartida de **VS Code** y de **Git** para que los archivos se manejen igual en todos los equipos.

---

### Cambios

- Se agrega la configuración del proyecto en **.vscode/settings.json**.
- Se agrega **.gitattributes** para usar saltos de línea LF en los archivos de texto.

---

### Mejoras

- Se unifican la codificación, la sangría y la limpieza de archivos al guardar.
- Se evitan fallas en los contenedores por saltos de línea de Windows (CRLF).

---

### Correcciones

- No aplica.

---

## **`v.0.1.2`**

### Resumen

Se agrega la plantilla de variables de entorno **.env.example** y se documenta cómo configurar el ambiente local.

---

### Cambios

- Se agrega **.env.example** con las variables del proyecto, organizadas por secciones.
- Se agrega la sección **Configuración del `.env`** en **README.md**.

---

### Mejoras

- Se permite adaptar rutas, puertos y versiones al equipo de cada desarrollador desde un solo archivo.
- Se amplía **.gitignore** para proteger secretos, datos locales y respaldos.
- Se retiran de **.gitignore** las reglas de compilación y pruebas que no aplican al proyecto.

---

### Correcciones

- Se elimina de **.gitignore** la regla de `settings.json`, que no corresponde a este proyecto.

---

## **`v.0.1.1`**

### Resumen

Se agrega el **CHANGELOG.md** raíz del proyecto para concentrar el historial oficial de cambios de **`StackHub`** durante la etapa inicial del proyecto.

---

### Cambios

- Se agrega **CHANGELOG.md** en la raíz del proyecto.

---

### Mejoras

- Se mejora la trazabilidad documental del proyecto.

---

### Correcciones

- No aplica. Esta versión es documental.

---

## **`v.0.1.0`**

### Resumen

Se crea la estructura inicial de **`StackHub`**

---

### Cambios

- Se crea la estructura base del repositorio.
- Se agregan carpetas iniciales.

---

### Mejoras

- Se establece el punto de partida para el desarrollo

---

### Correcciones

- No aplica.

---
