# Modificaciones hechas para funcionar Laravel y Laragon

## Archivo .env
En la teoría estaban mal los datos.

## Como ejecutar la Tienda
Hay que poner el siguiente comando en una terminal:
```bash
php artisan serve
```
De esta manera aparece la URL donde se ejecuta:
```bash
  INFO  Server running on [http://127.0.0.1:8000].
```

Y en otra terminal hay que ejecutar el run dev para que los cambios en VSC se apliquen directamente:
```bash
npm run dev
```



## Error al ejecutar phpspan
Da error. Para eliminarlo, hay que comentar lo siguiente en `/Models/User.php`
```bash
# [Fillable(['name', 'email', 'password'])]
# [Hidden(['password', 'remember_token'])]

/**
 * @property string $email
 */
class User extends Authenticatable
{
```

# No se debe ejecutar sail
Como estamos trabajando con Laragon, no se debe utilizar el comando `sail`. En su lugar hay que utilizar `php`:

```bash
php artisan migrate:status
```

# Migraciones y Seeders
Para poblar la BBDD con los datos de los seeder hay que ejecutar:

```bash
php artisan migrate:refresh --seed
```

# Verificación de datos en Tinker
Ejecutar el comando siguiente para probar querys a la BBDD:

```bash
php artisan tinker
```

## Verificar cantidad de registros en cada tabla

```bash

App\Models\User::count()
App\Models\Category::count()
App\Models\Offer::count()
App\Models\Product::count()
```

## Operaciones CRUD

### Crear un producto (Create):

```bash
$product = App\Models\Product::create([
    'name' => 'Producto de Prueba',
    'description' => 'Descripción del producto de prueba',
    'price' => 99.99,
    'category_id' => 1,
    'offer_id' => null
]);

echo "Producto creado con ID: " . $product->id;
```

### Leer productos (Read):

```bash
// Obtener todos los productos
$products = App\Models\Product::all();

// Obtener un producto específico
$product = App\Models\Product::find(1);
echo $product->name;

// Obtener productos con relaciones
$product = App\Models\Product::with(['category', 'offer'])->first();
echo $product->category->name;
```

### Actualizar un producto (Update):

```bash
$product = App\Models\Product::find(1);
$product->update([
    'price' => 29.99,
    'description' => 'Nueva descripción actualizada'
]);

echo "Precio actualizado: €" . $product->price;
```

### Eliminar un producto (Delete):

```bash
$product = App\Models\Product::find(1);
$product->delete();

echo "Producto eliminado";
```

### Verificar las Operaciones 
Después de cada operación, puedes verificar los cambios en la base de datos:

```bash
App\Models\Product::count()  // Ver total de productos
App\Models\Product::find(1)  // Verificar si existe
```
