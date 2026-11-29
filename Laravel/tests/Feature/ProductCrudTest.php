<?php

namespace Tests\Feature;

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    public function test_full_crud_cycle(): void
    {
        Storage::fake();
        $this->withoutMiddleware(ValidateCsrfToken::class);

        // Create
        $this->post('/products', ['name' => 'Ноутбук', 'price' => 25000])->assertRedirect('/products');
        $this->post('/products', ['name' => 'Мишка', 'price' => 300])->assertRedirect('/products');

        // Read
        $this->get('/products')->assertOk()->assertSee('Ноутбук')->assertSee('Мишка');
        $this->get('/products/1')->assertOk()->assertSee('25000');
        $this->get('/products/99')->assertNotFound();

        // Update
        $this->put('/products/1', ['name' => 'Планшет', 'price' => 9999.5])->assertRedirect('/products');
        $this->get('/products/1')->assertSee('Планшет')->assertSee('9999.5');

        // Validation
        $this->post('/products', ['name' => '', 'price' => -1])->assertSessionHasErrors(['name', 'price']);

        // Delete
        $this->delete('/products/1')->assertRedirect('/products');
        $this->get('/products/1')->assertNotFound();
        $this->get('/products')->assertSee('Мишка');
    }
}
