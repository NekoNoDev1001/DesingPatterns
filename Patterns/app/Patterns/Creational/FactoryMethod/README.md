# Factory Method (Supermercado - Inventario)

## Intencion
Definir una interfaz para crear objetos, dejando a las subclases decidir que clase concreta instanciar.

## En este caso
- Una **Orden de Reposicion** puede variar segun el proveedor.
- Cada proveedor tiene su formato de orden.
- El **Factory Method** permite crear la orden correcta sin acoplar el servicio a clases concretas.

## Estructura
- `Contracts/` contiene contratos de fabrica y orden.
- `Examples/` contiene implementaciones concretas y un servicio de uso.

## Flujo
1. El servicio recibe una fabrica concreta.
2. La fabrica crea la orden adecuada para el proveedor.
3. El servicio usa la orden sin conocer su clase concreta.
