<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_empty_state_message_when_no_products_exist(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Belum ada data produk');
    }

    public function test_index_lists_products_with_latest_first_and_rupiah_format(): void
    {
        $older = Product::create([
            'kode_produk' => 'PRD-001',
            'nama_produk' => 'Roti Bakar',
            'kategori' => 'Makanan',
            'harga' => 15000,
            'stok' => 10,
            'deskripsi' => 'Roti hangat',
        ]);

        $newer = Product::create([
            'kode_produk' => 'PRD-002',
            'nama_produk' => 'Es Kopi Susu',
            'kategori' => 'Minuman',
            'harga' => 18500,
            'stok' => 5,
            'deskripsi' => null,
        ]);

        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertSeeInOrder(['PRD-002', 'PRD-001']);
        $response->assertSee('Rp 15.000');
        $response->assertSee('Rp 18.500');
        $response->assertDontSee('Belum ada data produk');
    }

    public function test_create_page_renders_form_without_html_required_attributes(): void
    {
        $response = $this->get(route('products.create'));

        $response->assertOk();
        $response->assertSee(route('products.store'));
        $response->assertSee('name="_token"', false);
        $response->assertDontSee(' required', false);
    }

    public function test_store_creates_product_and_redirects_with_flash_message(): void
    {
        $response = $this->post(route('products.store'), [
            'kode_produk' => 'PRD-003',
            'nama_produk' => 'Buku Tulis',
            'kategori' => 'Alat Tulis',
            'harga' => 7500,
            'stok' => 25,
            'deskripsi' => 'Isi 58 lembar',
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'kode_produk' => 'PRD-003',
            'nama_produk' => 'Buku Tulis',
            'kategori' => 'Alat Tulis',
            'harga' => 7500,
            'stok' => 25,
            'deskripsi' => 'Isi 58 lembar',
        ]);
    }

    public function test_edit_page_prefills_existing_product_data(): void
    {
        $product = Product::create([
            'kode_produk' => 'PRD-004',
            'nama_produk' => 'Mouse Wireless',
            'kategori' => 'Elektronik',
            'harga' => 125000,
            'stok' => 8,
            'deskripsi' => 'DPI 1600',
        ]);

        $response = $this->get(route('products.edit', $product));

        $response->assertOk();
        $response->assertSee(route('products.update', $product));
        $response->assertSee('PRD-004');
        $response->assertSee('Mouse Wireless');
        $response->assertSee('DPI 1600');
        $response->assertSee('value="PUT"', false);
    }

    public function test_update_modifies_product_and_redirects_with_flash_message(): void
    {
        $product = Product::create([
            'kode_produk' => 'PRD-005',
            'nama_produk' => 'Kabel USB',
            'kategori' => 'Elektronik',
            'harga' => 20000,
            'stok' => 4,
            'deskripsi' => 'Type-C',
        ]);

        $response = $this->put(route('products.update', $product), [
            'kode_produk' => 'PRD-005',
            'nama_produk' => 'Kabel USB-C Pro',
            'kategori' => 'Lainnya',
            'harga' => 35000,
            'stok' => 12,
            'deskripsi' => 'Fast charging 60W',
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'nama_produk' => 'Kabel USB-C Pro',
            'kategori' => 'Lainnya',
            'harga' => 35000,
            'stok' => 12,
        ]);
    }

    public function test_destroy_deletes_product_and_redirects_with_flash_message(): void
    {
        $product = Product::create([
            'kode_produk' => 'PRD-006',
            'nama_produk' => 'Penghapus',
            'kategori' => 'Alat Tulis',
            'harga' => 3000,
            'stok' => 30,
            'deskripsi' => null,
        ]);

        $response = $this->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
