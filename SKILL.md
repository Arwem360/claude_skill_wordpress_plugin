---
name: wordpress-plugin
description: >
  Crear de cero un plugin de WordPress con una arquitectura sólida, segura y de carga condicional
  (estilo Yoast/plugins profesionales). Usar cuando el usuario pida "crear un plugin de WordPress",
  "armar un plugin", "scaffolding de un plugin WP", "estructura para un plugin", o quiera replicar la
  arquitectura de un plugin ya hecho. Incluye: header + bootstrap mínimo, orquestador con enrutado por
  contexto (admin/front/editor), autoloader por mapa explícito, opciones centralizadas en una sola
  option, register_post_meta con sanitize/auth callbacks, metabox compatible Gutenberg + clásico,
  salida en wp_head, Settings API, menú admin con assets condicionados por pantalla, endpoints REST,
  compatibilidad PHP 7.4+, checklist de seguridad (nonces, escape, capabilities, ABSPATH), WPCS, y el
  empaquetado en ZIP instalable. Hay un template/ funcional listo para copiar y renombrar.
---

# Crear un plugin de WordPress (arquitectura reusable)

Playbook para armar un plugin de WordPress **mantenible, seguro y eficiente**. Codifica una arquitectura
probada: bootstrap mínimo, carga por contexto, autoloader por demanda, seguridad por defecto y
empaquetado instalable. Hay un esqueleto funcional en [`template/`](template/) para copiar y adaptar.

## Paso 0 — Definir identidad (SIEMPRE preguntar primero)

Antes de escribir código, fijá estos valores con el usuario (o proponelos y confirmá). Todo el plugin
deriva de acá:

| Concepto | Ejemplo | Se usa en |
|---|---|---|
| Nombre visible | `OLVAR SEO Plugin` | Header `Plugin Name` |
| Slug / carpeta | `olvar-seo` | Carpeta, text-domain, main file `olvar-seo.php` |
| Prefijo de clases | `Olvar_SEO_` | `Olvar_SEO_Plugin`, `Olvar_SEO_Options`… |
| Prefijo funciones/hooks | `olvar_` / `olvar_seo_` | `olvar_seo_breadcrumbs()`, filtros |
| Prefijo constantes | `OLVAR_SEO_` | `OLVAR_SEO_VERSION`, `OLVAR_SEO_DIR`… |
| Text-domain | `olvar-seo` | Todo `__( 'x', 'olvar-seo' )` |
| Prefijo de meta | `_olvar_` | `_olvar_seo_title` (con `_` = oculto) |
| Prefijo de options/transients | `olvar_seo_` | `olvar_seo_options` |

Regla de oro: **un solo prefijo, coherente en todo**. Elegí uno y no lo mezcles.

## Estructura de archivos

```
plugin-slug/
├── plugin-slug.php          Header + bootstrap mínimo (constantes, autoloader, hooks activación)
├── uninstall.php            Limpieza al desinstalar (options, transients, meta)
├── README.md
├── includes/
│   ├── class-autoloader.php Autoloader por mapa explícito (carga por demanda)
│   ├── class-plugin.php     Orquestador: decide qué módulo cargar según contexto
│   ├── class-activator.php  Activación / desactivación (defaults, rewrite rules)
│   ├── class-options.php    Opciones en UNA sola option (array), cacheada
│   ├── class-meta.php       register_post_meta + helpers (si el plugin usa meta)
│   ├── frontend/            Solo se instancia en el front (! is_admin())
│   │   └── class-frontend.php
│   └── editor/              Metabox / REST del editor (opcional)
├── admin/
│   ├── class-admin-menu.php Menú + assets condicionados por hook_suffix
│   ├── class-settings.php   Settings API (registro + sanitize global)
│   ├── views/               dashboard.php, settings-*.php
│   ├── css/  js/            Assets, encolados SOLO donde se usan
└── languages/
```

Convención de nombres de archivo: `class-<algo>.php` en minúsculas con guiones; la clase adentro es
`Prefix_Algo`. El autoloader mapea uno a uno.

## Los 5 principios de la arquitectura

### 1. Bootstrap mínimo + orquestador con enrutado por contexto
El main file solo define constantes, registra el autoloader y engancha `plugins_loaded`. Ahí, un
orquestador (`class-plugin.php`) registra **solo lo imprescindible** y difiere la lógica pesada:

```php
public function boot(): void {
    // Imprescindible en todo contexto (i18n, meta, rutas REST livianas).
    ( new Prefix_Meta() )->register_hooks();

    if ( is_admin() ) {
        $this->boot_admin();     // menú, settings, metabox
    } else {
        $this->boot_frontend();  // salida en wp_head, sin lógica de análisis
    }
}
```
Nunca instancies todos los módulos de entrada. Enrutá por `is_admin()`, y dentro del admin condicioná
por pantalla.

### 2. Autoloader por mapa explícito (carga por demanda)
Nada de `require` masivo. Un mapa `clase => archivo` y `spl_autoload_register`: la clase se incluye
recién al instanciarse. Simple, explícito y sin dependencias (ver template).

### 3. Opciones centralizadas en UNA option
Todas las settings viven en un array bajo una sola `option` (ej. `plugin_options`), con defaults y
cache en memoria por request. Menos consultas a la DB, un solo `register_setting`.

```php
Prefix_Options::get( 'clave', $default );   // lee (defaults aplicados, cacheado)
Prefix_Options::all();                        // array completo
```

### 4. Assets SOLO donde se usan
- Editor: encolar solo en `post.php` / `post-new.php` (chequear `get_current_screen()`).
- Páginas del plugin: guardar los `hook_suffix` que devuelve `add_menu_page`/`add_submenu_page` y
  encolar solo si `in_array( $hook_suffix, $mis_hooks )`.
- Nunca `wp_enqueue_*` global.

### 5. Cachear lo caro
Resultados de APIs externas, cálculos pesados o auditorías → `set_transient` con TTL. Memoizar por
request cuando algo se llama más de una vez en la misma corrida.

## Seguridad (obligatorio, sin excepciones)

- `if ( ! defined( 'ABSPATH' ) ) { exit; }` al inicio de **todos** los `.php`.
- `current_user_can( ... )` en toda acción de admin/guardado.
- **Nonces**: `wp_nonce_field()` + `wp_verify_nonce()` en forms; `wp_create_nonce('wp_rest')` +
  `permission_callback` en REST.
- **Sanitizar entrada**: `sanitize_text_field`, `esc_url_raw`, `absint`, `sanitize_key`, etc.
- **Escapar salida SIEMPRE**: `esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`. Escapar en el punto
  de salida, no antes.
- `register_post_meta` con `sanitize_callback` **y** `auth_callback` (`current_user_can('edit_post', $id)`).
- Nada de SQL crudo si existe función nativa; si es inevitable, `$wpdb->prepare`.
- No mostrar secretos guardados (API keys/JSON) de vuelta en el form; si el campo llega vacío, conservar
  el valor previo.

## Rendimiento — reglas rápidas
- `plugins_loaded` liviano; instanciar por contexto.
- Front: solo la salida esencial (`wp_head`, template hooks); no cargar análisis/auditoría.
- Autoload por demanda; `require` condicional.
- Transients para lo caro; invalidar al cambiar la config relacionada.

## Compatibilidad PHP
- Apuntar a **PHP 7.4+** salvo que el usuario confirme 8.0+. 7.4 permite propiedades tipadas y arrow
  functions (`fn()`), pero **NO**: `match`, nullsafe `?->`, `str_contains`/`str_starts_with`, union
  types en firmas, promoción de constructor, `mixed`/`static` como tipo. Evitarlos o el plugin no
  instala en hosts 7.4 (muy comunes).
- Verificar antes de entregar: `grep -rE 'str_contains|str_starts_with|\?->|match\s*\(' --include='*.php' .`
- El header debe declarar `Requires PHP: 7.4` acorde.

## Admin: menú + Settings API
- `add_menu_page` / `add_submenu_page`; guardar los hook suffixes para condicionar assets.
- `register_setting` con un `sanitize_callback` global que valide el array completo (whitelist por clave).
- Vistas en `admin/views/*.php`, incluidas con `require` desde el callback (chequeando capability).
- Para checkboxes: un checkbox no marcado no aparece en `$_POST` → usar un campo oculto `_section` para
  saber qué subconjunto se envió y resetear los ausentes.

## Salida en el front (si aplica)
- `add_action( 'wp_head', ... )` para meta/tags; siempre escapando.
- Para JSON-LD: construir array y `wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )`.

## REST (si aplica)
```php
register_rest_route( 'plugin/v1', '/accion', [
    'methods'             => WP_REST_Server::CREATABLE,
    'callback'            => [ $this, 'handle' ],
    'permission_callback' => fn() => current_user_can( 'edit_posts' ),
] );
```
En JS, llamar con `wp.apiFetch` (nonce `wp_rest` automático) y fallback a `fetch` con header `X-WP-Nonce`.

## Empaquetado en ZIP instalable

WordPress espera que el ZIP contenga **una carpeta** con el slug del plugin adentro:

```bash
# Desde la raíz del repo del plugin (que ES el contenido del plugin):
rm -rf /tmp/build && mkdir -p /tmp/build/plugin-slug
git archive --format=tar HEAD | ( cd /tmp/build/plugin-slug && tar -xf - )   # respeta .gitignore
cd /tmp/build && zip -r -X /ruta/al/repo/plugin-slug.zip plugin-slug -x '*.DS_Store' >/dev/null
```
`.gitignore` del repo debería excluir `.DS_Store` y el propio `*.zip`. Subir el ZIP en
**Plugins → Añadir nuevo → Subir plugin**. Bumpear la versión (header + constante `VERSION`) en cada
entrega para cache-busting de assets.

## Metodología de entrega
Construir **por fases** y validar cada una:
1. Esqueleto: header + activación + menú vacío + (meta si aplica).
2. Funcionalidad núcleo (metabox/front/lo que sea el corazón del plugin).
3. Admin/Settings.
4. Features secundarias.
5. README + empaquetado.

Al terminar cada fase: si hay PHP CLI, correr `php -l` sobre los archivos; si no, avisar que no se pudo
lintar y que la validación real es instalarlo. Ser honesto sobre lo que NO se probó.

## Cómo usar el template
1. Copiá [`template/`](template/) a la carpeta del nuevo plugin.
2. Renombrá `plugin-slug.php` al slug real.
3. Reemplazá los placeholders en todos los archivos:
   - `Plugin_Prefix` → `Olvar_SEO` (clases)
   - `plugin_prefix` → `olvar_seo` (funciones/options)
   - `PLUGIN_PREFIX` → `OLVAR_SEO` (constantes)
   - `plugin-slug` → `olvar-seo` (text-domain/slug)
   - `Plugin Name` → nombre visible
   Un `grep -rl 'Plugin_Prefix\|plugin_prefix\|PLUGIN_PREFIX\|plugin-slug' .` te lista todo.
4. Extendé desde ahí siguiendo los principios de arriba.
