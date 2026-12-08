# MediPTY — Módulo C: Administración de Inventario

**RF-09 / CU-09 Gestionar Catálogo** (Añadir, Editar y Eliminar Producto con baja lógica) + gestión de categorías + Dashboard general del inventario (`admin/panel.php`).

> El módulo solo **agrega archivos nuevos**: no modifica ningún archivo existente del repositorio. Reutiliza sin cambios `Funciones/conexion.php`, la sesión de `Funciones/login.php` e `include/header.php` / `include/footer.php`.

---

## 1. Archivos del módulo

| Capa | Archivo | Qué hace |
|---|---|---|
| Entrada | `admin/_bootstrap.php` | Inicia sesión, verifica en el servidor que el rol sea Admin (si no: login o 403) y crea la conexión PDO con las credenciales de `Funciones/conexion.php` |
| Entrada | `admin/panel.php` | Dashboard del inventario: activos, stock bajo, agotados, dados de baja, categorías, valor del inventario y tabla de reposición |
| Entrada | `admin/medicamentos.php` | Inventario: listar/filtrar, nuevo, editar, desactivar, reactivar |
| Entrada | `admin/categorias.php` | Categorías: crear, editar, eliminar (solo si no tiene medicamentos) |
| Lógica | `controllers/InventarioController.php`, `controllers/CategoriaController.php` | Validan la petición, suben imágenes, patrón POST → redirect → GET |
| Datos | `models/Medicamento.php`, `models/Categoria.php` | Consultas PDO preparadas + validación del servidor (reutilizable por la API) |
| Presentación | `views/admin/*.php` | Layout del panel (usa `include/header.php` y `include/footer.php`), dashboard, lista, formulario, categorías |
| Presentación | `assests/css/admin.css`, `assests/js/admin.js` | CSS3 nativo mobile-first, compatible con el tema oscuro (`html[data-tema="oscuro"]`); JS: menú móvil, confirmación, vista previa de imagen |
| Apoyo | `include/admin_helpers.php` | `e()` anti-XSS, token CSRF, mensajes flash, `render_admin()` |
| Apoyo | `uploads/medicamentos/.htaccess` y `.gitignore` | Impide ejecutar scripts en la carpeta de imágenes subidas |
| Datos demo | `database/datos_demo_inventario.sql` | 8 categorías y 17 medicamentos (uno dado de baja como ejemplo). Se ejecuta después de `db_setup.sql` |

## 2. Cómo probar

1. Importar `database/db_setup.sql` y luego `database/datos_demo_inventario.sql` en phpMyAdmin.
2. Entrar en `index.php` con `admin@medipty.com` / `admin123` y abrir `admin/panel.php` (o `admin/medicamentos.php`).
3. Para probar el bloqueo por rol: entrar como un usuario con rol *Usuario* y abrir `admin/panel.php` → **403**.

**Para enlazarlo desde el panel actual** (lo decide quien mantiene `admin/home.php`): agregar un enlace a `panel.php` o a `medicamentos.php`.

## 3. Coordinación con el equipo

**Conexión:** el resto del proyecto usa `mysqli` (`$conexion`). El panel admin usa **PDO** porque así lo indica la documentación (RNF-02), pero toma las mismas variables de `Funciones/conexion.php`; no se repiten credenciales.

**Módulo B (API):** los endpoints POST/PUT/DELETE de `api/medicamentos.php` pueden usar el mismo modelo para validar igual que el panel:

```php
require_once __DIR__ . '/../models/Medicamento.php';
$modelo = new Medicamento($pdo);
[$datos, $errores] = $modelo->validar($json, $idSiEsPut);
if ($errores) { http_response_code(400); echo json_encode(['errores' => $errores]); exit; }
$id = $modelo->crear($datos);               // POST  -> 201
$modelo->actualizar($id, $datos);           // PUT   -> 200
$modelo->cambiarEstado($id, false);         // DELETE (baja lógica) -> 200
```

**Módulo E (pedidos y avisos):** `admin/pedidos.php` y `admin/avisos.php` pueden usar el mismo layout y protección:

```php
require_once __DIR__ . '/_bootstrap.php';   // sesión + rol Admin + $pdo
render_admin('pedidos', ['pedidos' => $lista], 'Órdenes y despacho', 'pedidos');
```

El menú lateral ya enlaza a `pedidos.php` y `avisos.php`.

## 4. Reglas de negocio implementadas

- **Validación en servidor** (además de la de HTML5): textos obligatorios y con largo máximo según el diccionario de datos; categoría existente; precio > 0 con máx. 2 decimales (acepta coma o punto); stock entero ≥ 0; no se permite duplicar nombre + concentración + presentación.
- **Baja lógica** (`estado_activo = 0`): el medicamento desaparece del catálogo público pero se conserva para `detalle_pedidos` (historial). Se puede **reactivar**.
- **Categorías:** solo se eliminan si no tienen medicamentos (ni activos ni dados de baja); la FK es `ON DELETE RESTRICT`.
- **Stock bajo:** ≤ 5 unidades (constante `Medicamento::STOCK_BAJO`).
- **Imágenes:** JPG/PNG/WEBP hasta 2 MB, se valida el contenido real del archivo (no la extensión) y se guarda con nombre aleatorio.
- **Seguridad:** sentencias preparadas PDO (RNF-02), guard en servidor (RNF-03), token CSRF en todo POST, salida escapada con `htmlspecialchars` (anti-XSS).

---

## 5. Casos de prueba del módulo (para el informe)

Ya se ejecutaron contra MariaDB 10.11 + PHP 8.3 con el resultado esperado (CP-C09 depende del clic en "Cancelar" del navegador: probarlo a mano). Renumerar según la tabla final del grupo y agregar captura como evidencia.

| ID | Caso | Pasos | Resultado esperado |
|---|---|---|---|
| CP-C01 | Acceso sin sesión | Abrir `/admin/medicamentos.php` sin iniciar sesión | Redirige a `login.php` (302) |
| CP-C02 | Acceso con rol Usuario | Iniciar como cliente y abrir `admin/panel.php` | 403 Acceso denegado |
| CP-C03 | Registrar medicamento válido | Nuevo medicamento → llenar todo → Registrar | Mensaje "registrado con el ID #N" y aparece en la lista |
| CP-C04 | Campos obligatorios vacíos | Enviar formulario sin nombre, concentración ni categoría | No guarda; marca cada campo con su mensaje |
| CP-C05 | Precio negativo / stock decimal | Precio = -2, stock = 1.5 | "El precio no puede ser negativo." / "El stock debe ser un número entero." |
| CP-C06 | Medicamento duplicado | Registrar "paracetamol 500MG caja 20 tab" | "Ya existe un medicamento con el mismo nombre, concentración y presentación." |
| CP-C07 | Editar / ajustar stock | Editar → stock 48 → 40 → Guardar | Lista muestra 40 uds |
| CP-C08 | Baja lógica | Desactivar → confirmar | `estado_activo = 0`; sale de "Activos", aparece en "Dados de baja"; pedidos previos intactos |
| CP-C09 | Cancelar baja | Desactivar → Cancelar en la confirmación | No cambia nada |
| CP-C10 | Reactivar | Filtro "Dados de baja" → Reactivar | Vuelve a estado Activo |
| CP-C11 | Filtros | Buscar "ami", categoría, "Solo stock bajo" | La lista se reduce a las coincidencias |
| CP-C12 | Eliminar categoría con productos | Intentar eliminar "Analgésicos" | Error: "tiene N medicamento(s) asociado(s)" |
| CP-C13 | Subir archivo no imagen | Subir un `.php` renombrado a `.png` | "Formato no permitido. Usa JPG, PNG o WEBP." |
| CP-C14 | XSS en nombre | Crear categoría `<script>alert(1)</script>` | Se muestra como texto, no se ejecuta |
| CP-C15 | Vista móvil | Abrir inventario a 375 px | Menú en botón ☰, filtros apilados, tabla con desplazamiento horizontal |

> Para evidenciar la validación **del servidor** (CP-C04/C05) en la sustentación: en el navegador, F12 → consola → `document.querySelector('form.formulario').noValidate = true` y luego enviar. Así se salta la validación HTML5 y se ve la respuesta de PHP.

---

## 6. Ajustes sugeridos a la Documentación v1.2

- **Trazabilidad RF-09:** componente `InventarioController.php` + `CategoriaController.php` (en lugar de `AdminController`), así C y E no editan el mismo archivo.
- **Diccionario de datos:** agregar la tabla `categorias` (`nombre VARCHAR(80) UK`, `descripcion VARCHAR(255)`), como ya está en `db_setup.sql`.
- **RNF-02 dice PDO**, pero login, registro y perfil usan `mysqli` (también con consultas preparadas). Ajustar el texto o unificar.
- **Detalle de Medicamento** menciona indicaciones, modo de uso y contraindicaciones, pero la tabla `medicamentos` no tiene esas columnas: o se agregan (y yo las sumo al formulario) o se quitan del texto.
- **Prototipo 3:** agregar la opción "Categorías" al menú lateral.
