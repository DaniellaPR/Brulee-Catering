# Auditoría Técnica de Accesibilidad y Usabilidad 🚀

**Proyecto:** Brúlée Catering & Event Design  
**Estándar:** WCAG 2.2 Nivel AA  
**Metodología:** Heurísticas de Jakob Nielsen  

---

## 1. Análisis de Cumplimiento WCAG 2.2 (Nivel AA)

Hemos integrado comentarios estratégicos en el código fuente (`app.blade.php`, `navbar.blade.php`, `offcanvas-accesibilidad.blade.php`) para documentar el cumplimiento normativo. A continuación, el desglose técnico:

### ✅ Principio 1: Perceptible
La información y los componentes del usuario deben ser presentados de manera que puedan ser percibidos.
*   **Texto Alternativo (1.1.1):** Todas las imágenes funcionales (Logo) tienen atributos `alt` descriptivos. Los íconos decorativos (`<i class="bi...">`) incluyen `aria-hidden="true"` para no confundir a los lectores de pantalla.
*   **Adaptabilidad (1.3.1):** Uso de HTML semántico HTML5 (`<nav>`, `<main>`, `<header>`) que permite a los usuarios de tecnologías de asistencia saltar bloques de contenido.
*   **Contraste (1.4.3):** Se han verificado las relaciones de contraste en los botones y textos principales. La herramienta de accesibilidad incluye un modo de "Alto Contraste".

### ✅ Principio 2: Operable
Los componentes de la interfaz de usuario y la navegación deben ser operables.
*   **Accesible por Teclado (2.1.1):** Todos los elementos interactivos (`<a>`, `<button>`, `<input>`) son nativos y reciben foco. No hay `divs` con eventos click sin roles ARIA.
*   **Sin Trampas de Foco (2.1.2):** Los modales de Bootstrap (Perfil, Carrito) gestionan el foco cíclico dentro del modal mientras está abierto.
*   **Propósito de Enlace (2.4.4):** Los enlaces con iconos aislados tienen `aria-label` descriptivos (ej. "Ver carrito de compras" en lugar de vacío).

### ✅ Principio 3: Comprensible
La información y el manejo de la interfaz de usuario deben ser comprensibles.
*   **Idioma de Página (3.1.1):** Se define explícitamente `<html lang="es">` para asegurar la pronunciación correcta en lectores de pantalla.
*   **Identificación de Errores (3.3.1):** Los formularios (Perfil) muestran mensajes de error en texto rojo y explícito cuando la validación falla.

### ✅ Principio 4: Robusto
El contenido debe ser suficientemente robusto para ser interpretado por una amplia variedad de agentes de usuario.
*   **Nombre, Función, Valor (4.1.2):** Los estados dinámicos (como el contador del carrito o menús desplegables) exponen su estado mediante atributos ARIA estándar.

---

## 2. Evaluación de Heurísticas de Nielsen

Análisis de usabilidad para detectar problemas reales y proponer soluciones.

| # | Heurística | Estado | Hallazgo / Problema Real | Solución Técnica Propuesta |
|---|---|---|---|---|
| 1 | **Visibilidad del estado** | ✅ Pasa | El usuario sabe si está logueado o es invitado. El badge del carrito muestra cantidad. | Ninguna acción crítica requerida. |
| 2 | **Relación sistema-mundo** | ✅ Pasa | Uso de iconos universales (carrito, persona, puerta de salida). Terminología clara. | - |
| 3 | **Control y libertad** | ⚠️ Riesgo | El usuario puede "Eliminar su cuenta". Si se equivoca, no hay "Deshacer". Solo un `confirm()` nativo. | Implementar un borrado lógico ("Soft Delete") con un periodo de gracia de 30 días para restaurar cuenta. |
| 4 | **Consistencia y estándares** | ✅ Pasa | Sigue patrones de diseño material/bootstrap. El botón "Cerrar" está donde se espera. | - |
| 5 | **Prevención de errores** | ❌ Fallo | El campo "Nombre" permite enviarse vacío o con 1 letra, dependiendo solo de JS para validar. | Añadir atributos HTML5 `minlength="3"` y `required` al input para validación nativa del navegador. |
| 6 | **Reconocer antes que recordar** | ✅ Pasa | Los placeholders en los inputs ayudan, pero las etiquetas (`label`) son lo correcto y están presentes. | - |
| 7 | **Flexibilidad y eficiencia** | ✅ Pasa | Acceso directo "Iniciar a comprar" y Carrito omnipresente aceleran el flujo. | - |
| 8 | **Diseño minimalista** | ✅ Pasa | Información justa y necesaria en la barra de navegación. Sin ruido visual. | - |
| 9 | **Ayuda ante errores** | ⚠️ Mejorable | Los errores AJAX aparecen en texto plano bajo el input. | Vincular el mensaje de error al input usando `aria-describedby` para que el lector de pantalla lo lea automáticamente al recibir foco. |
| 10 | **Ayuda y documentación** | ❌ Faltante | No existe un botón de ayuda contextual o FAQ visible en la navegación principal. | Agregar un enlace "?" o "Ayuda" en el footer o menú de usuario. |

---

## 3. Conclusión de Calidad del Software

El software demuestra madurez en tres pilares clave:

### 🌟 Inclusivo
No es solo un requisito legal, es una característica funcional. La inclusión del **Panel de Accesibilidad (`offcanvas-accesibilidad`)** demuestra proactividad para usuarios con baja visión o dificultades motoras.

### 📖 Legible
El código es mantenible. La separación de responsabilidades en `partials` (Navbar, Footer, Offcanvas) y el uso de comentarios de bloque (`<!-- [BLOQUE] -->`) facilitan la lectura para nuevos desarrolladores.

### 💼 Profesional
La aplicación de atributos ARIA y la validación de seguridad (CSRF Tokens) en las llamadas AJAX indican un desarrollo profesional consciente de la seguridad y los estándares web modernos.
