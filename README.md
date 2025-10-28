# 🧩 Sociograma — Formulario de Preferencias de Colaboración

Este proyecto recopila información sobre las **preferencias de trabajo en equipo** de los estudiantes, permitiendo analizar afinidades, roles y hábitos de colaboración.  
Los datos se procesan con **PHP** y se almacenan de forma **ligera en JSON**.

---

## 📁 Estructura del proyecto
```text
/
sociograma/
│
├── assets/
│ ├── css/
│ │ └── styles.css
│ └── js/
│ └── validate.js
│
├── data/
│ └── sociograma.json
│
├── includes/
│ ├── header.php
│ ├── footer.php
│ └── functions.php
│
├── api.php
├── index.php
├── process.php
├── docker-compose.yml
├── .gitignore
└── README.md
```

---

## ⚙️ Descripción general

El proyecto está dividido en varias fases:

### 🧱 Fase 1 — Formulario (`index.php`)

Contiene un formulario extenso que recoge datos personales y de colaboración:

- Identificación (nombre, grupo, edad, correo)
- Preferencias de trabajo (`preferido_1`, `evitar_1`, etc.)
- Habilidades técnicas y roles
- Disponibilidad y estilo de comunicación
- Estrés, bienestar y herramientas de trabajo
- Logística y observaciones finales

El formulario usa **HTML5** con validaciones (`required`, `min`, `max`, `maxlength`)  
y funciones PHP (`old_field`, `field_error`) para mantener los valores y mostrar errores si algo falla.

---

### 🧠 Fase 2 — Funciones auxiliares (`includes/functions.php`)

Define funciones reutilizables:

```php
load_json($path)     // Carga un archivo JSON
save_json($path, $data)  // Guarda datos en formato JSON
e($value)            // Escapa valores para HTML
old_field($name, $src)   // Recupera valores previos
field_error($name, $err) // Muestra mensajes de error
```

### ⚙️ Fase 3 — Procesamiento y validación (process.php)

1. Recoge los datos del formulario ($\_POST).
2. Valida los campos requeridos.
3. Si hay errores, devuelve al formulario con los mensajes correspondientes.
4. Si es correcto:

- Carga los registros previos de data/sociograma.json.
- Agrega el nuevo registro.
- Guarda el archivo con save_json().

El resultado exitoso muestra un mensaje tipo:
✅ Gracias, Alizon.
Tu respuesta se ha guardado correctamente.
Total de respuestas recogidas: 3

### 💾 Fase 4 — Persistencia ligera (JSON)

Los datos se guardan en data/sociograma.json con este formato:

[
{
"nombre": "Alizon Ruiz",
"grupo": "DAW2",
"preferido_1": "Gael",
"lenguaje_fuerte": "PHP",
"herramientas": ["GitHub", "Trello"],
"fecha": "2025-10-24 20:31:00"
}
]

## 🐳 Ejecución con Docker

Asegúrate de tener Docker instalado.
En la raíz del proyecto (sociograma/), ejecuta:

- docker-compose up -d

Abre en el navegador:

- http://localhost:8080

Envía el formulario y verifica:
El archivo data/sociograma.json se actualiza.
api.php muestra el contenido en formato JSON.

## 🧠 Validaciones básicas implementadas

| Campo                                       | Validación                              |
| ------------------------------------------- | --------------------------------------- |
| `nombre`, `preferido_1`                     | Obligatorios                            |
| `edad`, `afinidad_grupo`, `confianza_grupo` | Rango numérico (`min`, `max`)           |
| `motivo_preferencia`, `comentarios`         | Longitud máxima (`maxlength`)           |
| `herramientas[]`                            | Array (puede estar vacío)               |
| `email`                                     | Formato opcional, pero válido si se usa |

Los valores del formulario se mantienen si hay errores gracias a old_field().

## 🧰 Tecnologías usadas

- PHP 8+
- HTML5 / CSS3 / JavaScript
- JSON (persistencia ligera)
- Docker Compose
