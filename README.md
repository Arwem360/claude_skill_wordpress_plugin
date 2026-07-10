# Skill: wordpress-plugin

Playbook + template para crear plugins de WordPress con una arquitectura profesional
(la misma que se usó en OLVAR SEO Plugin): bootstrap mínimo, orquestador con enrutado
por contexto, autoloader por demanda, opciones centralizadas, seguridad por defecto y
empaquetado en ZIP instalable.

## Contenido

- **SKILL.md** — el playbook: convenciones de nombres, estructura de archivos, los 5
  principios de arquitectura, checklist de seguridad, reglas de rendimiento,
  compatibilidad PHP 7.4, Settings API, REST, y el comando de empaquetado.
- **template/** — esqueleto funcional listo para copiar y renombrar:
  ```
  plugin-slug.php · uninstall.php · .gitignore
  includes/  (autoloader, plugin, activator, options, meta, frontend/)
  admin/     (admin-menu, settings, views/, css/)
  languages/
  ```

## Cómo se usa

Se dispara solo cuando pedís crear/estructurar un plugin de WordPress. El flujo:

1. Define la identidad (nombre, slug, prefijos, text-domain).
2. Copia `template/` a la carpeta del plugin.
3. Reemplaza los placeholders:
   - `Plugin_Prefix` → prefijo de clases (ej. `Olvar_SEO`)
   - `plugin_prefix` → prefijo funciones/options (ej. `olvar_seo`)
   - `PLUGIN_PREFIX` → prefijo constantes (ej. `OLVAR_SEO`)
   - `plugin-slug` → slug/text-domain (ej. `olvar-seo`)
   - `Plugin Name` → nombre visible
4. Extiende siguiendo los principios del SKILL.md.

Buscar todos los placeholders:
```bash
grep -rl 'Plugin_Prefix\|plugin_prefix\|PLUGIN_PREFIX\|plugin-slug\|Plugin Name' .
```

## Empaquetar

```bash
rm -rf /tmp/build && mkdir -p /tmp/build/plugin-slug
git archive --format=tar HEAD | ( cd /tmp/build/plugin-slug && tar -xf - )
cd /tmp/build && zip -r -X /ruta/plugin-slug.zip plugin-slug -x '*.DS_Store'
```
