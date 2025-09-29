# 🕹️ Mejores Juegos Narrativos —  💾⚡

> *"En un futuro donde los píxeles cuentan historias más humanas que los propios humanos,  
un repositorio clandestino recopila las leyendas narrativas del gaming..."*

## 🌐 Descripción del proyecto
Este proyecto es una **página web retro-futurista**, construida con la gloriosa y subestimada  
**tecnología de las tablas HTML**.  
Sí, en el año 2077 seguimos usando `<table>` como si fuera *lo más cyberpunk que existe*.  

La temática central:  
**Explorar los videojuegos con las narrativas más poderosas de la historia.**  
Desde *The Last of Us* hasta *Cyberpunk 2077*, cada sección es un homenaje digital.

## 📂 Secciones del sitio
- **Inicio** 🏠 → Introducción a la temática.
- **Galería** 🎨 → Colección visual de los juegos narrativos más icónicos.
- **Formulario** 📑 → Para que los rebeldes del código dejen su opinión.
- **Multimedia** 🎥🎧 → Trailers y soundtracks para hackear tu nostalgia.

## 🎮 Juegos incluidos
- *Life is Strange 2*  
- *Detroit: Become Human*  
- *Beyond: Two Souls*  
- *Until Then*  
- *Clair Obscur: Expedition 33*  
- *Cyberpunk 2077*  
- *The Last of Us Part I*  

Cada título incluye su respectivo **portal de datos en Metacritic** para los que aún confían en la prensa de la red oscura.

## 🛠️ Tecnologías utilizadas
- HTML5 con `<table>` (porque la distopía también es retro 🕶️).
- CSS3 con estética **gamer-literaria**.
- PHP ligero para procesar formularios.
- YouTube embeds + archivos de audio MP3 para la sección multimedia.

## 📂 Estructura del Proyecto

- **index.html** → Inicio con descripción detallada del tema.
- **galeria.html** → Galería con imágenes y descripciones.
- **formulario.php** → Formulario interactivo con inputs requeridos.
- **multimedia.html** → Videos + audios sincronizados.
- **estilos.css** → Archivo externo para mantener el estilo consistente.
- **Music** → Carpeta donde se guardan los archivos de audio de manera local


---

## 🕹️ Reglas del Sistema (Requerimientos)

1. **Tablas como mainframe**  
   Todas las páginas deben estar construidas con tablas (`<table>`).  
   Cada sección contiene un `<thead>` con un menú de navegación con 4 enlaces:
   - Inicio  
   - Galería  
   - Formulario  
   - Multimedia  

---

2. **Página Index** (`index.html`)  
   - Contiene un `<tbody>` con una **descripción detallada** de la temática de la página.

---

3. **Página Galería** (`galeria.html`)  
   - Debe contener **6 imágenes**.  
   - Distribución: **3 por fila**.  
   - Cada imagen tiene un **texto descriptivo debajo** y un atributo `alt` que describa la imagen.

---

4. **Página Formulario** (`formulario.php`)  
   - El formulario debe estar **centrado**.  
   - Debe incluir los siguientes inputs (todos `required`):  
     - `text` / `number`  
     - `radio`  
     - `select`  
     - `textarea`  
     - `submit`  
   - El formulario **NO** debe tener `action`, pero debe ser enviado con `method="POST"`.  
   - Al enviarse, debe ocultar el formulario y mostrar las variables recibidas.  

   Ejemplo en **PHP**:
   ```php
   <?php
   if (isset($_POST['var'])) {
       echo "<h1>".$_POST['var']."</h1>";
   } else { ?>
       <form method="POST">
           <!-- Aquí van los inputs -->
       </form>
   <?php } ?>

## ⚡ Instalación
1. Clona este repositorio desde tu consola retrofuturista:
   ```bash
   git clone https://github.com/tuusuario/mejores-juegos-narrativos.git
