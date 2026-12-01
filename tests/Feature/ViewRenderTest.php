<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewRenderTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected User $admin;

    protected Category $category;

    protected Book $book;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => 'user',
            'email' => 'user_test@bookstore.com',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin_test@bookstore.com',
        ]);

        $this->category = Category::create([
            'name' => 'Fiksi & Sastra',
            'slug' => 'fiksi-sastra',
            'description' => 'Kategori fiksi dan sastra',
        ]);

        $this->book = Book::create([
            'category_id' => $this->category->id,
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'publisher' => 'Bentang Pustaka',
            'isbn' => '978-979-3062-79-2',
            'price' => 89000,
            'stock' => 15,
            'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=600&q=80',
            'description' => 'Novel inspiratif tentang perjuangan anak-anak Belitung.',
            'is_featured' => true,
        ]);
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get(route('landing'))->assertStatus(200)->assertSee('COSMIC');
        $this->get(route('books.detail', $this->book->id))->assertStatus(200)->assertSee('Laskar Pelangi');
        $this->get(route('about'))->assertStatus(200)->assertSee('Tentang');
        $this->get(route('contact'))->assertStatus(200)->assertSee('Hubungi');
        $this->get(route('login'))->assertStatus(200)->assertSee('Selamat Datang Kembali');
        $this->get(route('register'))->assertStatus(200)->assertSee('Registrasi Akun Baru');
    }

    public function test_customer_pages_render_successfully(): void
    {
        $this->actingAs($this->user);

        $this->get(route('user.dashboard'))->assertStatus(200)->assertSee('Dashboard Pelanggan');
        $this->get(route('cart.index'))->assertStatus(200)->assertSee('Keranjang Belanja');
        // Add item to cart for checkout view test
        Cart::create([
            'user_id' => $this->user->id,
            'book_id' => $this->book->id,
            'quantity' => 1,
        ]);

        $this->get(route('checkout.index'))->assertStatus(200)->assertSee('Checkout');

        // Test Order Detail view
        $order = Order::create([
            'order_number' => 'ORD-TEST-12345',
            'user_id' => $this->user->id,
            'recipient_name' => $this->user->name,
            'recipient_phone' => '081234567890',
            'shipping_address' => 'Jl. Mawar No. 10',
            'city' => 'Jakarta Selatan',
            'postal_code' => '12150',
            'notes' => 'Tolong bubble wrap',
            'subtotal' => 89000,
            'shipping_fee' => 15000,
            'total_price' => 104000,
            'payment_method' => 'Transfer Bank (BCA)',
            'payment_status' => 'Pending',
            'status' => 'Menunggu Konfirmasi',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'book_id' => $this->book->id,
            'book_title' => $this->book->title,
            'price' => $this->book->price,
            'quantity' => 1,
            'subtotal' => 89000,
        ]);

        $this->get(route('user.order.detail', $order->id))->assertStatus(200)->assertSee('ORD-TEST-12345');
    }

    public function test_admin_pages_render_successfully(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.dashboard'))->assertStatus(200)->assertSee('Ringkasan Toko Buku');
        $this->get(route('admin.books.index'))->assertStatus(200)->assertSee('Katalog Data Buku');
        $this->get(route('admin.books.create'))->assertStatus(200)->assertSee('Tambah Data Buku');
        $this->get(route('admin.books.edit', $this->book->id))->assertStatus(200)->assertSee('Perbarui Data Buku');
        $this->get(route('admin.categories.index'))->assertStatus(200)->assertSee('Kategori Buku');
        $this->get(route('admin.orders.index'))->assertStatus(200)->assertSee('List Pesanan Buku');
        $this->get(route('admin.messages.index'))->assertStatus(200)->assertSee('Pesan Masuk dari Pelanggan');
        $this->get(route('admin.users.index'))->assertStatus(200)->assertSee('List User yang Sudah Terdaftar');
    }
}
