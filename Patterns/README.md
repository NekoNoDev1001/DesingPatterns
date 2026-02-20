# GoF Design Patterns (Laravel)

Este directorio organiza los patrones GoF en tres categorias: Creational, Structural y Behavioral.

## Caso practico (Supermercado - Inventario y reposicion)
Usaremos un dominio comun para aplicar varios patrones de diseno:

- **Producto**: SKU, nombre, stock actual, stock minimo.
- **Proveedor**: datos del proveedor y canal de integracion.
- **Orden de reposicion**: solicitud de compra cuando el stock baja.
- **Regla de reposicion**: logica para decidir cuando y cuanto reponer.

Ejemplos de patrones aplicados a este caso:
- **Strategy**: distintas reglas de reposicion (por minimo, por demanda, por temporada).
- **Observer**: alertas cuando el stock baja de cierto umbral.
- **Factory Method**: creacion de ordenes segun el proveedor.
- **Adapter**: integracion con sistemas externos de proveedores.

## Convenciones
- Namespace base: `App\Patterns`.
- Cada patron vive en su carpeta dentro de su categoria.
- Preferimos un `Contracts` para interfaces y un `Examples` para uso real.

## Estructura sugerida por patron
- `Contracts/` Interfaces y contratos.
- `Examples/` Un caso de uso real en Laravel (controller/service/command).
- `README.md` Explicacion corta del patron, intencion y cuando usarlo.

## Proximo paso
Crear una carpeta por patron dentro de su categoria, por ejemplo:
- `Creational/FactoryMethod`
- `Structural/Adapter`
- `Behavioral/Strategy`
