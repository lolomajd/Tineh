<?php

namespace Tests\Feature;

use Tests\TestCase;

class CatalogTest extends TestCase
{
    public function test_main_pages_use_the_site_layout(): void
    {
        foreach (['home', 'about', 'contact', 'care'] as $page) {
            $this->get(route($page))
                ->assertOk()
                ->assertSee('dir="rtl"', false)
                ->assertSee('مشغل طِينة للفخّار')
                ->assertSee(date('Y'));
        }
    }

    public function test_each_product_has_a_details_page(): void
    {
        $response = $this->get(route('products.index'))->assertOk();
        $products = $response->viewData('products');

        $this->assertCount(6, $products);

        foreach ($products as $product) {
            $link = route('products.show', $product['id']);
            $response->assertSee($link);

            $this->get($link)
                ->assertOk()
                ->assertSee($product['name'])
                ->assertSee($product['description'])
                ->assertSee($product['price'].' ₪')
                ->assertSee($product['color'])
                ->assertSee($product['size'])
                ->assertSee(route('products.index'));
        }
    }

    public function test_filter_shows_only_the_chosen_category(): void
    {
        foreach (config('studio.categories') as $slug => $label) {
            $response = $this->get(route('products.category', $slug))->assertOk();
            $products = $response->viewData('products');

            $this->assertCount(2, $products);
            foreach ($products as $product) {
                $this->assertSame($slug, $product['category']);
            }
        }
    }

    public function test_invalid_products_categories_and_links_show_the_error_page(): void
    {
        foreach (['/products/999', '/products/abc', '/products/category/tools', '/unknown'] as $path) {
            $this->get($path)->assertNotFound()->assertSee('الصفحة غير موجودة');
        }
    }

    public function test_empty_catalog_shows_a_message(): void
    {
        $this->view('products.index', ['products' => [], 'category' => null])
            ->assertSee('لا يوجد عناصر حالياً');
    }
}
