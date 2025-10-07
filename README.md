# Onboarding Perfil — Micrositio (PHP)

Esta es mi pagina con 6 pestañas diferentes: **Perfil, Música, Maratón de Pelis, Menú, Coste de Evento y Próximo Viaje**. Está hecho usando **PHP , HTML, CSS y JavaScript**.

Cuando haces clic en cada pestaña, el contenido cambia sin que se recargue toda la página. Esto se logra con un pequeño programa en JavaScript que carga solo la parte que necesitas.

---

##  Cómo está organizado el proyecto

- `/web`
  - `index.php`
- `/includes`
  - `header.php`
  - `footer.php`
  - `tabs.php`
- `/sections`
  - `part1-profile.php`
  - `part2-music.php`
  - `part3-movies.php`
  - `part4-menu.php`
  - `part5-event.php`
  - `part6-travel.php`
- `/assets`
  - `/css/styles.css`
  - `/js/tabs.js`

---

## Cómo funciona

### 1. `index.php`
Es el archivo principal que carga la página. Aquí se incluyen
- `header.php`: contiene la parte de arriba de la página y el enlace al archivo de  (CSS).  
- `tabs.php`: crea el menú con las pestañas que puedes seleccionar.  
- Un espacio vacío donde aparecerá el contenido de cada sección.  
- `footer.php`: cierra la página e incluye el archivo con el código de JavaScript.  

### 2. Carpeta `includes`
- **header.php** → Aquí está el comienzo de la página y el enlace al estilo visual.  
- **footer.php** → Aquí está el final de la página y se carga el código que hace que las pestañas funcionen.  
- **tabs.php** → Aquí se crea el menú con las pestañas usando un listado que tiene las secciones.  

### 3. Carpeta `sections`
Cada archivo aquí tiene el contenido de una sección diferente: perfil, música, películas, menú, evento y viaje.  
Cuando haces clic en una pestaña, se carga el contenido de la sección correspondiente dentro de la página sin recargar todo.

### 4. Carpeta `assets/css`
- El estilo usa un tema oscuro: fondo negro y letras blancas.  
- La parte principal tiene un color sólido, sin imágenes de fondo.  
- Las tarjetas del menú tienen diferentes tonos de azul para distinguirlas.  
- Al pasar el ratón por encima, las tarjetas tienen animaciones y la que está activa se resalta.  

### 5. Carpeta `assets/js`
- Escucha cuando haces clic en las tarjetas del menú.  
- Usa `fetch` para cargar el contenido de la sección que elegiste.  
- Muestra ese contenido dentro del espacio vacío en la página.  
- Cambia el estilo para marcar cuál tarjeta está activa.  




## Explicación Detallada del Funcionamiento

La página está hecha con PHP, que permite tener varias partes pequeñas que se juntan para formar la web completa. Así es más fácil cambiar algo sin tocar todo.

### 🧩 Comandos PHP usados

En esta práctica se usan varios comandos de PHP para juntar las partes de la página:

#### `include()`
Sirve para meter el contenido de otro archivo dentro del actual.  
Ejemplo:
```php
include('includes/header.php');
```
Así no tienes que escribir todo en un solo archivo.

#### `include_once()`
Hace lo mismo que `include`, pero se asegura de que el archivo solo se meta una vez.  
```php
include_once('includes/header.php');
```

#### `require()`
También mete un archivo, pero si el archivo no existe o hay un error, la página se detiene.  
```php
require('includes/config.php');
```

#### `require_once()`
Combina las dos cosas: solo mete el archivo una vez y si no está, el programa se para.  
```php
require_once('includes/functions.php');
```

Estos comandos ayudan a tener el código ordenado y fácil de mantener.

### index.php
Es el archivo principal, el que abre la página. Usa comandos como:
```php
include('includes/header.php');
include('includes/tabs.php');
```
**include** significa que mete dentro el contenido de esos archivos.  
También hay una parte vacía donde se muestra la parte que cambia cuando haces clic en las pestañas.  
Al final, el archivo mete `footer.php`, que llama al JavaScript que hace funcionar las pestañas.

###  includes/
- **header.php** → Es el comienzo de la página y conecta el archivo del estilo (CSS).
- **tabs.php** → Es el menú de pestañas, donde cada pestaña tiene guardado el nombre del archivo que se mostrará.
- **footer.php** → Es el final de la página. Aquí se mete el archivo JavaScript.

### 🎬 sections/
Cada archivo aquí tiene el contenido de una pestaña.  
Ese texto aparece dentro del espacio donde se muestra el contenido.

### assets/css/styles.css
Aquí se guarda el diseño de la página:
- Fondo negro  
- Letras blancas  
- Colores azules en las tarjetas  
- Efectos cuando pasas el ratón  

### ⚡ assets/js/tabs.js
Hace que al hacer clic en una pestaña cambie el contenido sin recargar toda la página.  
Cuando haces clic:
1. Mira cuál pestaña tocaste.  
2. Usa **fetch** para traer el archivo correcto.  
3. Muestra ese contenido dentro del espacio de contenido.  
4. Marca con color la pestaña activa.
